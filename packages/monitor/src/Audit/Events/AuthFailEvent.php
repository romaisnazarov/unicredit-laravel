<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit\Events;

use Tech\Monitor\Audit\AbstractAuditEvent;

class AuthFailEvent extends AbstractAuditEvent
{
    public function __construct(string $userName, string $reason = 'invalid password')
    {
        parent::__construct([
            'audittype' => 'auth',
            'action' => 'login failed',
            'reason' => $reason,
            'userName' => $userName,
        ]);
    }
}
