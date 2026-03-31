<?php

declare(strict_types=1);

namespace Tech\MainKernel\Providers;

use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use Tech\MainKernel\Cache\RedisFallbackCacheManager;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Throwable;

class RedisFallbackServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register(): void
    {
        $this->app->singleton('cache', static fn ($app) => new RedisFallbackCacheManager($app));

        $this->app->singleton('cache.store', static fn ($app) => $app['cache']->driver());
    }

    public function boot(): void
    {
        try {
            Redis::connection()->ping();
        } catch (Throwable $e) {
            Log::warning('[RedisFallback] Redis unavailable while booting app. Using fallback drivers with error: '.$e);

            config([
                'cache.default' => config('cache.fallback_store'),
                'session.driver' => config('session.fallback_driver'),
                'queue.default' => config('queue.fallback_connection'),
            ]);
        }
    }

    public function provides(): array
    {
        return ['cache', 'cache.store'];
    }
}
