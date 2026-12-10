<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\Attendance;
use App\Models\Crew\AttendancePeriodLock;
use App\Models\Crew\AttendanceRequest;
use App\Models\Crew\CrewAuditLog;
use App\Models\Crew\ProjectSite;
use App\Services\Crew\AttendanceCalculationService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function __construct(
        private readonly AttendanceCalculationService $attendanceService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::guard('crew')->user()->load('activeSite');
        $statusFilter = $request->input('status', 'all');

        $query = AttendanceRequest::with(['user', 'site', 'approverLevel1', 'approverLevel2'])
            ->orderByDesc('created_at');

        if ($user->role === 'worker') {
            $query->where('user_id', $user->id);
        } elseif ($user->role === 'supervisor') {
            $query->where(function ($q) use ($user) {
                $q->where('site_id', $user->active_site_id)
                    ->orWhere('user_id', $user->id);
            });
        }

        if ($statusFilter === 'pending') {
            $query->where('status_level2', 'pending')->where('status_level1', '!=', 'rejected');
        } elseif ($statusFilter === 'approved') {
            $query->where('status_level2', 'approved');
        } elseif ($statusFilter === 'rejected') {
            $query->where(function ($q) {
                $q->where('status_level1', 'rejected')->orWhere('status_level2', 'rejected');
            });
        }

        return view('crew.requests', [
            'user' => $user,
            'requests' => $query->paginate(20)->withQueryString(),
            'statusFilter' => $statusFilter,
            'sites' => ProjectSite::orderBy('site_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::guard('crew')->user();

        $validated = $request->validate([
            'request_type' => 'required|in:permission,sick,overtime,correction,mobilization',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'overtime_hours' => 'nullable|numeric|min:0|max:24',
            'correction_clock_in' => 'nullable|string',
            'correction_clock_out' => 'nullable|string',
            'reason' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ]);

        $siteId = $user->active_site_id ?: ProjectSite::value('id');
        if (!$siteId) {
            return back()->with('error', 'Site aktif belum ditetapkan.');
        }

        // Check HR Period Lock across requested date range
        foreach (CarbonPeriod::create($validated['start_date'], $validated['end_date']) as $dt) {
            if (AttendancePeriodLock::isDateLocked($siteId, $dt->toDateString()) && !$user->isHrOrAbove()) {
                return back()->with('error', 'Tanggal ' . $dt->toDateString() . ' sudah dikunci HR. Pengajuan tidak dapat diproses.');
            }
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('crew_attachments', 'public');
        }

        $site = ProjectSite::find($siteId);
        $tz = $site?->timezone ?: 'Asia/Jakarta';

        $corrIn = !empty($validated['correction_clock_in'])
            ? Carbon::parse($validated['start_date'] . ' ' . $validated['correction_clock_in'], $tz)->setTimezone('UTC')
            : null;
        $corrOut = !empty($validated['correction_clock_out'])
            ? Carbon::parse($validated['start_date'] . ' ' . $validated['correction_clock_out'], $tz)->setTimezone('UTC')
            : null;

        $req = AttendanceRequest::create([
            'user_id' => $user->id,
            'site_id' => $siteId,
            'request_type' => $validated['request_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'overtime_hours' => (float) ($validated['overtime_hours'] ?? 0),
            'correction_clock_in' => $corrIn,
            'correction_clock_out' => $corrOut,
            'reason' => $validated['reason'],
            'attachment_path' => $attachmentPath,
            'status_level1' => $user->role === 'supervisor' ? 'approved' : 'pending',
            'approved_by_level1' => $user->role === 'supervisor' ? $user->id : null,
            'level1_at' => $user->role === 'supervisor' ? now() : null,
            'status_level2' => 'pending',
        ]);

        CrewAuditLog::record($user->id, 'request.created', 'AttendanceRequest', $req->id, [
            'type' => $req->request_type,
            'range' => $validated['start_date'] . ' - ' . $validated['end_date'],
        ]);

        return redirect()->route('crew.requests.index')->with('success', 'Pengajuan dikirim.');
    }

    public function approve(Request $request, AttendanceRequest $attendanceRequest)
    {
        $actor = Auth::guard('crew')->user();

        // Check lock for non-HR
        if (!$actor->isHrOrAbove() && AttendancePeriodLock::isDateLocked($attendanceRequest->site_id, $attendanceRequest->start_date->toDateString())) {
            return back()->with('error', 'Periode terkunci oleh HR.');
        }

        if ($actor->role === 'supervisor') {
            if ($attendanceRequest->site_id !== $actor->active_site_id) {
                abort(403);
            }
            $attendanceRequest->update([
                'status_level1' => 'approved',
                'approved_by_level1' => $actor->id,
                'level1_at' => now(),
            ]);
            CrewAuditLog::record($actor->id, 'request.approved_l1', 'AttendanceRequest', $attendanceRequest->id);
            return back()->with('success', 'Disetujui Level 1 (Mandor).');
        }

        // HR / Superadmin: Level 2 (with direct override if L1 still pending)
        $updates = [
            'status_level2' => 'approved',
            'approved_by_level2' => $actor->id,
            'level2_at' => now(),
        ];
        if ($attendanceRequest->status_level1 === 'pending') {
            $updates['status_level1'] = 'approved';
            $updates['approved_by_level1'] = $actor->id;
            $updates['level1_at'] = now();
        }
        $attendanceRequest->update($updates);

        // Apply approved request to attendances table
        $this->applyApprovedRequest($attendanceRequest, $actor->id);

        CrewAuditLog::record($actor->id, 'request.approved_l2', 'AttendanceRequest', $attendanceRequest->id, [
            'type' => $attendanceRequest->request_type,
        ]);

        return back()->with('success', 'Pengajuan disetujui final & diterapkan ke absensi.');
    }

    public function reject(Request $request, AttendanceRequest $attendanceRequest)
    {
        $actor = Auth::guard('crew')->user();
        $validated = $request->validate([
            'rejection_note' => 'nullable|string|max:500',
        ]);

        if ($actor->role === 'supervisor') {
            if ($attendanceRequest->site_id !== $actor->active_site_id) {
                abort(403);
            }
            $attendanceRequest->update([
                'status_level1' => 'rejected',
                'approved_by_level1' => $actor->id,
                'level1_at' => now(),
                'rejection_note' => $validated['rejection_note'] ?? null,
            ]);
        } else {
            $attendanceRequest->update([
                'status_level2' => 'rejected',
                'approved_by_level2' => $actor->id,
                'level2_at' => now(),
                'rejection_note' => $validated['rejection_note'] ?? null,
            ]);
        }

        CrewAuditLog::record($actor->id, 'request.rejected', 'AttendanceRequest', $attendanceRequest->id, [
            'note' => $validated['rejection_note'] ?? null,
        ]);

        return back()->with('success', 'Pengajuan ditolak.');
    }

    private function applyApprovedRequest(AttendanceRequest $req, int $actorId): void
    {
        $site = $req->site;
        $tz = $site?->timezone ?: 'Asia/Jakarta';
        $user = $req->user;

        foreach (CarbonPeriod::create($req->start_date, $req->end_date) as $dt) {
            $workDate = $dt->toDateString();

            if (in_array($req->request_type, ['permission', 'sick', 'mobilization'], true)) {
                $dayValue = $req->request_type === 'mobilization' ? 1.00 : 0.00;
                Attendance::updateOrCreate(
                    ['user_id' => $req->user_id, 'work_date' => $workDate, 'shift_slot' => 0],
                    [
                        'site_id' => $req->site_id,
                        'shift_id' => $user?->default_shift_id,
                        'site_timezone' => $tz,
                        'day_status' => $req->request_type,
                        'day_value' => $dayValue,
                        'capture_mode' => 'hr_manual',
                        'recorded_by' => $actorId,
                        'verification_status' => 'verified',
                        'verified_by' => $actorId,
                        'verified_at' => now(),
                        'notes' => '[' . strtoupper($req->request_type) . '] ' . $req->reason,
                    ]
                );
            } elseif ($req->request_type === 'overtime') {
                $att = Attendance::where('user_id', $req->user_id)->whereDate('work_date', $workDate)->first();
                if ($att) {
                    $att->update([
                        'approved_overtime_hours' => $req->overtime_hours,
                        'overtime_status' => 'approved',
                        'verified_by' => $actorId,
                        'verified_at' => now(),
                    ]);
                }
            } elseif ($req->request_type === 'correction') {
                $att = Attendance::firstOrNew([
                    'user_id' => $req->user_id,
                    'work_date' => $workDate,
                    'shift_slot' => 0,
                ]);
                $att->site_id = $att->site_id ?: $req->site_id;
                $att->shift_id = $att->shift_id ?: $user?->default_shift_id;
                $att->site_timezone = $tz;
                if ($req->correction_clock_in) {
                    $att->clock_in_utc = $req->correction_clock_in;
                }
                if ($req->correction_clock_out) {
                    $att->clock_out_utc = $req->correction_clock_out;
                }
                $att->day_status = 'present';
                $att->day_value = 1.00;
                $att->verification_status = 'verified';
                $att->verified_by = $actorId;
                $att->verified_at = now();
                $att->notes = '[Koreksi] ' . $req->reason;
                $this->attendanceService->recalculateHoursAndOvertime($att, $user?->defaultShift);
                $att->save();
            }
        }
    }
}
