<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Events;

class AccessDeniedEvent
{
    public function __construct(
        public string $login,
        public string $resource = ''
    ) {
    }
}
