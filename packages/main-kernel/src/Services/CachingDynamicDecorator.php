<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Illuminate\Cache\TaggableStore;
use Illuminate\Cache\TaggedCache;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * @template TObject of object
 *
 * @mixin TObject
 */
final readonly class CachingDynamicDecorator
{
    private const int FALLBACK_DEFAULT_TTL = 60 * 60;

    public function __construct(
        /** @var TObject */
        private object $instance,
        private ?int $ttl = null,
        private ?string $key = null,
        private ?string $prefixForKey = null,
        private array $tags = [],
    ) {
    }

    public function __call(string $method, array $arguments): mixed
    {
        $cache = $this->cacheAccessor();
        $key = $this->makeKey($method, $arguments);

        return $cache->remember(
            $key,
            $this->getEffectiveTtl(),
            fn () => $this->instance->{$method}(...$arguments)
        );
    }

    public function makeKey(string $method, array $arguments): string
    {
        if ($this->key !== null) {
            return $this->key;
        }

        $mainKeyPart = $this->prefixForKey ?? get_class($this->instance);

        // Если есть теги, добавляем их хэш, чтобы не было коллизий
        $tagsSuffix = $this->tags ? '_'.md5(serialize($this->tags)) : '';

        return sprintf(
            '%s_%s_%s_%s%s',
            $mainKeyPart,
            app()->getLocale(),
            $method,
            md5(serialize($arguments)),
            $tagsSuffix
        );
    }

    public function getCacheStore(): Repository
    {
        return Cache::store();
    }

    public function getCachedValue(string $key): mixed
    {
        try {
            return $this->cacheAccessor()->get($key);
        } catch (Throwable $e) {
            Log::warning('Failed to get cache value: '.$e->getMessage());
            return null;
        }
    }

    public function setCachedValue(string $key, mixed $value): void
    {
        try {
            $this->cacheAccessor()->put($key, $value, $this->getEffectiveTtl());
        } catch (Throwable $e) {
            Log::warning('Failed to set cache value: '.$e->getMessage());
        }
    }

    private function getEffectiveTtl(): int
    {
        return $this->ttl ?? (int) config('cache.decorator_default_ttl', self::FALLBACK_DEFAULT_TTL);
    }

    private function cacheAccessor(): Repository|TaggedCache
    {
        $cache = $this->getCacheStore();
        $store = $cache->getStore();

        if ($this->tags && $store instanceof TaggableStore) {
            return $cache->tags($this->tags);
        }

        return $cache;
    }
}
