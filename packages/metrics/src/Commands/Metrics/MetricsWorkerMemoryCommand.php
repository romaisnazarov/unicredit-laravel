<?php

declare(strict_types=1);

namespace Tech\Metrics\Commands\Metrics;

use Illuminate\Console\Command;
use Tech\Metrics\Enum\WorkerMetricEnum;
use Tech\Metrics\Services\MetricsCollectorInterface;

/**
 * Collects memory, CPU, and uptime metrics for all running Laravel queue workers.
 */
class MetricsWorkerMemoryCommand extends Command
{
    protected $signature = 'metrics:workers-memory';
    protected $description = 'Collect memory, CPU, and uptime metrics of all running queue workers';
    protected MetricsCollectorInterface $collector;

    public function __construct(MetricsCollectorInterface $collector)
    {
        parent::__construct();
        $this->collector = $collector;
    }

    public function handle(): void
    {
        $output = [];
        // Ищем все процессы artisan queue (включая queue:work:with-metrics)
        exec("ps -eo pid,etime,cmd --no-headers | grep 'artisan queue:' | grep -v grep", $output);

        foreach ($output as $line) {
            if (!preg_match('/^\s*(\d+)\s+(\S+)\s+(.*)$/', $line, $matches)) {
                continue;
            }

            [$full, $pid, $etime, $cmd] = $matches;

            // Преобразуем HH:MM:SS или MM:SS в секунды
            $parts = array_map('intval', explode(':', $etime));
            $seconds = count($parts) === 3
                ? $parts[0] * 3600 + $parts[1] * 60 + $parts[2]
                : $parts[0] * 60 + $parts[1];

            // Получаем память в байтах
            $memoryKb = (int)mb_trim(shell_exec("pmap {$pid} | tail -n 1 | awk '/[0-9]K/{print \$2}'"));
            $memory = $memoryKb * 1024;

            // Получаем CPU %
            $cpu = (float)mb_trim(shell_exec("ps -o %cpu= -p {$pid}"));

            $labels = [
                'worker' => 'default',
                'pid' => $pid,
            ];

            // Отправляем метрики
            $this->collector->setGauge(
                WorkerMetricEnum::METRIC_NAMESPACE->value,
                WorkerMetricEnum::UPTIME_SECONDS->value,
                $seconds,
                $labels
            );

            $this->collector->setGauge(
                WorkerMetricEnum::METRIC_NAMESPACE->value,
                WorkerMetricEnum::MEMORY_USAGE_BYTES->value,
                $memory,
                $labels
            );

            $this->collector->setGauge(
                WorkerMetricEnum::METRIC_NAMESPACE->value,
                'cpu_percent',
                $cpu,
                $labels
            );
        }

        $this->info("Worker metrics updated.");
    }
}
