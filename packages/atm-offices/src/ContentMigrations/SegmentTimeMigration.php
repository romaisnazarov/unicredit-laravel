<?php

declare(strict_types=1);

namespace Tech\Atm\Office\ContentMigrations;

use Tech\Atm\Office\Model\SegmentTime;
use Tech\Migrator\Services\BaseMigration;

class SegmentTimeMigration extends BaseMigration
{
    public function __construct()
    {
        parent::__construct(app(SegmentTime::class), null, null);
    }

    public static function slug(): string
    {
        return 'segment_time';
    }
}
