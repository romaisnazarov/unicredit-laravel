<?php

declare(strict_types=1);

namespace Tech\History\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Tech\History\Services\Events\Event;
use Tech\History\Services\Events\EventHistoryService;

final class SendEventHistoryJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(protected Event $event)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        app(EventHistoryService::class)->save($this->event);
    }
}
