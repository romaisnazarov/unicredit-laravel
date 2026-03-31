<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Tech\Auth\Platform\Events\RoleDeletedEvent;
use Tech\Monitor\Audit\Events\RoleDeleteEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class RoleDeleteListener
{
    public function handle(RoleDeletedEvent $event): void
    {
        SendAuditEvent::dispatch(new RoleDeleteEvent($event->role->getAttribute('name')));
    }
}
