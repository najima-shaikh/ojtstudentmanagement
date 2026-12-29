<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SchoolSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function allCached(): array
    {
        return Cache::remember('school_settings_all', 600, function () {
            return static::pluck('value', 'key')->all();
        });
    }

    public static function getValue(string $key, $default = null)
    {
        $all = static::allCached();
        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        Cache::forget('school_settings_all');
        Cache::forget('home_page_data');
    }
}
