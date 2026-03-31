<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Tech\Auth\Platform\Events\AccessDeniedEvent as AuthAccessDeniedEvent;
use Tech\Monitor\Audit\Events\AccessDeniedEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class AccessDeniedListener
{
    public function handle(AuthAccessDeniedEvent $event): void
    {
        SendAuditEvent::dispatch(new AccessDeniedEvent($event->login, $event->resource));
    }
}
