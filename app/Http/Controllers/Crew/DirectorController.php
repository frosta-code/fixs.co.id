<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\Attendance;
use App\Models\Crew\CrewUser;
use App\Models\Crew\ProjectSite;
use Carbon\Carbon;

class DirectorController extends Controller
{
    public function index()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $monthStart = Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString();

        $sites = ProjectSite::withCount(['users as active_workers_count' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('island_region')
            ->orderBy('site_name')
            ->get();

        $todayAttendances = Attendance::whereDate('work_date', $today)->get();
        $bySiteToday = $todayAttendances->groupBy('site_id');

        $siteStats = $sites->map(function (ProjectSite $site) use ($bySiteToday) {
            $rows = $bySiteToday->get($site->id, collect());
            $present = $rows->whereIn('day_status', ['present', 'half_day'])->count();
            $standby = $rows->where('day_status', 'standby_weather')->count();
            $mobilization = $rows->where('day_status', 'mobilization')->count();
            $anomalies = $rows->where('verification_status', 'needs_review')->count();

            return [
                'site' => $site,
                'total_workers' => $site->active_workers_count,
                'present' => $present,
                'standby' => $standby,
                'mobilization' => $mobilization,
                'anomalies' => $anomalies,
                'rate' => $site->active_workers_count > 0
                    ? round((($present + $standby + $mobilization) / $site->active_workers_count) * 100)
                    : 0,
            ];
        });

        // 7-day trend
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::now('Asia/Jakarta')->subDays($i)->toDateString();
            $dayRows = Attendance::whereDate('work_date', $d)->get();
            $trend[] = [
                'date' => substr($d, 5),
                'present' => $dayRows->whereIn('day_status', ['present', 'half_day', 'standby_weather', 'mobilization'])->count(),
                'late' => $dayRows->where('lateness_minutes', '>', 15)->count(),
                'ot' => round((float) $dayRows->sum('approved_overtime_hours'), 1),
            ];
        }

        $kpi = [
            'active_workers' => CrewUser::where('is_active', true)->whereIn('role', ['worker', 'supervisor'])->count(),
            'active_sites' => $sites->where('status', 'active')->count(),
            'present_today' => $todayAttendances->whereIn('day_status', ['present', 'half_day', 'standby_weather', 'mobilization'])->count(),
            'anomalies_open' => Attendance::where('verification_status', 'needs_review')->count(),
            'approved_ot_month' => round((float) Attendance::whereBetween('work_date', [$monthStart, $today])->sum('approved_overtime_hours'), 1),
        ];

        return view('crew.director', compact('kpi', 'siteStats', 'trend', 'today'));
    }
}
