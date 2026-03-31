<?php

declare(strict_types=1);

namespace Tech\Monitor\Platform\Screens;

use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Tech\Monitor\Enums\ProcessStatusEnum;
use Tech\Monitor\Model\ReportProcess;
use Tech\Monitor\Repositories\ReportProcessRepository;

class ReportProcessListScreen extends Screen
{
    public function __construct(
        protected ReportProcessRepository $repository
    ) {
    }

    public function query(): iterable
    {
        return [
            'items' => $this->repository->platformPaginate()
        ];
    }

    public function name(): ?string
    {
        return 'Монитор supervisord процессов';
    }

    public function commandBar(): iterable
    {
        return [];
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
                    return [
                        TD::make('name', 'Название'),
                        TD::make('dc', 'DC (DataCenter)'),
                        TD::make('state', 'Состояние')->render(static fn (ReportProcess $process) => ProcessStatusEnum::tryFrom($process->getAttribute('state'))->name),
                        TD::make('info', 'Информация'),
                        TD::make('created_at', __('Created'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),
                    ];
                }
            }
        ];
    }
}
