<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Coins;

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
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\Various\Content\Models\Coins\Coin;
use Tech\Various\Content\Repositories\Coins\CoinRepository;

final class CoinListScreen extends Screen
{
    /** @var LengthAwarePaginator<Coin>|null */
    public ?LengthAwarePaginator $items = null;

    public function __construct(
        protected CoinRepository $repository,
    ) {
    }

    public function query(): iterable
    {
        return [
            'items' => $this->repository->platformPaginate()
        ];
    }

    public function name(): string
    {
        return 'Список монет';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.coin.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    public function layout(): iterable
    {
        return [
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
                            ->render(static fn (Coin $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([

                                    Link::make(__('Edit'))
                                        ->name($editTitle)
                                        ->route('platform.systems.coin.edit', [
                                            'coin' => $item->getKey()
                                        ])
                                        ->icon($editIcon),

                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'id' => $item->getKey(),
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                                ])),
                        TD::make('id', 'ID'),
                        TD::make('title', 'Заголовок')
                            ->render(
                                static fn (Coin $item) => Link::make($item->translation_or_default?->title)
                                    ->route('platform.systems.coin.edit', [
                                        'coin' => $item->getKey()
                                    ])->style('max-width:600px; white-space: wrap;')
                            ),
                        TD::make('active', __('Активность'))
                            ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен'),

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
