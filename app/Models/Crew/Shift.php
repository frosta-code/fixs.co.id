<?php

namespace App\Models\Crew;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $table = 'shifts';

    protected $fillable = [
        'shift_code',
        'shift_name',
        'start_time',
        'end_time',
        'is_overnight',
        'break_minutes',
        'grace_minutes',
        'min_full_day_hours',
    ];

    protected $casts = [
        'is_overnight' => 'boolean',
        'break_minutes' => 'integer',
        'grace_minutes' => 'integer',
        'min_full_day_hours' => 'float',
    ];
}
