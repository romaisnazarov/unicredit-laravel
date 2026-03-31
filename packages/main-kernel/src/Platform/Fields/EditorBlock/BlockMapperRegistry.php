<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\EditorBlock;

use Illuminate\Support\Collection;

class BlockMapperRegistry
{
    /** @var BlockMapperInterface[] */
    protected array $mappers = [];

    public function __construct()
    {
        $this->mappers = [
            new ResponsiveImageMapper(),
            new ResponsiveGalleryMapper(),
            new VideoPosterMapper(),
        ];
    }

    protected function resolve(string $type): ?BlockMapperInterface
    {
        return array_find($this->mappers, static fn ($mapper) => $mapper->supports($type));
    }

    public function extractIds(array $blocks): array
    {
        return array_merge(...array_filter(array_map(fn ($block) => $this->resolve($block['type'])?->extractIds($block), $blocks)));
    }

    public function extractHashes(array $blocks): array
    {
        return array_merge(...array_filter(array_map(fn ($block) => $this->resolve($block['type'])?->extractHashes($block), $blocks)));
    }

    public function replaceIdsWithHashes(array &$blocks, array $filesMap): void
    {
        foreach ($blocks as &$block) {
            $this->resolve($block['type'])?->replaceIdsWithHashes($block, $filesMap);
        }
    }

    public function replaceHashesWithIds(array &$blocks, array $filesMap): void
    {
        foreach ($blocks as &$block) {
            $this->resolve($block['type'])?->replaceHashesWithIds($block, $filesMap);
        }
    }

    public function replaceFileGroup(array &$blocks, Collection $files): void
    {
        foreach ($blocks as &$block) {
            $this->resolve($block['type'])?->replaceFileGroup($block, $files);
        }
    }
}
