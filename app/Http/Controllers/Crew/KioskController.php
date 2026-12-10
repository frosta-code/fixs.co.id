<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\Attendance;
use App\Models\Crew\AttendancePeriodLock;
use App\Models\Crew\CrewAppSetting;
use App\Models\Crew\CrewAuditLog;
use App\Models\Crew\CrewUser;
use App\Models\Crew\ProjectSite;
use App\Services\Crew\AttendanceCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class KioskController extends Controller
{
    public function __construct(
        private readonly AttendanceCalculationService $attendanceService
    ) {}

    private function isUnlocked(Request $request): bool
    {
        $ts = $request->session()->get('crew_kiosk_unlocked_at');
        if (!$ts) {
            return false;
        }
        // Auto-lock after 15 minutes of inactivity (PRD Story 2)
        if ((time() - (int) $ts) > 900) {
            $request->session()->forget('crew_kiosk_unlocked_at');
            return false;
        }
        $request->session()->put('crew_kiosk_unlocked_at', time());
        return true;
    }

    public function index(Request $request)
    {
        $user = Auth::guard('crew')->user()->load('activeSite');
        $unlocked = $this->isUnlocked($request);

        $sites = $user->isHrOrAbove()
            ? ProjectSite::whereIn('status', ['active', 'mobilization'])->orderBy('site_name')->get()
            : ProjectSite::where('id', $user->active_site_id)->get();

        $selectedSiteId = (int) ($request->input('site_id')
            ?: $request->session()->get('crew_kiosk_site_id')
            ?: $user->active_site_id
            ?: $sites->first()?->id);

        $site = $sites->firstWhere('id', $selectedSiteId) ?? $sites->first();
        if ($site) {
            $request->session()->put('crew_kiosk_site_id', $site->id);
        }

        $timezone = $site?->timezone ?: 'Asia/Jakarta';
        $todayLocal = Carbon::now('UTC')->setTimezone($timezone)->toDateString();

        $workers = collect();
        $todayMap = collect();
        $teams = collect();

        if ($unlocked && $site) {
            $workers = CrewUser::with('defaultShift')
                ->where('active_site_id', $site->id)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();

            $teams = $workers->pluck('team_name')->filter()->unique()->values();

            $todayMap = Attendance::where('site_id', $site->id)
                ->whereDate('work_date', $todayLocal)
                ->get()
                ->keyBy('user_id');
        }

        return view('crew.kiosk', [
            'user' => $user,
            'unlocked' => $unlocked,
            'hasPin' => !empty($user->supervisor_pin_hash),
            'sites' => $sites,
            'site' => $site,
            'todayLocal' => $todayLocal,
            'workers' => $workers,
            'todayMap' => $todayMap,
            'teams' => $teams,
        ]);
    }

    public function unlock(Request $request)
    {
        $user = Auth::guard('crew')->user();
        $validated = $request->validate([
            'pin' => 'required|digits_between:4,6',
        ]);

        // If supervisor has no PIN configured yet, allow setting it on first unlock
        if (empty($user->supervisor_pin_hash)) {
            $user->update(['supervisor_pin_hash' => Hash::make($validated['pin'])]);
            $request->session()->put('crew_kiosk_unlocked_at', time());
            CrewAuditLog::record($user->id, 'kiosk.pin_initialized', 'CrewUser', $user->id);
            return redirect()->route('crew.kiosk.index')->with('success', 'PIN Mode Mandor ditetapkan.');
        }

        if (!Hash::check($validated['pin'], $user->supervisor_pin_hash)) {
            return back()->with('error', 'PIN Mandor salah.');
        }

        $request->session()->put('crew_kiosk_unlocked_at', time());
        CrewAuditLog::record($user->id, 'kiosk.unlocked', 'CrewUser', $user->id);

        return redirect()->route('crew.kiosk.index');
    }

    public function lock(Request $request)
    {
        $request->session()->forget('crew_kiosk_unlocked_at');
        return redirect()->route('crew.kiosk.index')->with('success', 'Mode Mandor dikunci.');
    }

    /**
     * JSON worker directory for IndexedDB offline caching in Mode Mandor.
     */
    public function workersJson(Request $request)
    {
        $user = Auth::guard('crew')->user();
        $siteId = (int) ($request->input('site_id') ?: $user->active_site_id);
        $site = ProjectSite::find($siteId);
        if (!$site) {
            return response()->json(['workers' => []]);
        }

        $todayLocal = Carbon::now('UTC')->setTimezone($site->timezone ?: 'Asia/Jakarta')->toDateString();
        $todayMap = Attendance::where('site_id', $site->id)
            ->whereDate('work_date', $todayLocal)
            ->get()
            ->keyBy('user_id');

        $workers = CrewUser::where('active_site_id', $site->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'employee_number', 'name', 'job_title', 'team_name', 'worker_type'])
            ->map(function ($w) use ($todayMap) {
                $att = $todayMap->get($w->id);
                return [
                    'id' => $w->id,
                    'employee_number' => $w->employee_number,
                    'name' => $w->name,
                    'job_title' => $w->job_title,
                    'team_name' => $w->team_name,
                    'status' => !$att ? 'none' : ($att->day_status === 'standby_weather' ? 'standby' : ($att->clock_out_utc ? 'out' : 'in')),
                    'clock_in_local' => $att?->clock_in_local,
                    'clock_out_local' => $att?->clock_out_local,
                ];
            });

        return response()->json([
            'site' => [
                'id' => $site->id,
                'site_code' => $site->site_code,
                'site_name' => $site->site_name,
                'latitude' => $site->latitude,
                'longitude' => $site->longitude,
                'radius_meters' => $site->radius_meters,
                'timezone' => $site->timezone,
            ],
            'work_date' => $todayLocal,
            'workers' => $workers,
        ]);
    }

    /**
     * Bulk mark workers as Standby / Cuaca (SC) with 1 evidence photo.
     */
    public function bulkStandby(Request $request)
    {
        $actor = Auth::guard('crew')->user();
        if (!$this->isUnlocked($request)) {
            return back()->with('error', 'Mode Mandor terkunci. Masukkan PIN kembali.');
        }

        $validated = $request->validate([
            'site_id' => 'required|integer|exists:project_sites,id',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'integer|exists:crew_users,id',
            'notes' => 'required|string|max:500',
            'photo_base64' => 'nullable|string',
        ]);

        $site = ProjectSite::findOrFail($validated['site_id']);
        $timezone = $site->timezone ?: 'Asia/Jakarta';
        $workDate = Carbon::now('UTC')->setTimezone($timezone)->toDateString();

        if (AttendancePeriodLock::isDateLocked($site->id, $workDate)) {
            return back()->with('error', 'Periode tanggal ' . $workDate . ' sudah dikunci HR.');
        }

        $standbyDayValue = (float) CrewAppSetting::getValue('standby_day_value', 1.00);
        $photoMeta = $this->attendanceService->storeAttendancePhoto(
            $validated['photo_base64'] ?? null,
            $site,
            $actor,
            $workDate,
            'standby_cuaca'
        );

        $count = 0;
        foreach ($validated['user_ids'] as $uid) {
            $worker = CrewUser::find($uid);
            if (!$worker) {
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'user_id' => $worker->id,
                    'work_date' => $workDate,
                    'shift_slot' => 0,
                ],
                [
                    'site_id' => $site->id,
                    'shift_id' => $worker->default_shift_id,
                    'site_timezone' => $timezone,
                    'day_status' => 'standby_weather',
                    'day_value' => $standbyDayValue,
                    'clock_in_utc' => now('UTC'),
                    'clock_in_photo_path' => $photoMeta['path'],
                    'clock_in_gdrive_id' => $photoMeta['gdrive_id'],
                    'clock_in_photo_kb' => $photoMeta['size_kb'],
                    'capture_mode' => 'supervisor_kiosk',
                    'recorded_by' => $actor->id,
                    'verification_status' => 'auto_valid',
                    'notes' => '[Standby/Cuaca] ' . $validated['notes'],
                ]
            );
            $count++;
        }

        CrewAuditLog::record($actor->id, 'kiosk.bulk_standby', 'ProjectSite', $site->id, [
            'count' => $count,
            'work_date' => $workDate,
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('crew.kiosk.index', ['site_id' => $site->id])
            ->with('success', "{$count} pekerja ditandai Standby/Cuaca (SC).");
    }
}
