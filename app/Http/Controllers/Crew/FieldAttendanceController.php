<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\Attendance;
use App\Models\Crew\ProjectSite;
use App\Services\Crew\AttendanceCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldAttendanceController extends Controller
{
    public function __construct(
        private readonly AttendanceCalculationService $attendanceService
    ) {}

    public function index()
    {
        $user = Auth::guard('crew')->user()->load(['activeSite', 'defaultShift']);
        $site = $user->activeSite ?? ProjectSite::where('status', 'active')->first();
        $timezone = $site?->timezone ?: 'Asia/Jakarta';
        $todayLocal = Carbon::now('UTC')->setTimezone($timezone)->toDateString();

        // Check open overnight shift from yesterday or today's record
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $todayLocal)
            ->first();

        if (!$todayAttendance && $user->defaultShift?->is_overnight) {
            $yesterday = Carbon::parse($todayLocal)->subDay()->toDateString();
            $openYesterday = Attendance::where('user_id', $user->id)
                ->whereDate('work_date', $yesterday)
                ->whereNotNull('clock_in_utc')
                ->whereNull('clock_out_utc')
                ->first();
            if ($openYesterday) {
                $todayAttendance = $openYesterday;
            }
        }

        $activeSites = ProjectSite::whereIn('status', ['active', 'mobilization'])
            ->orderBy('site_name')
            ->get(['id', 'site_code', 'site_name', 'island_region', 'latitude', 'longitude', 'radius_meters', 'timezone']);

        $recent = Attendance::with('site')
            ->where('user_id', $user->id)
            ->orderByDesc('work_date')
            ->limit(7)
            ->get();

        return view('crew.home', [
            'user' => $user,
            'site' => $site,
            'shift' => $user->defaultShift,
            'todayAttendance' => $todayAttendance,
            'activeSites' => $activeSites,
            'recent' => $recent,
        ]);
    }

    public function history(Request $request)
    {
        $user = Auth::guard('crew')->user();
        $month = $request->input('month', now('Asia/Jakarta')->format('Y-m'));

        $start = Carbon::parse($month . '-01')->startOfMonth()->toDateString();
        $end = Carbon::parse($month . '-01')->endOfMonth()->toDateString();

        $attendances = Attendance::with(['site', 'shift'])
            ->where('user_id', $user->id)
            ->whereBetween('work_date', [$start, $end])
            ->orderByDesc('work_date')
            ->get();

        return view('crew.history', [
            'user' => $user,
            'month' => $month,
            'attendances' => $attendances,
        ]);
    }

    /**
     * Per-item idempotent sync endpoint (online & offline IndexedDB queue).
     * POST /crew-site/api/v1/attendance/sync
     */
    public function sync(Request $request)
    {
        $actor = Auth::guard('crew')->user();

        $validated = $request->validate([
            'action' => 'required|in:clock_in,clock_out',
            'client_uuid' => 'nullable|uuid',
            'user_id' => 'nullable|integer|exists:crew_users,id',
            'site_id' => 'nullable|integer|exists:project_sites,id',
            'work_date' => 'nullable|date_format:Y-m-d',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'gps_accuracy_m' => 'nullable|numeric|min:0',
            'photo_base64' => 'nullable|string',
            'captured_at_device' => 'nullable|string',
            'is_offline' => 'nullable|boolean',
            'capture_mode' => 'nullable|in:self_mobile,supervisor_kiosk,hr_manual',
            'lateness_reason' => 'nullable|string|max:500',
            'out_of_geofence_reason' => 'nullable|string|max:500',
            'device_fingerprint' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:500',
        ]);

        // Only supervisor/hr/superadmin can submit attendance for another user
        $targetUserId = (int) ($validated['user_id'] ?? $actor->id);
        if ($targetUserId !== $actor->id && !$actor->canUseKiosk()) {
            return response()->json(['ok' => false, 'message' => 'Tidak diizinkan mencatat absensi pekerja lain.'], 403);
        }

        try {
            $result = $this->attendanceService->processSyncItem($validated, $actor);
            /** @var Attendance $att */
            $att = $result['attendance'];

            return response()->json([
                'ok' => true,
                'status' => $result['status'],
                'message' => $result['message'],
                'attendance' => [
                    'id' => $att->id,
                    'work_date' => $att->work_date->toDateString(),
                    'clock_in_local' => $att->clock_in_local,
                    'clock_out_local' => $att->clock_out_local,
                    'lateness_minutes' => $att->lateness_minutes,
                    'lateness_status' => $att->lateness_status,
                    'day_status' => $att->day_status,
                    'day_value' => $att->day_value,
                    'work_hours' => $att->work_hours,
                    'raw_overtime_hours' => $att->raw_overtime_hours,
                    'verification_status' => $att->verification_status,
                    'anomaly_flags' => $att->anomaly_flags ?? [],
                ],
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'ok' => false,
                'code' => 'period_locked',
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Gagal menyimpan absensi: ' . $e->getMessage(),
            ], 500);
        }
    }
}
