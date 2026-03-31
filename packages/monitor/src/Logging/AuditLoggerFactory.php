<?php

declare(strict_types=1);

namespace Tech\Monitor\Logging;

use Illuminate\Support\Facades\Log;

class AuditLoggerFactory
{
    public static function make(array $data): void
    {
        $logChannel = config('logging.audit_log_channel');

        if ($logChannel === null) {
            return;
        }

        if ($logChannel === 'audit') {
            Log::channel('audit')->info('audit_event', $data);
            return;
        }

        Log::channel('daily')->info('[AUDIT_LOG_SIMULATED]', $data);
    }
}
