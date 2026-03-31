<?php

declare(strict_types=1);

namespace Tech\Metrics\Commands\Simulate;

use Illuminate\Console\Command;
use stdClass;
use Tech\Metrics\Jobs\Simulate\MetricsSimulateJob;

class MetricsSimulateCommand extends Command
{
    protected $signature = 'metrics:simulate-all
        {--jobs=5 : Number of successful jobs to dispatch}
        {--failed=2 : Number of failed jobs to dispatch}
        {--queue=default : Queue name for simulation jobs}
        {--php-load=100000 : Number of iterations for PHP memory/CPU load}';

    protected $description = 'Dispatch simulation jobs and optionally generate PHP runtime load for metrics';

    public function handle(): void
    {
        $this->info("=== Starting metrics simulation ===");

        $queue = $this->option('queue');

        // --- 1. Successful jobs ---
        $successJobs = (int) $this->option('jobs');
        for ($i = 1; $i <= $successJobs; $i++) {
            MetricsSimulateJob::dispatch(false)->onQueue($queue);
            $this->line("Dispatched success job-{$i} to [{$queue}]");
        }

        // --- 2. Failed jobs ---
        $failedJobs = (int) $this->option('failed');
        for ($i = 1; $i <= $failedJobs; $i++) {
            MetricsSimulateJob::dispatch(true)->onQueue($queue);
            $this->line("Dispatched failed job-{$i} to [{$queue}]");
        }

        // --- 3. PHP runtime load simulation ---
        $iterations = (int) $this->option('php-load');
        if ($iterations > 0) {
            $this->info("=== Generating PHP runtime load ({$iterations} iterations) ===");

            $data = [];
            for ($i = 1; $i <= $iterations; $i++) {
                // Создаем объекты с циклическими ссылками
                $a = new stdClass();
                $b = new stdClass();
                $a->ref = $b;
                $b->ref = $a;

                if ($i % 2 === 0) {
                    $data[] = $a;
                }

                // Раз в N итераций очищаем часть массива, чтобы триггерить сборку мусора
                if ($i % 10000 === 0) {
                    array_splice($data, 0, 5000); // убираем первые 5000 объектов
                    gc_collect_cycles();          // форсируем GC
                    $gc = gc_status();
                    $this->line("Iteration {$i}: gc_runs={$gc['runs']}, collected={$gc['collected']}, roots={$gc['roots']}");
                }
            }


            $this->info("PHP runtime load simulation finished.");
        }

        $this->info("=== Simulation complete ===");
        $this->warn("Check collected metrics at /metrics endpoint or in Grafana");
    }
}
