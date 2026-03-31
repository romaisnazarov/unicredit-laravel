<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Events;

class KeyExpiredEvent
{
    public function __construct(
        public string $path,
        public ?string $reason = 'key expired'
    ) {
    }
}
