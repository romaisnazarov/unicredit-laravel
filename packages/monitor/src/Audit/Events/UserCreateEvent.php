<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit\Events;

use Tech\Monitor\Audit\AbstractAuditEvent;

class UserCreateEvent extends AbstractAuditEvent
{
    public function __construct(string $userName)
    {
        parent::__construct([
            'audittype' => 'user',
            'action' => 'create',
            'userName' => $userName
        ]);
    }
}
