<?php

namespace App\Models\Crew;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $table = 'attendances';

    protected $fillable = [
        'clock_in_uuid',
        'clock_out_uuid',
        'user_id',
        'site_id',
        'shift_id',
        'shift_slot',
        'work_date',
        'site_timezone',
        'day_status',
        'day_value',
        'clock_in_utc',
        'clock_in_lat',
        'clock_in_lng',
        'clock_in_accuracy_m',
        'clock_in_distance_m',
        'clock_in_photo_path',
        'clock_in_gdrive_id',
        'clock_in_photo_kb',
        'clock_in_captured_device_at',
        'clock_in_synced_at',
        'clock_out_utc',
        'clock_out_lat',
        'clock_out_lng',
        'clock_out_accuracy_m',
        'clock_out_distance_m',
        'clock_out_photo_path',
        'clock_out_gdrive_id',
        'clock_out_photo_kb',
        'clock_out_captured_device_at',
        'clock_out_synced_at',
        'capture_mode',
        'recorded_by',
        'device_fingerprint',
        'is_offline_capture',
        'is_out_of_geofence',
        'out_of_geofence_reason',
        'anomaly_flags',
        'verification_status',
        'verified_by',
        'verified_at',
        'lateness_minutes',
        'lateness_status',
        'lateness_reason',
        'work_hours',
        'raw_overtime_hours',
        'approved_overtime_hours',
        'overtime_status',
        'is_holiday_overtime',
        'notes',
    ];

    protected $casts = [
        'work_date' => 'date',
        'day_value' => 'float',
        'clock_in_utc' => 'datetime',
        'clock_in_lat' => 'float',
        'clock_in_lng' => 'float',
        'clock_in_accuracy_m' => 'integer',
        'clock_in_distance_m' => 'integer',
        'clock_in_photo_kb' => 'float',
        'clock_in_captured_device_at' => 'datetime',
        'clock_in_synced_at' => 'datetime',
        'clock_out_utc' => 'datetime',
        'clock_out_lat' => 'float',
        'clock_out_lng' => 'float',
        'clock_out_accuracy_m' => 'integer',
        'clock_out_distance_m' => 'integer',
        'clock_out_photo_kb' => 'float',
        'clock_out_captured_device_at' => 'datetime',
        'clock_out_synced_at' => 'datetime',
        'is_offline_capture' => 'boolean',
        'is_out_of_geofence' => 'boolean',
        'anomaly_flags' => 'array',
        'verified_at' => 'datetime',
        'lateness_minutes' => 'integer',
        'work_hours' => 'float',
        'raw_overtime_hours' => 'float',
        'approved_overtime_hours' => 'float',
        'is_holiday_overtime' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'user_id');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(ProjectSite::class, 'site_id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'recorded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'verified_by');
    }

    public function getClockInLocalAttribute(): ?string
    {
        return $this->clock_in_utc
            ? $this->clock_in_utc->copy()->setTimezone($this->site_timezone ?: 'Asia/Jakarta')->format('H:i')
            : null;
    }

    public function getClockOutLocalAttribute(): ?string
    {
        return $this->clock_out_utc
            ? $this->clock_out_utc->copy()->setTimezone($this->site_timezone ?: 'Asia/Jakarta')->format('H:i')
            : null;
    }

    public function getMatrixCodeAttribute(): string
    {
        return match ($this->day_status) {
            'half_day' => '0.5',
            'standby_weather' => 'SC',
            'mobilization' => 'MB',
            'permission' => 'I',
            'sick' => 'S',
            'absent' => 'A',
            default => in_array($this->lateness_status, ['pending_review', 'penalized'], true)
                ? 'T'
                : ($this->approved_overtime_hours > 0 ? 'L' : 'H'),
        };
    }

    public function getClockInPhotoUrlAttribute(): ?string
    {
        if ($this->clock_in_gdrive_id) {
            return 'https://drive.google.com/thumbnail?id=' . $this->clock_in_gdrive_id . '&sz=w1000';
        }
        return $this->clock_in_photo_path ? asset('storage/' . $this->clock_in_photo_path) : null;
    }

    public function getClockOutPhotoUrlAttribute(): ?string
    {
        if ($this->clock_out_gdrive_id) {
            return 'https://drive.google.com/thumbnail?id=' . $this->clock_out_gdrive_id . '&sz=w1000';
        }
        return $this->clock_out_photo_path ? asset('storage/' . $this->clock_out_photo_path) : null;
    }
}
