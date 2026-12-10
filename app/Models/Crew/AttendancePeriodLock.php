<?php

namespace App\Models\Crew;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendancePeriodLock extends Model
{
    protected $table = 'attendance_period_locks';

    public $timestamps = false;

    protected $fillable = [
        'site_id',
        'start_date',
        'end_date',
        'is_locked',
        'lock_note',
        'locked_by',
        'locked_at',
        'unlocked_by',
        'unlocked_at',
        'unlock_reason',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_locked' => 'boolean',
        'locked_at' => 'datetime',
        'unlocked_at' => 'datetime',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(ProjectSite::class, 'site_id');
    }

    public function locker(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'locked_by');
    }

    public function unlocker(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'unlocked_by');
    }

    public static function isDateLocked(?int $siteId, string $date): bool
    {
        return self::query()
            ->where('is_locked', true)
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->where(function ($q) use ($siteId) {
                $q->whereNull('site_id');
                if ($siteId) {
                    $q->orWhere('site_id', $siteId);
                }
            })
            ->exists();
    }
}
