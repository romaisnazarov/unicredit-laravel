<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\UniversalCards;

use DB;
use Illuminate\Support\Collection;
use Tech\MainKernel\Traits\Cachable;
use Tech\Various\Content\Models\Information\InformationItemUniversalCardCategory;
use Tech\Various\Content\Repositories\Information\InformationItemUniversalCardCategoryRepository;
use Tech\Various\Content\Repositories\UniversalCards\PageSectionBuilderCardCategoryRepository;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardCategoryRepository;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardRepository;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;

final readonly class UniversalCardService
{
    use Cachable;

    private const string CACHE_KEY = 'universal_card';

    public function __construct(
        private PageSectionBuilderCardCategoryRepository       $sectionBuilderCardCategoryRepository,
        private InformationItemUniversalCardCategoryRepository $informationItemUniversalCardCategoryRepository,
        private UniversalCardRepository                        $universalCardRepository,
        private UniversalCardCategoryRepository                $universalCardCategoryRepository,
        private ShortCodeService $shortCodeService,
    ) {
    }

    public function getBySectionBuilderId(string $sectionId): ?Collection
    {
        $sectionCategories = $this->sectionBuilderCardCategoryRepository->getCategoryCardsIdBySectionId($sectionId);

        if ($sectionCategories->isEmpty()) {
            return null;
        }

        $sectionCategoriesId = $sectionCategories->pluck('category_card_id')->toArray();
        $cards = $this->universalCardRepository->getByCategoriesId($sectionCategoriesId);

        if ($cards->isEmpty()) {
            return null;
        }

        return $cards;
    }

    public function syncBySectionBuilderId(string $sectionId, array $categoriesCardId): bool
    {
        $sectionCategories = $this->sectionBuilderCardCategoryRepository->getBySectionId($sectionId);

        DB::transaction(function () use ($sectionId, $sectionCategories, $categoriesCardId): void {
            if ($sectionCategories->isNotEmpty()) {
                $this->sectionBuilderCardCategoryRepository->multiDelete($sectionCategories->pluck('id')->toArray());
            }

            $categoriesCardInsert = [];
            foreach ($categoriesCardId as $categoryId) {
                $categoriesCardInsert[] = [
                    'page_section_builder_id' => $sectionId,
                    'category_card_id' => $categoryId
                ];
            }

            $this->sectionBuilderCardCategoryRepository->multiInsert($categoriesCardInsert);
        });

        return true;
    }

    public function getByInformationItemId(string $informationItemId): ?Collection
    {
        $sectionUniversalCardCategory = $this->informationItemUniversalCardCategoryRepository->getByInformationItemId($informationItemId);
        if ($sectionUniversalCardCategory->isEmpty()) {
            return null;
        }

        $universalCardCategoryIds = $sectionUniversalCardCategory->pluck('universal_card_category_id')->toArray();

        $category = $this->universalCardCategoryRepository->getById($universalCardCategoryIds)->keyBy('id');

        if ($category->isEmpty()) {
            return null;
        }

        return $sectionUniversalCardCategory->map(static fn (InformationItemUniversalCardCategory $itemUniversalCardCategory) => $category->get($itemUniversalCardCategory->universal_card_category_id)->setAttribute('template', $itemUniversalCardCategory->template));
    }

    public function replaceShortCodes(Collection &$cards): void
    {
        foreach ($cards as &$card) {
            $card->tod->description = $card->tod->description ?
                $this->shortCodeService->replaceShortCodes($card->tod->description) : $card->tod->description;

            if ($card->tod->description_list) {
                $description_tod = [];
                foreach ($card->tod->description_list as $description) {
                    if ($description['text']) {
                        $description_tod[] = $this->shortCodeService->replaceShortCodes($description['text']);
                    }
                }
                $card->setAttribute('description_list_tod', $description_tod);
            }

            $card->tod->post_description = $card->tod->post_description ?
                $this->shortCodeService->replaceShortCodes($card->tod->post_description) : $card->tod->post_description;
        }
    }
}
