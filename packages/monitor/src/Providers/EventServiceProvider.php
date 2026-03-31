<?php

declare(strict_types=1);

namespace Tech\Monitor\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as SupportEventServiceProvider;
use Tech\Auth\Platform\Events\AccessDeniedEvent;
use Tech\Auth\Platform\Events\AuthFailedEvent;
use Tech\Auth\Platform\Events\KeyExpiredEvent;
use Tech\Auth\Platform\Events\RoleCreatedEvent;
use Tech\Auth\Platform\Events\RoleDeletedEvent;
use Tech\Auth\Platform\Events\RoleUpdatedEvent;
use Tech\Auth\Platform\Events\UserCreatedEvent;
use Tech\Auth\Platform\Events\UserDeletedEvent;
use Tech\Auth\Platform\Events\UserRoleAddEvent;
use Tech\Auth\Platform\Events\UserRoleDeletedEvent;
use Tech\Auth\Platform\Events\UserUpdatedEvent;
use Tech\Monitor\Listeners\AccessDeniedListener;
use Tech\Monitor\Listeners\AuthFailedListener;
use Tech\Monitor\Listeners\KeyExpiredListener;
use Tech\Monitor\Listeners\LoginListener;
use Tech\Monitor\Listeners\LogoutListener;
use Tech\Monitor\Listeners\RoleCreateListener;
use Tech\Monitor\Listeners\RoleDeleteListener;
use Tech\Monitor\Listeners\RoleUpdateListener;
use Tech\Monitor\Listeners\UserCreateListener;
use Tech\Monitor\Listeners\UserDeleteListener;
use Tech\Monitor\Listeners\UserRoleAddListener;
use Tech\Monitor\Listeners\UserRoleRemoveListener;
use Tech\Monitor\Listeners\UserUpdateListener;

class EventServiceProvider extends SupportEventServiceProvider
{
    protected $listen = [
        Login::class => [
            LoginListener::class,
        ],
        Logout::class => [
            LogoutListener::class,
        ],
        AuthFailedEvent::class => [
            AuthFailedListener::class
        ],
        AccessDeniedEvent::class => [
            AccessDeniedListener::class,
        ],
        KeyExpiredEvent::class => [
            KeyExpiredListener::class,
        ],
        UserCreatedEvent::class => [
            UserCreateListener::class
        ],
        UserUpdatedEvent::class => [
            UserUpdateListener::class
        ],
        UserDeletedEvent::class => [
            UserDeleteListener::class
        ],
        RoleCreatedEvent::class => [
            RoleCreateListener::class
        ],
        RoleUpdatedEvent::class => [
            RoleUpdateListener::class
        ],
        RoleDeletedEvent::class => [
            RoleDeleteListener::class
        ],
        UserRoleAddEvent::class => [
            UserRoleAddListener::class
        ],
        UserRoleDeletedEvent::class => [
            UserRoleRemoveListener::class
        ]
    ];
}
