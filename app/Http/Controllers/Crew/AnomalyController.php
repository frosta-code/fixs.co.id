<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\Attendance;
use App\Models\Crew\CrewAuditLog;
use App\Models\Crew\ProjectSite;
use App\Services\Crew\AttendanceCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnomalyController extends Controller
{
    public function __construct(
        private readonly AttendanceCalculationService $attendanceService
    ) {}

    public function index(Request $request)
    {
        $siteId = $request->input('site_id');
        $tab = $request->input('tab', 'anomalies');

        $baseQuery = Attendance::with(['user', 'site', 'shift'])
            ->when($siteId, fn ($q) => $q->where('site_id', $siteId))
            ->orderByDesc('work_date')
            ->orderByDesc('created_at');

        // 1. Anomalies needing review (late >15m, out of geofence, low GPS, clock skew, impossible travel, arrived after lock)
        $anomalies = (clone $baseQuery)
            ->where(function ($q) {
                $q->where('verification_status', 'needs_review')
                    ->orWhere('lateness_status', 'pending_review');
            })
            ->limit(100)
            ->get();

        // 2. Open shifts > 16h (Missing Clock-Out)
        $cutoff = Carbon::now('UTC')->subHours(16);
        $missingClockOuts = (clone $baseQuery)
            ->whereNotNull('clock_in_utc')
            ->whereNull('clock_out_utc')
            ->where('day_status', 'present')
            ->where('clock_in_utc', '<=', $cutoff)
            ->limit(100)
            ->get();

        // 3. Pending Overtime Verification (raw_overtime_hours > 0 and pending_approval)
        $pendingOvertime = (clone $baseQuery)
            ->where('raw_overtime_hours', '>', 0)
            ->where('overtime_status', 'pending_approval')
            ->limit(100)
            ->get();

        // 4. Half-day records (for optional HR override to 1.00)
        $halfDays = (clone $baseQuery)
            ->where('day_status', 'half_day')
            ->limit(50)
            ->get();

        return view('crew.anomalies', [
            'sites' => ProjectSite::orderBy('site_name')->get(),
            'siteId' => $siteId,
            'tab' => $tab,
            'anomalies' => $anomalies,
            'missingClockOuts' => $missingClockOuts,
            'pendingOvertime' => $pendingOvertime,
            'halfDays' => $halfDays,
        ]);
    }

    public function resolve(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'decision' => 'required|in:approve,waive_late,penalize_late,reject',
            'notes' => 'nullable|string|max:500',
        ]);

        $actorId = Auth::guard('crew')->id();

        match ($validated['decision']) {
            'waive_late' => $attendance->update([
                'lateness_status' => 'waived',
                'verification_status' => 'verified',
                'verified_by' => $actorId,
                'verified_at' => now(),
                'notes' => trim(($attendance->notes ? $attendance->notes . ' | ' : '') . '[Dispensasi Telat] ' . ($validated['notes'] ?? '')),
            ]),
            'penalize_late' => $attendance->update([
                'lateness_status' => 'penalized',
                'verification_status' => 'verified',
                'verified_by' => $actorId,
                'verified_at' => now(),
                'notes' => trim(($attendance->notes ? $attendance->notes . ' | ' : '') . '[Penalti Telat] ' . ($validated['notes'] ?? '')),
            ]),
            'reject' => $attendance->update([
                'verification_status' => 'rejected',
                'day_status' => 'absent',
                'day_value' => 0.00,
                'verified_by' => $actorId,
                'verified_at' => now(),
                'notes' => trim(($attendance->notes ? $attendance->notes . ' | ' : '') . '[Ditolak HR] ' . ($validated['notes'] ?? '')),
            ]),
            default => $attendance->update([
                'verification_status' => 'verified',
                'verified_by' => $actorId,
                'verified_at' => now(),
                'notes' => !empty($validated['notes'])
                    ? trim(($attendance->notes ? $attendance->notes . ' | ' : '') . '[Verifikasi HR] ' . $validated['notes'])
                    : $attendance->notes,
            ]),
        };

        CrewAuditLog::record($actorId, 'anomaly.resolved', 'Attendance', $attendance->id, $validated);

        return back()->with('success', 'Status anomali diperbarui.');
    }

    public function fixClockOut(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'clock_out_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);

        $tz = $attendance->site_timezone ?: 'Asia/Jakarta';
        $outLocal = Carbon::parse($attendance->work_date->toDateString() . ' ' . $validated['clock_out_time'], $tz);
        if ($attendance->shift?->is_overnight && (int) $outLocal->format('H') < 14) {
            $outLocal->addDay();
        }

        $attendance->clock_out_utc = $outLocal->copy()->setTimezone('UTC');
        $attendance->verified_by = Auth::guard('crew')->id();
        $attendance->verified_at = now();
        $attendance->verification_status = 'verified';
        $attendance->notes = trim(($attendance->notes ? $attendance->notes . ' | ' : '') . '[Koreksi Pulang HR] ' . ($validated['notes'] ?? ''));

        $this->attendanceService->recalculateHoursAndOvertime($attendance, $attendance->shift);
        $attendance->save();

        CrewAuditLog::record(Auth::guard('crew')->id(), 'anomaly.clock_out_fixed', 'Attendance', $attendance->id, $validated);

        return back()->with('success', 'Jam pulang dikoreksi.');
    }

    public function decideOvertime(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'decision' => 'required|in:approve,reject',
            'approved_hours' => 'nullable|numeric|min:0|max:24',
        ]);

        $actorId = Auth::guard('crew')->id();
        if ($validated['decision'] === 'approve') {
            $hours = isset($validated['approved_hours']) && $validated['approved_hours'] !== ''
                ? (float) $validated['approved_hours']
                : (float) $attendance->raw_overtime_hours;
            $attendance->update([
                'approved_overtime_hours' => $hours,
                'overtime_status' => 'approved',
                'verified_by' => $actorId,
                'verified_at' => now(),
            ]);
        } else {
            $attendance->update([
                'approved_overtime_hours' => 0.00,
                'overtime_status' => 'rejected',
                'verified_by' => $actorId,
                'verified_at' => now(),
            ]);
        }

        CrewAuditLog::record($actorId, 'overtime.' . $validated['decision'], 'Attendance', $attendance->id, [
            'approved_overtime_hours' => $attendance->approved_overtime_hours,
        ]);

        return back()->with('success', 'Status lembur diperbarui.');
    }

    public function overrideDayValue(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'day_value' => 'required|in:0.50,1.00',
            'notes' => 'nullable|string|max:500',
        ]);

        $val = (float) $validated['day_value'];
        $attendance->update([
            'day_value' => $val,
            'day_status' => $val >= 1.0 ? 'present' : 'half_day',
            'verified_by' => Auth::guard('crew')->id(),
            'verified_at' => now(),
            'verification_status' => 'verified',
            'notes' => trim(($attendance->notes ? $attendance->notes . ' | ' : '') . '[Override Bobot Hari] ' . ($validated['notes'] ?? '')),
        ]);

        CrewAuditLog::record(Auth::guard('crew')->id(), 'attendance.override_day_value', 'Attendance', $attendance->id, $validated);

        return back()->with('success', 'Bobot hari diperbarui menjadi ' . number_format($val, 2) . '.');
    }
}
