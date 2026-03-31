<?php

declare(strict_types=1);

namespace Tech\Monitor\Audit;

class AbstractAuditEvent implements AuditEventInterface
{
    protected array $data = [];

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    public function toArray(): array
    {
        return $this->data;
    }
}
