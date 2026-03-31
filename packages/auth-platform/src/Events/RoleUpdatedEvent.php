<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Events;

use Orchid\Platform\Models\Role;

readonly class RoleUpdatedEvent
{
    public function __construct(
        public Role $role
    ) {
    }
}
