<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\News;

use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use JsonException;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Platform\Fields\EditorBlock\BlockMapperRegistry;
use Tech\MainKernel\Platform\Fields\EditorJs;
use Tech\MainKernel\Platform\Fields\Slug;
use Tech\MainKernel\Platform\Fields\Tools\AnchorTool;
use Tech\MainKernel\Platform\Fields\Tools\CustomTableTool;
use Tech\MainKernel\Platform\Fields\Tools\DelimiterTool;
use Tech\MainKernel\Platform\Fields\Tools\EmbedRutubeTool;
use Tech\MainKernel\Platform\Fields\Tools\EmbedTool;
use Tech\MainKernel\Platform\Fields\Tools\EmbedVkTool;
use Tech\MainKernel\Platform\Fields\Tools\HeaderTool;
use Tech\MainKernel\Platform\Fields\Tools\InlineDocumentTool;
use Tech\MainKernel\Platform\Fields\Tools\ListTool;
use Tech\MainKernel\Platform\Fields\Tools\MarkerTool;
use Tech\MainKernel\Platform\Fields\Tools\NumberedListTool;
use Tech\MainKernel\Platform\Fields\Tools\QuoteTool;
use Tech\MainKernel\Platform\Fields\Tools\ResponsiveGalleryTool;
use Tech\MainKernel\Platform\Fields\Tools\ResponsiveImageTool;
use Tech\MainKernel\Platform\Fields\Tools\StrikethroughTool;
use Tech\MainKernel\Platform\Fields\Tools\SubscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\SuperscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\TooltipTool;
use Tech\MainKernel\Platform\Fields\Tools\UnderlineTool;
use Tech\MainKernel\Platform\Fields\Tools\UnorderedListTool;
use Tech\MainKernel\Platform\Fields\Tools\VideoPosterTool;
use Tech\MainKernel\Platform\Fields\Tools\WarningTool;
use Tech\MainKernel\Services\FileService;
use Tech\MainKernel\Jobs\News\NewsSearchIndexJob;
use Tech\Page\Builder\Enums\SeoContentType;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Models\News\NewsTag;
use Tech\Various\Content\Models\News\NewsTranslation;
use Tech\Various\Content\Repositories\News\NewsRepository;
use Str;
use Tech\Various\Content\Services\Editor\EditorService;
use Tech\Various\Content\Services\News\NewsSearchService;
use Tech\Various\Content\Services\News\NewsService;

final class NewsEditScreen extends Screen
{
    public ?News $item = null;

