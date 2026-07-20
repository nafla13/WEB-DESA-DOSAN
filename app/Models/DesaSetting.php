<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class DesaSetting extends Model
{
    protected $table = 'desa_settings';
    protected $guarded = [];



    /**
     * Get all settings from database or cache
     */
    public static function allSettings(): array
    {
        return Cache::rememberForever('desa_settings_all', function () {
            return static::pluck('value', 'key')->toArray();
        });
    }

    /**
     * Ambil nilai setting berdasarkan key, dengan default value
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::allSettings();
        if (!array_key_exists($key, $settings)) {
            return $default;
        }

        // decode JSON bila perlu
        $val = $settings[$key];
        $decoded = json_decode($val, true);
        return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $val;
    }

    /**
     * Set nilai setting berdasarkan key
     */
    public static function set(string $key, mixed $value): void
    {
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget('desa_settings_all');
    }

    /**
     * Set banyak sekaligus
     */
    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            if (is_array($value) || is_object($value)) {
                $value = json_encode($value, JSON_UNESCAPED_UNICODE);
            }

            static::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Cache::forget('desa_settings_all');
    }
}
