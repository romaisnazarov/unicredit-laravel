<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Observers;

use Tech\Auth\Platform\Events\UserCreatedEvent;
use Tech\Auth\Platform\Events\UserDeletedEvent;
use Tech\Auth\Platform\Events\UserUpdatedEvent;
use Tech\Auth\Platform\Models\User;

class UserObserver
{
    public function created(User $user): void
    {
        event(new UserCreatedEvent($user));
    }

    public function updated(User $user): void
    {
        event(new UserUpdatedEvent($user));
    }

    public function deleted(User $user): void
    {
        event(new UserDeletedEvent($user));
    }
}
