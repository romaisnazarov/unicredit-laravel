<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Events\Login;
use Tech\Monitor\Audit\Events\LoginEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class LoginListener
{
    public function handle(Login $event): void
    {
        /**
         * @var Authenticatable $user
         * */
        $user = $event->user;

        SendAuditEvent::dispatch(new LoginEvent($user->email ?? $user->getAuthIdentifier(), request()->ip()));
    }
}
