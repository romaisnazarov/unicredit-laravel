<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens;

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
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Layouts\Table;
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
use Tech\MainKernel\Enums\Language;
use Tech\Page\Builder\Model\SiteDictionaries\SiteDictionary;
use Tech\Page\Builder\Repositories\SiteDictionaryRepository;

final class SiteDictionaryListScreen extends Screen
{
    /** @var LengthAwarePaginator<SiteDictionary>|null */
    public ?LengthAwarePaginator $items = null;

    public function __construct(
        protected SiteDictionaryRepository $repository,
        private PermissionService          $permissionService
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(): iterable
    {
        $items = $this->repository->getPlatformPagination();

        $items->through(static function (SiteDictionary $item): SiteDictionary {
            $item->translations_group = $item->translations->keyBy('locale');
            return $item;
        });

        return [
            'items' => $items
        ];
    }

    public function name(): string
    {
        return 'Словарь сайта';
    }

    /**
     * @return array<string, mixed>
     */
    public function asyncGetData(SiteDictionary $item): array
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
                ->type(Color::PRIMARY)
                ->method('save')
                ->icon('bs.window')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    /**
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('modal', Layout::rows([
                Group::make(
                    array_map(static fn (Language $lang) => Input::make('item.translations_group.'.$lang->value.'.text')
                        ->title(__($lang->name()))
                        ->required(), Language::cases())
                ),
                Input::make('item.code')
                    ->title(__('Код из символов'))
                    ->required(),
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
                            ->render(static fn (SiteDictionary $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    ModalToggle::make(__('Edit'))
                                        ->name($editTitle)
                                        ->modalTitle($editTitle)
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

                        TD::make('code', __('Код'))
                            ->cantHide(),

                        ...array_map(
                            static fn (Language $lang) => TD::make($lang->value, $lang->name())
                                ->render(
                                    static fn (SiteDictionary $item) => $item->translations_group[$lang->value]['text'] ?? ''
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

    public function save(Request $request, SiteDictionary $item): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($item, $request);

        $itemData = $request->collect('item')->except(['translations', 'translations_group'])->toArray();
        $translationsMapData = $request->collect('item.translations_group')->toArray();

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->id,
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
