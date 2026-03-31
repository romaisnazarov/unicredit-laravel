<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Http\Context;

class Context
{
    private PublicAuthContext $publicAuthContext;

    public function run(): static
    {
        $this->publicAuthContext = new PublicAuthContext();
        return $this;
    }

    public function getPublicAuthContext(): PublicAuthContext
    {
        return $this->publicAuthContext;
    }
}
