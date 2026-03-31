<?php

declare(strict_types=1);

namespace Tech\MainKernel\Queue;

class DatabaseConnector extends \Illuminate\Queue\Connectors\DatabaseConnector
{
    public function connect(array $config): DatabaseQueue
    {
        return new DatabaseQueue(
            $this->connections->connection($config['connection'] ?? null),
            $config['table'],
            $config['queue'],
            $config['retry_after'] ?? 60
        );
    }
}
