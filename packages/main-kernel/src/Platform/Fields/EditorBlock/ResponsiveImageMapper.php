<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\EditorBlock;

use Illuminate\Support\Collection;
use Str;

class ResponsiveImageMapper implements BlockMapperInterface
{
    public function supports(string $type): bool
    {
        return $type === 'responsive_image';
    }

    public function extractIds(array $block): array
    {
        return array_column($block['data']['images'], 'id');
    }

    public function extractHashes(array $block): array
    {
        return array_column($block['data']['images'], 'hash');
    }

    public function replaceIdsWithHashes(array &$block, array $filesMap): void
    {
        array_walk($block['data']['images'], static function (&$image) use ($filesMap): void {
            if (isset($filesMap[$image['id']])) {
                $image['hash'] = $filesMap[$image['id']];
                unset($image['id']);
            }
        });
    }

    public function replaceHashesWithIds(array &$block, array $filesMap): void
    {
        array_walk($block['data']['images'], static function (&$image) use ($filesMap): void {
            if (isset($filesMap[$image['hash'] ?? ''])) {
                $image['id'] = $filesMap[$image['hash']];
                unset($image['hash']);
            }
        });
    }


    public function replaceFileGroup(array &$block, Collection $files): void
    {
        if ($files->isEmpty()) {
            $block['data']['images'] = collect();
            return;
        }

        $files = $files->keyBy('id');
        $block['data']['images'] = collect($block['data']['images'])
            ->mapToGroups(static function (array $image) use ($files) {
                $groupChunk = explode('_', $image['group']);
                $breakpoint = Str::upper(end($groupChunk));
                return $breakpoint ? [$breakpoint => $files->get($image['hash'] ?? $image['id'])] : [];
            })
            ->map->first()
            ->filter();
    }
}
