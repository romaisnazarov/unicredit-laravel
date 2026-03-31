<?php

declare(strict_types=1);

namespace Tech\MainKernel\Cache;

use Illuminate\Cache\CacheManager;
use Illuminate\Cache\Repository;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Throwable;

class RedisFallbackCacheManager extends CacheManager
{
    private ?CacheRepository $currentStore = null;

    protected function createRedisDriver(array $config): CacheRepository|Repository|null
    {
        $fallbackDriver = config('cache.fallback_driver', 'database');

        if ($this->currentStore !== null) {
            return $this->currentStore;
        }

        try {
            $store = parent::createRedisDriver($config);
            $store->getRedis()->ping();
            $this->currentStore = $store;
        } catch (Throwable $e) {
            Log::warning("Redis unavailable, using fallback driver - {$fallbackDriver}: ".$e->getMessage());
            $this->currentStore = $this->createFallbackDriver($fallbackDriver);
        }

        return $this->currentStore;
    }

    protected function createFallbackDriver(string $fallbackDriver): CacheRepository|Repository
    {
        return match ($fallbackDriver) {
            'database' => $this->store('database'),
            'file' => $this->store('file'),
            default => $this->store('array'),
        };
    }
}
