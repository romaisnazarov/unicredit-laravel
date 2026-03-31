<?php

declare(strict_types=1);

namespace Tech\Metrics\Commands\Metrics;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;
use Tech\Metrics\Enum\PhpMetricEnum;
use Tech\Metrics\Services\MetricsCollectorInterface;
use Tech\Metrics\Support\RedisMetricsConnection;
use Throwable;

class MetricsPhpStatsCommand extends Command
{
    protected $signature = 'metrics:php-stats';
    protected $description = 'Collect PHP runtime metrics: memory, peak, GC, detect leaks';

    protected MetricsCollectorInterface $collector;

    public function __construct(MetricsCollectorInterface $collector)
    {
        parent::__construct();
        $this->collector = $collector;
    }

    public function handle(): void
    {
        // --- Memory usage ---
        $memoryUsage = memory_get_usage(true);
        $memoryPeak  = memory_get_peak_usage(true);

        $this->collector->setGauge(
            PhpMetricEnum::METRIC_NAMESPACE->value,
            PhpMetricEnum::MEMORY_USAGE_BYTES->value,
            $memoryUsage
        );

        $this->collector->setGauge(
            PhpMetricEnum::METRIC_NAMESPACE->value,
            PhpMetricEnum::MEMORY_PEAK_BYTES->value,
            $memoryPeak
        );

        // --- Garbage Collector stats ---
        if (function_exists('gc_status')) {
            $gc = gc_status();

            $this->collector->setGauge(
                PhpMetricEnum::METRIC_NAMESPACE->value,
                PhpMetricEnum::GC_RUNS->value,
                $gc['runs'] ?? 0
            );

            $this->collector->setGauge(
                PhpMetricEnum::METRIC_NAMESPACE->value,
                PhpMetricEnum::GC_COLLECTED->value,
                $gc['collected'] ?? 0
            );

            $this->collector->setGauge(
                PhpMetricEnum::METRIC_NAMESPACE->value,
                PhpMetricEnum::GC_ROOTS->value,
                $gc['roots'] ?? 0
            );
        }

        // --- Memory leak detection (via Redis cache) ---
        try {
            $connection = RedisMetricsConnection::resolve();
            $redis = new \Redis();
            $redis->connect($connection['host'], $connection['port'], $connection['timeout'] ?? 1.0);

            if (!empty($connection['password'])) {
                $redis->auth($connection['password']);
            }

            if (isset($connection['database'])) {
                $redis->select($connection['database']);
            }

            $redisKey = 'php_memory_last:'.gethostname();

            $lastMemory = (int) $redis->get($redisKey);
            $leakDetected = $lastMemory > 0 && $memoryUsage > $lastMemory * 1.10; // growth > 10%

            $redis->setex($redisKey, 3600, (string)$memoryUsage); // TTL 1h

            $this->collector->setGauge(
                PhpMetricEnum::METRIC_NAMESPACE->value,
                PhpMetricEnum::MEMORY_LEAK_SUSPECTED->value,
                $leakDetected ? 1 : 0
            );

            $redis->close();
        } catch (Throwable $e) {
            $this->error('Failed to connect to Redis for leak detection: '.$e->getMessage());
        }

        $this->info('PHP runtime metrics collected successfully.');
    }
}
