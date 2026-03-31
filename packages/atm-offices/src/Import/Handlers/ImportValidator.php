<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Import\Handlers;

interface ImportValidator
{
    public function validate(array $attributes): bool;
}
