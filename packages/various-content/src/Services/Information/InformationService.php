<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information;

use DB;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Collection;
use Tech\Page\Builder\Exceptions\ComponentViewException;
use Tech\Various\Content\Enums\InformationItemType;
use Tech\Various\Content\Filters\InformationItemFilter;
use Tech\Various\Content\Models\Information\InformationItem;
use Tech\Various\Content\Models\Information\InformationTabSort;
use Tech\Various\Content\Repositories\Information\InformationItemInformationRepository;
use Tech\Various\Content\Repositories\Information\InformationItemRepository;
use Tech\Various\Content\Repositories\Information\InformationRepository;
use Tech\Various\Content\Repositories\Information\InformationTabSortRepository;
use Tech\Various\Content\Repositories\Information\PageSectionBuilderInformationRepository;
use Tech\Various\Content\Services\Information\Types\AbstractType;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Throwable;

class InformationService
{
    public function __construct(
        protected PageSectionBuilderInformationRepository $sectionBuilderInformationRepository,
        protected InformationRepository                   $informationRepository,
        protected InformationTabSortRepository            $informationTabSortRepository,
        protected InformationItemRepository               $informationItemRepository,
        protected InformationItemInformationRepository    $informationItemInformationRepository,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    /**
     * @throws BindingResolutionException
     */
    public function getBySectionBuilderId(string $sectionId): ?Collection
    {
        $sectionItems = $this->sectionBuilderInformationRepository->getItemsIdBySectionId($sectionId);

        if ($sectionItems->isEmpty()) {
            return null;
        }

        $itemsId = $sectionItems->pluck('information_id');

        return $this->makeFields($itemsId);
    }

    public function getByParentInformationId(string $informationId)
    {
        $parentInformation = $this->informationItemInformationRepository->getByInformationItemId($informationId);

        if ($parentInformation->isEmpty()) {
            return null;
        }

        $itemsId = $parentInformation->pluck('information_id');
        return $this->makeFields($itemsId);
    }

    public function makeFields(Collection $itemsId): ?Collection
    {
        $tabSorts = $this->informationTabSortRepository->getActiveByInformationId($itemsId->toArray());

        $filter = app()->make(InformationItemFilter::class, [
            'queryParams' => [
                InformationItemFilter::INFORMATION_ID => $itemsId->toArray(),
                InformationItemFilter::INFORMATION_TAB_ID => $tabSorts->pluck('information_tab_id')->toArray(),
            ]
        ]);

        $informationItems = $this->informationItemRepository->getByFilterForView($filter);

        $shortCodeService = $this->shortCodeService;

        $mapItemByTabs = $informationItems->map(static function (InformationItem $informationItem) use ($shortCodeService) {
            /**
             * @var AbstractType $class
             * */
            if ($informationItem->tod?->data) {
                $informationItem->tod->data = json_decode($shortCodeService->replaceShortCodes($informationItem->tod->getRawOriginal('data')), true, 512, JSON_THROW_ON_ERROR);
            }

            $class = app(InformationItemType::tryFrom($informationItem->type)?->typeClass());
            $class->setItem($informationItem);

            try {
                $informationItem->setAttribute('view_data', $class->getView());
            } catch (ComponentViewException) {
                return null;
            }

            return $informationItem;
        })->filter()->groupBy('information_tab_id');

        $items = $tabSorts->map(static function (InformationTabSort $tabSort) use ($mapItemByTabs) {
            $tabSort->setAttribute('items', $mapItemByTabs->get($tabSort->information_tab_id));
            return $tabSort;
        })->whereNotNull('items');

        if ($items->isEmpty()) {
            return null;
        }

        return $items;
    }


    /**
     * @throws Throwable
     */
    public function syncBySectionBuilderId(string $sectionId, array $itemsId): bool
    {
        $sectionItems = $this->sectionBuilderInformationRepository->getBySectionId($sectionId);

        DB::transaction(function () use ($sectionId, $sectionItems, $itemsId): void {
            if ($sectionItems->isNotEmpty()) {
                $this->sectionBuilderInformationRepository->multiDelete($sectionItems->pluck('id')->toArray());
            }

            $itemsInsert = [];
            foreach ($itemsId as $itemId) {
                $itemsInsert[] = [
                    'page_section_builder_id' => $sectionId,
                    'information_id' => $itemId
                ];
            }

            $this->sectionBuilderInformationRepository->multiInsert($itemsInsert);
        });

        return true;
    }

    public function getByInformationItemId(string $informationItemId): ?Collection
    {
        $informationInInformation = $this->informationItemInformationRepository->getByInformationItemId($informationItemId);
        if ($informationInInformation->isEmpty()) {
            return null;
        }

        $informationId = $informationInInformation->pluck('information_id')->first();

        $information = $this->informationRepository->getById($informationId);

        if (!$information) {
            return null;
        }

        return $information;
    }
}
