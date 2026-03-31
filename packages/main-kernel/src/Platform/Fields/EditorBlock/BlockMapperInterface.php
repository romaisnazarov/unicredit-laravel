<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Fields\EditorBlock;

interface BlockMapperInterface
{
    public function supports(string $type): bool;

    public function extractIds(array $block): array;

    public function extractHashes(array $block): array;

    public function replaceIdsWithHashes(array &$block, array $filesMap): void;

    public function replaceHashesWithIds(array &$block, array $filesMap): void;
}
