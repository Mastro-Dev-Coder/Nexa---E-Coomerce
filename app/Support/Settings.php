<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Settings
{
    public const LOW_STOCK_THRESHOLD = 'low_stock_threshold';

    public const RESTOCK_TARGET = 'restock_target';

    public const DEFAULT_LOW_STOCK_THRESHOLD = 10;

    public const DEFAULT_RESTOCK_TARGET = 30;

    /** @var array<string, int|null> */
    private static array $cache = [];

    public static function get(string $key, int $default): int
    {
        if (! array_key_exists($key, self::$cache)) {
            $value = DB::table('settings')->where('key', $key)->value('value');
            self::$cache[$key] = $value === null ? null : (int) $value;
        }

        return self::$cache[$key] ?? $default;
    }

    public static function put(string $key, int $value): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => $key],
            ['value' => (string) $value, 'updated_at' => now(), 'created_at' => now()]
        );

        self::$cache[$key] = $value;
    }

    public static function lowStockThreshold(): int
    {
        return max(0, self::get(self::LOW_STOCK_THRESHOLD, self::DEFAULT_LOW_STOCK_THRESHOLD));
    }

    public static function restockTarget(): int
    {
        return max(1, self::get(self::RESTOCK_TARGET, self::DEFAULT_RESTOCK_TARGET));
    }
}
