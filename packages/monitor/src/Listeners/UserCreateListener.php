<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Tech\Auth\Platform\Events\UserCreatedEvent;
use Tech\Monitor\Audit\Events\UserCreateEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class UserCreateListener
{
    public function handle(UserCreatedEvent $event): void
    {
        SendAuditEvent::dispatch(new UserCreateEvent($event->user->email ?? $event->user->name));
    }
}
