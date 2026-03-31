<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\BaseMigration;
use Tech\Various\Content\Models\Faq\FaqGroup;

class FaqGroupMigration extends BaseMigration
{
    public function __construct()
    {
        parent::__construct(app(FaqGroup::class), null, null);
    }

    public static function slug(): string
    {
        return 'faq_group';
    }
}
