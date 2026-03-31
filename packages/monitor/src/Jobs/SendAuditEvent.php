<?php

declare(strict_types=1);

namespace Tech\Monitor\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Tech\MainKernel\Queue\LoadFirstFreeWorker;
use Tech\Monitor\Audit\AuditEventInterface;
use Tech\Monitor\Logging\AuditLoggerFactory;

class SendAuditEvent implements ShouldQueue, LoadFirstFreeWorker
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected AuditEventInterface $event;

    public function __construct(AuditEventInterface $event)
    {
        $this->event = $event;
    }

    public function handle(): void
    {
        AuditLoggerFactory::make($this->event->toArray());
    }
}
