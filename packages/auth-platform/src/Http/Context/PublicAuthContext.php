<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Http\Context;

use Illuminate\Auth\AuthManager;

class PublicAuthContext
{
    public function __construct(
        protected null|int|string $userId = null,
        protected bool $isLoggedIn = false
    ) {
    }

    public function makeLoggedIn(int|string $userId): PublicAuthContext
    {
        if (!$this->isLoggedIn && app(AuthManager::class)->guard()->getProvider()->retrieveById($userId)->exists()) {
            $this->isLoggedIn = true;
            $this->userId = $userId;
            return $this;
        }

        return $this;
    }

    public function isLoggedIn(): bool
    {
        return $this->isLoggedIn;
    }
}
