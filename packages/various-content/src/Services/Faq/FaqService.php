<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Faq;

use DB;
use Illuminate\Support\Collection;
use Tech\MainKernel\Traits\Cachable;
use Tech\Various\Content\Repositories\Faq\FaqRepository;
use Tech\Various\Content\Repositories\Faq\PageSectionBuilderFaqGroupRepository;
use Throwable;

class FaqService
{
    use Cachable;

    private const string CACHE_KEY = 'faq';

    public function __construct(
        protected FaqRepository $faqRepository,
        protected PageSectionBuilderFaqGroupRepository $sectionBuilderFaqGroupRepository
    ) {
    }

    public function getBySectionBuilderId(string $sectionId): ?Collection
    {
        $sectionItems = $this->sectionBuilderFaqGroupRepository->getItemsIdBySectionId($sectionId);

        if ($sectionItems->isEmpty()) {
            return null;
        }

        $itemsId = $sectionItems->pluck('faq_group_id')->toArray();
        $items = $this->faqRepository->getByGroupId($itemsId);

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
        $sectionItems = $this->sectionBuilderFaqGroupRepository->getBySectionId($sectionId);

        DB::transaction(function () use ($sectionId, $sectionItems, $itemsId): void {
            if ($sectionItems->isNotEmpty()) {
                $this->sectionBuilderFaqGroupRepository->multiDelete($sectionItems->pluck('id')->toArray());
            }

            $itemsInsert = [];
            foreach ($itemsId as $itemId) {
                $itemsInsert[] = [
                    'page_section_builder_id' => $sectionId,
                    'faq_group_id' => $itemId
                ];
            }

            $this->sectionBuilderFaqGroupRepository->multiInsert($itemsInsert);
        });

        return true;
    }
}
