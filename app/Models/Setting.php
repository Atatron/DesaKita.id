<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $guarded = [];

    /** Ambil satu pengaturan situs (dengan nilai bawaan). */
    public static function get(string $key, $default = null)
    {
        return static::allMap()[$key] ?? $default;
    }

    public static function allMap(): array
    {
        static $map = null;
        if ($map === null) {
            try {
                $map = static::query()->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                $map = [];
            }
        }
        return $map;
    }

    public static function put(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
