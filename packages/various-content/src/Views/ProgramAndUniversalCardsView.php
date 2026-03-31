<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Psr\SimpleCache\InvalidArgumentException;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\ProgramAndUniversalCards\ProgramUniversalCardTemplate;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Platform\Layouts\HeadStyleLayout;
use Tech\Various\Content\Platform\Layouts\UniversalCardCategoryTab;
use Tech\Various\Content\Repositories\Programs\PageSectionBuilderProgramRepository;
use Tech\Various\Content\Repositories\Programs\ProgramRepository;
use Tech\Various\Content\Repositories\UniversalCards\PageSectionBuilderCardCategoryRepository;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardCategoryRepository;
use Tech\Various\Content\Services\Programs\ProgramService;
use Tech\Various\Content\Services\UniversalCards\UniversalCardService;
use Tech\Various\Content\Views\Settings\LongCardAndUniversalCardsSettings;

final class ProgramAndUniversalCardsView extends AbstractView
{
    protected ?string $templateEnum = ProgramUniversalCardTemplate::class;

    public function __construct(
        private readonly ProgramService $programService,
        private readonly ProgramRepository $programRepository,
        private readonly PageSectionBuilderProgramRepository $sectionProgramRepository,
        private readonly UniversalCardService $universalCardService,
        private readonly UniversalCardCategoryRepository $cardCategoryRepository,
        private readonly PageSectionBuilderCardCategoryRepository $sectionBuilderCardCategoryRepository
    ) {
    }

    public static function name(): string
    {
        return 'Программа + Универсальные карточки';
    }

    public static function slug(): string
    {
        return 'program-and-universal-cards';
    }

    /**
     * @throws InvalidArgumentException
     */
    public function view(Request $request): void
    {
        $programs = $this->programService->withCache()->getBySectionBuilderId($this->pageSectionBuilder->getKey());
        $cards = $this->universalCardService->withCache()->getBySectionBuilderId($this->pageSectionBuilder->getKey());

        $this->universalCardService->replaceShortCodes($cards);

        /** @var SectionSettings|null $settings */
        $settings = $this->pageSectionBuilder->translation_or_default?->settings;

        $program = $programs?->first();

        $this->programService->replaceShortCodes($programs);

        if ($program === null && $settings === null) {
            $this->fail();
        }

        /** @var Program $program */
        $this->data = [
            'title' => $this->pageSectionBuilder->translation_or_default->title,
            'program' => $program,
            'cards' => $cards?->toArray() ?? [],
            'settings' => new LongCardAndUniversalCardsSettings($settings),
            'id' => $this->pageSectionBuilder->id
        ];

        $template = $this->pageSectionBuilder->template
            ? $this->templateEnum::tryFrom($this->pageSectionBuilder->template)
            : $this->templateEnum::CARD_BOTTOM;

        $this->template = $template?->template() ?? '';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        $programId = $this->sectionProgramRepository
            ->getBySectionId($sectionBuilder->getKey())
            ?->first()
            ?->program_id;

        $categoryId = $this->sectionBuilderCardCategoryRepository
            ->getBySectionId($sectionBuilder->getKey())
            ?->first()
            ?->category_card_id;

        return [
            'Программа' => new class ($this->programRepository, $programId) extends Rows {
                public function __construct(
                    protected ProgramRepository $programRepository,
                    protected ?string $itemId
                ) {
                }

                protected function fields(): iterable
                {
                    $fields[] = Select::make('item')
                        ->title('Элемент для добавления')
                        ->required()
                        ->options(
                            $this->programRepository->getAll()->pluck('translation_or_default.title', 'id')
                        )
                        ->value($this->itemId);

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
            'Шаблон' => new class ($this->templateEnum) extends Rows {
                public function __construct(
                    protected ?string               $templateEnum = null
                ) {
                }

                protected function fields(): iterable
                {
                    $fields[] = $this->templateEnum ? Select::make('section.template')
                        ->title('Шаблон вывода')
                        ->fromEnum($this->templateEnum, 'name') : [];

                    return array_filter([
                        ...$fields,

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ]);
                }
            }
        ];
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $this->programService->syncBySectionBuilderId($sectionBuilder->getKey(), [
            $request->get('item')
        ]);
        $this->universalCardService->syncBySectionBuilderId($sectionBuilder->getKey(), [
            $request->get('category')
        ]);
        return true;
    }
}
