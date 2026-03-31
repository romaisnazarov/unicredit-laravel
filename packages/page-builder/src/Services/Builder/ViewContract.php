<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Builder;

use Illuminate\Http\Request;
use Orchid\Screen\Layouts\Rows;
use Tech\Page\Builder\Dto\PageOpenSearchDto;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;

interface ViewContract
{
    public static function name(): string;

    public static function slug(): string;

    public function view(Request $request): void;

    public function modifySectionOnQuery(PageSectionBuilder $section): void;

    /**
     * @return array<string, Rows>
     */
    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array;

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool;

    /**
     * @return array<string, mixed>
     */
    public function getData(): array;

    public function setDto(object $dto): void;

    public function getDto(): ?object;

    public function getTemplate(): string;

    /**
     * @param list<PageOpenSearchDto> $searchPages todo: is correct annotation?
     */
    public function searchIndex(PageBuilder $page, PageSectionBuilder $sectionBuilder, array &$searchPages): bool;

    public function setPage(PageBuilder $pageBuilder): self;

    public function setPageSection(PageSectionBuilder $pageSectionBuilder): self;

    /**
     * Возвращаем true - если хотим сохранять один раз в конкретной секции, false - чтобы сохранить дважды
     */
    public function useFullSectionSave(): bool;
}
