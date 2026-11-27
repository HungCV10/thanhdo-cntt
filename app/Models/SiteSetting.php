<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * SiteSetting Model
 *
 * Provides a key-value store for site-wide configuration settings.
 * Settings are grouped and typed for admin UI rendering.
 *
 * Values are cached for 1 hour to avoid repeated DB queries on every page load.
 * The cache is automatically invalidated whenever a setting is updated via ::set().
 *
 * Usage:
 *   $value = SiteSetting::get('site_name', 'Khoa CNTT');
 *   SiteSetting::set('site_name', 'Khoa CNTT - Trường Đại học Thành Đô');
 */
class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group', 'label'];

    protected static function booted(): void
    {
        static::saved(function (self $setting): void {
            Cache::forget('setting_' . $setting->key);
            Cache::forget('all_site_settings');
        });

        static::deleted(function (self $setting): void {
            Cache::forget('setting_' . $setting->key);
            Cache::forget('all_site_settings');
        });
    }

    // -------------------------------------------------------------------------
    // Static Helpers
    // -------------------------------------------------------------------------

    /**
     * Retrieve a setting value by key with optional default.
     * Result is cached for 3600 seconds (1 hour) and falls back safely if DB is unavailable.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            $all = Cache::remember('all_site_settings', 3600, function () {
                return static::query()->pluck('value', 'key')->all();
            });

            if (array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '') {
                return $all[$key];
            }

            return $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    /**
     * Create or update a setting and invalidate its cache entry.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
