<?php

declare(strict_types=1);

namespace Tech\History\Platform\Screens;

use Orchid\Screen\Action;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Tech\History\Repositories\HistoryRepository;

final class HistoryListScreen extends Screen
{
    public function __construct(protected HistoryRepository $repository)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(): iterable
    {
        return [
            'items' => $this->repository->getPlatformPagination()
        ];
    }

    public function name(): string
    {
        return 'История изменений';
    }

    /**
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [];
    }

    /**
     * @return \Orchid\Screen\Layout[]|string[]
     */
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
                    return [
                        TD::make('user.email', 'User'),
                        TD::make('locale', 'Locale'),
                        TD::make('type', 'Type'),
                        TD::make('historyable_id', 'ID entity'),
                        TD::make('historyable_type', 'Type entity'),
                        TD::make('created_at', __('Created'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),
                    ];
                }
            }
        ];
    }
}
