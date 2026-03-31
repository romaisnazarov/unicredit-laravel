<?php

declare(strict_types=1);

namespace Tech\MainKernel\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Laravel\Scout\EngineManager;
use My\Module\Nestedset\NestedSetServiceProvider;
use Tech\Atm\Office\Providers\AtmOfficeServiceProvider;
use Tech\Auth\Platform\Providers\AuthPlatformServiceProvider;
use Tech\Exchange\Rates\Providers\ExchangeRateServiceProvider;
use Tech\History\Providers\HistoryServiceProvider;
use Tech\Icons\Providers\IconsServiceProvider;
use Tech\MainKernel\Console\Commands\ClearCustomAppCacheCommand;
use Tech\MainKernel\Console\Commands\ImgAdaptFromFrontendToComponentCommand;
use Tech\MainKernel\Console\Commands\MigrateLegacyFiles;
use Tech\MainKernel\Console\Commands\ReindexSearchCommand;
use Tech\MainKernel\Console\Commands\SitemapGenerateCommand;
use Tech\MainKernel\Console\Commands\TestRedisFallback;
use Tech\MainKernel\Console\Commands\TriggerAllUpdates;
use Tech\MainKernel\Contracts\BreakpointStrategy;
use Tech\MainKernel\Enums\AppScopeEnum;
use Tech\MainKernel\Providers\Platform\FoundationPlatformServiceProvider;
use Tech\MainKernel\Services\AppBreakpointStrategy;
use Tech\MainKernel\Services\ScoutUuidDatabaseEngine;
use Tech\MainKernel\Views\Image;
use Tech\MainKernel\Views\Picture;
use Tech\Migrator\Providers\MigratorServiceProvider;
use Tech\Model\Action\Providers\ModelActionServiceProvider;
use Tech\Monitor\Providers\MonitorServiceProvider;
use Tech\Page\Builder\Providers\PageBuilderServiceProvider;
use Tech\Various\Content\Providers\VariousContentServiceProvider;
use URL;

final class MainKernelServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $bindings = [
        BreakpointStrategy::class => AppBreakpointStrategy::class
    ];

    public function boot(): void
    {
        if (config('app.force_https') === true) {
            URL::forceScheme('https');
        }

        $shouldBeStrict = ! $this->app->isProduction() && ! $this->app->runningInConsole();
        Model::preventLazyLoading($shouldBeStrict);
        Model::preventSilentlyDiscardingAttributes($shouldBeStrict);

        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'main-kernel');
        $this->loadViewComponentsAs('', [
            Image::class,
            Picture::class
        ]);

        if ($this->app->runningInConsole()) {
            $this->commands([
                ImgAdaptFromFrontendToComponentCommand::class,
                ClearCustomAppCacheCommand::class,
                ReindexSearchCommand::class,
                SitemapGenerateCommand::class,
                MigrateLegacyFiles::class,
                TestRedisFallback::class,
                TriggerAllUpdates::class,
            ]);
        }

        resolve(EngineManager::class)->extend('uuid_database', static fn ($app) => new ScoutUuidDatabaseEngine(
            $app['db']->connection(),
            'searchables'
        ));
    }

    public function register(): void
    {
        foreach ($this->provides() as $provider) {
            $this->app->register($provider);
        }
    }

    /**
     * @return class-string[]
     */
    public function provides(): array
    {
        $providers =  [
            EventServiceProvider::class,
            AuthPlatformServiceProvider::class,
            ModelActionServiceProvider::class,
            QueueServiceProvider::class,
            RedisFallbackServiceProvider::class,
            NestedSetServiceProvider::class,
            PageBuilderServiceProvider::class,
            VariousContentServiceProvider::class,
            IconsServiceProvider::class,
            ExchangeRateServiceProvider::class,
            MonitorServiceProvider::class,
            AtmOfficeServiceProvider::class,
            OpenSearchServiceProvider::class
        ];

        if (AppScopeEnum::PRIVATE->is(config('app.scope')) || AppScopeEnum::FULL->is(config('app.scope'))) {
            $providers = [
                FoundationPlatformServiceProvider::class,
                MigratorServiceProvider::class,
                HistoryServiceProvider::class,
                ...$providers,
            ];
        }

        return $providers;
    }
}
