<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\News;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use ReflectionException;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\Icons\Models\Icon;
use Tech\Icons\Orchid\Screens\Fields\IconSelect;
use Tech\Various\Content\Enums\News\NewsTagColorEnum;
use Tech\Various\Content\Models\News\NewsTag;
use Tech\Various\Content\Repositories\News\NewsTagRepository;
use Throwable;

final class NewsTagListScreen extends Screen
{
    /** @var LengthAwarePaginator<NewsTag>|null */
    public ?LengthAwarePaginator $items = null;

    public function __construct(
        private readonly NewsTagRepository $repository,
        private PermissionService          $permissionService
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
        return 'Теги новостей';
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
                ->modal('modal')
                ->type(Color::PRIMARY)
                ->modalTitle('Создать')
                ->method('save')
                ->icon('bs.window')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     *
     * @throws ReflectionException
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('modal', Layout::rows([
                Input::make('item.translation.title')->title('Заголовок'),
                Select::make('item.color')
                    ->fromEnum(NewsTagColorEnum::class, 'name')
                    ->title('Цвет'),
                Input::make('item.sort')->title('Сортировка'),
                IconSelect::make('item.translation.icon')
                    ->fromModel(Icon::class, 'name', 'slug')
                    ->title('Иконка')
                    ->empty('Не выбрана'),
                Switcher::make('item.active')
                    ->sendTrueOrFalse()
                    ->title('Активность')
                    ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),
            ]))
                ->applyButton(
                    'Сохранить'
                )->async('asyncGetData'),
            new class () extends Table {
                protected $target = 'items';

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
                            ->render(static fn (NewsTag $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    ModalToggle::make(__('Edit'))
                                        ->name($editTitle)
                                        ->modal('modal')
                                        ->modalTitle(__('Edit'))
                                        ->method('save', [
                                            'item' => $item->id
                                        ])
                                        ->icon($editIcon),

                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'id' => $item->id,
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                                ])),
                        TD::make('id', 'ID'),
                        TD::make('title', 'Заголовок')
                            ->render(static fn (NewsTag $item) => $item->translation_or_default?->title),
                        TD::make('active', __('Активность'))
                            ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен')
                            ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                        TD::make('sort', 'Сортировка'),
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

    public function asyncGetData(NewsTag $item): array
    {
        return [
            'item' => $item
        ];
    }

    /**
     * @throws Throwable
     */
    public function save(Request $request, NewsTag $item): void
    {
        $this->permissionService->saveContentPermissionCheck($item, $request);

        $itemData = $request->collect('item');
        $this->repository->saveFromPlatform($item, $itemData);

        Toast::info(__('Сохранение успешно'));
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
}
