<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Programs;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Orchid\Support\Facades\Toast;
use Str;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Platform\Filters\ProgramFilter;
use Tech\Various\Content\Repositories\Programs\ProgramRepository;

final class ProgramListScreen extends Screen
{
    /** @var LengthAwarePaginator<Program>|null */
    public ?LengthAwarePaginator $items = null;

    public function __construct(protected ProgramRepository $repository)
    {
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
        return 'Список программ';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.program.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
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
            LayoutFacade::block([
                LayoutFacade::selection([ProgramFilter::class]),
            ]),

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
                            ->render(static fn (Program $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([

                                    Link::make(__('Edit'))
                                        ->name($editTitle)
                                        ->route('platform.systems.program.edit', [
                                            'program' => $item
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
                        TD::make('id', 'ID')->defaultHidden(),
                        TD::make('title', 'Заголовок')
                            ->render(static fn (Program $item) => Link::make(Str::limit($item->translation_or_default?->admin_title_or_default, 50))
                                ->route('platform.systems.program.edit', [
                                    'program' => $item
                                ])),
                        TD::make('short_description', 'Описание')
                            ->render(static fn (Program $item) => Str::limit($item->translation_or_default?->short_description, 100)),
                        TD::make('program_category_id', 'Категория')
                            ->sort()
                            ->render(static fn (Program $item) => $item->category?->translation_or_default?->title),
                        TD::make('active', __('Активность'))
                            ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен'),
                        TD::make('sort', 'Сортировка'),

                        TD::make('created_at', __('Created'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT)->defaultHidden(),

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
}
