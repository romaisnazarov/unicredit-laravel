<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Tech\Auth\Platform\Events\UserUpdatedEvent;
use Tech\Monitor\Audit\Events\UserUpdateEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class UserUpdateListener
{
    public function handle(UserUpdatedEvent $event): void
    {
        SendAuditEvent::dispatch(new UserUpdateEvent($event->user->email ?? $event->user->name));
    }
}
