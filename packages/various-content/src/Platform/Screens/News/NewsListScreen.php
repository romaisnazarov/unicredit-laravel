<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\News;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\MainKernel\Jobs\News\NewsSearchDeleteJob;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Platform\Filters\NewsFilter as NewsOrchidFilter;
use Tech\Various\Content\Repositories\News\NewsRepository;

final class NewsListScreen extends Screen
{
    /** @var LengthAwarePaginator<News>|null */
    public ?LengthAwarePaginator $items = null;

    public function __construct(
        protected NewsRepository $repository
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
        return 'Список новостей';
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
                ->route('platform.systems.news.create')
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
                LayoutFacade::selection([NewsOrchidFilter::class]),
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
                            ->render(static fn (News $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    Link::make(__('Edit'))
                                        ->name($editTitle)
                                        ->route('platform.systems.news.edit', [
                                            'news' => $item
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
                        TD::make('id', 'ID')->cantHide(true)->defaultHidden(true),
                        TD::make('attachments', 'Превью')
                            ->render(
                                static fn (News $model) => $model->tod->attachments?->first()
                                    ? '<img src="'.$model->tod->attachments?->first()->url.'" width="100px"/>'
                                    : ''
                            ),
                        TD::make('title', 'Заголовок')
                            ->render(static fn (News $item) => Link::make(strip_tags($item->tod->title))
                                ->route('platform.systems.news.edit', [
                                    'news' => $item
                                ]))->style('max-width: 500px;'),
                        TD::make('tags', 'Теги')->render(
                            static fn (News $model) => $model->tags->implode('tod.title', ' | ')
                        )->width(150)->defaultHidden(),
                        TD::make('sort', 'Сортировка'),
                        TD::make('date', 'Дата')
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),
                        TD::make('created_at', __('Created'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT)
                            ->defaultHidden(),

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
                NewsSearchDeleteJob::dispatch($id);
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
