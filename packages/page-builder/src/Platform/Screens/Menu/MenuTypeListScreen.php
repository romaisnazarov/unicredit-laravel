<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Menu;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\Page\Builder\Model\Menu\MenuType;
use Tech\Page\Builder\Repositories\Menu\MenuTypeRepository;
use ReflectionException;

final class MenuTypeListScreen extends Screen
{
    public function __construct(
        protected MenuTypeRepository $repository,
        private PermissionService    $permissionService,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(): iterable
    {
        return [
            'items' => $this->repository->platformPaginate()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return 'Типы меню';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Создать')
                ->modalTitle('Создать')
                ->modal('modal')
                ->type(Color::PRIMARY)
                ->method('save')
                ->icon('bs.window')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    /**
     * @return \Orchid\Screen\Layout[]|string[]
     *
     * @throws ReflectionException
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('modal', Layout::rows([
                Input::make('item.title')
                    ->type('text')
                    ->max(255)
                    ->required()
                    ->title(__('Заголовок')),

                Switcher::make('item.active')
                    ->sendTrueOrFalse()
                    ->title(__('Активность'))
                    ->value(true)
                    ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),

                Switcher::make('item.enable_icons')
                    ->sendTrueOrFalse()
                    ->title(__('Активировать иконки'))
                    ->value(false)
                    ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),

                Switcher::make('item.enable_cnt_columns')
                    ->sendTrueOrFalse()
                    ->title(__('Задавать кол-во колонок'))
                    ->value(true),
            ]))
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::CONTENT_CREATE->value,PermissionType::CONTENT_UPDATE->value]))
                ->async('asyncGetData'),

            Layout::table('items', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(static fn (MenuType $item) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make('Элементы меню')
                                ->type(Color::WARNING)
                                ->route('platform.systems.menu.types.tree', [
                                    'type' => $item->id
                                ]),

                            ModalToggle::make(__('Edit'))
                                ->modalTitle(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : 'Просмотр')
                                ->name(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : 'Просмотр')
                                ->modal('modal')
                                ->method('save', [
                                    'item' => $item->id
                                ])
                                ->icon(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? 'bs.pencil' : 'bs.eye'),

                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->method('remove', [
                                    'item' => $item->id,
                                ])
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                        ])),

                TD::make('id', __('ID'))
                    ->cantHide(),

                TD::make('title', __('Title'))
                    ->cantHide(),

                TD::make('page_builders', __('Страница - Раздел'))
                    ->width(400)
                    ->render(fn (MenuType $menuType) => $this->getPagesForMenuType($menuType)),

                TD::make('updated_at', __('Last edit'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),
                TD::make('created_at', __('Created at'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),
            ])
        ];
    }

    private function getPagesForMenuType(MenuType $menuType): string
    {
        $menuType->loadMissing([
            'page_builders.page.translations',
            'page_builders.page.sectionType.translations',
        ]);

        $pages = $menuType->page_builders
            ->map(static fn ($builder) => $builder->page)
            ->filter()
            ->map(static function ($page) {
                $pageTitle = $page->translations
                    ->firstWhere('locale', 'ru')?->title;

                $sectionTitle = $page->sectionType?->translations
                    ->firstWhere('locale', 'ru')?->title;

                if (!$pageTitle) {
                    return null;
                }

                return $sectionTitle
                    ? "{$pageTitle} - {$sectionTitle}"
                    : $pageTitle;
            })
            ->filter()
            ->unique()
            ->values();

        if ($pages->isEmpty()) {
            return '——';
        }

        return $pages->join(',<br> ');
    }

    /**
     * @return array<string, mixed>
     */
    public function asyncGetData(MenuType $item): array
    {
        return [
            'item' => $item
        ];
    }

    public function save(Request $request, MenuType $item): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($item, $request);

        $itemData = $request->collect('item')->toArray();

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->id,
                $request->user()->id
            ),
            function () use ($item, $itemData) {
                $this->repository->saveFromPlatform($item, $itemData);

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }

    public function remove(string $item, Request $request): ?RedirectResponse
    {
        return app(EventHistoryService::class)->send(
            new DeleteEvent(
                $this->repository,
                $item,
                $request->user()->id
            ),
            function ($cancel) use ($item) {
                $res = $this->repository->delete($item);

                if ($res) {
                    Toast::info('Удаление успешно');
                    return null;
                }

                Toast::warning('Что-то пошло не так');
                $cancel();
                return null;
            }
        );
    }
}
