<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Events\Logout;
use Tech\Monitor\Audit\Events\LogoutEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class LogoutListener
{
    public function handle(Logout $event): void
    {
        /**
         * @var Authenticatable $user
         * */
        $user = $event->user;

        SendAuditEvent::dispatch(new LogoutEvent($user->email ?? $user->getAuthIdentifier()));
    }
}
