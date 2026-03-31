<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\EditorBlock;

use Illuminate\Support\Collection;
use Orchid\Attachment\Models\Attachment;

class VideoPosterMapper implements BlockMapperInterface
{
    public function supports(string $type): bool
    {
        return $type === 'video_poster';
    }

    public function extractIds(array $block): array
    {
        return array_filter([$block['data']['videoId'] ??= null, $block['data']['posterId'] ??= null]);
    }

    public function extractHashes(array $block): array
    {
        return array_filter([$block['data']['video_hash'] ??= null, $block['data']['poster_hash'] ??= null]);
    }

    public function replaceIdsWithHashes(array &$block, array $filesMap): void
    {
        $block['data']['poster_hash'] = $filesMap[$block['data']['posterId'] ??= null] ??= null;
        $block['data']['video_hash'] = $filesMap[$block['data']['videoId'] ??= null] ??= null;

        unset($block['data']['videoId'], $block['data']['posterId']);
    }

    public function replaceHashesWithIds(array &$block, array $filesMap): void
    {
        $block['data']['videoId'] = $filesMap[$block['data']['video_hash'] ??= null] ??= null;
        $block['data']['posterId'] = $filesMap[$block['data']['poster_hash'] ??= null] ??= null;

        unset($block['data']['video_hash'], $block['data']['poster_hash']);
    }

    public function replaceFileGroup(array &$block, Collection $files): void
    {
        $block['data']['poster_url'] = null;
        $block['data']['video_url'] = null;

        $files = $files->keyBy('id');
        if (!empty($block['data']['posterId']) && $files->has($block['data']['posterId'])) {
            /**
             * @var Attachment $poster
             * */
            $poster = $files->get($block['data']['posterId']);
            $block['data']['poster_url'] = $poster->url();
        }

        if (!empty($block['data']['videoId']) && $files->has($block['data']['videoId'])) {
            /**
             * @var Attachment $video
             * */
            $video = $files->get($block['data']['videoId']);
            $block['data']['video_url'] = $video->url();
        }
    }
}
