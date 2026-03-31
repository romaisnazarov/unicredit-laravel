<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Illuminate\Cache\TaggableStore;
use Illuminate\Cache\TaggedCache;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Log;
use Throwable;

final readonly class CacheInvalidationService
{
    public function __construct(
        private Repository $cache
    ) {
    }

    public function flushAppCache(): void
    {
        $customTag = config('cache.custom_tag');

        if ($customTag) {
            $this->flushTags([$customTag]);
            return;
        }

        $this->flushStore();
    }

    /**
     * @param string[] $tags
     */
    public function flushTags(array $tags): void
    {
        if (empty($tags)) {
            return;
        }

        if ($this->supportsTags()) {
            $this->withTags($tags)->flush();
            return;
        }

        $this->flushStore();
    }

    private function flushStore(): void
    {
        try {
            $this->cache->flush();
        } catch (Throwable $throwable) {
            Log::warning('Failed to flush cache store', ['error' => $throwable->getMessage()]);
        }
    }

    /**
     * @param string[] $tags
     */
    private function withTags(array $tags): Repository|TaggedCache
    {
        if (!$this->supportsTags()) {
            return $this->cache;
        }

        return $this->cache->tags($tags);
    }

    private function supportsTags(): bool
    {
        return $this->cache->getStore() instanceof TaggableStore;
    }
}
