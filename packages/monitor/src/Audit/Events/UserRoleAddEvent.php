<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit\Events;

use Tech\Monitor\Audit\AbstractAuditEvent;

class UserRoleAddEvent extends AbstractAuditEvent
{
    public function __construct(string $userName, array $roles = [])
    {
        parent::__construct([
            'audittype' => 'user_role',
            'action' => 'add',
            'userName' => $userName,
            'roles' => implode(',', $roles),
        ]);
    }
}
