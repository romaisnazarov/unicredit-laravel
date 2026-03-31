<?php

declare(strict_types=1);

namespace Tech\Metrics\Commands\Metrics;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
use Tech\Metrics\Enum\WorkerMetricEnum;
use Tech\Metrics\Services\MetricsCollectorInterface;

/**
 * Class MetricsWorkerCommand
 *
 * Custom Laravel Artisan command that runs a queue worker (`queue:work`)
 * and periodically pushes worker-related metrics such as:
 *   - number of active workers
 *   - memory usage
 *   - CPU usage
 *   - uptime
 *
 * This command is a wrapper around the standard `queue:work`
 * and spawns the worker as a subprocess. While the worker is running,
 * metrics are collected at a configurable interval and reported via
 * the MetricsCollectorInterface.
 */
class MetricsWorkerCommand extends Command
{
    protected $signature = 'queue:work:with-metrics
                            {--queue=default}
                            {--sleep=3 : Sleep between jobs}
                            {--tries=3 : Number of attempts}
                            {--timeout=90}
                            {--memory=512 : Memory limit in MB}
                            {--interval=10 : Interval in seconds to push worker metrics}';

    protected $description = 'Run queue worker and periodically push metrics';
    protected MetricsCollectorInterface $collector;

    public function __construct(MetricsCollectorInterface $collector)
    {
        parent::__construct();
        $this->collector = $collector;
    }

    /**
     * Handle the command execution.
     *
     * Starts a Laravel queue worker as a subprocess and, while it is
     * running, periodically pushes metrics such as CPU, memory, and uptime.
     * Also tracks the total number of active workers (increment on start,
     * decrement on stop).
     */
    public function handle(): void
    {
        $queue = $this->option('queue');
        $timeout = (int)$this->option('timeout');
        $memory = (int)$this->option('memory');
        $interval = (int)$this->option('interval');

        // Underlying Laravel queue:work command
        $cmd = ['php', 'artisan', 'queue:work', "--queue={$queue}", "--timeout={$timeout}",  "--memory={$memory}", '--verbose'];

        $this->info("Starting worker for queue '{$queue}'...");

        // Launch the worker as a subprocess
        $process = new Process($cmd, base_path());
        $process->setTty(false);
        $process->start();

        // Track active workers
        $this->pushActiveWorkerMetrics($process->getPid(), $queue);

        $lastMetrics = time();

        try {
            while ($process->isRunning()) {
                // Forward worker output to this console
                $output = $process->getIncrementalOutput();
                if ($output) {
                    $this->output->write($output);
                }

                // Push metrics periodically
                if ((time() - $lastMetrics) >= $interval) {
                    $this->pushWorkerMetrics($process->getPid(), $queue);
                    $lastMetrics = time();
                }

                usleep(200_000); // 200ms sleep to avoid high CPU usage
            }
        } finally {
            // Decrement active worker counter on stop
            $this->collector->decrementGauge(
                WorkerMetricEnum::METRIC_NAMESPACE->value,
                'active_total',
                ['worker' => $queue]
            );
        }

        $exitCode = $process->getExitCode() ?? 1;
        $this->info("Worker stopped with code {$exitCode}");
    }

    /**
     * Increment the gauge that tracks active workers.
     */
    protected function pushActiveWorkerMetrics(int $pid, string $queue): void
    {
        $this->collector->incrementGauge(
            WorkerMetricEnum::METRIC_NAMESPACE->value,
            WorkerMetricEnum::ACTIVE_TOTAL->value,
            ['worker' => $queue]
        );
    }

    /**
     * Collect and push worker metrics such as memory, CPU, and uptime.
     */
    protected function pushWorkerMetrics(int $pid, string $queue): void
    {
        // Collect memory and CPU stats for the worker process
        $memoryKb = (int)mb_trim(shell_exec("pmap {$pid} | tail -n 1 | awk '/[0-9]K/{print \$2}'"));
        $memory = $memoryKb * 1024;

        $cpu = (float)mb_trim(shell_exec("ps -o %cpu= -p {$pid}"));
        $uptime = (int)mb_trim(shell_exec("ps -o etimes= -p {$pid}"));

        $labels = ['worker' => $queue];

        $this->collector->setGauge(
            WorkerMetricEnum::METRIC_NAMESPACE->value,
            WorkerMetricEnum::MEMORY_USAGE_BYTES->value,
            $memory,
            $labels
        );

        $this->collector->setGauge(
            WorkerMetricEnum::METRIC_NAMESPACE->value,
            WorkerMetricEnum::UPTIME_SECONDS->value,
            $uptime,
            $labels
        );

        $this->collector->setGauge(
            WorkerMetricEnum::METRIC_NAMESPACE->value,
            WorkerMetricEnum::CPU_PERCENT->value,
            $cpu,
            $labels
        );
    }
}
