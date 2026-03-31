<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit\Events;

use Tech\Monitor\Audit\AbstractAuditEvent;

class AuditClearEvent extends AbstractAuditEvent
{
    public function __construct(string $by)
    {
        parent::__construct([
            'audittype' => 'audit',
            'action' => 'clear',
            'by' => $by,
        ]);
    }
}
