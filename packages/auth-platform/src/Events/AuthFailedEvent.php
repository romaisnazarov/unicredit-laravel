<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Events;

readonly class AuthFailedEvent
{
    public function __construct(
        public string $login,
    ) {
    }
}
