<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Information;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Repository;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Various\Content\Enums\Classes\BreakpointType;
use Tech\Various\Content\Enums\InformationItemType;
use Tech\Various\Content\Enums\TabsType;
use Tech\Various\Content\Filters\InformationItemFilter;
use Tech\Various\Content\Models\Information\Information;
use Tech\Various\Content\Models\Information\InformationItem;
use Tech\Various\Content\Models\Information\InformationTabSort;
use Tech\Various\Content\Repositories\Information\InformationItemRepository;
use Tech\Various\Content\Repositories\Information\InformationRepository;
use Tech\Various\Content\Repositories\Information\InformationTabRepository;
use Tech\Various\Content\Repositories\Information\InformationTabSortRepository;
use Throwable;

class InformationEditScreen extends Screen
{
    public ?Information $item = null;
    public ?Collection $information_sorts = null;
    public ?Collection $information_items = null;

    public function __construct(
        protected InformationRepository        $repository,
        protected InformationTabRepository     $tabRepository,
        protected InformationTabSortRepository $tabSortRepository,
        protected InformationItemRepository    $informationItemRepository,
    ) {
    }

    public function query(Information $information): iterable
    {
        $informationItems = null;
        $informationSorts = $information->exists ? $this->tabSortRepository->getByInformationId($information->getKey()) : null;

        if ($informationSorts?->isNotEmpty()) {
            $filter = app()->make(InformationItemFilter::class, [
                'queryParams' => [
                    InformationItemFilter::INFORMATION_ID => $information->getKey(),
                    InformationItemFilter::INFORMATION_TAB_ID => $informationSorts->pluck('information_tab_id')->toArray(),
                ]
            ]);

            $informationItems = $this->informationItemRepository->getByFilter($filter);
        }

        return [
            'item' => $information,
            'information_sorts' => $informationSorts,
            'information_items' => $informationItems,
        ];
    }

