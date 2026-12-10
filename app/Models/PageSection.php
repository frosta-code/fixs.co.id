<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = [
        'page',
        'section_key',
        'title',
        'subtitle',
        'content',
        'image',
        'extra_data'
    ];

    protected $casts = [
        'extra_data' => 'array',
    ];

    public static function getSection($page, $key)
    {
        return static::where('page', $page)->where('section_key', $key)->first();
    }
}

