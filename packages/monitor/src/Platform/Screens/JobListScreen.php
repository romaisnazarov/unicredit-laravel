<?php

declare(strict_types=1);

namespace Tech\Monitor\Platform\Screens;

use Carbon\Carbon;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Tech\Monitor\Repositories\JobRepository;

class JobListScreen extends Screen
{
    public function __construct(
        protected JobRepository $repository
    ) {
    }

    public function query(): array
    {
        return [
            'items' => $this->repository->platformPaginate(),
        ];
    }

    public function name(): ?string
    {
        return 'Задачи в ожидании';
    }

    public function layout(): array
    {
        return [
            Layout::table('items', [
                TD::make('queue')->sort(),
                TD::make('dc'),
                TD::make('payload', 'Класс')->render(static fn ($job) => json_decode($job->payload, true)['displayName'] ?? '—'),
                TD::make('available_at')->render(static fn ($job) => Carbon::parse($job->available_at)->format('d.m.Y H:i')),
                TD::make('created_at')->render(static fn ($job) => Carbon::parse($job->created_at)->format('d.m.Y H:i')),
            ]),
        ];
    }
}
