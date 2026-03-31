<?php

declare(strict_types=1);

namespace Tech\Monitor\Logging;

use Monolog\Formatter\FormatterInterface;
use Monolog\LogRecord;

class KeyValueFormatter implements FormatterInterface
{
    public function __construct(protected string $name = '')
    {
    }

    public function format(LogRecord $record): string
    {
        $fields = collect($record->context ?? [])
            ->map(static fn ($v, $k) => sprintf('%s="%s"', $k, addslashes((string)$v)))
            ->implode('; ');

        return sprintf('%s %s %s', now()->format('Y-m-d H:i:s'), $this->name, $fields).';';
    }

    public function formatBatch(array $records): array
    {
        return array_map([$this, 'format'], $records);
    }
}
