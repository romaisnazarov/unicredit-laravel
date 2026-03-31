<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Menu;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\Page\Builder\Model\Menu\Menu;
use Tech\Page\Builder\Repositories\Menu\MenuRepository;
use Tech\Page\Builder\Repositories\Menu\MenuTypeRepository;
use Tech\Page\Builder\Services\Menu\MenuCloneService;
use Throwable;
use Exception;

final class MenuListScreen extends Screen
{
    public ?Menu $parent = null;
    /** @var Collection<int, Menu>|null */
    public ?Collection $items = null;
    public ?string $parentId = null;
    public ?string $typeId = null;

    public function __construct(
        protected MenuRepository $repository,
        protected MenuTypeRepository $menuTypeRepository,
        protected MenuCloneService $menuCloneService
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(string $type, ?string $parentId = null): iterable
    {
        //$this->parentId = $parentId;

        return [
            'typeId' => $type,
            'parentId' => $parentId,
            'parent' => $parentId ? $this->repository->findFirstByIdTypeId($parentId, $type) : null,
            'items' => $this->repository->getByParentIdTypeId($parentId ?: null, $type),
        ];
    }


    public function name(): string
    {
        if ($this->parent?->translation_or_default === null) {
            return 'Элементы меню';
        }

        return sprintf('Список для "%s"', $this->parent->translation_or_default->title);
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return array_filter([
            $this->parentId > 0 ? Link::make('Вернуться')
                ->route('platform.systems.menu.types.tree', [
                    'type' => $this->typeId,
                    'parentId' => null
                ])
                ->type(Color::DARK) : null,

            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.menu.types.tree.create', [
                    'type' => $this->typeId,
                    'parentId' => $this->parentId
                ])
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ]);
    }

    /**
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('cloneMenuModal', Layout::rows([
                Select::make('target_menu_type_id')
                    ->title('Выберите тип меню для клонирования')
                    ->options(fn () => $this->menuTypeRepository->getAll(['id', 'title'])->pluck('title', 'id'))
                    ->required()
                    ->help('Меню будет скопировано в выбранный тип меню'),

                Switcher::make('clone_with_children')
                    ->sendTrueOrFalse()
                    ->title('Копировать с дочерними элементами')
                    ->value(true)
                    ->help('Если включено, будут скопированы все дочерние элементы меню'),
            ]))
                ->title('Клонировать меню')
                ->applyButton('Клонировать')
                ->closeButton('Отмена')
                ->async('asyncGetCloneMenuData')
                ->method('cloneMenu'),

            new class ($this->parentId) extends Table {
                protected $target = 'items';

                public function __construct(protected ?string $parentId)
                {
                }

                /**
                 * @return array<Cell>
                 */
                protected function columns(): iterable
                {
                    $editTitle = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : 'Просмотр';
                    $editIcon = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

                    return [
                        TD::make(__('Actions'))
                            ->align(TD::ALIGN_CENTER)
                            ->width('100px')
                            ->render(static fn (Menu $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    Link::make('Дочерние элементы')
                                        ->type(Color::WARNING)
                                        ->route('platform.systems.menu.types.tree', [
                                            'parentId' => $item->id,
                                            'type' => $item->getAttribute('menu_type_id')
                                        ]),
                                    Link::make(__('Edit'))
                                        ->name($editTitle)
                                        ->route('platform.systems.menu.types.tree.edit', [
                                            'type' => $item->getAttribute('menu_type_id'),
                                            'menu' => $item,
                                            'parentId' => $item->id
                                        ])
                                        ->icon($editIcon),

                                    ModalToggle::make('Клонировать')
                                        ->icon('bs.copy')
                                        ->modal('cloneMenuModal')
                                        ->method('cloneMenu', [
                                            'menu_id' => $item->id,
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),

                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'id' => $item->id,
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
                                ])),
                        TD::make('id', 'ID'),
                        TD::make('title', 'Заголовок')
                            ->render(static fn (Menu $item) => Link::make($item->translation_or_default?->title)),
                        TD::make('active', __('Активность'))
                            ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен'),
                        TD::make('sort', 'Сортировка'),
                        TD::make('in_column', 'В колонке №')
                            ->canSee($this->parentId && $this->parentId !== null),
                        TD::make('url', 'Url')
                            ->canSee($this->parentId && $this->parentId !== null),
                        TD::make('created_at', __('Created'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),

                        TD::make('updated_at', __('Last edit'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),

                    ];
                }
            }
        ];
    }

    public function remove(string $id, Request $request): ?RedirectResponse
    {
        return app(EventHistoryService::class)->send(
            new DeleteEvent($this->repository, $id, $request->user()->id),
            function (callable $cancel) use ($id) {
                $res = $this->repository->delete($id);
                if ($res) {
                    Toast::info('Удаление успешно');
                    return null;
                }

                Toast::error('Что-то пошло не так');
                $cancel();
                return null;
            }
        );
    }

    /**
     * Асинхронная загрузка данных для модалки клонирования.
     *
     * @return array<string, mixed>
     */
    public function asyncGetCloneMenuData(Request $request): array
    {
        $menu_id = $request->input('menu_id');

        return [
            'menu_id' => $menu_id,
        ];
    }

    /**
     * Клонирует меню в другой тип меню.
     *
     * @throws Throwable
     */
    public function cloneMenu(Request $request): ?RedirectResponse
    {
        $request->validate([
            'menu_id' => 'required|uuid|exists:menus,id',
            'target_menu_type_id' => 'required|uuid|exists:menu_types,id',
            'clone_with_children' => 'boolean',
        ]);

        $menuId = $request->input('menu_id');
        $targetMenuTypeId = $request->input('target_menu_type_id');
        $cloneWithChildren = $request->boolean('clone_with_children', true);

        try {
            $sourceMenu = Menu::query()
                ->where('id', $menuId)
                ->firstOrFail();

            if ($cloneWithChildren) {
                $clonedMenu = $this->menuCloneService->cloneMenuTree($sourceMenu, $targetMenuTypeId);
                Toast::success(sprintf(
                    'Меню "%s" и все дочерние элементы успешно скопированы',
                    $sourceMenu->translation_or_default?->title ?? 'Меню'
                ));
            } else {
                $clonedMenu = $this->menuCloneService->cloneMenuItem($sourceMenu, $targetMenuTypeId);
                Toast::success(sprintf(
                    'Меню "%s" успешно скопировано',
                    $sourceMenu->translation_or_default?->title ?? 'Меню'
                ));
            }

            return redirect()->route('platform.systems.menu.types.tree', [
                'type' => $targetMenuTypeId,
                'parentId' => null,
            ]);
        } catch (Exception $e) {
            Toast::error('Ошибка при клонировании меню: '.$e->getMessage());
            return null;
        }
    }
}
