<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Tech\Auth\Platform\Events\RoleCreatedEvent;
use Tech\Monitor\Audit\Events\RoleCreateEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class RoleCreateListener
{
    public function handle(RoleCreatedEvent $event): void
    {
        SendAuditEvent::dispatch(new RoleCreateEvent($event->role->getAttribute('name')));
    }
}
