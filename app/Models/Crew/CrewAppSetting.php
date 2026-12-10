<?php

namespace App\Models\Crew;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CrewAppSetting extends Model
{
    protected $table = 'crew_app_settings';

    public $timestamps = false;

    protected $fillable = [
        'key',
        'value',
        'updated_by',
        'updated_at',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        try {
            $all = Cache::remember('crew_app_settings_map', 60, function () {
                return self::query()->pluck('value', 'key')->toArray();
            });
            return array_key_exists($key, $all) ? $all[$key] : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function setValue(string $key, mixed $value, ?int $updatedBy = null): void
    {
        self::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value) : $value,
                'updated_by' => $updatedBy,
                'updated_at' => now(),
            ]
        );
        Cache::forget('crew_app_settings_map');
    }
}
