<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Screens;

use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Tech\MainKernel\Views\Changelog;

final class ChangelogScreen extends Screen
{
    /**
     * @return array<string, mixed>
     */
    public function query(): iterable
    {
        return [];
    }

    public function name(): string
    {
        return 'Changelog';
    }

    /**
     * @return \Orchid\Screen\Layout[]
     */
    public function layout(): iterable
    {
        return [
            Layout::view('platform::partials.update-assets'),
            Layout::component(Changelog::class),
        ];
    }
}
