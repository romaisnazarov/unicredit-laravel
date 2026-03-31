<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Fields\Select;
use Orchid\Support\Facades\Layout;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\BenefitTemplate;
use Tech\Various\Content\Platform\Layouts\BenefitLayout;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Tech\Various\Content\Repositories\Benefits\BenefitRepository;
use Tech\Various\Content\Repositories\Benefits\PageSectionBuilderBenefitRepository;
use Tech\Various\Content\Services\Benefits\BenefitService;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Views\Settings\BenefitSettings;

final class BenefitView extends AbstractView
{
    public function __construct(
        protected BenefitRepository $benefitRepository,
        protected BenefitService $benefitService,
        protected PageSectionBuilderBenefitRepository $sectionBuilderBenefitRepository,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Бенефит';
    }

    public static function slug(): string
    {
        return 'benefit';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;

        if ($section->translation_or_default?->settings === null) {
            $this->fail();
        }

        $benefit = $this->benefitService->withCache()
            ->getBySectionBuilderId($this->pageSectionBuilder->getKey())
            ?->first();

        if ($benefit === null) {
            $this->fail();
        }

        if (array_key_exists('description', $benefit['tod']->toArray()) && $benefit['tod']['description']) {
            $benefit['tod']['description'] = $this->shortCodeService->replaceShortCodes($benefit['tod']['description']);
        }
        $this->benefitService->replaceShortCodes($benefit);

        $this->data = [
            'benefit' => $benefit,
            'settings' => new BenefitSettings($section->translation_or_default->settings),
            'id' => $section->id,
        ];

        $this->template = BenefitTemplate::templateFromContentOrDefault($section->template);
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        $itemId = $this->sectionBuilderBenefitRepository->getBySectionId($sectionBuilder->getKey())?->first()?->getAttribute('benefit_id');

        return [
            'Бенефит' => new BenefitLayout($this->benefitRepository, $itemId),
            'Шаблон' => Layout::rows([
                Select::make('section.template')
                    ->title('Шаблон вывода')
                    ->empty('По умолчанию')
                    ->fromEnum(BenefitTemplate::class, 'name')
            ]),
            'Общая стилизация секции' => new SectionStyleLayout()
        ];
    }


    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $this->benefitService->syncBySectionBuilderId($sectionBuilder->getKey(), [
            $request->get('benefit')
        ]);
        return true;
    }
}
