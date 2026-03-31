<?php

declare(strict_types=1);

namespace Tech\Monitor\Enums;

enum ProcessStatusEnum: int
{
    case STOPPED = 0;
    case STARTING = 10;
    case RUNNING = 20;
    case BACKOFF = 30;
    case STOPPING = 40;
    case EXITED = 100;
    case FATAL = 200;
    case UNKNOWN = 1000;

    public static function findSupervisorStatus(string $status): ProcessStatusEnum
    {
        return match ($status) {
            'STOPPED' => self::STOPPED,
            'STARTING' => self::STARTING,
            'RUNNING' => self::RUNNING,
            'BACKOFF' => self::BACKOFF,
            'STOPPING' => self::STOPPING,
            'EXITED' => self::EXITED,
            default => self::UNKNOWN
        };
    }
}
