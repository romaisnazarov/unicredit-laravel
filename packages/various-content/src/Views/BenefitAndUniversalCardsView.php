<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use InvalidArgumentException;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\BenefitUniversalCards\BenefitUniversalCardTemplate;
use Tech\Various\Content\Enums\Classes\BreakpointType;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionMobileTemplate;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionTemplate;
use Tech\Various\Content\Enums\LongCardImageTemplate;
use Tech\Various\Content\Models\Benefits\Benefit;
use Tech\Various\Content\Platform\Layouts\HeadStyleLayout;
use Tech\Various\Content\Platform\Layouts\UniversalCardCategoryTab;
use Tech\Various\Content\Repositories\Benefits\BenefitRepository;
use Tech\Various\Content\Repositories\Benefits\PageSectionBuilderBenefitRepository;
use Tech\Various\Content\Repositories\UniversalCards\PageSectionBuilderCardCategoryRepository;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardCategoryRepository;
use Tech\Various\Content\Services\Benefits\BenefitService;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;
use Tech\Various\Content\Services\UniversalCards\UniversalCardService;
use Tech\Various\Content\Views\Settings\LongCardAndUniversalCardsSettings;

final class BenefitAndUniversalCardsView extends AbstractView
{
    protected ?string $templateEnum = BenefitUniversalCardTemplate::class;

    public function __construct(
        private readonly BenefitService                           $benefitService,
        private readonly BenefitRepository                        $benefitRepository,
        private readonly PageSectionBuilderBenefitRepository      $sectionBuilderBenefitRepository,
        private readonly UniversalCardService                     $universalCardService,
        private readonly UniversalCardCategoryRepository          $cardCategoryRepository,
        private readonly PageSectionBuilderCardCategoryRepository $sectionBuilderCardCategoryRepository,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Бенефит + Универсальные карточки';
    }

    public static function slug(): string
    {
        return 'benefit-and-universal-cards';
    }

    /**
     * @throws InvalidArgumentException
     */
    public function view(Request $request): void
    {
        $benefits = $this->benefitService->withCache()->getBySectionBuilderId($this->pageSectionBuilder->getKey());
        $cards = $this->universalCardService->withCache()->getBySectionBuilderId($this->pageSectionBuilder->getKey());

        $this->universalCardService->replaceShortCodes($cards);

        /** @var SectionSettings|null $settings */
        $settings = $this->pageSectionBuilder->translation_or_default?->settings;

        $benefit = $benefits?->first();

        if ($benefit === null && $settings === null) {
            $this->fail();
        }

        /** @var Benefit $benefit */
        $benefit->tod->benefits = collect($benefit->tod->benefits)
            ->filter(static fn (array $benefitData) => $benefitData['name'] !== null && $benefitData['text'] !== null)
            ->toArray();

        if ($benefit['tod']['description']) {
            $benefit['tod']['description'] = $this->shortCodeService->replaceShortCodes($benefit['tod']['description']);
        }
        $this->benefitService->replaceShortCodes($benefit);

        if ($this->pageSectionBuilder->translation_or_default?->description) {
            $this->pageSectionBuilder->translation_or_default->description = $this->shortCodeService->replaceShortCodes($this->pageSectionBuilder->translation_or_default->description);
        }

        $this->data = [
            'title' => $this->pageSectionBuilder->translation_or_default->title,
            'benefit' => $benefit,
            'cards' => $cards?->toArray() ?? [],
            'settings' => new LongCardAndUniversalCardsSettings($settings),
            'id' => $this->pageSectionBuilder->getKey(),
        ];

        $template = $this->pageSectionBuilder->template
            ? $this->templateEnum::tryFrom($this->pageSectionBuilder->template)
            : $this->templateEnum::CARD_BOTTOM;

        $this->template = $template?->template() ?? '';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        $benefitId = $this->sectionBuilderBenefitRepository
            ->getBySectionId($sectionBuilder->getKey())
            ?->first()
            ?->benefit_id;

        $categoryId = $this->sectionBuilderCardCategoryRepository
            ->getBySectionId($sectionBuilder->getKey())
            ?->first()
            ?->category_card_id;

        return [
            'Бенефит' => new class ($this->benefitRepository, $benefitId) extends Rows {
                public function __construct(
                    protected BenefitRepository $benefitRepository,
                    protected ?string           $itemId
                ) {
                }

                protected function fields(): iterable
                {
                    $fields[] = Group::make([
                        Select::make('item')
                            ->title('Элемент для добавления')
                            ->required()
                            ->options(
                                $this->benefitRepository->getAll()->pluck('tod.admin_title_or_default', 'id')
                            )
                            ->value($this->itemId),

                        Link::make('Редактировать бенефит')
                            ->canSee($this->itemId !== null)
                            ->when($this->itemId !== null, function (Link $link): void {
                                $link->route('platform.systems.benefit.edit', ['benefit' => $this->itemId]);
                            })
                            ->target('_blank')
                            ->icon('bs.pencil'),

                        Link::make('Создать бенефит')
                            ->route('platform.systems.benefit.create')
                            ->target('_blank')
                            ->canSee($this->itemId === null)
                            ->icon('bs.pencil'),
                    ])->alignCenter();

                    $fields[] = Select::make('section.translation.settings.additional.long_card.image_template')
                        ->title('Тип изображения бенефита')
                        ->fromEnum(LongCardImageTemplate::class, 'name')
                        ->hr();

                    $fields[] = Switcher::make('section.translation.settings.additional.long_card.with_title_text')
                        ->title('Показать заголовок и описание')
                        ->sendTrueOrFalse()
                        ->help('Показывает текстовый контент внутри блока')
                        ->hr();

                    $fields[] = Group::make([
                        Select::make('section.translation.settings.additional.long_card.image_position')
                            ->title(BreakpointType::XXL->optionsTitle('Позиция изображения'))
                            ->fromEnum(LongCardImagePositionTemplate::class, 'name'),

                        Select::make('section.translation.settings.additional.long_card.image_position_mobile')
                            ->title(BreakpointType::XS->optionsTitle('Позиция изображения'))
                            ->empty('По умолчанию')
                            ->fromEnum(LongCardImagePositionMobileTemplate::class, 'name'),
                    ])->widthColumns('repeat(3, 1fr)');

                    return array_filter([
                        ...$fields,

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ]);
                }
            },
            'Категория карточек' => new UniversalCardCategoryTab($this->cardCategoryRepository, $categoryId, 'body.u-cards'),
            'Общая стилизация заглавной части блока' => new HeadStyleLayout(),
            'Шаблон' => Layout::rows([
                Select::make('section.template')
                    ->title('Шаблон вывода')
                    ->fromEnum($this->templateEnum, 'name'),
            ]),
        ];
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $this->benefitService->syncBySectionBuilderId($sectionBuilder->getKey(), [
            $request->get('item')
        ]);
        $this->universalCardService->syncBySectionBuilderId($sectionBuilder->getKey(), [
            $request->get('category')
        ]);
        return true;
    }
}
