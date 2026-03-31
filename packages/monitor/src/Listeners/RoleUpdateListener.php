<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Orchid\Platform\Models\Role;
use Tech\Auth\Platform\Events\RoleUpdatedEvent;
use Tech\Monitor\Audit\Events\RoleUpdateEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class RoleUpdateListener
{
    public function handle(RoleUpdatedEvent $event): void
    {
        $reason = $this->getUpdateReason($event->role);
        if ($reason) {
            SendAuditEvent::dispatch(new RoleUpdateEvent($event->role->getAttribute('name'), $reason));
        }
    }

    private function getUpdateReason(Role $role): ?string
    {
        $changes = $role->getChanges();
        unset($changes['updated_at']);

        $nameOrSlugChanged = isset($changes['name']) || isset($changes['slug']);
        $oldPermissions = $role->getOriginal('permissions') ?? [];
        $newPermissions = $role->getAttribute('permissions') ?? [];
        ksort($oldPermissions);
        ksort($newPermissions);
        $permissionsChanged = $oldPermissions !== $newPermissions;

        if ($nameOrSlugChanged && $permissionsChanged) {
            return 'role and permissions updated';
        } elseif ($nameOrSlugChanged) {
            return 'role updated';
        } elseif ($permissionsChanged) {
            return 'role permissions updated';
        }

        return null;
    }
}
