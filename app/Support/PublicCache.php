<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

class PublicCache
{
    private const VERSION_KEY = 'public_cache_version';

    private static bool $bumpedInRequest = false;

    public static function version(): int
    {
        return (int) Cache::get(self::VERSION_KEY, 1);
    }

    public static function bump(): void
    {
        self::$bumpedInRequest = true;
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }

    public static function wasBumped(): bool
    {
        return self::$bumpedInRequest;
    }

    public static function resetRequestState(): void
    {
        self::$bumpedInRequest = false;
    }

    public static function key(string $suffix): string
    {
        return 'public:v'.self::version().':'.$suffix;
    }

    public static function remember(string $suffix, int $ttlSeconds, Closure $callback): mixed
    {
        return Cache::remember(self::key($suffix), $ttlSeconds, $callback);
    }
}
