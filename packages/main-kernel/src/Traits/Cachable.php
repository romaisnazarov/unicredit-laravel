<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

use LogicException;
use Tech\MainKernel\Services\CacheInvalidationService;
use Tech\MainKernel\Services\CachingDynamicDecorator;

trait Cachable
{
    /**
     * Ключ кэша prefixForKey_methodName_md5(serialize(arguments)), где prefixForKey указанное значение или класс метода
     */
    final public function withCache(
        ?string $prefixForKey = null,
        array $tags = [],
        ?int $ttl = null
    ): CachingDynamicDecorator {
        if ($prefixForKey === null && defined('self::CACHE_KEY')) {
            $prefixForKey = self::CACHE_KEY;
            if (!in_array(self::CACHE_KEY, $tags, true)) {
                $tags[] = self::CACHE_KEY;
            }
        }

        $tags = $this->addDefaultCacheTag($tags);

        return new CachingDynamicDecorator($this, $ttl, null, $prefixForKey, $tags);
    }

    /**
     * Ключ кэша prefixForKey_methodName_md5(serialize(arguments)), где prefixForKey указанное значение или класс метода
     */
    final public function withCacheByKey(
        ?string $key = null,
        array $tags = [],
        ?int $ttl = null
    ): CachingDynamicDecorator {
        $tags = $this->addDefaultCacheTag($tags);

        return new CachingDynamicDecorator($this, $ttl, $key, null, $tags);
    }

    private function addDefaultCacheTag(array $tags): array
    {
        $customAppTag = config('cache.custom_tag');

        if ($customAppTag && !in_array($customAppTag, $tags, true)) {
            $tags[] = $customAppTag;
        }

        return $tags;
    }

    public function resetCache(): void
    {
        if (!defined('self::CACHE_KEY')) {
            throw new LogicException('Cache key is not defined');
        }

        $tags = array_filter([self::CACHE_KEY, config('cache.custom_tag')]);
        app(CacheInvalidationService::class)->flushTags($tags);
    }
}
