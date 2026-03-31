<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        PageSectionBuilder::whereType('banner-tab')->first()?->update(['type' => 'banner-tabs']);
        PageSectionBuilder::whereType('new-list')->first()?->update(['type' => 'news-list']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        PageSectionBuilder::whereType('banner-tabs')->first()?->update(['type' => 'banner-tab']);
        PageSectionBuilder::whereType('news-list')->first()?->update(['type' => 'new-list']);
    }
};
