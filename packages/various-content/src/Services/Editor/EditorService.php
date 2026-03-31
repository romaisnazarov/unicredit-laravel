<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Editor;

use JsonException;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Platform\Fields\EditorBlock\BlockMapperRegistry;
use Tech\MainKernel\Services\FileService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilderTranslation;
use Tech\Various\Content\Enums\AttachmentType;
use Tech\Various\Content\Models\News\NewsTranslation;

final readonly class EditorService
{
    public function __construct(
        private BlockMapperRegistry $blockMapperRegistry,
        private FileService $fileService,
    ) {
    }

    public function prepareFilesForEditor(string|array $rawData): string|array
    {
        $content = $this->normalizeEditorData($rawData);

        if (!empty($content['blocks'])) {
            $blocks = &$content['blocks'];
            $imagesHash = $this->blockMapperRegistry->extractHashes($blocks);

            if (!empty($imagesHash)) {
                $this->blockMapperRegistry->replaceHashesWithIds(
                    $blocks,
                    $this->fileService->getFilesIdMapByHash($imagesHash)
                );
            }
        }

        return json_encode($content, JSON_THROW_ON_ERROR);
    }

    public function breakpoints(): array
    {
        return  array_map(static fn (BreakpointEnum $breakpointEnum) => [
            PageSectionBuilderTranslation::pictureGroup($breakpointEnum, AttachmentType::EDITOR),
            PageSectionBuilderTranslation::picturesTitleByBreakpoint($breakpointEnum)
        ], [BreakpointEnum::XS, BreakpointEnum::LG, BreakpointEnum::XXL]);
    }

    public function prepareFilesForSection(array &$blocks): void
    {
        $imagesHash = $this->blockMapperRegistry->extractHashes($blocks);
        if (empty($imagesHash)) {
            return;
        }

        $filesId = $this->fileService->getFilesIdMapByHash($imagesHash);
        $files = $this->fileService->getCollectionById($filesId);
        $this->blockMapperRegistry->replaceHashesWithIds($blocks, $filesId);
        $this->blockMapperRegistry->replaceFileGroup($blocks, $files);
    }

    public function breakpointsNews(): array
    {
        return array_map(static fn (BreakpointEnum $breakpointEnum) => [
            NewsTranslation::pictureGroup($breakpointEnum, AttachmentType::EDITOR),
            NewsTranslation::picturesTitleByBreakpoint($breakpointEnum)
        ], [BreakpointEnum::XS, BreakpointEnum::LG, BreakpointEnum::XXL]);
    }

    private function normalizeEditorData(string|array $rawData): array
    {
        if (is_array($rawData) && isset($rawData['blocks'])) {
            return $rawData;
        }

        if (is_string($rawData)) {
            if (empty($rawData) || $rawData === '{}') {
                return ['blocks' => []];
            }

            try {
                return json_decode($rawData, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                return ['blocks' => []];
            }
        }

        return ['blocks' => []];
    }
}
