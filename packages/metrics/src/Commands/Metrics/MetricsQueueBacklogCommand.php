<?php

declare(strict_types=1);

namespace Tech\Metrics\Commands\Metrics;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Queue;
use Tech\Metrics\Enum\JobMetricEnum;
use Tech\Metrics\Services\MetricsCollectorInterface;

/**
 * Class MetricsQueueBacklogCommand
 *
 * Collects the backlog (pending jobs) for Laravel queues and pushes the metrics
 * to Prometheus via MetricsCollectorInterface.
 */
class MetricsQueueBacklogCommand extends Command
{
    /** The name and signature of the console command. */
    protected $signature = 'metrics:queue-backlog';

    /** The console command description. */
    protected $description = 'Collect backlog (pending jobs) of all configured Laravel queues';

    /**
     * Execute the console command.
     */
    public function handle(MetricsCollectorInterface $collector): void
    {
        // Get the list of queues from config or use 'default'
        $queues = config('metrics.queues', ['default']);

        foreach ($queues as $queue) {
            // Get the number of pending jobs in the queue
            $size = Queue::size($queue);

            // Push the backlog metric as a gauge
            $collector->setGauge(
                JobMetricEnum::METRIC_NAMESPACE->value,
                JobMetricEnum::PENDING_TOTAL->value,
                $size,
                ['queue' => $queue]
            );
        }

        $this->info('Queue backlog metrics updated.');
    }
}
