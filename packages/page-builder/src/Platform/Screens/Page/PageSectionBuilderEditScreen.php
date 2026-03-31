<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Page;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;
use Tech\Page\Builder\Services\Builder\Sections;
use Tech\Page\Builder\Services\Builder\ViewContract;
use Tech\Page\Builder\Services\PageBuilderService;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Throwable;

final class PageSectionBuilderEditScreen extends Screen
{
    public ?PageBuilder $page = null;
    public ?PageSectionBuilder $section = null;
    public ?ViewContract $viewClass = null;

    public function __construct(
        protected PageSectionBuilderRepository $pageSectionBuilderRepository,
        private readonly PageBuilderService    $pageBuilderService,
    ) {
    }

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array<string, mixed>
     */
    public function query(PageBuilder $page, PageSectionBuilder $section): iterable
    {
        $viewClass = app(Sections::class)
            ->getByType($section->type);

        $viewClass = app($viewClass);
        $section->loadMissing('translation');
        /** @var ViewContract $viewClass */
        $viewClass->modifySectionOnQuery($section);

        return [
            'showBaseInfo' => $section->is_header === null,
            'page' => $page,
            'section' => $section,
            'viewClass' => $viewClass,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return $this->section?->exists ? 'Редактирование' : 'Создание';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        if ($this->section !== null && $this->viewClass !== null) {
            $tabsPlatform = $this->viewClass->tabsPlatform($this->section);
        } else {
            $tabsPlatform = [];
        }

        return [
            Layout::tabs([
                'Основное' => new class ($this->page, $this->pageBuilderService, $this->section) extends Rows {
                    public function __construct(
                        private PageBuilder        $page,
                        private PageBuilderService $pageBuilderService,
                        private PageSectionBuilder $sectionBuilder,
                    ) {
                    }

                    protected function fields(): iterable
                    {
                        if ($this->sectionBuilder->exists) {
                            $pageUrl = $this->pageBuilderService->getPathByPageId($this->page->id).'#'.hash('adler32', $this->sectionBuilder->id);

                            $sectionLink = Input::make()
                                ->title('Ссылка на секцию')
                                ->value($pageUrl)
                                ->type('url')
                                ->readonly();
                        }

                        return [
                            Input::make('section.translation.locale')
                                ->title(__('Locale'))
                                ->value(app()->getLocale())
                                ->readonly(),

                            $sectionLink,

                            Input::make('section.translation.title')
                                ->type($this->query['showBaseInfo'] ? 'text' : 'hidden')
                                ->max(255)
                                ->required($this->query['showBaseInfo'])
                                ->value(!$this->query['showBaseInfo'] ? $this->query['section']->getAttribute('type') : '')
                                ->title($this->query['showBaseInfo'] ? __('Заголовок') : ''),

                            Switcher::make('section.active')
                                ->sendTrueOrFalse()
                                ->title(__('Активность'))
                                ->value(true),

                            Switcher::make('section.translation.settings.is_hidden')
                                ->sendTrueOrFalse()
                                ->title(__('Скрыть заголовок?'))
                                ->value(false),

                            Input::make('section.sort')
                                ->type($this->query['showBaseInfo'] ? 'number' : 'hidden')
                                ->max(1000)
                                ->value($this->query['section']->getAttribute('sort'))
                                ->title('Сортировка'),

                            Switcher::make('section.through')
                                ->sendTrueOrFalse()
                                ->title(__('Сквозная?'))
                                ->canSee($this->query['page']->parent_id === null)
                                ->value(false),

                            TextArea::make('section.translation.description')
                                ->rows(8)
                                ->canSee($this->query['showBaseInfo'])
                                ->title(__('Описание')),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                        ];
                    }
                },
                'Общая стилизация секции' => new SectionStyleLayout(),
                ...$tabsPlatform,
            ])
        ];
    }

    /**
     * @throws Throwable
     */
    public function save(PageSectionBuilder $section, Request $request): ?RedirectResponse
    {
        $versionedData = $this->pageSectionBuilderRepository->getVersionedSection($section);

        if ($versionedData) {
            $sectionToSave = $versionedData['section'];
            $redirectParams = [
                'page' => $versionedData['page']->id,
                'section' => $versionedData['section']->id,
            ];
        } else {
            $sectionToSave = $section;
            $redirectParams = [
                'page' => $section->page_builder_id,
                'section' => $section->id,
            ];
        }

        $pageBuilderId = $versionedData ? $versionedData['page']->id : $sectionToSave->page_builder_id;

        if ($this->viewClass === null || !$this->viewClass->useFullSectionSave()) {
            $sectionData = $request->collect('section')->only([...$section->getFillable(), 'translation']);
            $this->pageSectionBuilderRepository->savePlatform($sectionToSave, $sectionData);
        }

        if ($this->viewClass !== null) {
            $this->viewClass->savePlatform($request, $sectionToSave);
        }

        if ($pageBuilderId) {
            PageBuilder::where('id', $pageBuilderId)->update(['updated_at' => now()]);
        }

        if ($section->wasRecentlyCreated || $versionedData) {
            return redirect()->route('platform.systems.pages.sections.main', $redirectParams);
        }

        Toast::info(__('Данные успешно сохранены'));
        return null;
    }
}
