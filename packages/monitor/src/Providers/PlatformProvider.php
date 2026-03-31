<?php

declare(strict_types=1);

namespace Tech\Monitor\Providers;

use Illuminate\Routing\Router;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Tabuna\Breadcrumbs\Trail;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\MainKernel\Providers\Platform\BasePlatformProvider;
use Tech\Monitor\Platform\Screens\FailedJobListScreen;
use Tech\Monitor\Platform\Screens\JobListScreen;
use Tech\Monitor\Platform\Screens\ReportProcessListScreen;
use Tech\Monitor\Platform\Screens\ServerCommandListScreen;
use Tech\Monitor\Services\JobService;

class PlatformProvider extends BasePlatformProvider
{
    public function routes(Router $router): void
    {
        $router->screen('/monitoring/report-processes', ReportProcessListScreen::class)
            ->name('platform.systems.report.process.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Лог процессов supervisord'));

        $router->screen('/monitoring/job-available', JobListScreen::class)
            ->name('platform.systems.job.available.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Задачи в ожидании'));

        $router->screen('/monitoring/failed-job', FailedJobListScreen::class)
            ->name('platform.systems.failed.job.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Неудачные задачи'));

        $router->screen('/monitoring/server-commands', ServerCommandListScreen::class)
            ->name('platform.systems.server.command.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Серверные команды'));
    }

    public function menu(): array
    {
        return [
            Menu::make(__('Мониторинг'))
                ->sort(999)
                ->icon('bs.card-heading')
                ->list([
                    Menu::make(__('Серверные команды'))
                        ->route('platform.systems.server.command.list'),
                    /* Menu::make(__('Лог процессов supervisord'))
                        ->route('platform.systems.report.process.list'),*/
                    Menu::make(__('Задачи в ожидании'))
                        ->badge(static fn () => app(JobService::class)
                            ->withCache('job_count', ttl: 60)
                            ->countWaitingJobs())
                        ->route('platform.systems.job.available.list'),
                    Menu::make(__('Неудачные задачи'))
                        ->badge(static fn () => app(JobService::class)
                            ->withCache('failed_job_count', ttl: 60)
                            ->countFailedJobs())
                        ->route('platform.systems.failed.job.list'),
                ])
                ->permission(PermissionType::MONITORING_LIST->value),
        ];
    }

    public function permissions(): array
    {
        return [
            ItemPermission::group(__('Мониторинг'))
                ->addPermission(PermissionType::MONITORING_LIST->value, __('Видимость'))
                ->addPermission(PermissionType::MONITORING->value, __('Действия в разделе')),
        ];
    }
}
