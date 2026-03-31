<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Import\Platform;

interface ImportPlatform
{
    public function name(): string;
    public function commandBar(): array;

    public function layout(): array;

    public function save(...$args);

    public function run(...$args);
}
