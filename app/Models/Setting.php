<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    public const CACHE_KEY = 'deste.settings.all';

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
    ];

    /**
     * @return array<string, ?string>
     */
    public static function allCached(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addHours(12), function (): array {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return self::query()->pluck('value', 'key')->all();
        });
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = self::allCached();

        return array_key_exists($key, $all) ? ($all[$key] ?? $default) : $default;
    }

    public static function setValue(string $key, ?string $value, string $group = 'general', string $type = 'text'): self
    {
        $setting = self::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'type' => $type]
        );

        self::clearCache();

        return $setting;
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
