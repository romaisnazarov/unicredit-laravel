<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Illuminate\Http\Request;
use Tech\Auth\Platform\Events\KeyExpiredEvent;
use Tech\Monitor\Audit\Events\KeyExpiredAuditEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class KeyExpiredListener
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function handle(KeyExpiredEvent $event): void
    {
        SendAuditEvent::dispatch(new KeyExpiredAuditEvent(
            $event->path,
            $event->reason
        ));
    }
}
