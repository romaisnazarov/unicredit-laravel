<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Import\Handlers;

use Tech\Atm\Office\Import\Platform\ImportPlatform;

interface ImportHandler
{
    public static function type(): int;
    public function importPlatform(): ?ImportPlatform;

    public function setImportPlatform(ImportPlatform $importPlatform): static;

    public function import();
}
