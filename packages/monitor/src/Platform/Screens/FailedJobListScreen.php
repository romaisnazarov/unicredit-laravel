<?php

declare(strict_types=1);

namespace Tech\Monitor\Platform\Screens;

use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Tech\Monitor\Model\FailedJob;
use Tech\Monitor\Repositories\FailedJobRepository;
use Str;

class FailedJobListScreen extends Screen
{
    public function __construct(
        protected FailedJobRepository $repository
    ) {
    }

    public function query(): array
    {
        return [
            'items' => $this->repository->platformPaginate()
        ];
    }

    public function name(): ?string
    {
        return 'Неудачные задачи';
    }

    /**
     * @return array<string, mixed>
     */
    public function asyncGetData(FailedJob $item): array
    {
        return [
            'item' => $item
        ];
    }

    public function layout(): array
    {
        return [
            Layout::modal('modal', Layout::rows([
                TextArea::make('item.exception')
                    ->title(__('Текст исключения'))
                    ->style('height: 500px;')
            ]))
                ->withoutApplyButton()
                ->closeButton('Закрыть')
                ->size(Modal::SIZE_LG)
                ->async('asyncGetData'),

            Layout::table('items', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->render(static fn (FailedJob $item) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            ModalToggle::make(__('Показать'))
                                ->modalTitle(__('Полный текст исключения'))
                                ->modal('modal')
                                ->icon('bs.pencil')
                                ->method('modal', [
                                    'item' => $item->id
                                ]),
                        ])),
                TD::make('queue')->width(100),
                TD::make('payload', 'Класс')->render(static fn ($job) => $job->payload['displayName'] ?? '—'),
                TD::make('exception')->render(static fn ($job) => Str::limit($job->exception, 500)),
                TD::make('failed_at')->render(static fn ($job) => $job->failed_at->format('d.m.Y H:i')),
            ]),
        ];
    }
}
