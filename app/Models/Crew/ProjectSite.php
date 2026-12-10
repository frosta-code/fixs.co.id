<?php

namespace App\Models\Crew;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectSite extends Model
{
    protected $table = 'project_sites';

    protected $fillable = [
        'site_code',
        'site_name',
        'island_region',
        'address',
        'latitude',
        'longitude',
        'radius_meters',
        'timezone',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'radius_meters' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(CrewUser::class, 'active_site_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(SiteAssignment::class, 'site_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'site_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(AttendanceRequest::class, 'site_id');
    }

    public function periodLocks(): HasMany
    {
        return $this->hasMany(AttendancePeriodLock::class, 'site_id');
    }

    public function getTimezoneLabelAttribute(): string
    {
        return match ($this->timezone) {
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => 'WIB',
        };
    }
}
