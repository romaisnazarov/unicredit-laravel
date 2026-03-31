<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Menu;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Model\History;
use Tech\History\Repositories\HistoryRepository;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\Icons\Models\Icon;
use Tech\Icons\Orchid\Screens\Fields\IconSelect;
use Tech\Page\Builder\Model\Menu\Menu;
use Tech\Page\Builder\Repositories\Menu\MenuRepository;
use Tech\Page\Builder\Repositories\Menu\MenuTypeRepository;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;
use Tech\Page\Builder\Services\PageBuilderService;
use Throwable;

final class MenuEditScreen extends Screen
{
    public ?string $typeId = null;

    public ?string $parentId = null;

    public ?Menu $item = null;

    public bool $isEnableIcons = false;

    public bool $isEnableCntColumns = false;

    /** @var LengthAwarePaginator<History>|null */
    public ?LengthAwarePaginator $historyItems = null;

    public function __construct(
        protected MenuRepository $repository,
        protected HistoryRepository $historyRepository,
        protected MenuTypeRepository $typeRepository,
        protected PageBuilderService $pageBuilderService,
        protected PageBuilderRepository $pageBuilderRepository
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(string $type, ?string $menu = null, ?string $parentId = null): iterable
    {
        $locale = app()->getLocale();

        $item = $menu ? $this->repository->findFirstByIdTypeId($menu, $type) : null;
        $menuType = $this->typeRepository->findById($type);

        return [
            'typeId' => $type,
            'item' => $item,
            'parentId' => $parentId,
            'historyItems' => $item?->exists
                ? $this->historyRepository->getPlatformPaginationByEntity(
                    $item->id,
                    $this->repository->getEntityName(),
                    $locale
                )
                : null,
            'isEnableIcons' => $menuType->getAttribute('enable_icons'),
            'isEnableCntColumns' => $menuType->getAttribute('enable_cnt_columns'),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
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
                'Основное' => new class ($this->pageBuilderService, $this->pageBuilderRepository, $this->item) extends Rows {
                    public function __construct(
                        protected PageBuilderService $pageBuilderService,
                        protected PageBuilderRepository $pageBuilderRepository,
                        protected ?Menu $item
                    ) {
                    }

                    protected function fields(): iterable
                    {
                        $isEnableIcons = $this->query->get('isEnableIcons', false);
                        $isEnableCntColumns = $this->query->get('isEnableCntColumns', false);

                        $linksForMap = $this->pageBuilderService->getPathToRoutes();

                        $parentId = $this->item?->parent_id;
                        $cntColumns = $this->item?->cnt_columns ?? 4;

                        $links = $this->pageBuilderService->getLinksForPageMenuMapping($linksForMap);
                        $pageOptions = $this->pageBuilderService->getPageOptionsForMenu($links);

                        return [
                            Input::make('item.translation.locale')
                                ->title(__('Locale'))
                                ->value(app()->getLocale())
                                ->readonly(),

                            Input::make('item.translation.title')
                                ->type('text')
                                ->max(255)
                                ->required()
                                ->title(__('Заголовок'))
                                ->hr(),

                            Switcher::make('item.active')
                                ->sendTrueOrFalse()
                                ->title(__('Активность'))
                                ->value(true)
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value))
                                ->hr(),

                            Group::make([
                                Select::make('item.page_builder_id')
                                    ->title(__('Страница'))
                                    ->help('Выбрав страницу - автоматически заполнится ссылка и связь со страницей')
                                    ->options($pageOptions->toArray())
                                    ->empty('Не указана')
                                    ->value($this->item?->page_builder_id),

                                Input::make('item.url')
                                    ->title(__('Ссылка'))
                                    ->help('Ссылка на внешний сайт должна начинаться с http:// или https://')
                                    ->required(),
                            ])->widthColumns('repeat(2, 1fr)'),

                            Switcher::make('item.is_link')
                                ->sendTrueOrFalse()
                                ->title('Ссылка?')
                                ->value(true),

                            Switcher::make('item.target_blank')
                                ->sendTrueOrFalse()
                                ->title('В новой вкладке?')
                                ->value(true)
                                ->hr(),

                            Input::make('item.sort')
                                ->type('number')
                                ->title(__('Сортировка'))
                                ->value(500)->hr(),

                            Input::make('item.cnt_columns')
                                ->type('number')
                                ->title('Кол-во колонок')
                                ->value(4)
                                ->canSee($isEnableCntColumns && $parentId === null)
                                ->hr(),

                            Input::make('item.in_column')
                                ->type('number')
                                ->max($cntColumns)
                                ->title('В колонку №')
                                ->canSee($parentId !== null)
                                ->hr(),

                            Switcher::make('item.is_bold')
                                ->sendTrueOrFalse()
                                ->title('Жирный шрифт?')
                                ->value(true)
                                ->hr(),

                            IconSelect::make('item.icon')
                                ->fromModel(Icon::class, 'name', 'slug')
                                ->title('Иконка')
                                ->empty('Не выбрана')
                                ->canSee($isEnableIcons)
                                ->hr(),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
                        ];
                    }
                },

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
            ])),
        ];
    }

    public function save(Menu $menu, Request $request): ?RedirectResponse
    {
        $itemData = $request->collect('item')->except(['translation', 'user.email'])->toArray();
        $translationData = $request->collect('item.translation')->toArray();

        if (!empty($itemData['page_builder_id'])) {
            $pageBuilder = $this->pageBuilderService->withCache()->findById($itemData['page_builder_id'], app()->getLocale());
            if ($pageBuilder) {
                if ($pageBuilder->checkIsVersion()) {
                    $mainPageId = $pageBuilder->copy_id ?? $pageBuilder->id;
                    $mainPage = $this->pageBuilderService->withCache()->findById($mainPageId, app()->getLocale());
                    if ($mainPage && !$mainPage->checkIsVersion()) {
                        $pageBuilder = $mainPage;
                    } else {
                        Toast::info(__('Выбрана версия страницы. Пожалуйста, выберите основную страницу'));
                        return redirect()->back();
                    }
                }

                $itemData['page_builder_id'] = $pageBuilder->id;

                $pageUrl = $this->pageBuilderService->getPathByPageId($pageBuilder->id);
                if ($pageUrl) {
                    $itemData['url'] = $pageUrl;
                }
            }
        } else {
            if (!empty($itemData['page'])) {
                $itemData['url'] = $itemData['page'];
            }
            unset($itemData['page']);
        }

        if (!empty($itemData['url']) && is_string($itemData['url'])) {
            $itemData['url'] = $this->normalizeUrl($itemData['url']);
        }

        if ($this->parentId && $this->parentId !== $menu->getKey()) {
            $itemData['parent_id'] = $this->parentId;
        }

        if ($this->typeId) {
            $itemData['menu_type_id'] = $this->typeId;
        }

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $menu->id,
                $request->user()->id
            ),
            function () use ($menu, $itemData, $translationData) {
                $menu = $this->repository->saveFromPlatform($menu, $itemData, $translationData);
                if ($menu->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.menu.types.tree.edit', [
                        'type' => $this->typeId,
                        'parentId' => $this->parentId,
                        'menu' => $menu,
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }

    private function normalizeUrl(string $url): string
    {
        if (preg_match('/^https?:\/\//', $url)) {
            $parsedUrl = parse_url($url);

            if ($parsedUrl === false || empty($parsedUrl['host'])) {
                return $url;
            }

            $host = mb_strtolower($parsedUrl['host']);
            $path = $parsedUrl['path'] ?? '/';
            $query = !empty($parsedUrl['query']) ? '?'.$parsedUrl['query'] : '';
            $fragment = !empty($parsedUrl['fragment']) ? '#'.$parsedUrl['fragment'] : '';

            $appUrl = config('app.url');
            if (empty($appUrl)) {
                try {
                    $appUrl = request()->getSchemeAndHttpHost();
                } catch (Throwable) {
                    return $url;
                }
            }

            $appParsedUrl = parse_url($appUrl);
            if ($appParsedUrl === false || empty($appParsedUrl['host'])) {
                return $url;
            }

            $appHost = mb_strtolower($appParsedUrl['host']);

            $normalizeHost = static fn (string $h): string => preg_replace('/^www\./', '', $h);
            $normalizedHost = $normalizeHost($host);
            $normalizedAppHost = $normalizeHost($appHost);

            if ($normalizedHost === $normalizedAppHost || $host === $appHost) {
                return $path.$query.$fragment;
            }

            return $url;
        }

        if (str_starts_with($url, '/')) {
            return $url;
        }

        return '/'.$url;
    }
}
