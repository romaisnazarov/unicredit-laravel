<?php

declare(strict_types=1);

namespace Tech\Metrics\Providers;

use Schedule;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\WorkerStopping;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;
use Tech\Metrics\Commands\Metrics\MetricsPhpStatsCommand;
use Tech\Metrics\Commands\Metrics\MetricsQueueBacklogCommand;
use Tech\Metrics\Commands\Metrics\MetricsWorkerCommand;
use Tech\Metrics\Commands\Metrics\MetricsWorkerMemoryCommand;
use Tech\Metrics\Commands\Simulate\MetricsSimulateCommand;
use Tech\Metrics\Enum\JobMetricEnum;
use Tech\Metrics\Enum\WorkerMetricEnum;
use Tech\Metrics\Factories\MetricsAdapterFactory;
use Tech\Metrics\Services\MetricsCollector;
use Tech\Metrics\Services\MetricsCollectorInterface;

/**
 * Service provider for Metrics module.
 *
 * Registers the MetricsCollector service and attaches event listeners for jobs.
 */
class MetricsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(MetricsCollectorInterface::class, static function ($app) {
            $driver = config('metrics.driver', 'memory');

            $adapter = MetricsAdapterFactory::make($driver);
            return new MetricsCollector($adapter);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $collector = $this->app->make(MetricsCollectorInterface::class);

        $this->registerJobListeners($collector);
        $this->registerWorkerListeners($collector);

        // Register Route Provider for internal metrics API
        $this->app->register(RouteMetricsServiceProvider::class);

        if ($this->app->runningInConsole()) {
            $this->commands([
                MetricsSimulateCommand::class,
                MetricsWorkerCommand::class,
                MetricsQueueBacklogCommand::class,
                MetricsWorkerMemoryCommand::class,
                MetricsPhpStatsCommand::class
            ]);

            Schedule::command(MetricsQueueBacklogCommand::class)->everyMinute();
        }
    }

    /**
     * Register listeners for queue job events.
     *
     * Tracks successful and failed jobs, recording their duration
     * and incrementing corresponding Prometheus counters.
     */
    protected function registerJobListeners(MetricsCollectorInterface $collector): void
    {
        Queue::before(static function ($event): void {
            $event->job->payload()['job_start_time'] = microtime(true);
        });

        Event::listen(JobProcessed::class, static function (JobProcessed $event) use ($collector): void {
            $jobName = class_basename($event->job);
            $queue = $event->job->getQueue();

            $start = $event->job->payload()['job_start_time'] ?? microtime(true);
            $duration = microtime(true) - $start;

            $labels = ['job' => $jobName, 'queue' => $queue, 'status' => 'success'];

            $collector->increment(JobMetricEnum::METRIC_NAMESPACE->value, JobMetricEnum::PROCESSED_SUCCESS_TOTAL->value, ['job' => $jobName, 'queue' => $queue]);
            $collector->observe(JobMetricEnum::METRIC_NAMESPACE->value, JobMetricEnum::DURATION_SECONDS->value, $duration, $labels);
        });

        Event::listen(JobFailed::class, static function (JobFailed $event) use ($collector): void {
            $jobName = class_basename($event->job);
            $queue = $event->job->getQueue();

            $start = $event->job->payload()['job_start_time'] ?? microtime(true);
            $duration = microtime(true) - $start;

            $labels = ['job' => $jobName, 'queue' => $queue, 'status' => 'failed'];

            $collector->increment(JobMetricEnum::METRIC_NAMESPACE->value, JobMetricEnum::PROCESSED_FAILED_TOTAL->value, ['job' => $jobName, 'queue' => $queue]);
            $collector->observe(JobMetricEnum::METRIC_NAMESPACE->value, JobMetricEnum::DURATION_SECONDS->value, $duration, $labels);
        });
    }

    /**
     * Register listeners for worker lifecycle events.
     *
     * Tracks worker shutdowns to decrement active worker metrics.
     */
    protected function registerWorkerListeners(MetricsCollectorInterface $collector): void
    {
        Event::listen(WorkerStopping::class, static function (WorkerStopping $event) use ($collector): void {
            $queue = $event->workerOptions->queue ?? 'default';

            $collector->decrementGauge(
                WorkerMetricEnum::METRIC_NAMESPACE->value,
                WorkerMetricEnum::ACTIVE_TOTAL->value,
                ['worker' => $queue]
            );
        });
    }
}
