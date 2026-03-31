<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Repository;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Various\Content\Enums\ProgramListTemplate;
use Tech\Various\Content\Models\Programs\ProgramCategories;
use Tech\Various\Content\Repositories\Programs\PageSectionBuilderProgramCategoryRepository;
use Tech\Various\Content\Repositories\Programs\ProgramRepository;
use Tech\Various\Content\Services\Programs\ProgramService;
use Tech\Various\Content\Views\Dto\ProgramsListDto;
use Tech\Various\Content\Views\Settings\ProgramListSettings;

final class ProgramListView extends AbstractView
{
    private int $limit = 3;

    protected const array DICTIONARY_KEYS = [
        'all_programs', 'read'
    ];

    public function __construct(
        protected ProgramRepository                           $programsRepository,
        protected SiteDictionaryService                       $dictionaryService,
        protected PageSectionBuilderProgramCategoryRepository $pageSectionBuilderProgramCategoryRepository,
        private readonly ProgramService $programService,
    ) {
    }

    public static function name(): string
    {
        return 'Список программ';
    }

    public static function slug(): string
    {
        return 'program-list';
    }

    public function view(Request $request): void
    {
        $section = $this->pageSectionBuilder;
        $settings = $section->translation_or_default?->settings;
        if ($settings === null || $section->translation_or_default === null) {
            $this->fail();
        }

        $data = $section->translation_or_default?->data;

        $categories = $this->pageSectionBuilderProgramCategoryRepository->getCategoriesIdBySectionBuilder($this->pageSectionBuilder);
        $limit = isset($data['limit']) ? (int)$data['limit'] : $this->limit;

        if ($categories->isEmpty()) {
            $this->fail();
        }

        $programs = $this->programsRepository->findRecordsByCategoriesIds($categories->toArray(), $limit);
        $this->programService->replaceShortCodes($programs);

        if ($programs->isEmpty()) {
            $this->fail();
        }

        $dictionary = collect($this->dictionaryService->getMapByCodes(self::DICTIONARY_KEYS));

        $this->setDto(new ProgramsListDto(
            title: $section->translation_or_default->title,
            programs: $programs,
            dictionary: $dictionary,
            settings: new ProgramListSettings($settings),
        ));

        $this->template = isset($section->template) ? ProgramListTemplate::tryFrom($section->template)?->template() : ProgramListTemplate::MAIN->template();
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Список элементов' => new class ($this->pageSectionBuilderProgramCategoryRepository, $sectionBuilder) extends Rows {
                public function __construct(
                    protected PageSectionBuilderProgramCategoryRepository $pageSectionBuilderProgramCategoryRepository,
                    protected PageSectionBuilder                          $sectionBuilder
                ) {
                }

                public function build(Repository $repository)
                {
                    $repository->set(
                        'program_categories',
                        $this->pageSectionBuilderProgramCategoryRepository->getCategoriesIdBySectionBuilder($this->sectionBuilder)
                    );

                    return parent::build($repository);
                }

                protected function fields(): iterable
                {
                    return [
                        Input::make('section.translation.data.limit')
                            ->title('Укажите количество')
                            ->type('number'),
                        Group::make([
                            Select::make('program_categories')
                                ->title('Укажите категории')
                                ->fromQuery(ProgramCategories::query()
                                    ->where('active', true)
                                    ->with('translation_or_default'), 'translation_or_default.title')
                                ->multiple(),

                            Link::make('Список категорий программ')
                                ->route('platform.systems.program.category.list')
                                ->target('_blank')
                                ->icon('bs.pencil'),
                        ])->alignCenter(),
                    ];
                }
            },
            'Шаблон ' => new class ($sectionBuilder) extends Rows {
                public function __construct(
                    protected PageSectionBuilder $sectionBuilder
                ) {
                }
                protected function fields(): iterable
                {
                    return [
                        Select::make('section.template')
                            ->title('Шаблон вывода')
                            ->fromEnum(ProgramListTemplate::class, 'name'),

                        Select::make('section.translation.settings.height')
                            ->title('Укажите высоту блоков')
                            ->canSee($this->sectionBuilder->template === ProgramListTemplate::PROGRAM_HORIZONTAL->value)
                            ->empty('По умолчанию')
                            ->options([
                                'minH-[250px]' => '250 все',
                                'minH-[350px] minH-[330px]@xs' => '350 все, 330 xs',
                                'minH-[440px] minH-[466px]@xs' => '440 все, 466 xs',
                            ]),

                        Select::make('section.translation.settings.columnCount')
                            ->title('Количество колонок, если список горизонтальный')
                            ->options(['3' => 3, '2' => 2])
                    ];
                }
            },

        ];
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $programCategoriesId = $request->get('program_categories', []);

        $this->pageSectionBuilderProgramCategoryRepository->sync($sectionBuilder, $programCategoriesId);

        return true;
    }
}
