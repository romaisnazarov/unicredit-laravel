<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Events;

use Tech\Auth\Platform\Models\User;

readonly class UserCreatedEvent
{
    public function __construct(
        public User $user
    ) {
    }
}
