<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Platform\Layouts\CashbackLayout;
use Tech\Various\Content\Repositories\PartnerRepository;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Tech\Various\Content\Views\Dto\CashbackDto;
use Throwable;

final class CashbackView extends AbstractView
{
    private int $limit = 8;

    public function __construct(
        private readonly ModelSaver $modelSaver,
        private readonly PartnerRepository $partnerRepository,
    ) {
    }

    public static function name(): string
    {
        return 'Кэшбек';
    }

    public static function slug(): string
    {
        return 'cashback';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        $section->loadMissing('translation_or_default');

        if ($section->translation_or_default === null) {
            return;
        }

        if ($section->partners()->exists()) {
            $partners = $this->partnerRepository->getActual($this->limit, $section->id);
        } else {
            $partners = $this->partnerRepository->getActual($this->limit);
        }

        if ($partners->isEmpty()) {
            return;
        }

        $this->setDto(new CashbackDto(
            title: $section->translation_or_default->title,
            partners: $partners,
            description: $section->translation_or_default->description,
            mainTitle: $section->translation_or_default->data['main']['title'] ?? '',
            mainAccent: $section->translation_or_default->data['main']['accent'] ?? '',
            mainDescription: $section->translation_or_default->data['main']['description'] ?? '',
            partnersTitle: $section->translation_or_default->data['partners']['title'] ?? '',
            partnersTooltip: $section->translation_or_default->data['partners']['tooltip'] ?? '',
            settings: $section->translation_or_default?->settings,
            id: $section->id
        ));

        $this->template = 'various-content::components.cashback.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Дополнительно' => new CashbackLayout()
        ];
    }

    /**
     * @throws Throwable
     */
    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $data = $request->collect('section');
        $dataForSave = $this->modelSaver->prepareData($data, ['partners']);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        $this->modelSaver->saveFromPlatform($sectionBuilder, $dataForSave, $syncClosure);
        return true;
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }
}
