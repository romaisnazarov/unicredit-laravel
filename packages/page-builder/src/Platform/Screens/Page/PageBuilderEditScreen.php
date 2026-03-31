<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Page;

use Illuminate\Auth\AuthManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Log\Logger;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Orchid\Filters\Types\WhereDateStartEnd;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Components\Cells\Number;
use Orchid\Screen\Fields\DateRange;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\Auth\Platform\Services\PublicAuthService;
use Tech\History\Model\History;
use Tech\History\Repositories\HistoryRepository;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Platform\Fields\Slug;
use Tech\MainKernel\Services\FileService;
use Tech\Model\Action\Services\ModelDeleter;
use Tech\Page\Builder\Enums\SeoContentType;
use Tech\Page\Builder\Http\Requests\PageBuilderEditRequest;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Platform\Layouts\Page\PageScripts\PageBuilderScriptsListLayout;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;
use Tech\Page\Builder\Repositories\Pages\PageBuilderScriptRepository;
use Tech\Page\Builder\Repositories\Pages\SiteSectionTypeRepository;
use Tech\Page\Builder\Services\PageBuilderService;
use Tech\Page\Builder\Services\PublishScheduleService;
use Throwable;

final class PageBuilderEditScreen extends Screen
{
    public ?PageBuilder $page = null;

    public ?PageBuilder $parent = null;
    public ?string $parentId = null;

    /** @var LengthAwarePaginator<History>|null */
    public ?LengthAwarePaginator $historyItems = null;

    /** @var LengthAwarePaginator<PageBuilder>|null */
    public ?LengthAwarePaginator $versionItems = null;

    public ?string $publicLink = null;

