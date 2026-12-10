<?php

namespace App\Services\Crew;

use App\Models\Crew\Attendance;
use App\Models\Crew\CrewUser;
use App\Models\Crew\Holiday;
use App\Models\Crew\ProjectSite;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class RecapBuilderService
{
    public function resolveDateRange(?string $preset, ?string $startInput, ?string $endInput): array
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();

        return match ($preset) {
            'today' => [$today->toDateString(), $today->toDateString()],
            'this_week' => [$today->copy()->startOfWeek()->toDateString(), $today->copy()->endOfWeek()->toDateString()],
            'last_7_days' => [$today->copy()->subDays(6)->toDateString(), $today->toDateString()],
            'period_1_15' => [$today->copy()->day(1)->toDateString(), $today->copy()->day(15)->toDateString()],
            'period_16_end' => [$today->copy()->day(16)->toDateString(), $today->copy()->endOfMonth()->toDateString()],
            'cutoff_26_25' => $today->day >= 26
                ? [$today->copy()->day(26)->toDateString(), $today->copy()->addMonthNoOverflow()->day(25)->toDateString()]
                : [$today->copy()->subMonthNoOverflow()->day(26)->toDateString(), $today->copy()->day(25)->toDateString()],
            'full_month' => [$today->copy()->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()],
            default => [
                $startInput ?: $today->copy()->startOfMonth()->toDateString(),
                $endInput ?: $today->toDateString(),
            ],
        };
    }

    /**
     * Build complete recap data:
     * - dates[]
     * - summary[] (per worker with per-site breakdown if mutated)
     * - matrix[] (calendar grid rows)
     * - logs (detailed Attendance collection)
     */
    public function build(array $filters): array
    {
        [$startDate, $endDate] = $this->resolveDateRange(
            $filters['preset'] ?? null,
            $filters['start_date'] ?? null,
            $filters['end_date'] ?? null
        );

        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        // Cap calendar matrix to 62 days max for safe rendering, while summary/logs cover full range
        $period = CarbonPeriod::create($startDate, $endDate);
        $dates = [];
        foreach ($period as $d) {
            $dates[] = $d->toDateString();
        }

        $holidays = Holiday::whereBetween('holiday_date', [$startDate, $endDate])
            ->pluck('holiday_name', 'holiday_date')
            ->mapWithKeys(fn ($name, $dt) => [Carbon::parse($dt)->toDateString() => $name])
            ->toArray();

        $siteIds = array_filter((array) ($filters['site_ids'] ?? []));
        $islandRegion = $filters['island_region'] ?? null;
        $workerType = $filters['worker_type'] ?? null;
        $teamOrJob = $filters['team_or_job'] ?? null;
        $statusFilter = $filters['status_filter'] ?? null;
        $search = trim((string) ($filters['search'] ?? ''));

        if ($islandRegion) {
            $regionSiteIds = ProjectSite::where('island_region', $islandRegion)->pluck('id')->toArray();
            $siteIds = !empty($siteIds) ? array_values(array_intersect($siteIds, $regionSiteIds)) : $regionSiteIds;
        }

        $userQuery = CrewUser::with(['activeSite', 'defaultShift'])
            ->whereIn('role', ['worker', 'supervisor', 'hr'])
            ->orderBy('name');

        if (!empty($siteIds)) {
            $userQuery->where(function ($q) use ($siteIds, $startDate, $endDate) {
                $q->whereIn('active_site_id', $siteIds)
                    ->orWhereHas('attendances', function ($aq) use ($siteIds, $startDate, $endDate) {
                        $aq->whereIn('site_id', $siteIds)->whereBetween('work_date', [$startDate, $endDate]);
                    });
            });
        }
        if ($workerType) {
            $userQuery->where('worker_type', $workerType);
        }
        if ($teamOrJob) {
            $userQuery->where(function ($q) use ($teamOrJob) {
                $q->where('team_name', 'like', "%{$teamOrJob}%")
                    ->orWhere('job_title', 'like', "%{$teamOrJob}%");
            });
        }
        if ($search !== '') {
            $userQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%");
            });
        }

        $users = $userQuery->get();
        $userIds = $users->pluck('id')->toArray();

        $attQuery = Attendance::with(['user', 'site', 'shift', 'recorder'])
            ->whereIn('user_id', $userIds)
            ->whereBetween('work_date', [$startDate, $endDate])
            ->orderBy('work_date', 'desc')
            ->orderBy('clock_in_utc', 'desc');

        if (!empty($siteIds)) {
            $attQuery->whereIn('site_id', $siteIds);
        }
        if ($statusFilter) {
            match ($statusFilter) {
                'anomaly' => $attQuery->where('verification_status', 'needs_review'),
                'late' => $attQuery->where('lateness_minutes', '>', 15),
                'overtime' => $attQuery->where('approved_overtime_hours', '>', 0),
                'standby_weather', 'mobilization', 'half_day', 'permission', 'sick', 'absent', 'present' => $attQuery->where('day_status', $statusFilter),
                default => null,
            };
        }

        $logs = $attQuery->get();
        $logsByUser = $logs->groupBy('user_id');

        $summary = [];
        $matrix = [];
        $todayStr = Carbon::now('Asia/Jakarta')->toDateString();

        foreach ($users as $user) {
            $userLogs = $logsByUser->get($user->id, collect());
            $byDate = $userLogs->keyBy(fn (Attendance $a) => $a->work_date->toDateString());

            $presentFull = 0;
            $halfDays = 0;
            $dayValueTotal = 0.0;
            $workHoursTotal = 0.0;
            $approvedOtTotal = 0.0;
            $lateCount = 0;
            $lateMinutesTotal = 0;
            $standbyCount = 0;
            $mobilizationCount = 0;
            $permissionCount = 0;
            $sickCount = 0;
            $alphaCount = 0;
            $siteBreakdown = [];

            $rowCells = [];

            foreach ($dates as $dt) {
                /** @var Attendance|null $att */
                $att = $byDate->get($dt);
                $isSunday = Carbon::parse($dt)->isSunday();
                $isHoliday = isset($holidays[$dt]);

                if ($att) {
                    $code = $att->matrix_code;
                    $rowCells[$dt] = [
                        'code' => $code,
                        'attendance_id' => $att->id,
                        'site_code' => $att->site?->site_code,
                        'clock_in' => $att->clock_in_local,
                        'clock_out' => $att->clock_out_local,
                    ];

                    $dayValueTotal += (float) $att->day_value;
                    $workHoursTotal += (float) $att->work_hours;
                    $approvedOtTotal += (float) $att->approved_overtime_hours;

                    if ($att->lateness_minutes > 15) {
                        $lateCount++;
                        $lateMinutesTotal += (int) $att->lateness_minutes;
                    }

                    match ($att->day_status) {
                        'present' => $presentFull++,
                        'half_day' => $halfDays++,
                        'standby_weather' => $standbyCount++,
                        'mobilization' => $mobilizationCount++,
                        'permission' => $permissionCount++,
                        'sick' => $sickCount++,
                        'absent' => $alphaCount++,
                        default => null,
                    };

                    $sKey = $att->site?->site_code ?? 'N/A';
                    $siteBreakdown[$sKey] = ($siteBreakdown[$sKey] ?? 0) + (float) $att->day_value;
                } else {
                    if ($isSunday || $isHoliday) {
                        $rowCells[$dt] = ['code' => '-'];
                    } elseif ($dt <= $todayStr) {
                        $rowCells[$dt] = ['code' => 'A'];
                        $alphaCount++;
                    } else {
                        $rowCells[$dt] = ['code' => '-'];
                    }
                }
            }

            if ($statusFilter && $userLogs->isEmpty()) {
                continue;
            }

            $summary[] = [
                'user' => $user,
                'site_name' => $user->activeSite?->site_name ?? '-',
                'site_code' => $user->activeSite?->site_code ?? '-',
                'present_full' => $presentFull,
                'half_days' => $halfDays,
                'day_value_total' => round($dayValueTotal, 2),
                'work_hours_total' => round($workHoursTotal, 2),
                'approved_ot_total' => round($approvedOtTotal, 2),
                'late_count' => $lateCount,
                'late_minutes_total' => $lateMinutesTotal,
                'standby_count' => $standbyCount,
                'mobilization_count' => $mobilizationCount,
                'permission_count' => $permissionCount,
                'sick_count' => $sickCount,
                'alpha_count' => $alphaCount,
                'site_breakdown' => $siteBreakdown,
            ];

            $matrix[] = [
                'user' => $user,
                'cells' => $rowCells,
                'day_value_total' => round($dayValueTotal, 2),
            ];
        }

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'dates' => $dates,
            'holidays' => $holidays,
            'summary' => $summary,
            'matrix' => $matrix,
            'logs' => $logs,
        ];
    }
}
