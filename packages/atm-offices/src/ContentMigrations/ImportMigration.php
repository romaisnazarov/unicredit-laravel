<?php

declare(strict_types=1);

namespace Tech\Atm\Office\ContentMigrations;

use Tech\Atm\Office\Model\Import;
use Tech\Migrator\Services\BaseMigration;

class ImportMigration extends BaseMigration
{
    public function __construct()
    {
        parent::__construct(app(Import::class), null, null);
    }

    public static function slug(): string
    {
        return 'import';
    }
}
