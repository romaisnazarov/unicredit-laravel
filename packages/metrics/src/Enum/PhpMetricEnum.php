<?php

declare(strict_types=1);

namespace Tech\Metrics\Enum;

enum PhpMetricEnum: string
{
    case METRIC_NAMESPACE = 'php_runtime';

    case MEMORY_USAGE_BYTES = 'memory_usage_bytes';
    case MEMORY_PEAK_BYTES  = 'memory_peak_bytes';

    case GC_RUNS     = 'gc_runs';
    case GC_COLLECTED = 'gc_collected';
    case GC_ROOTS    = 'gc_roots';

    case MEMORY_LEAK_SUSPECTED = 'memory_leak_suspected';
}
