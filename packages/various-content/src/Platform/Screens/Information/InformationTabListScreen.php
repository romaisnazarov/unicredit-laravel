<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Information;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Enums\Language;
use Tech\Various\Content\Enums\Information\InformationTabTemplate;
use Tech\Various\Content\Models\Information\InformationTab;
use Tech\Various\Content\Platform\Filters\InformationTabFilter;
use Tech\Various\Content\Repositories\Information\InformationTabRepository;

final class InformationTabListScreen extends Screen
{
    /** @var LengthAwarePaginator<InformationTab>|null */
    public ?LengthAwarePaginator $items = null;
    public ?string $item = null;

    public function __construct(
        protected InformationTabRepository $repository,
        private PermissionService $permissionService
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(): iterable
    {
        $items = $this->repository->getPlatformPagination();

        $items->through(static function (InformationTab $item): InformationTab {
            $item->translations_group = $item->translations->keyBy('locale');
            return $item;
        });


        return [
            'items' => $items,
            'item' => request()->get('item'),
        ];
    }

    public function name(): string
    {
        return 'Справочник табов';
    }

    /**
     * @return array<string, mixed>
     */
    public function asyncGetData(InformationTab $item): array
    {
        $item->load('translations');
        $item->translations_group = $item->translations->keyBy('locale');

        return [
            'item' => $item
        ];
    }

    /**
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Создать')
                ->modalTitle('Создать')
                ->modal('modal')
                ->method('save')
                ->type(Color::PRIMARY)
                ->icon('bs.window')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),

            ModalToggle::make(__('Edit'))
                ->modalTitle(__('Edit'))
                ->modal('modal')
                ->icon('bs.pencil')
                ->open($this->item !== null)
                ->method('save', [
                    'item' => $this->item
                ])
                ->hidden(true)
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)),
        ];
    }

    /**
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            LayoutFacade::block([
                LayoutFacade::selection([InformationTabFilter::class]),
            ]),

            Layout::modal('modal', Layout::rows([
                ...array_map(static fn (Language $lang) => Group::make([
                    Input::make('item.translations_group.'.$lang->value.'.title')
                        ->title(__(sprintf('Название [%s]', $lang->value)))
                        ->required(),
                    Input::make('item.translations_group.'.$lang->value.'.subtitle')
                        ->title(__(sprintf('Подзаголовок [%s]', $lang->value)))
                ]), Language::cases()),
                Select::make('item.template')
                    ->fromEnum(InformationTabTemplate::class, 'name')
                    ->empty('Не выбран')
                    ->title('Укажите шаблон для таба')
            ]))
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::CONTENT_CREATE->value,PermissionType::CONTENT_UPDATE->value]))
                ->size(Modal::SIZE_XL)
                ->async('asyncGetData'),

            new class () extends Table {
                public $target = 'items';

                /**
                 * @return TD[]
                 */
                public function columns(): array
                {
                    $editTitle = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : 'Просмотр';
                    $editIcon = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

                    return [
                        TD::make(__('Actions'))
                            ->align(TD::ALIGN_CENTER)
                            ->width('100px')
                            ->render(static fn (InformationTab $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    ModalToggle::make(__('Edit'))
                                        ->name($editTitle)
                                        ->modalTitle(__('Edit'))
                                        ->modal('modal')
                                        ->icon($editIcon)
                                        ->method('save', [
                                            'item' => $item->id
                                        ]),

                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'item' => $item->id,
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                                ])),

                        TD::make('id', __('ID')),

                        ...array_map(
                            static fn (Language $lang) => TD::make($lang->value, $lang->name())
                                ->render(
                                    static fn (InformationTab $item) => $item->translations_group[$lang->value]['title'] ?? ''
                                )
                                ->cantHide(),
                            Language::cases()
                        ),
                        TD::make('updated_at', __('Last edit'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),
                        TD::make('created_at', __('Created at'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),
                    ];
                }
            }
        ];
    }

    public function save(Request $request, InformationTab $item): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($item, $request);

        $itemData = $request->collect('item')->except(['translations', 'translations_group'])->toArray();
        $translationsMapData = $request->collect('item.translations_group')->toArray();

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->getKey(),
                $request->user()->id
            ),
            function () use ($item, $itemData, $translationsMapData) {
                $this->repository->saveFromPlatform($item, $itemData, $translationsMapData);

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
            function () use ($item) {
                $res = $this->repository->delete($item);

                if ($res) {
                    Toast::info('Удаление успешно');
                    return null;
                }

                Toast::warning('Что-то пошло не так');
            }
        );
    }
}
