<?php

namespace App\Models\Crew;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteAssignment extends Model
{
    protected $table = 'site_assignments';

    protected $fillable = [
        'user_id',
        'site_id',
        'shift_id',
        'role_at_site',
        'start_date',
        'end_date',
        'notes',
        'assigned_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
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

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'assigned_by');
    }
}
