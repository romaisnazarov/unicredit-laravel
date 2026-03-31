<?php

declare(strict_types=1);

namespace Tech\Monitor\Logging;

use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Level;
use Monolog\LogRecord;
use RuntimeException;

class PlainSyslogUdpHandler extends AbstractProcessingHandler
{
    protected string $host;
    protected int $port;
    protected $socket;

    public function __construct(string $host, int $port, Level $level = Level::Debug, bool $bubble = true)
    {
        parent::__construct($level, $bubble);

        $this->host = $host;
        $this->port = $port;
        $this->socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);

        if (!$this->socket) {
            throw new RuntimeException("Unable to create UDP socket: ".socket_strerror(socket_last_error()));
        }
    }

    protected function write(LogRecord $record): void
    {
        $message = $record->formatted;

        @socket_sendto(
            $this->socket,
            $message,
            mb_strlen($message),
            0,
            $this->host,
            $this->port
        );
    }

    public function __destruct()
    {
        if ($this->socket) {
            socket_close($this->socket);
        }
    }
}
