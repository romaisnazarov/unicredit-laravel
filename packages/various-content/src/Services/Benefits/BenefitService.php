<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Benefits;

use DB;
use Illuminate\Support\Collection;
use Tech\MainKernel\Traits\Cachable;
use Tech\Various\Content\Models\Benefits\Benefit;
use Tech\Various\Content\Repositories\Benefits\BenefitRepository;
use Tech\Various\Content\Repositories\Benefits\InformationBenefitRepository;
use Tech\Various\Content\Repositories\Benefits\PageSectionBuilderBenefitRepository;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Throwable;

final readonly class BenefitService
{
    use Cachable;

    private const string CACHE_KEY = 'benefit';

    public function __construct(
        private BenefitRepository                   $benefitRepository,
        private PageSectionBuilderBenefitRepository $sectionBuilderBenefitRepository,
        private InformationBenefitRepository        $informationBenefitRepository,
        private ShortCodeService $shortCodeService,
    ) {
    }

    public function getBySectionBuilderId(string $sectionId): ?Collection
    {
        $sectionItems = $this->sectionBuilderBenefitRepository->getItemsIdBySectionId($sectionId);

        if ($sectionItems->isEmpty()) {
            return null;
        }

        $itemsId = $sectionItems->pluck('benefit_id')->toArray();
        $items = $this->benefitRepository->getById($itemsId);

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
        $sectionItems = $this->sectionBuilderBenefitRepository->getBySectionId($sectionId);

        DB::transaction(function () use ($sectionId, $sectionItems, $itemsId): void {
            if ($sectionItems->isNotEmpty()) {
                $this->sectionBuilderBenefitRepository->multiDelete($sectionItems->pluck('id')->toArray());
            }

            $itemsInsert = [];
            foreach ($itemsId as $itemId) {
                $itemsInsert[] = [
                    'page_section_builder_id' => $sectionId,
                    'benefit_id' => $itemId
                ];
            }

            $this->sectionBuilderBenefitRepository->multiInsert($itemsInsert);
        });

        return true;
    }

    public function getByInformationItemId(string $sectionId): ?Collection
    {
        $sectionItems = $this->informationBenefitRepository->getItemsIdBySectionId($sectionId);

        if ($sectionItems->isEmpty()) {
            return null;
        }

        $itemsId = $sectionItems->pluck('benefit_id')->toArray();
        $items = $this->benefitRepository->getById($itemsId);

        if ($items->isEmpty()) {
            return null;
        }

        return $items;
    }

    public function replaceShortCodes(Benefit &$benefit): void
    {
        $benefits = [];
        foreach ($benefit->tod->benefits as $benefitItem) {
            $benefits[] = [
                'icon' => $benefitItem['icon'],
                'name' => $benefitItem['name'],
                'text' => $benefitItem['text'] ? $this->shortCodeService->replaceShortCodes($benefitItem['text']) : null,
            ];
        }
        $benefit->setAttribute('benefits_tod', $benefits);

        $benefitEditorContent = $benefit->tod->content;
        if ($benefitEditorContent !== null) {
            $blocks = [];
            foreach (json_decode($benefitEditorContent, true)['blocks'] as $block) {
                if (array_key_exists('text', $block['data'])) {
                    $block['data']['text'] = $this->shortCodeService->replaceShortCodes($block['data']['text']);
                } else {
                    $items = [];
                    foreach ($block['data']['items'] as $item) {
                        $items[] = [
                            'content' => $this->shortCodeService->replaceShortCodes($item['content']),
                            'meta' => $item['meta'] ?? null,
                            'items' => $item['items'] ?? null,
                        ];
                    }
                    $block['data']['items'] = $items;
                }
                $blocks[] = [
                    'id' => $block['id'] ?? null,
                    'type' => $block['type'] ?? null,
                    'data' => $block['data'] ?? null,
                    'tunes' => $block['tunes'] ?? null,
                ];
            }
            $benefit->setAttribute('blocks_tod', $blocks);
        }
    }
}
