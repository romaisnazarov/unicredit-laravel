<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Observers;

use Orchid\Platform\Models\Role;
use Tech\Auth\Platform\Events\RoleCreatedEvent;
use Tech\Auth\Platform\Events\RoleDeletedEvent;
use Tech\Auth\Platform\Events\RoleUpdatedEvent;

class RoleObserver
{
    public function created(Role $role): void
    {
        event(new RoleCreatedEvent($role));
    }

    public function updated(Role $role): void
    {
        event(new RoleUpdatedEvent($role));
    }

    public function deleted(Role $role): void
    {
        event(new RoleDeletedEvent($role));
    }
}
