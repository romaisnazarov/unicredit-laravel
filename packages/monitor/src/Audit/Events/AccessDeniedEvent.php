<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit\Events;

use Tech\Monitor\Audit\AbstractAuditEvent;

class AccessDeniedEvent extends AbstractAuditEvent
{
    public function __construct(string $userName, string $resource = '')
    {
        parent::__construct([
            'audittype' => 'access',
            'action' => 'denied',
            'userName' => $userName,
            'resource' => $resource,
        ]);
    }
}
