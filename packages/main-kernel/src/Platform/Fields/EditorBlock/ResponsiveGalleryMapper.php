<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\EditorBlock;

use Illuminate\Support\Collection;
use Str;

class ResponsiveGalleryMapper implements BlockMapperInterface
{
    public function supports(string $type): bool
    {
        return $type === 'responsive_gallery';
    }

    public function extractIds(array $block): array
    {
        return array_merge(...array_map(static fn ($img) => array_column($img, 'id'), $block['data']['images']));
    }

    public function extractHashes(array $block): array
    {
        return array_merge(...array_map(static fn ($img) => array_column($img, 'hash'), $block['data']['images']));
    }

    public function replaceIdsWithHashes(array &$block, array $filesMap): void
    {
        array_walk($block['data']['images'], static function (&$imageGroup) use ($filesMap): void {
            foreach ($imageGroup as &$image) {
                if (isset($filesMap[$image['id']])) {
                    $image['hash'] = $filesMap[$image['id']];
                    unset($image['id'], $image['url']);
                }
            }
        });
    }

    public function replaceHashesWithIds(array &$block, array $filesMap): void
    {
        array_walk($block['data']['images'], static function (&$imageGroup) use ($filesMap): void {
            foreach ($imageGroup as &$image) {
                if (isset($filesMap[$image['hash'] ?? ''])) {
                    $image['id'] = $filesMap[$image['hash']];
                    unset($image['hash']);
                }
            }
        });
    }

    public function replaceFileGroup(array &$block, Collection $files): void
    {
        if ($files->isEmpty()) {
            $block['data']['images'] = [];
            return;
        }

        $images = [];

        $files = $files->keyBy('id');

        foreach ($block['data']['images'] as $imageGroup) {
            $tmpImageGroup = [];
            foreach ($imageGroup as $k => $image) {
                $groupChunk = explode('_', $k);
                $keyLast = array_key_last($groupChunk);
                if ($keyLast === null || !isset($groupChunk[$keyLast])) {
                    continue;
                }

                $tmpImageGroup[Str::upper($groupChunk[$keyLast])] = $files->get($image['id']);
            }

            if (count($tmpImageGroup) > 0) {
                $images[] = collect($tmpImageGroup);
            }
        }

        $block['data']['images'] = $images;
    }
}
