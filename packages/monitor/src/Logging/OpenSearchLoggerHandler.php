<?php

declare(strict_types=1);

namespace Tech\Monitor\Logging;

use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Level;
use Monolog\LogRecord;
use OpenSearch\Client;

class OpenSearchLoggerHandler extends AbstractProcessingHandler
{
    protected Client $client;
    protected string $index;

    public function __construct(Client $client, string $index = 'laravel-logs', Level $level = Level::Debug, bool $bubble = true)
    {
        parent::__construct($level, $bubble);
        $this->client = $client;
        $this->index = $index;
    }

    protected function write(LogRecord $record): void
    {
        $this->client->index([
            'index' => $this->index,
            'body'  => [
                'message' => $record['message'],
                'context' => json_encode($record['context']),
                'level'   => $record['level_name'],
                'datetime' => $record['datetime']->format('c'),
            ],
        ]);
    }
}