    public function __construct(
        protected PageBuilderRepository     $pageBuilderRepository,
        protected HistoryRepository                  $historyRepository,
        protected SiteSectionTypeRepository          $siteSectionTypeRepository,
        protected PageBuilderService                 $pageBuilderService,
        protected AuthManager                        $authManager,
        protected PublicAuthService                  $publicAuthService,
        protected ModelDeleter                       $modelDeleter,
        protected Logger                             $logger,
        private readonly FileService                 $fileService,
        private PermissionService                    $permissionService,
        private PublishScheduleService               $publishScheduleService,
        private readonly PageBuilderScriptRepository $pageBuilderScriptRepository,
    ) {
    }

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array<string, mixed>
     */
    public function query(PageBuilder $page, ?string $parentId = null): iterable
    {
        $locale = app()->getLocale();

        $parent = null;
        if ($parentId !== null) {
            $parent = $this->pageBuilderRepository->findFirstById($parentId);
            if ($parent !== null) {
                $page->site_section_type_id = $parent->site_section_type_id;
            } else {
                $parentId = null;
            }
        }

        return [
            'page' => $page,
            'parentId' => $parentId,
            'parent' => $parent,
            'versionItems' => $page->exists ? $this->pageBuilderRepository->getByCopyIdForPlatform($page->getKey()) : null,
            'page.seoSetting.og_data.og:image' => !empty($page->seoSetting?->og_data['og:image'])
                ? $this->fileService->replaceFileHashById($page->seoSetting->og_data['og:image'])
                : null,
            'historyItems' => $page->exists
                ? $this->historyRepository->getPlatformPaginationByEntity(
                    $page->id,
                    $this->pageBuilderRepository->getEntityName(),
                    $locale
                )
                : null,
            'scripts' => $page->exists ? $this->pageBuilderScriptRepository->getPlatformPaginationByPageId($page->id) : null
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return $this->page?->exists ? ($this->page->checkIsVersion() ? 'Редактирование версии' : 'Редактирование') : 'Создание';
    }

    protected function publicProtectedLink(): string
    {
        return sprintf('%s/protect-preview-page/%s/', config('app.url'), $this->page->getKey());
    }

    protected function publicLink(): string
    {
        if ($this->publicLink === null) {
            $path = $this->pageBuilderService->getPathByPageId($this->page->getKey());

            if ($path !== null) {
                return $this->publicLink = sprintf('%s%s', config('app.url'), $path);
            }

            return $this->publicLink = '';
        }

        return $this->publicLink;
    }

    /**
     * TODO: Не очень правильная реализация, надо будет доработать
     */
    private function activeTab(): string
    {
        $versionFilters = new WhereDateStartEnd('updated_at')->getHttpValue();

        if ($versionFilters) {
            return 'Версии';
        }

        return 'Основное';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return array_filter([
            Link::make(__('Вернуться к основной странице'))
                ->icon('bs.arrow-bar-left')
                ->when($this->page->exists && $this->page->checkIsVersion(), function (Link $link): void {
                    $link->route('platform.systems.pages.main', ['page' => $this->page->getAttribute('copy_id')]);
                })
                ->canSee($this->page->exists && $this->page->checkIsVersion()),
            Link::make(__('Просмотр страницы'))
                ->target('_blank')
                ->icon('bs.eye')
                ->when($this->page->exists && $this->page->checkIsVersion(), function (Link $link): void {
                    $link->href($this->publicAuthService->linkWithEncruptedUserId($this->publicProtectedLink(), (int)$this->authManager->id()));
                })
                ->canSee($this->page->exists && $this->page->checkIsVersion()),
            Button::make(__('Сделать страницу основной'))
                ->canSee($this->page->exists && $this->page->checkIsVersion())
                ->type(Color::WARNING)
                ->icon('bs.book-half')
                ->method('swap')
                ->confirm('После подтверждения данная версия заменит основную страницу!'),
            Link::make('Просмотр страницы')
                ->canSee($this->page->exists && !$this->page->checkIsVersion() && !empty($this->publicLink()))
                ->when($this->page->exists && !$this->page->checkIsVersion() && !empty($this->publicLink()), function (Link $link): void {
                    $link->href($this->publicAuthService->linkWithEncruptedUserId($this->publicLink(), (int)$this->authManager->id()));
                })
                ->target('_blank')
                ->icon('bs.window'),
            Link::make('Добавить скрипт')
                ->canSee($this->page->exists)
                ->when($this->page->exists, function (Link $link): void {
                    $link->route('platform.systems.pages.page_scripts.create', [$this->page]);
                })
                ->icon('bs.code-slash'),
            Link::make(__('Секции'))
                ->icon('bs.list')
                ->canSee($this->page->exists)
                ->when($this->page->exists, function (Link $link): void {
                    $link->route('platform.systems.pages.sections', ['page' => $this->page]);
                }),
        ]);
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::tabs(array_filter([
                'Основное' => new class ($this->siteSectionTypeRepository, $this->pageBuilderRepository) extends Rows {
                    protected string $targetPage = 'page';

                    public function __construct(
                        protected SiteSectionTypeRepository $siteSectionTypeRepository,
                        protected PageBuilderRepository     $pageBuilderRepository,
                    ) {
                    }

                    protected function fields(): iterable
                    {
                        /**
                         * @var PageBuilder $page
                         * */
                        $page = $this->query->get($this->targetPage);

                        return [
                            Input::make('page.translation.locale')
                                ->title(__('Locale'))
                                ->value(app()->getLocale())
                                ->readonly(),

                            Select::make('page.site_section_type_id')
                                ->title('Раздел сайта')
                                ->options($this->siteSectionTypeRepository->getAll()->pluck('translation_or_default.title', 'id'))
                                ->disabled(!empty($this->query['parentId']) || $this->query['page']->exists)
                                ->required(empty($this->query['parentId']) || !$this->query['page']?->exists),

                            Select::make('page.parent_id')
                                ->title('Родительская страница')
                                ->options($this->pageBuilderRepository->getAll()->pluck('translation_or_default.admin_title_or_default', 'id'))
                                ->value($this->query['parentId'])
                                ->empty('Не указана'),

                            Input::make('page.translation.title')
                                ->type('text')
                                ->max(255)
                                ->required()
                                ->title(__('Заголовок')),

                            Input::make('page.translation.admin_title')
                                ->type('text')
                                ->max(255)
                                ->value(null)
                                ->title(__('Заголовок в админ панели')),

                            Slug::make('page.url_pattern')
                                ->target('page.translation.title')
                                ->title(__('Url Pattern'))
                                ->watch(!$page?->exists),

                            Input::make('page.translation.navigation_name')
                                ->type('text')
                                ->max(255)
                                ->title(__('Название в навигационной цепочке'))
                                ->help(__('Если не заполнено - будет использоваться поле Заголовок')),

                            Input::make('page.route_name')
                                ->title(__('Название роута'))
                                ->readonly($page->checkIsVersion()),

                            Input::make('page.sort')
                                ->title('Сортировка')
                                ->value(500)
                                ->canSee($page->parent_id === null),

                            Switcher::make('page.active')
                                ->sendTrueOrFalse()
                                ->title(__('Активность'))
                                ->value(true)
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value))
                                ->hr(),

                            Group::make([
                                Switcher::make('page.hide_navigation')
                                    ->sendTrueOrFalse()
                                    ->title(__('Скрыть из навигации'))
                                    ->hr(),

                                Switcher::make('page.hide_from_search')
                                    ->sendTrueOrFalse()
                                    ->title(__('Скрыть из глобального поиска'))
                                    ->hr(),
                            ])->autoWidth(),

                            TextArea::make('page.translation.description')
                                ->rows(8)
                                ->title(__('Описание')),

                            Group::make([
                                Switcher::make('page.hide_through.header:base')
                                    ->title('Скрыть сквозной Header')
                                    ->sendTrueOrFalse(),
                                Switcher::make('page.hide_through.sections')
                                    ->title('Скрыть сквозные секции')
                                    ->sendTrueOrFalse(),
                                Switcher::make('page.hide_through.footer:base')
                                    ->title('Скрыть сквозной Footer')
                                    ->sendTrueOrFalse(),
                            ])->autoWidth(),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                        ];
                    }
                },
                'Настройки Seo' => new class ($this->pageBuilderRepository, $this->pageBuilderService) extends Rows {
                    protected string $targetPage = 'page';

                    public function __construct(
                        protected PageBuilderRepository     $pageBuilderRepository,
                        private readonly PageBuilderService $pageBuilderService,
                    ) {
                    }

                    protected function fields(): iterable
                    {
                        /**
                         * @var PageBuilder $page
                         * */
                        $page = $this->query->get($this->targetPage);
                        $heroOgImage = $this->pageBuilderRepository->getHeroBannerAttachmentId($page);

                        return [
                            Input::make('page.seoSetting.page_title')
                                ->type('text')
                                ->max(255)
                                ->value($page->translation?->title)
                                ->title(__('Заголовок'))
                                ->hr(),

                            Switcher::make('page.seoSetting.redirect')
                                ->sendTrueOrFalse()
                                ->title(__('Включить редирект')),
                            Select::make('page.seoSetting.redirect_page_builder_id')
                                ->title('Страница для редиректа')
                                ->options($this->pageBuilderRepository->getAll()->pluck('translation_or_default.admin_title_or_default', 'id'))
                                ->value($this->query['redirect_page_builder_id'])
                                ->empty('Не указана')
                                ->help(__('Заполняется если появилась новая версия страницы'))
                                ->hr(),

                            Switcher::make('page.seoSetting.noindex')
                                ->sendTrueOrFalse()
                                ->title(__('noindex')),
                            Switcher::make('page.seoSetting.nofollow')
                                ->sendTrueOrFalse()
                                ->title(__('nofollow'))
                                ->hr(),
                            Switcher::make('page.seoSetting.hide_from_sitemap')
                                ->sendTrueOrFalse()
                                ->title(__('Не отображать в sitemap'))
                                ->hr(),

                            Input::make('page.seoSetting.meta_data.meta_title')
                                ->type('text')
                                ->max(255)
                                ->title(__('Заголовок (meta)')),
                            Input::make('page.seoSetting.meta_data.meta_keywords')
                                ->type('text')
                                ->max(255)
                                ->title(__('Ключевые слова (meta)')),
                            TextArea::make('page.seoSetting.meta_data.meta_description')
                                ->max(255)
                                ->rows(8)
                                ->title(__('Описание (meta)'))
                                ->hr(),

                            Group::make([
                                Input::make('page.seoSetting.og_data.og:title')
                                    ->type('text')
                                    ->min(60)
                                    ->max(100)
                                    ->title(__('Заголовок (Open Graph)'))
                                    ->value($page->translation?->title),
                                Input::make('page.seoSetting.og_data.og:url')
                                    ->title(__('URL страницы (Open Graph)'))
                                    ->value($this->pageBuilderService->getPathByPageId($page?->id)),

                                TextArea::make('page.seoSetting.og_data.og:description')
                                    ->rows(8)
                                    ->max(200)
                                    ->title(__('Описание (Open Graph)'))
                                    ->value($page->seoSetting?->meta_data['meta_description']),
                                // todo вопрос по данным для авто заполнения
                                Upload::make('page.seoSetting.og_data.og:image')
                                    ->maxFileSize(1)
                                    ->maxFiles(1)
                                    ->value($heroOgImage)
                                    ->title(__('Изображение (Open Graph)')),
                                Input::make('page.seoSetting.og_data.og:site_name')
                                    ->type('text')
                                    ->max(255)
                                    ->title(__('Название сайта (Open Graph)'))
                                    ->value(config('app.name')),
                                Select::make('page.seoSetting.og_data.og:type')
                                    ->fromEnum(SeoContentType::class, 'name')
                                    ->value(SeoContentType::default())
                                    ->title(__('Тип контента (Open Graph)')),
                                Select::make('page.seoSetting.og_data.og:locale')
                                    ->options([
                                        'ru_Ru' => 'русский, Россия',
                                        'en_US' => 'английский, США',
                                    ])
                                    ->value(['website'])
                                    ->title(__('Язык (Open Graph)'))->hr(),
                            ])->widthColumns('repeat(2, 1fr)'),

                            Group::make([
                                Input::make('page.seoSetting.canonical_alternate.page_url')
                                    ->type('text')
                                    ->max(255)
                                    ->title(__('Url страницы (Canonical alternate)'))
                                    ->hr(),
                                Input::make('page.seoSetting.canonical_alternate.page_lang')
                                    ->type('text')
                                    ->max(255)
                                    ->title(__('Язык страницы (Canonical alternate)'))
                                    ->hr(),
                            ])->widthColumns('repeat(2, 1fr)'),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                        ];
                    }
                },
                'Информация о версии' => $this->page->is_draft_version ? new class ($this->siteSectionTypeRepository, $this->pageBuilderRepository) extends Rows {
                    protected string $targetPage = 'page';

                    public function __construct(
                        protected SiteSectionTypeRepository $siteSectionTypeRepository,
                        protected PageBuilderRepository     $pageBuilderRepository,
                    ) {
                    }

                    protected function fields(): iterable
                    {
                        return [
                            Input::make('page.version_data.title')
                                ->title(__('Заголовок')),
                            TextArea::make('page.version_data.description')
                                ->title(__('Описание')),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('updateVersionData')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                        ];
                    }
                } : null,
                'Публикация версии' => $this->page->is_draft_version ? new class ($this->siteSectionTypeRepository, $this->pageBuilderRepository) extends Rows {
                    protected string $targetPage = 'page';

                    public function __construct(
                        protected SiteSectionTypeRepository $siteSectionTypeRepository,
                        protected PageBuilderRepository     $pageBuilderRepository,
                    ) {
                    }

                    protected function fields(): iterable
                    {
                        return [
                            Switcher::make('page.publishSchedule.active')
                                ->sendTrueOrFalse()
                                ->title('Активировать отложенную публикацию')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),
                            DateTimer::make('page.publishSchedule.start_date')
                                ->title('Дата публикации')
                                ->format24hr()
                                ->enableTime()
                                ->placeholder('Укажите дату публикации')
                                ->help('Устанавливать время кратное 5 минутам')
                                ->required()
                                ->min(Carbon::now())
                                ->format('Y-m-d H:i'),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('savePublishSchedule')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                        ];
                    }
                } : null,
                'Версии' => $this->page->exists && !$this->page->is_draft_version ? new class () extends Table {
                    protected $target = 'versionItems';

                    /**
                     * @return array<Cell>
                     */
                    protected function columns(): iterable
                    {
                        return [
                            TD::make(__('Actions'))
                                ->align(TD::ALIGN_CENTER)
                                ->width('100px')
                                ->render(static fn (PageBuilder $page) => DropDown::make()
                                    ->icon('bs.three-dots-vertical')
                                    ->list([
                                        Link::make(__('Edit'))
                                            ->route('platform.systems.pages.main', ['page' => $page->getKey()])
                                            ->icon('bs.pencil'),
                                        Button::make(__('Delete'))
                                            ->icon('bs.trash3')
                                            ->confirm(__('Вы уверены что хотите удалить?'))
                                            ->method('remove', [
                                                'id' => $page->getKey(),
                                            ]),
                                    ])),
                            TD::make('version_data.version', 'Версия')
                                ->usingComponent(Number::class, decimals: 1)
                                ->align(TD::ALIGN_LEFT),
                            TD::make('version_data.title', 'Заголовок')->align(TD::ALIGN_LEFT),
                            TD::make('version_data.author', 'Автор')->align(TD::ALIGN_LEFT),
                            TD::make('updated_at', __('Обновлен'))
                                ->sort()
                                ->usingComponent(DateTimeSplit::class)
                                ->align(TD::ALIGN_RIGHT)
                                ->filter(DateRange::make()),
                            TD::make('created_at', __('Created'))
                                ->sort()
                                ->usingComponent(DateTimeSplit::class)
                                ->align(TD::ALIGN_RIGHT),
                        ];
                    }
                } : null,
                'История' => $this->historyItems?->isNotEmpty() ? new class () extends Table {
                    protected $target = 'historyItems';

                    /**
                     * @return array<Cell>
                     */
                    protected function columns(): iterable
                    {
                        return [
                            TD::make('user.email', 'User')->align(TD::ALIGN_LEFT),
                            TD::make('type', 'Type')->align(TD::ALIGN_LEFT),
                            TD::make('created_at', __('Created'))
                                ->usingComponent(DateTimeSplit::class)
                                ->align(TD::ALIGN_RIGHT),

                        ];
                    }
                } : null,
                'Скрипты' => $this->page->exists ? new PageBuilderScriptsListLayout($this->page) : null
            ]))->activeTab($this->activeTab())
        ];
    }

    /**
     * @throws Throwable
     */
    public function swap(): void
    {
        $res = $this->pageBuilderService->swap($this->page->getKey(), $this->page->getAttribute('copy_id'));

        if ($res) {
            Toast::success(__('Замена прошла успешно! Старая страница сохранена в версии!'));
            return;
        }

        Toast::error(__('Ошибка!'));
    }

    /**
     * @throws Throwable
     */
    public function save(PageBuilder $page, PageBuilderEditRequest $request): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($page, $request);
        $pageData = $request->collect('page')->except(['translation', 'seoSetting', 'version_data', 'publishSchedule'])->toArray();
        $translationData = $request->collect('page.translation')->toArray();
        $seoData = $request->collect('page.seoSetting')->toArray();
        $versionData = $request->collect('page.version_data')->toArray();
        $publishScheduleData = [];

        if (!empty($seoData['og_data']['og:image'])) {
            $seoData['og_data']['og:image'] = $this->fileService->replaceFileIdByHash($seoData['og_data']['og:image']);
        }

        if ($this->parentId !== null && $this->parent !== null) {
            $pageData['parent_id'] = $this->parentId;
            $pageData['site_section_type_id'] = $this->parent->site_section_type_id;
        }

        if (empty($pageData['url_pattern'])) {
            $pageData['url_pattern'] = '#';
        }

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->pageBuilderRepository,
                $page->id,
                $request->user()->id
            ),
            function () use ($page, $pageData, $translationData, $seoData, $versionData, $publishScheduleData) {
                $page = $this->pageBuilderRepository->saveFromPlatform($page, $pageData, $translationData, $seoData, $versionData, $publishScheduleData);

                Toast::info(__('Данные успешно сохранены'));

                return redirect()->route('platform.systems.pages.main', ['page' => $page]);
            }
        );
    }

    public function updateVersionData(PageBuilder $page, PageBuilderEditRequest $request): RedirectResponse
    {
        $versionData = $request->collect('page.version_data')->toArray();
        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->pageBuilderRepository,
                $page->id,
                $request->user()->id
            ),
            function () use ($page, $versionData) {
                $versionData = array_replace($page->version_data, $versionData);
                $page = $this->pageBuilderRepository->saveVersionData($page, $versionData);

                Toast::info(__('Данные успешно сохранены'));

                return redirect()->route('platform.systems.pages.main', ['page' => $page]);
            }
        );
    }

    public function savePublishSchedule(PageBuilder $page, PageBuilderEditRequest $request): RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($page, $request);

        $pageData = $request->collect('page')->except(['translation', 'seoSetting', 'version_data', 'publishSchedule'])->toArray();
        $translationData = $request->collect('page.translation')->toArray();
        $seoData = $request->collect('page.seoSetting')->toArray();
        $versionData = $request->collect('page.version_data')->toArray();
        $publishScheduleData = $request->collect('page.publishSchedule')->toArray();

        if ($publishScheduleData['start_date'] === null && (bool)$publishScheduleData['active'] === true) {
            Alert::error('Поле "Дата публикации" не должно быть пустым');

            return redirect()->route('platform.systems.pages.main', ['page' => $page]);
        }

        $publishScheduleData = $this->publishScheduleService->createPublishScheduleData($publishScheduleData, $page->id, PageBuilder::class);

        if (empty($publishScheduleData)) {
            return redirect()->route('platform.systems.pages.main', ['page' => $page]);
        }

        $page = $this->pageBuilderRepository->saveFromPlatform($page, $pageData, $translationData, $seoData, $versionData, $publishScheduleData);

        Toast::info(__('Данные успешно сохранены'));

        return redirect()->route('platform.systems.pages.main', ['page' => $page]);
    }

    public function remove(string $id, Request $request): ?RedirectResponse
    {
        return app(EventHistoryService::class)->send(
            new DeleteEvent($this->pageBuilderRepository, $id, $request->user()->id),
            function (callable $cancel) use ($id) {
                try {
                    $this->modelDeleter->deepDelete($this->pageBuilderRepository->find($id));
                    Toast::info('Удаление успешно');
                } catch (Throwable $_) {
                    $this->logger->error('Ошибка удаления страницы: '.$id.', '.$_->getMessage(), $_->getTrace());
                    Toast::error('Что-то пошло не так');
                    $cancel();
                }
                return null;
            }
        );
    }
}