    public function name(): ?string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
    }

    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить контент в таб')
                ->modalTitle('Добавление контента')
                ->modal('modalAddTabItem')
                ->type(Color::LIGHT)
                ->method('saveAddTabItem')
                ->canSee(
                    $this->item?->exists && $this?->information_sorts?->isNotEmpty() &&
                $this->item?->exists ? Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value) :
                    Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)
                ),
            ModalToggle::make('Добавить таб')
                ->modalTitle('Новый таб')
                ->modal('modalAddTab')
                ->type(Color::PRIMARY)
                ->method('saveAddTab')
                ->icon('bs.window')
                ->canSee(
                    (bool)$this->item?->exists &&
                $this->item?->exists ? Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value) :
                    Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)
                ),
            Link::make('Список доступных табов')
                ->route('platform.systems.information.tab.list')
                ->target('_blank')
                ->icon('bs.list'),
        ];
    }

    public function layout(): iterable
    {
        $formItemList = $this->information_sorts?->map(static function ($tabSort) {
            return new class ($tabSort) extends Sortable {
                public function __construct(protected InformationTabSort $tabSort)
                {
                }

                public function build(Repository $repository)
                {
                    $this->target = $this->tabSort->id;
                    $this->title = $this->tabSort->tab->tod->title;
                    $repository->set(
                        $this->target,
                        $repository->getContent('information_items')?->where('information_tab_id', $this->tabSort->information_tab_id)
                    );
                    return parent::build($repository);
                }

                protected function columns(): iterable
                {
                    $editTitle = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : 'Просмотр';
                    $editIcon = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

                    return [

                        Sight::make('preview')->render(static function (InformationItem $item) {
                            $class = InformationItemType::tryFrom($item->type)?->typeClass();
                            $initClass = app($class)->setItem($item);
                            return $initClass?->previewContentPlatform();
                        }),
                        Sight::make('type')->render(static fn (InformationItem $item) => $item->type ? InformationItemType::from($item->type)->name() : ''),
                        Sight::make('active')->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен'),
                        Sight::make()
                            ->render(
                                static fn (InformationItem $item) => Button::make('Удалить')
                                    ->confirm('Вы уверены что хотите удалить?')
                                    ->method('deleteInformationItem', ['item' => $item->getKey()])
                            )
                            ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                        Sight::make()
                            ->render(
                                static fn (InformationItem $item) => Link::make('Редактировать')
                                    ->route('platform.systems.information.item.edit', [
                                        'informationItem' => $item->getKey(),
                                    ])
                            )
                            ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value))
                    ];
                }
            };
        });
        return [
            Layout::modal('modalAddTab', Layout::rows([
                Select::make('information_tab_id')
                    ->title('Выбор таба для добавления')
                    ->options($this->tabRepository?->getAll()->pluck('tod.title', 'id')),
            ]))
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::CONTENT_CREATE->value,PermissionType::CONTENT_UPDATE->value])),

            Layout::modal('modalAddTabItem', Layout::rows([
                Select::make('item.information_tab_id')
                    ->title('Выбор таба для добавления')
                    ->options($this->information_sorts?->pluck('tab.tod.title', 'tab.id'))
                    ->canSee((bool)$this->information_sorts?->isNotEmpty()),
                Select::make('item.type')
                    ->title('Тип контента')
                    ->fromEnum(InformationItemType::class, 'name')
            ]))
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::CONTENT_CREATE->value,PermissionType::CONTENT_UPDATE->value])),

            Layout::tabs([
                'Основное' => Layout::split([
                    [
                        new class () extends Rows {
                            protected function fields(): iterable
                            {
                                return [
                                    Input::make('item.title')
                                        ->type('text')
                                        ->max(255)
                                        ->required()
                                        ->title(__('Название')),
                                    Select::make('item.tab_mobile_type')
                                        ->title(BreakpointType::XS->optionsTitle('Расположение табов'))
                                        ->fromEnum(TabsType::class, 'name'),
                                ];
                            }
                        },
                        new class ($this->item) extends Rows {
                            public function __construct(protected ?Information $item)
                            {
                            }

                            protected function fields(): iterable
                            {
                                return [

                                    /* Group::make([ //todo
                                        Input::make('item.tab_count')
                                            ->type('number')
                                            ->title(__('Количество'))->help('Устанавливается для сокрытия остальных табов под общий заголовок'),
                                    ]),*/

                                    Button::make(__('Save'))
                                        ->type(Color::BASIC)
                                        ->icon('bs.check-circle')
                                        ->method('save', [
                                            'information_id' => $this->item?->getKey(),
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                                ];
                            }
                        },
                    ],
                    new class () extends Sortable {
                        protected $target = 'information_sorts';

                        protected function columns(): iterable
                        {
                            return [
                                Sight::make('tab.tod.title'),
                                Sight::make('edit')->render(
                                    static fn (InformationTabSort $tab) => Link::make('Редактировать')
                                        ->route('platform.systems.information.tab.list', ['item' => $tab->tab->id])
                                        ->target('_blank')
                                        ->icon('bs.pencil')
                                )
                                    ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)),
                                Sight::make('del')->render(static fn (InformationTabSort $tab) => Button::make('Удалить')
                                    ->confirm('Вы точно хотите удалить запись?')
                                    ->icon('bs.trash3')
                                    ->method('deleteTabSort', [
                                        'tab' => $tab->getKey(),
                                    ]))
                                    ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                            ];
                        }
                    }
                ])
            ]),
            Layout::blank($formItemList ? $formItemList->toArray() : [])
        ];
    }

    /**
     * @throws Throwable
     */
    public function saveAddTabItem(Request $request, InformationItem $informationItem): void
    {
        $informationItem->information()->associate($this->item);
        $this->informationItemRepository->saveFromPlatform($informationItem, ['sort' => 50, ...$request->collect('item')->toArray()]);
    }

    public function saveAddTab(Request $request, InformationTabSort $tabSort): void
    {
        $tabSort->information()->associate($this->item);
        $this->tabSortRepository->saveFromPlatform($tabSort, [
            'active' => true,
            'information_tab_id' => $request->get('information_tab_id'),
        ]);
    }

    public function deleteTabSort(string $tab): void
    {
        $res = $this->tabSortRepository->delete($tab);
        if ($res) {
            Toast::info(__('Данные успешно сохранены'));
            return;
        }

        Toast::error(__('Данные не удалены!'));
    }

    public function deleteInformationItem(string $item): void
    {
        $res = $this->informationItemRepository->delete($item);
        if ($res) {
            Toast::info(__('Данные успешно сохранены'));
            return;
        }

        Toast::error(__('Данные не удалены!'));
    }

    public function save(Request $request): ?RedirectResponse
    {
        $id = $request->input('information_id');
        $itemData = $request->collect('item')->toArray();

        $item = $id ? $this->repository->getById($id) : null;

        $item = $this->repository->saveFromPlatform($item, $itemData);
        if ($item->wasRecentlyCreated) {
            Toast::info(__('Данные успешно сохранены'));
            return redirect()->route('platform.systems.information.edit', $item->getKey());
        }

        Toast::info(__('Данные успешно сохранены'));

        return null;
    }
}
