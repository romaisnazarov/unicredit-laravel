<?php

declare(strict_types=1);

namespace Tech\Atm\Office\ContentMigrations;

use Tech\Atm\Office\Model\LocationScheduleItem;
use Tech\Migrator\Services\BaseMigration;

class LocationScheduleItemMigration extends BaseMigration
{
    public function __construct()
    {
        parent::__construct(app(LocationScheduleItem::class), null, null);
    }

    public static function slug(): string
    {
        return 'location_schedule_item';
    }
}
