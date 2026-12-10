<?php

namespace App\Services\Crew;

use App\Models\Crew\Attendance;
use App\Models\Crew\AttendancePeriodLock;
use App\Models\Crew\CrewAppSetting;
use App\Models\Crew\CrewAuditLog;
use App\Models\Crew\CrewUser;
use App\Models\Crew\Holiday;
use App\Models\Crew\ProjectSite;
use App\Models\Crew\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttendanceCalculationService
{
    public function __construct(
        private readonly GoogleDriveService $googleDrive
    ) {}

    /**
     * Haversine distance in meters between two lat/lng coordinates.
     */
    public function haversineMeters(float $lat1, float $lng1, float $lat2, float $lng2): int
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return (int) round($earthRadius * $c);
    }

    /**
     * Determine work_date in site local timezone (respecting overnight shifts).
     */
    public function resolveWorkDate(Carbon $eventUtc, string $timezone, ?Shift $shift, string $action): string
    {
        $local = $eventUtc->copy()->setTimezone($timezone);

        if ($action === 'clock_out' && $shift && $shift->is_overnight) {
            // If clocking out in the morning (before 14:00), attribute to previous day's shift start
            if ((int) $local->format('H') < 14) {
                return $local->copy()->subDay()->toDateString();
            }
        }

        return $local->toDateString();
    }

    /**
     * Process a single per-item attendance sync payload (Clock-In or Clock-Out).
     * Idempotent via clock_in_uuid / clock_out_uuid and DB UNIQUE(user_id, work_date, shift_slot).
     */
    public function processSyncItem(array $data, CrewUser $actor): array
    {
        $action = $data['action']; // 'clock_in' | 'clock_out'
        $uuid = $data['client_uuid'] ?: (string) Str::uuid();
        $targetUserId = (int) ($data['user_id'] ?? $actor->id);
        $targetUser = CrewUser::with(['activeSite', 'defaultShift'])->findOrFail($targetUserId);

        // Idempotency check first
        if ($action === 'clock_in') {
            $existing = Attendance::where('clock_in_uuid', $uuid)->first();
            if ($existing) {
                return ['status' => 'duplicate_ok', 'attendance' => $existing, 'message' => 'Sudah tersinkronisasi sebelumnya.'];
            }
        } else {
            $existing = Attendance::where('clock_out_uuid', $uuid)->first();
            if ($existing) {
                return ['status' => 'duplicate_ok', 'attendance' => $existing, 'message' => 'Sudah tersinkronisasi sebelumnya.'];
            }
        }

        $siteId = (int) ($data['site_id'] ?? $targetUser->active_site_id);
        $site = ProjectSite::findOrFail($siteId);
        $shift = $targetUser->defaultShift ?? Shift::first();
        $timezone = $site->timezone ?: 'Asia/Jakarta';

        $syncedAtUtc = Carbon::now('UTC');
        $isOffline = (bool) ($data['is_offline'] ?? false);
        $capturedDeviceAt = !empty($data['captured_at_device'])
            ? Carbon::parse($data['captured_at_device'])->setTimezone('UTC')
            : $syncedAtUtc->copy();

        // Determine authoritative timestamp: if online, use server UTC; if offline, use device capture UTC (audited for skew)
        $eventUtc = $isOffline ? $capturedDeviceAt->copy() : $syncedAtUtc->copy();

        // Detect offline clock skew (device timestamp > 10 minutes in future, or > 7 days old)
        $anomalies = [];
        $skewSeconds = $capturedDeviceAt->diffInSeconds($syncedAtUtc, false); // negative means device is in future
        if ($skewSeconds < -600 || ($isOffline && $skewSeconds > 604800)) {
            $anomalies[] = 'offline_clock_skew';
            if ($skewSeconds < -600) {
                // Clamp future timestamps to server time so chronological stats stay valid
                $eventUtc = $syncedAtUtc->copy();
            }
        }

        // GPS distance & accuracy checks
        $lat = isset($data['lat']) && $data['lat'] !== '' ? (float) $data['lat'] : null;
        $lng = isset($data['lng']) && $data['lng'] !== '' ? (float) $data['lng'] : null;
        $accuracy = isset($data['gps_accuracy_m']) && $data['gps_accuracy_m'] !== '' ? (int) round((float) $data['gps_accuracy_m']) : null;
        $distance = ($lat !== null && $lng !== null)
            ? $this->haversineMeters($lat, $lng, $site->latitude, $site->longitude)
            : null;

        $isOutOfGeofence = $distance !== null && $distance > $site->radius_meters;
        if ($isOutOfGeofence) {
            $anomalies[] = 'out_of_geofence';
        }
        if ($accuracy !== null && $accuracy > 150) {
            $anomalies[] = 'low_gps_accuracy';
        }

        $workDate = $data['work_date'] ?? $this->resolveWorkDate($eventUtc, $timezone, $shift, $action);

        // Check impossible travel (same day attendance at another site > 250 km away)
        if ($lat !== null && $lng !== null) {
            $otherSiteToday = Attendance::where('user_id', $targetUser->id)
                ->whereDate('work_date', $workDate)
                ->where('site_id', '!=', $site->id)
                ->with('site')
                ->first();
            if ($otherSiteToday && $otherSiteToday->site) {
                $siteJump = $this->haversineMeters($lat, $lng, $otherSiteToday->site->latitude, $otherSiteToday->site->longitude);
                if ($siteJump > 250000) {
                    $anomalies[] = 'impossible_travel';
                }
            }
        }

        // Check HR Period Lock
        $isLocked = AttendancePeriodLock::isDateLocked($site->id, $workDate);
        if ($isLocked) {
            if ($isOffline) {
                // Per PRD 5.4: late offline sync is preserved for HR review rather than silently lost
                $anomalies[] = 'arrived_after_period_lock';
            } else {
                throw new \DomainException('Periode tanggal ' . $workDate . ' sudah dikunci oleh HR.');
            }
        }

        // Save photo (base64 data URL or uploaded file) + upload to Google Drive if configured
        $photoMeta = $this->storeAttendancePhoto(
            $data['photo_base64'] ?? null,
            $site,
            $targetUser,
            $workDate,
            $action
        );

        $captureMode = $data['capture_mode'] ?? ($targetUser->id !== $actor->id ? 'supervisor_kiosk' : 'self_mobile');
        $recordedBy = $targetUser->id !== $actor->id ? $actor->id : null;
        $deviceFingerprint = Str::limit((string) ($data['device_fingerprint'] ?? request()->userAgent()), 120, '');

        return DB::transaction(function () use (
            $action,
            $uuid,
            $targetUser,
            $site,
            $shift,
            $timezone,
            $workDate,
            $eventUtc,
            $capturedDeviceAt,
            $syncedAtUtc,
            $lat,
            $lng,
            $accuracy,
            $distance,
            $isOutOfGeofence,
            $isOffline,
            $anomalies,
            $photoMeta,
            $captureMode,
            $recordedBy,
            $deviceFingerprint,
            $data,
            $actor
        ) {
            $shiftSlot = (int) ($data['shift_slot'] ?? 0);
            $attendance = Attendance::where('user_id', $targetUser->id)
                ->whereDate('work_date', $workDate)
                ->where('shift_slot', $shiftSlot)
                ->lockForUpdate()
                ->first();

            if ($action === 'clock_in') {
                if ($attendance && $attendance->clock_in_utc) {
                    return [
                        'status' => 'already_clocked_in',
                        'attendance' => $attendance,
                        'message' => 'Pekerja sudah melakukan Absen Masuk hari ini.',
                    ];
                }

                // Calculate lateness against shift start in site local timezone
                $latenessMinutes = 0;
                $latenessStatus = 'on_time';
                $graceMinutes = $shift ? $shift->grace_minutes : 15;

                if ($shift) {
                    $localIn = $eventUtc->copy()->setTimezone($timezone);
                    $shiftStartLocal = Carbon::parse($workDate . ' ' . $shift->start_time, $timezone);
                    if ($localIn->greaterThan($shiftStartLocal)) {
                        $latenessMinutes = (int) $shiftStartLocal->diffInMinutes($localIn);
                        if ($latenessMinutes <= $graceMinutes) {
                            $latenessStatus = 'grace_period';
                        } else {
                            $latenessStatus = 'pending_review';
                            $anomalies[] = 'late_over_grace';
                        }
                    }
                }

                $isHoliday = Holiday::whereDate('holiday_date', $workDate)->exists();
                $mergedFlags = array_values(array_unique($anomalies));
                $needsReview = !empty($mergedFlags) || $latenessStatus === 'pending_review';

                if (!$attendance) {
                    $attendance = new Attendance();
                    $attendance->user_id = $targetUser->id;
                    $attendance->site_id = $site->id;
                    $attendance->shift_id = $shift?->id;
                    $attendance->shift_slot = $shiftSlot;
                    $attendance->work_date = $workDate;
                    $attendance->site_timezone = $timezone;
                }

                $attendance->fill([
                    'clock_in_uuid' => $uuid,
                    'day_status' => 'present',
                    'day_value' => 1.00,
                    'clock_in_utc' => $eventUtc,
                    'clock_in_lat' => $lat,
                    'clock_in_lng' => $lng,
                    'clock_in_accuracy_m' => $accuracy,
                    'clock_in_distance_m' => $distance,
                    'clock_in_photo_path' => $photoMeta['path'],
                    'clock_in_gdrive_id' => $photoMeta['gdrive_id'],
                    'clock_in_photo_kb' => $photoMeta['size_kb'],
                    'clock_in_captured_device_at' => $capturedDeviceAt,
                    'clock_in_synced_at' => $syncedAtUtc,
                    'capture_mode' => $captureMode,
                    'recorded_by' => $recordedBy,
                    'device_fingerprint' => $deviceFingerprint,
                    'is_offline_capture' => $isOffline,
                    'is_out_of_geofence' => $isOutOfGeofence,
                    'out_of_geofence_reason' => $data['out_of_geofence_reason'] ?? null,
                    'anomaly_flags' => $mergedFlags,
                    'verification_status' => $needsReview ? 'needs_review' : 'auto_valid',
                    'lateness_minutes' => $latenessMinutes,
                    'lateness_status' => $latenessStatus,
                    'lateness_reason' => $data['lateness_reason'] ?? null,
                    'is_holiday_overtime' => $isHoliday,
                    'notes' => $data['notes'] ?? null,
                ]);
                $attendance->save();

                CrewAuditLog::record($actor->id, 'attendance.clock_in', 'Attendance', $attendance->id, [
                    'user_id' => $targetUser->id,
                    'site_id' => $site->id,
                    'capture_mode' => $captureMode,
                    'is_offline' => $isOffline,
                    'lateness_minutes' => $latenessMinutes,
                ]);

                return [
                    'status' => 'ok',
                    'attendance' => $attendance->fresh(['site', 'shift']),
                    'message' => 'Absen Masuk tercatat.',
                ];
            }

            // CLOCK OUT
            // If overnight or missing today record, try finding open shift from yesterday
            if (!$attendance) {
                $yesterday = Carbon::parse($workDate)->subDay()->toDateString();
                $openPrev = Attendance::where('user_id', $targetUser->id)
                    ->whereDate('work_date', $yesterday)
                    ->whereNotNull('clock_in_utc')
                    ->whereNull('clock_out_utc')
                    ->lockForUpdate()
                    ->first();

                if ($openPrev) {
                    $attendance = $openPrev;
                }
            }

            if (!$attendance) {
                // Edge case: offline clock_out arrived before clock_in synced -> create placeholder record flagged for review
                $attendance = new Attendance();
                $attendance->user_id = $targetUser->id;
                $attendance->site_id = $site->id;
                $attendance->shift_id = $shift?->id;
                $attendance->shift_slot = $shiftSlot;
                $attendance->work_date = $workDate;
                $attendance->site_timezone = $timezone;
                $attendance->day_status = 'present';
                $attendance->day_value = 1.00;
                $attendance->capture_mode = $captureMode;
                $attendance->recorded_by = $recordedBy;
                $attendance->is_offline_capture = $isOffline;
                $anomalies[] = 'clock_out_without_clock_in';
            }

            if ($attendance->clock_out_utc) {
                return [
                    'status' => 'already_clocked_out',
                    'attendance' => $attendance,
                    'message' => 'Pekerja sudah melakukan Absen Pulang.',
                ];
            }

            $attendance->clock_out_uuid = $uuid;
            $attendance->clock_out_utc = $eventUtc;
            $attendance->clock_out_lat = $lat;
            $attendance->clock_out_lng = $lng;
            $attendance->clock_out_accuracy_m = $accuracy;
            $attendance->clock_out_distance_m = $distance;
            $attendance->clock_out_photo_path = $photoMeta['path'];
            $attendance->clock_out_gdrive_id = $photoMeta['gdrive_id'];
            $attendance->clock_out_photo_kb = $photoMeta['size_kb'];
            $attendance->clock_out_captured_device_at = $capturedDeviceAt;
            $attendance->clock_out_synced_at = $syncedAtUtc;
            $attendance->is_offline_capture = $attendance->is_offline_capture || $isOffline;
            $attendance->is_out_of_geofence = $attendance->is_out_of_geofence || $isOutOfGeofence;
            if (!empty($data['out_of_geofence_reason'])) {
                $attendance->out_of_geofence_reason = trim(($attendance->out_of_geofence_reason ? $attendance->out_of_geofence_reason . ' | ' : '') . $data['out_of_geofence_reason']);
            }

            $existingFlags = is_array($attendance->anomaly_flags) ? $attendance->anomaly_flags : [];
            $mergedFlags = array_values(array_unique(array_merge($existingFlags, $anomalies)));
            $attendance->anomaly_flags = $mergedFlags;

            $this->recalculateHoursAndOvertime($attendance, $shift);

            if (!empty($mergedFlags)) {
                $attendance->verification_status = 'needs_review';
            }

            $attendance->save();

            CrewAuditLog::record($actor->id, 'attendance.clock_out', 'Attendance', $attendance->id, [
                'user_id' => $targetUser->id,
                'work_hours' => $attendance->work_hours,
                'raw_overtime_hours' => $attendance->raw_overtime_hours,
                'day_status' => $attendance->day_status,
            ]);

            return [
                'status' => 'ok',
                'attendance' => $attendance->fresh(['site', 'shift']),
                'message' => 'Absen Pulang tercatat.',
            ];
        });
    }

    /**
     * Recalculate work_hours, half_day status (0.50), and raw_overtime_hours (unapproved until verified).
     */
    public function recalculateHoursAndOvertime(Attendance $attendance, ?Shift $shift = null): void
    {
        if (!$attendance->clock_in_utc || !$attendance->clock_out_utc) {
            return;
        }

        $shift = $shift ?? $attendance->shift ?? Shift::first();
        $timezone = $attendance->site_timezone ?: 'Asia/Jakarta';

        $totalMinutes = max(0, $attendance->clock_in_utc->diffInMinutes($attendance->clock_out_utc, false));
        $breakMinutes = $shift ? $shift->break_minutes : 60;
        // Only deduct break if worked at least 5 hours
        $effectiveMinutes = $totalMinutes >= 300 ? max(0, $totalMinutes - $breakMinutes) : $totalMinutes;
        $workHours = round($effectiveMinutes / 60, 2);

        $attendance->work_hours = $workHours;

        // Half-day rule (< min_full_day_hours, default 4.00h)
        $minFullDay = $shift ? $shift->min_full_day_hours : 4.00;
        if ($attendance->day_status === 'present' || $attendance->day_status === 'half_day') {
            if ($workHours < $minFullDay) {
                $attendance->day_status = 'half_day';
                $attendance->day_value = 0.50;
            } else {
                $attendance->day_status = 'present';
                $attendance->day_value = 1.00;
            }
        }

        // Overtime detection (PRD 5.3): min 60m past shift end, rounded down per 30m (configurable)
        $minOvertimeMinutes = (int) CrewAppSetting::getValue('overtime_min_minutes', 60);
        $roundMinutes = max(1, (int) CrewAppSetting::getValue('overtime_rounding_minutes', 30));

        $rawOvertimeMinutes = 0;
        if ($attendance->is_holiday_overtime) {
            $rawOvertimeMinutes = $effectiveMinutes;
        } elseif ($shift) {
            $localOut = $attendance->clock_out_utc->copy()->setTimezone($timezone);
            $shiftEndLocal = Carbon::parse($attendance->work_date->toDateString() . ' ' . $shift->end_time, $timezone);
            if ($shift->is_overnight) {
                $shiftEndLocal->addDay();
            }
            if ($localOut->greaterThan($shiftEndLocal)) {
                $pastMinutes = (int) $shiftEndLocal->diffInMinutes($localOut);
                if ($pastMinutes >= $minOvertimeMinutes) {
                    $rawOvertimeMinutes = $pastMinutes;
                }
            }
        }

        if ($rawOvertimeMinutes >= $minOvertimeMinutes) {
            $roundedMinutes = (int) (floor($rawOvertimeMinutes / $roundMinutes) * $roundMinutes);
            $attendance->raw_overtime_hours = round($roundedMinutes / 60, 2);
            if ($attendance->overtime_status === 'none') {
                $attendance->overtime_status = 'pending_approval';
            }
        } else {
            $attendance->raw_overtime_hours = 0.00;
            if ($attendance->overtime_status === 'pending_approval') {
                $attendance->overtime_status = 'none';
            }
        }
    }

    /**
     * Decode base64 photo, persist locally (fallback/cache), and upload to Google Drive if configured.
     */
    public function storeAttendancePhoto(?string $base64, ProjectSite $site, CrewUser $user, string $workDate, string $action): array
    {
        if (empty($base64)) {
            return ['path' => null, 'gdrive_id' => null, 'size_kb' => null];
        }

        $raw = $base64;
        $ext = 'jpg';
        if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
            $ext = strtolower($matches[1]) === 'png' ? 'png' : (strtolower($matches[1]) === 'webp' ? 'webp' : 'jpg');
            $raw = substr($base64, strpos($base64, ',') + 1);
        }

        $binary = base64_decode($raw, true);
        if ($binary === false) {
            return ['path' => null, 'gdrive_id' => null, 'size_kb' => null];
        }

        $sizeKb = round(strlen($binary) / 1024, 2);
        $dateObj = Carbon::parse($workDate);
        $siteFolder = Str::slug($site->site_code . '_' . $site->site_name, '_');
        $fileName = sprintf('%s_%s_%s_%s.%s', $user->employee_number, $action, now()->format('His'), Str::random(4), $ext);
        $relPath = sprintf(
            'crew_photos/%s/%s/%s/%s/%s',
            $dateObj->format('Y'),
            $dateObj->format('m_M'),
            $workDate,
            $siteFolder,
            $fileName
        );

        Storage::disk('public')->put($relPath, $binary);

        $gdriveId = null;
        if ($this->googleDrive->isConfigured()) {
            $gdriveId = $this->googleDrive->uploadPhoto(
                $binary,
                $fileName,
                $ext === 'png' ? 'image/png' : ($ext === 'webp' ? 'image/webp' : 'image/jpeg'),
                [
                    'FIXS_Absensi',
                    $dateObj->format('Y'),
                    $dateObj->format('m_M'),
                    $workDate,
                    $siteFolder,
                ]
            );
        }

        return [
            'path' => $relPath,
            'gdrive_id' => $gdriveId,
            'size_kb' => $sizeKb,
        ];
    }
}
