<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Tech\Auth\Platform\Events\UserRoleAddEvent;
use Tech\Monitor\Audit\Events\UserRoleAddEvent as AuditEvent;
use Tech\Monitor\Logging\AuditLoggerFactory;

class UserRoleAddListener
{
    public function handle(UserRoleAddEvent $event): void
    {
        if (!empty($event->roleIds)) {
            AuditLoggerFactory::make(new AuditEvent($event->user->email ?? $event->user->name, $event->roleIds)->toArray());
            //SendAuditEvent::dispatch(new UserRoleAddEvent($event->user->email ?? $event->user->name, $event->roles->toArray()));
        }
    }
}
