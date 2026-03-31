<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit\Events;

use Tech\Monitor\Audit\AbstractAuditEvent;

class RoleUpdateEvent extends AbstractAuditEvent
{
    public function __construct(string $roleName, string $reason = '')
    {
        parent::__construct([
            'audittype' => 'role',
            'action' => 'update',
            'role' => $roleName,
            'reason' => $reason
        ]);
    }
}