    public function __construct(
        protected NewsRepository           $repository,
        private readonly NewsService       $service,
        protected NewsSearchService        $searchService,
        protected BlockMapperRegistry      $blockMapperRegistry,
        protected FileService              $fileService,
        private readonly EditorService     $editorService,
        private readonly PermissionService $permissionService,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(?News $news = null): iterable
    {
        return [
            'item' => $news ? $this->repository->findForPlatformEdit($news) : null,
            'item.seoSetting.og_data.og:image' => !empty($news->seoSetting?->og_data['og:image'])
                ? $this->fileService->replaceFileHashById($news->seoSetting->og_data['og:image'])
                : null,
        ];
    }

    public function name(): string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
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
                ->canSee(
                    $this->item?->exists
                        ? Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)
                        : Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)
                )
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::tabs([
                'Основное' => new class () extends Rows {
                    protected string $newsItem = 'item';

                    protected function fields(): iterable
                    {
                        $item = $this->query->get($this->newsItem);

                        return [
                            Input::make('item.translation.locale')
                                ->title(__('Locale'))
                                ->value(app()->getLocale())
                                ->readonly(),
                            Input::make('item.translation.title')
                                ->type('text')
                                ->max(255)
                                ->required()
                                ->title(__('Заголовок')),

                            Slug::make('item.slug')
                                ->target('item.translation.title')
                                ->title(__('Url Pattern'))
                                ->watch(!$item?->exists),

                            Input::make('item.sort')
                                ->type('number')
                                ->title(__('Сортировка'))
                                ->value(500),

                            Switcher::make('item.active')
                                ->sendTrueOrFalse()
                                ->title(__('Активность'))
                                ->value(true)
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),

                            Select::make('item.tags.')
                                ->title('Теги')
                                ->fromQuery(NewsTag::query()->with('tod'), 'title')
                                ->multiple(),

                            DateTimer::make('item.translation.date')
                                ->title('Дата новости')
                                ->altFormat('d.m.Y H:i')
                                ->allowInput()
                                ->allowEmpty()
                                ->enableTime()
                                ->value(now())
                                ->placeholder(date('d.m.Y H:i')),

                            TextArea::make('item.translation.short_description')
                                ->rows(4)
                                ->title(__('Краткое описание')),

                            Quill::make('item.translation.description')
                                ->title(__('Описание')),

                            Group::make([
                                Upload::make('item.translation.attachments')
                                    ->groups(NewsTranslation::pictureGroup(BreakpointEnum::XXL))
                                    ->title(NewsTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                                    ->maxFiles(1),

                                Upload::make('item.translation.attachments')
                                    ->groups(NewsTranslation::pictureGroup(BreakpointEnum::LG))
                                    ->title(NewsTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                                    ->maxFiles(1),

                                Upload::make('item.translation.attachments')
                                    ->groups(NewsTranslation::pictureGroup(BreakpointEnum::XS))
                                    ->title(NewsTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
                                    ->maxFiles(1),
                            ]),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                        ];
                    }
                },
                'Настройки Seo' => new class ($this->repository, $this->service) extends Rows {
                    protected string $newsItem = 'item';

                    public function __construct(
                        protected NewsRepository $newsRepository,
                        private NewsService $newsService,
                    ) {
                    }

                    protected function fields(): iterable
                    {
                        /**
                         * @var News $page
                         * */
                        $item = $this->query->get($this->newsItem);
                        $pictureId = $item?->tod?->attachment?->first()?->id;

                        return [
                            Input::make('item.seoSetting.page_title')
                                ->type('text')
                                ->max(255)
                                ->value($item->translation?->title)
                                ->title(__('Заголовок'))
                                ->hr(),
                            Switcher::make('item.seoSetting.redirect')
                                ->sendTrueOrFalse()
                                ->title(__('Включить редирект')),
                            Select::make('item.seoSetting.redirect_page_builder_id')
                                ->title('Страница для редиректа')
                                ->options($this->newsRepository->getAllRecords()->pluck('translation_or_default.title', 'id'))
                                ->value($this->query['redirect_page_builder_id'])
                                ->empty('Не указана')
                                ->help(__('Заполняется если появилась новая версия страницы'))
                                ->hr(),

                            Switcher::make('item.seoSetting.noindex')
                                ->sendTrueOrFalse()
                                ->title(__('noindex')),
                            Switcher::make('item.seoSetting.nofollow')
                                ->sendTrueOrFalse()
                                ->title(__('nofollow'))
                                ->hr(),

                            Input::make('item.seoSetting.meta_data.meta_title')
                                ->type('text')
                                ->max(255)
                                ->title(__('Заголовок (meta)')),
                            Input::make('item.seoSetting.meta_data.meta_keywords')
                                ->type('text')
                                ->max(255)
                                ->title(__('Ключевые слова (meta)')),
                            TextArea::make('item.seoSetting.meta_data.meta_description')
                                ->max(255)
                                ->rows(8)
                                ->title(__('Описание (meta)'))
                                ->hr(),

                            Group::make([
                                Input::make('item.seoSetting.og_data.og:title')
                                    ->type('text')
                                    ->min(60)
                                    ->max(100)
                                    ->title(__('Заголовок (Open Graph)'))
                                    ->value($item->translation?->title),
                                Input::make('page.seoSetting.og_data.og:url')
                                    ->title(__('URL страницы (Open Graph)'))
                                    ->value($this->newsService->getPathBySlug($item?->slug)),
                                TextArea::make('item.seoSetting.og_data.og:description')
                                    ->rows(8)
                                    ->max(200)
                                    ->title(__('Описание (Open Graph)'))
                                    ->value($item->seoSetting?->meta_data['meta_description']),
                                // todo вопрос по данным для авто заполнения
                                Upload::make('item.seoSetting.og_data.og:image')
                                    ->maxFileSize(1)
                                    ->maxFiles(1)
                                    ->value($pictureId)
                                    ->title(__('Изображение (Open Graph)')),
                                Select::make('item.seoSetting.og_data.og:type')
                                    ->fromEnum(SeoContentType::class, 'name')
                                    ->value(SeoContentType::default())
                                    ->title(__('Тип контента (Open Graph)')),
                                Input::make('item.seoSetting.og_data.og:site_name')
                                    ->type('text')
                                    ->max(255)
                                    ->title(__('Название сайта (Open Graph)'))
                                    ->value(config('app.name')),
                                Select::make('item.seoSetting.og_data.og:locale')
                                    ->options([
                                        'ru_Ru' => 'русский, Россия',
                                        'en_US' => 'английский, США',
                                    ])
                                    ->value(['website'])
                                    ->title(__('Язык (Open Graph)'))
                                    ->hr(),
                            ])->widthColumns('repeat(2, 1fr)'),

                            Group::make([
                                Input::make('item.seoSetting.canonical_alternate.page_url')
                                    ->type('text')
                                    ->max(255)
                                    ->title(__('Url страницы (Canonical alternate)')),
                                Input::make('item.seoSetting.canonical_alternate.page_lang')
                                    ->type('text')
                                    ->max(255)
                                    ->title(__('Язык страницы (Canonical alternate)')),
                            ])->widthColumns('repeat(2, 1fr)'),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                        ];
                    }
                },
                'Контент' => new class (
                    $this->blockMapperRegistry,
                    $this->fileService,
                    $this->editorService
                ) extends Rows {
                    public function __construct(
                        protected BlockMapperRegistry    $blockMapperRegistry,
                        protected FileService            $fileService,
                        protected readonly EditorService $editorService
                    ) {
                    }

                    protected function fields(): iterable
                    {
                        return [
                            Group::make([
                                Upload::make('item.translation.attachments')
                                    ->groups(NewsTranslation::pictureDetailGroup(BreakpointEnum::XXL))
                                    ->title('Детальное изображение - '.NewsTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                                    ->maxFiles(1),

                                Upload::make('item.translation.attachments')
                                    ->groups(NewsTranslation::pictureDetailGroup(BreakpointEnum::LG))
                                    ->title('Детальное изображение - '.NewsTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                                    ->maxFiles(1),
                                Upload::make('item.translation.attachments')
                                    ->groups(NewsTranslation::pictureDetailGroup(BreakpointEnum::XS))
                                    ->title('Детальное изображение - '.NewsTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
                                    ->maxFiles(1)
                            ]),

                            EditorJs::make('item.translation.content')
                                ->title('Редактор текста')
                                ->tools([
                                    new HeaderTool(),
                                    new ListTool(),
                                    new QuoteTool(),
                                    new VideoPosterTool(),
                                    new ResponsiveImageTool([
                                        'groupOptions' => $this->editorService->breakpointsNews()
                                    ]),
                                    new ResponsiveGalleryTool([
                                        'groupOptions' => $this->editorService->breakpoints()
                                    ]),
                                    new DelimiterTool(),
                                    new EmbedTool(),
                                    new WarningTool(),
                                    new MarkerTool(),
                                    new InlineDocumentTool(),
                                    new CustomTableTool(),
                                    new UnderlineTool(),
                                    new StrikethroughTool(),
                                    new SubscriptTool(),
                                    new SuperscriptTool(),
                                    new AnchorTool(),
                                    new TooltipTool(),
                                    new NumberedListTool(),
                                    new UnorderedListTool(),
                                    new EmbedRutubeTool(),
                                    new EmbedVkTool(),
                                ])
                                ->value(
                                    fn (string|array $item) => $this->editorService->prepareFilesForEditor($item)
                                ),
                        ];
                    }
                },
            ])
        ];
    }

    public function save(News $news, Request $request): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($news, $request);

        $item = $news;
        $itemData = $request->collect('item')->except('seoSetting');
        $seoData = $request->collect('item.seoSetting')->toArray();
        if (!empty($seoData['og_data']['og:image'])) {
            $seoData['og_data']['og:image'] = $this->fileService->replaceFileIdByHash($seoData['og_data']['og:image']);
        }

        $this->preSave($itemData);

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->id,
                $request->user()->id,
            ),
            function () use ($item, $itemData, $seoData) {
                $item = $this->repository->saveFromPlatform($item, $itemData, $seoData);
                NewsSearchIndexJob::dispatch($item->refresh());
                if ($item->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.news.list', [
                        'news' => $item->id
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }

    protected function preSave(Collection $itemData): void
    {
        $translation = $itemData->get('translation');

        if (empty($itemData->get('slug'))) {
            $itemData->put('slug', Str::slug($translation['title']));
        }

        if (!empty($translation['content']) && is_string($translation['content'])) {
            $this->preparePlatform($translation);
            $itemData->put('translation', $translation);
        }
    }

    protected function preparePlatform(?array &$translation): void
    {
        if (empty($translation['content'])) {
            return;
        }

        if (is_array($translation['content'])) {
            $editorContent = $translation['content'];
        } elseif (is_string($translation['content'])) {
            try {
                $editorContent = json_decode($translation['content'], true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                Log::error('Ошибка декодирования JSON контента '.$e->getMessage());
                return;
            }
        } else {
            return;
        }

        if (!isset($editorContent['blocks']) || !is_array($editorContent['blocks'])) {
            return;
        }

        $fileIds = $this->blockMapperRegistry->extractIds($editorContent['blocks']);

        if (!empty($fileIds)) {
            try {
                $filesHashMap = $this->fileService->getFilesHashMapById($fileIds);

                $this->blockMapperRegistry->replaceIdsWithHashes($editorContent['blocks'], $filesHashMap);

                $translation['content'] = $editorContent;
            } catch (Exception $e) {
                Log::error('Ошибка замены ID файлов на хеши '.$e->getMessage());
            }
        }
    }
}
