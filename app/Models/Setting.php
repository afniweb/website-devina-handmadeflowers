<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function getValue(string $key, $default = null)
    {
        try {
            if (!Schema::hasTable('settings')) {
                return $default;
            }
            $all = Cache::remember('app_settings_map', 300, function () {
                return self::query()->pluck('value', 'key')->toArray();
            });
            return array_key_exists($key, $all) && $all[$key] !== null ? $all[$key] : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function setValue(string $key, $value, string $group = 'store'): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
        Cache::forget('app_settings_map');
    }

    public static function getGroup(string $group): array
    {
        try {
            if (!Schema::hasTable('settings')) {
                return [];
            }
            return self::query()->where('group', $group)->pluck('value', 'key')->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
