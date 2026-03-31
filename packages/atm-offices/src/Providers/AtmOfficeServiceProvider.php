<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Providers;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\ServiceProvider;
use Tech\Atm\Office\Console\Commands\AtmBranchXmlImport;
use Tech\Atm\Office\Console\Commands\LocationScheduleParse;
use Tech\Atm\Office\Console\Commands\MapOfficeAtmSchedule;
use Tech\Atm\Office\Console\Commands\SyncMetroData;
use Tech\Atm\Office\ContentMigrations\AttributeMigration;
use Tech\Atm\Office\ContentMigrations\AttributeValueMigration;
use Tech\Atm\Office\ContentMigrations\ImportMigration;
use Tech\Atm\Office\ContentMigrations\LocationScheduleItemMigration;
use Tech\Atm\Office\ContentMigrations\LocationScheduleLabelMigration;
use Tech\Atm\Office\ContentMigrations\LocationScheduleMigration;
use Tech\Atm\Office\ContentMigrations\SegmentTimeMigration;
use Tech\Atm\Office\Views\AtmOfficeView;
use Tech\Migrator\Services\RegisterMigration;
use Tech\Page\Builder\Services\Builder\Sections;

class AtmOfficeServiceProvider extends ServiceProvider
{
    /**
     * @throws BindingResolutionException
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');

            $this->commands([
                SyncMetroData::class,
                LocationScheduleParse::class,
                MapOfficeAtmSchedule::class,
                AtmBranchXmlImport::class
            ]);

            $branchImportSchedule = config('atm-offices.scheduler.branch_import', '00:01');
            $branchCommand = Schedule::command('offices:import branch')
                ->onOneServer()
                ->withoutOverlapping()
                ->appendOutputTo(storage_path('logs/import-branch.log'));

            if (str_contains($branchImportSchedule, ' ') || mb_strlen($branchImportSchedule) > 5) {
                $branchCommand->cron($branchImportSchedule);
            } else {
                $branchCommand->dailyAt($branchImportSchedule);
            }

            $atmImportSchedule = config('atm-offices.scheduler.atm_import', '00:10');
            $atmCommand = Schedule::command('offices:import atm')
                ->onOneServer()
                ->withoutOverlapping()
                ->appendOutputTo(storage_path('logs/import-atm.log'));

            if (str_contains($atmImportSchedule, ' ') || mb_strlen($atmImportSchedule) > 5) {
                $atmCommand->cron($atmImportSchedule);
            } else {
                $atmCommand->dailyAt($atmImportSchedule);
            }
        }

        app(RegisterMigration::class)
            ->add(AttributeMigration::class)
            ->add(AttributeValueMigration::class)
            ->add(ImportMigration::class)
            ->add(SegmentTimeMigration::class)
            ->add(LocationScheduleItemMigration::class)
            ->add(LocationScheduleLabelMigration::class)
            ->add(LocationScheduleMigration::class);

        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'atm-offices');
        $this->mergeConfigFrom(__DIR__.'/../../config/atm-offices.php', 'atm-offices');

        $this->app->make(Sections::class)
            ->add(AtmOfficeView::class);
    }

    public function register(): void
    {
        foreach ($this->provides() as $provider) {
            $this->app->register($provider);
        }
    }

    public function provides(): array
    {
        return [
            RoutePublicServiceProvider::class,
            PlatformProvider::class
        ];
    }
}
