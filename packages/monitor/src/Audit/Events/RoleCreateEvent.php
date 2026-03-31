<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit\Events;

use Tech\Monitor\Audit\AbstractAuditEvent;

class RoleCreateEvent extends AbstractAuditEvent
{
    public function __construct(string $roleName)
    {
        parent::__construct([
            'audittype' => 'role',
            'action' => 'create',
            'role' => $roleName
        ]);
    }
}
