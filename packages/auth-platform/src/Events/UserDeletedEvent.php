<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Events;

use Tech\Auth\Platform\Models\User;

readonly class UserDeletedEvent
{
    public function __construct(
        public User $user
    ) {
    }
}
