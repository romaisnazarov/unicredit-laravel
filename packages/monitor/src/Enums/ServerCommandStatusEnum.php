<?php

declare(strict_types=1);

namespace Tech\Monitor\Enums;

enum ServerCommandStatusEnum: int
{
    //'pending', 'executed', 'failed'
    case PENDING = 1;
    case EXECUTED = 2;
    case FAILED = 3;
}
