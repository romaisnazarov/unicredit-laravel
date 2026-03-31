<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $pageId = '18c29494-a1eb-4f31-b9cd-579d7cef6623';

        $sectionIds = DB::table('page_section_builders')
            ->where('page_builder_id', $pageId)
            ->pluck('id')
            ->toArray();

        if (!empty($sectionIds)) {
            DB::table('menu_type_page_section_builder')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_banners')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_partner')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_program')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_documents')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_information')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_benefits')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_short_code')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_universal_card_categories')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_faq_groups')
                ->whereIn('page_section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_program_categories')
                ->whereIn('section_builder_id', $sectionIds)
                ->delete();

            DB::table('page_section_builder_translations')
                ->whereIn('section_id', $sectionIds)
                ->delete();

            DB::table('page_section_builders')
                ->whereIn('id', $sectionIds)
                ->delete();
        }

        DB::table('page_builder_translations')
            ->where('page_builder_id', $pageId)
            ->delete();

        DB::table('seo_settings')
            ->where('model_type', 'Tech\Page\Builder\Model\PageBuilders\PageBuilder')
            ->where('model_id', $pageId)
            ->delete();

        DB::table('page_builder_scripts')
            ->where('page_builder_id', $pageId)
            ->delete();

        DB::table('publish_schedules')
            ->where('model_type', 'Tech\Page\Builder\Model\PageBuilders\PageBuilder')
            ->where('model_id', $pageId)
            ->delete();

        DB::table('page_builders')
            ->where('id', $pageId)
            ->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
