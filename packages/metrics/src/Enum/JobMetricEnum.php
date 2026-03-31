<?php

declare(strict_types=1);

namespace Tech\Metrics\Enum;

enum JobMetricEnum: string
{
    case METRIC_NAMESPACE = 'job';
    case PROCESSED_SUCCESS_TOTAL = 'processed_success_total';
    case PROCESSED_FAILED_TOTAL = 'processed_failed_total';
    case DURATION_SECONDS = 'duration_seconds';
    case PENDING_TOTAL = 'pending_total';
}
