<?php

declare(strict_types=1);

namespace Tech\History\Enums;

enum EventType: string
{
    case UPDATE = 'upd';
    case CREATE = 'crt';
    case DELETE = 'del';
}
