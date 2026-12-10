<?php

namespace App\Models\Crew;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRequest extends Model
{
    protected $table = 'attendance_requests';

    protected $fillable = [
        'user_id',
        'site_id',
        'request_type',
        'start_date',
        'end_date',
        'overtime_hours',
        'correction_clock_in',
        'correction_clock_out',
        'reason',
        'attachment_path',
        'attachment_gdrive_id',
        'status_level1',
        'approved_by_level1',
        'level1_at',
        'status_level2',
        'approved_by_level2',
        'level2_at',
        'rejection_note',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'overtime_hours' => 'float',
        'correction_clock_in' => 'datetime',
        'correction_clock_out' => 'datetime',
        'level1_at' => 'datetime',
        'level2_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'user_id');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(ProjectSite::class, 'site_id');
    }

    public function approverLevel1(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'approved_by_level1');
    }

    public function approverLevel2(): BelongsTo
    {
        return $this->belongsTo(CrewUser::class, 'approved_by_level2');
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        if ($this->attachment_gdrive_id) {
            return 'https://drive.google.com/thumbnail?id=' . $this->attachment_gdrive_id . '&sz=w1000';
        }
        return $this->attachment_path ? asset('storage/' . $this->attachment_path) : null;
    }

    public function getFinalStatusAttribute(): string
    {
        if ($this->status_level1 === 'rejected' || $this->status_level2 === 'rejected') {
            return 'rejected';
        }
        if ($this->status_level2 === 'approved') {
            return 'approved';
        }
        return 'pending';
    }
}
