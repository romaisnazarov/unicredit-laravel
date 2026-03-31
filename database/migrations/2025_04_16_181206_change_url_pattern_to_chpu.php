<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $pages = DB::table('page_builders')
            ->join('page_builder_translations', 'page_builders.id', '=', 'page_builder_translations.page_builder_id')
            ->select('page_builders.id', 'page_builder_translations.title', 'page_builders.url_pattern')
            ->where('page_builder_translations.locale', '=', 'ru')
            ->whereNotNull('page_builders.parent_id')
            ->get();

        foreach ($pages as $page) {
            if (str_contains($page->url_pattern, '{')) {
                continue;
            }

            $chpuSlug = Str::slug($page->title, language: 'ru');

            if ($chpuSlug === $page->url_pattern) {
                continue;
            }

            DB::table('page_builders')
                ->where('id', $page->id)
                ->update(['url_pattern' => $chpuSlug]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
