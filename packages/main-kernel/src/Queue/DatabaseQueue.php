<?php

declare(strict_types=1);

namespace Tech\MainKernel\Queue;

use Illuminate\Queue\Jobs\DatabaseJobRecord;
use Schema;

class DatabaseQueue extends \Illuminate\Queue\DatabaseQueue
{
    public function push($job, $data = '', $queue = null)
    {
        $jobClass = is_object($job) ? get_class($job) : $job;


        if ($job instanceof LoadFirstFreeWorker) {
            $this->enqueueUsing(
                $job,
                $this->createPayload($job, $this->getQueue($queue), $data),
                $queue,
                null,
                fn ($payload, $queue) => $this->pushToDatabase($queue, $payload)
            );

            logger()->info("Pushing job queue: {$jobClass}", [
                'queue' => $queue,
                'dc' => $this->getCurrentDc(),
                'dc_executor' => 'first_free_worker',
                'data' => $data,
            ]);

            return true;
        }

        if ($dcs = $this->getAllDc()) {
            foreach ($dcs as $dc) {
                $this->enqueueUsing(
                    $job,
                    $this->createPayload($job, $this->getQueue($queue), $data),
                    $queue,
                    null,
                    fn ($payload, $queue) => $this->pushToDatabase($queue, $payload, dc: $dc)
                );
                logger()->info("Pushing job queue: {$jobClass}", [
                    'queue' => $queue,
                    'dc' => $this->getCurrentDc(),
                    'dc_executor' => $dc,
                    'data' => $data,
                ]);
            }


            return true;
        }


        return $this->enqueueUsing(
            $job,
            $this->createPayload($job, $this->getQueue($queue), $data),
            $queue,
            null,
            fn ($payload, $queue) => $this->pushToDatabase($queue, $payload)
        );
    }

    protected function pushToDatabase($queue, $payload, $delay = 0, $attempts = 0, ?string $dc = null)
    {
        return $this->database->table($this->table)->insertGetId($this->buildDatabaseRecord(
            $this->getQueue($queue),
            $payload,
            $this->availableAt($delay),
            $attempts,
            $dc
        ));
    }

    protected function buildDatabaseRecord($queue, $payload, $availableAt, $attempts = 0, ?string $dc = null): array
    {
        $fields = [
            'queue' => $queue,
            'attempts' => $attempts,
            'reserved_at' => null,
            'available_at' => $availableAt,
            'created_at' => $this->currentTime(),
            'payload' => $payload
        ];

        if ($this->hasColumnDc()) {
            $fields['dc'] = $dc;
        }

        return $fields;
    }

    protected function getNextAvailableJob($queue): ?DatabaseJobRecord
    {
        $dc = $this->getCurrentDc();

        $job = $this->database->table($this->table)
            ->lock($this->getLockForPopping())
            ->where('queue', $this->getQueue($queue))
            ->when($this->hasColumnDc(), static function ($query) use ($dc): void {
                $query->where(static function ($query) use ($dc): void {
                    $query->where('dc', $dc)->orWhere('dc', null);
                });
            })
            ->where(function ($query): void {
                $this->isAvailable($query);
                $this->isReservedButExpired($query);
            })
            ->orderBy('id')
            ->first();

        if ($job) {
            logger()->debug("Queue job found dc: ".$dc, (array)$job);
        }

        return $job ? new DatabaseJobRecord((object)$job) : null;
    }

    protected function hasColumnDc(): bool
    {
        return Schema::hasColumn($this->table, 'dc');
    }

    protected function getCurrentDc(): string
    {
        return config('app.dc_name');
    }

    protected function getAllDc(): ?array
    {
        return config('app.dc_names');
    }
}
