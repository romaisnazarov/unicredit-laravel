<?php

declare(strict_types=1);

namespace Tech\Monitor\Listeners;

use Tech\Auth\Platform\Events\AuthFailedEvent;
use Tech\Monitor\Audit\Events\AuthFailEvent;
use Tech\Monitor\Jobs\SendAuditEvent;

class AuthFailedListener
{
    public function handle(AuthFailedEvent $event): void
    {
        SendAuditEvent::dispatch(new AuthFailEvent($event->login, 'login or password is incorrect'));
    }
}
