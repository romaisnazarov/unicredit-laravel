<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Providers;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\ServiceProvider;
use Tech\Exchange\Rates\Jobs\ImportExchangeRateJob;
use Tech\Exchange\Rates\Views\ExchangeRateServiceView;
use Tech\Exchange\Rates\Views\HistoryRateView;
use Tech\Page\Builder\Services\Builder\Sections;

final class ExchangeRateServiceProvider extends ServiceProvider
{
    /**
     * @throws BindingResolutionException
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');

        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'exchange-rates');

        $this->mergeConfigFrom(__DIR__.'/../../config/exchange-rates.php', 'exchange-rates');

        $this->app->make(Sections::class)
            ->add(ExchangeRateServiceView::class)
            ->add(HistoryRateView::class);

        if ($this->app->runningInConsole()) {
            $exchangeRateSchedule = config('exchange-rates.scheduler_import', 'everyMinute');
            $exchangeRateJob = Schedule::job(new ImportExchangeRateJob('mcsp'))
                ->withoutOverlapping()
                ->onOneServer();

            match ($exchangeRateSchedule) {
                'everyMinute' => $exchangeRateJob->everyMinute(),
                'hourly' => $exchangeRateJob->hourly(),
                'daily' => $exchangeRateJob->daily(),
                'weekly' => $exchangeRateJob->weekly(),
                'monthly' => $exchangeRateJob->monthly(),
                default => $exchangeRateJob->cron($exchangeRateSchedule),
            };
        }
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
        return [
            RoutePublicServiceProvider::class,
            PlatformProvider::class
        ];
    }
}
