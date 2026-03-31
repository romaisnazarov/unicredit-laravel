<?php

declare(strict_types=1);

namespace Tech\Metrics\Enum;

enum WorkerMetricEnum: string
{
    case METRIC_NAMESPACE = 'worker';
    case ACTIVE_TOTAL = 'active_total';
    case MEMORY_USAGE_BYTES = 'memory_usage_bytes';
    case UPTIME_SECONDS = 'uptime_seconds';
    case CPU_PERCENT = 'cpu_percent';
}
