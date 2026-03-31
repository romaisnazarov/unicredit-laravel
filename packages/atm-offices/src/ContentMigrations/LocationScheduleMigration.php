<?php

declare(strict_types=1);

namespace Tech\Atm\Office\ContentMigrations;

use Tech\Atm\Office\Model\LocationSchedule;
use Tech\Migrator\Services\BaseMigration;

class LocationScheduleMigration extends BaseMigration
{
    public function __construct()
    {
        parent::__construct(app(LocationSchedule::class), null, null);
    }

    public static function slug(): string
    {
        return 'location_schedule';
    }
}
