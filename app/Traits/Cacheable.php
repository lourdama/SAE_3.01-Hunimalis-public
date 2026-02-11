<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait Cacheable
{
    protected static $cacheTTL = 3600;

    protected static function bootCacheable()
    {
        static::created(fn() => static::flushCache());
        static::updated(fn() => static::flushCache()); 
        static::deleted(fn() => static::flushCache());
    }

    public static function allCached()
    {
        return Cache::tags([static::class])->remember(static::getCacheKey(), self::$cacheTTL, function () {
            return static::all();
        });
    }

    public static function getCachedBy($column, $value)
    {
        $key = static::getCacheKey() . "_{$column}_{$value}";

        return Cache::tags([static::class])->remember($key, self::$cacheTTL, function () use ($column, $value) {
            return static::where($column, $value)->get();
        });
    }

    public static function flushCache()
    {
        Cache::tags([static::class])->flush();
    }

    protected static function getCacheKey()
    {
        return str_replace('\\', '_', static::class) . '_all';
    }
}