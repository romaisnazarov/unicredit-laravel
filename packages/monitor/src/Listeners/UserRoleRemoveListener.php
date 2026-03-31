<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Tech\Auth\Platform\Events\UserRoleDeletedEvent;
use Tech\Monitor\Audit\Events\UserRoleRemoveEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class UserRoleRemoveListener
{
    public function handle(UserRoleDeletedEvent $event): void
    {
        if (!empty($event->roleIds)) {
            SendAuditEvent::dispatch(new UserRoleRemoveEvent($event->user->email ?? $event->user->name, $event->roleIds));
        }
    }
}
