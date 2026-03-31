<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit\Events;

use Tech\Monitor\Audit\AbstractAuditEvent;

class LoginEvent extends AbstractAuditEvent
{
    public function __construct(string $userName, string $clientIP)
    {
        parent::__construct([
            'audittype' => 'auth',
            'action' => 'login successful',
            'userName' => $userName,
            'clientIP' => $clientIP,
        ]);
    }
}
