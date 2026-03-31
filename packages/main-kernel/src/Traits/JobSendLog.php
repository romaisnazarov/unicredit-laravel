<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

use Arr;
use DB;
use Illuminate\Contracts\Queue\Job;
use Illuminate\Support\Carbon;
use Throwable;

trait JobSendLog
{
    protected function sendLog(Job $job, $status, ?Throwable $exception = null): void
    {
        $log = array_filter([
            'id' => $job->getJobId(),
            'uuid' => $job->uuid(),
            'status' => $status,
            'connection' => $job->getConnectionName(),
            'queue' => $job->getQueue(),
            'job' => $job->resolveName(),

            'result' => match (true) {
                $job->isDeleted() => 'deleted',
                $job->isReleased() => 'released',
                $job->hasFailed() => 'failed',
                default => '',
            },
            'attempts' => $job->attempts(),
            'exception' => $exception ? $exception::class : '',
            'message' => $exception?->getMessage(),
            'timestamp' => $this->now()->format('Y-m-d\TH:i:s.uP')
        ]);

        if ($queryLog = $this->queryLog($status)) {
            $log['query_log'] = array_map(static fn ($queryLog) => Arr::only($queryLog, ['query', 'time']), $queryLog);
        }

        logger()->log(match ($status) {
            'failed' => 'error',
            default => 'info',
        }, 'Job status dc: '.config('app.dc_name'), $log);
    }

    protected function now()
    {
        $queueTimezone = config('queue.output_timezone');

        if ($queueTimezone &&
            $queueTimezone !== config('app.timezone')) {
            return Carbon::now()->setTimezone($queueTimezone);
        }

        return Carbon::now();
    }

    private function queryLog(string $status): array
    {
        if ($status === 'starting' && !DB::logging()) {
            DB::enableQueryLog();
            return [];
        }


        $queryLog = DB::getQueryLog();
        DB::flushQueryLog();
        DB::disableQueryLog();

        return $queryLog;
    }
}
