<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Offers;

use Tech\MainKernel\Traits\Cachable;
use Tech\Various\Content\Models\Offers\OfferCategory;
use Tech\Various\Content\Repositories\Offers\OfferCategoryRepository;
use Tech\Various\Content\Repositories\Offers\OfferRepository;
use Str;

final readonly class OfferService
{
    use Cachable;

    private const string CACHE_KEY = 'offer';

    public function __construct(
        private OfferRepository           $offerRepository,
        private OfferCategoryRepository $offerCategoryRepository
    ) {
    }

    public function getForViewBySectionId(string $sectionId): ?array
    {
        $categories = $this->offerCategoryRepository->getBySectionId($sectionId);
        if ($categories->isEmpty()) {
            return null;
        }

        $categoriesId = $categories->pluck('id')->toArray();
        $offers = $this->offerRepository->getByCategoriesId($categoriesId);

        if ($offers === null || $offers->isEmpty()) {
            return null;
        }

        $offersGroupedByCategories = $offers->groupBy('offer_category_id')->map->groupBy('type');

        return $categories->map(static function (OfferCategory $category) use ($offersGroupedByCategories) {
            $offers = $offersGroupedByCategories->get($category->getKey());
            if ($offers === null || $offers->isEmpty()) {
                return null;
            }

            $category->setAttribute('offers', $offers);
            $category->setAttribute('slug', Str::slug($category->getAttribute('translation_or_default')->getAttribute('title')));
            return $category;
        })->filter()->toArray();
    }
}
