<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit\Events;

use Tech\Monitor\Audit\AbstractAuditEvent;

class KeyExpiredAuditEvent extends AbstractAuditEvent
{
    public function __construct(string $path, string $reason = 'key expired')
    {
        parent::__construct([
            'audittype' => 'access',
            'action' => 'key expired',
            'path' => $path,
            'reason' => $reason,
        ]);
    }
}
