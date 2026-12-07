<?php

namespace App\Support;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * Super-fast API cache.
 * - Uses the FILE store (no DB query for cache lookup)
 * - Every admin create/update/delete bumps the version, so data is never stale.
 */
class ApiCache
{
    private const VERSION_KEY = 'api_cache_version';
    private const TTL = 86400; // 1 day (invalidated automatically on any change)

    private static function store()
    {
        return Cache::store('file');
    }

    public static function version(): int
    {
        return (int) self::store()->rememberForever(self::VERSION_KEY, fn () => time());
    }

    public static function bump(): void
    {
        self::store()->forever(self::VERSION_KEY, microtime(true) * 10000);
    }

    public static function remember(string $key, Closure $callback)
    {
        return self::store()->remember(
            'api:' . self::version() . ':' . $key,
            self::TTL,
            $callback
        );
    }

    public static function json(string $key, Closure $callback): JsonResponse
    {
        $data = self::remember($key, fn () => $callback()->toArray());

        return response()->json(['status' => 'success', 'success' => true, 'data' => $data]);
    }
}
