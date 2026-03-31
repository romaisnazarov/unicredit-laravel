<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Tech\Auth\Platform\Events\UserDeletedEvent;
use Tech\Monitor\Audit\Events\UserDeleteEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class UserDeleteListener
{
    public function handle(UserDeletedEvent $event): void
    {
        SendAuditEvent::dispatch(new UserDeleteEvent($event->user->email ?? $event->user->name));
    }
}
