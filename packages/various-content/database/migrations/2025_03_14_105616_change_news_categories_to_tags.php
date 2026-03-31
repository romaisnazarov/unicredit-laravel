<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('news_categories_translations', static function (Blueprint $table): void {
            $table->renameColumn('news_categories_id', 'news_tag_id');
        });

        Schema::table('news_category', static function (Blueprint $table): void {
            $table->renameColumn('news_categories_id', 'news_tag_id');
        });

        Schema::table('news_categories', static function (Blueprint $table): void {
            $table->string('color')->nullable();
        });

        Schema::rename('news_category', 'news_tag');
        Schema::rename('news_categories', 'news_tags');
        Schema::rename('news_categories_translations', 'news_tag_translations');

        Schema::table('news', static function (Blueprint $table): void {
            $table->dropColumn('page_section_builder_id');
        });

        Schema::table('news_translations', static function (Blueprint $table): void {
            $table->dropColumn('tag');
        });

        Schema::table('news_tag', static function (Blueprint $table): void {
            $table->id();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news_tag', static function (Blueprint $table): void {
            $table->dropColumn('id');
        });

        Schema::table('news_translations', static function (Blueprint $table): void {
            $table->string('tag')->nullable();
        });

        Schema::table('news', static function (Blueprint $table): void {
            $table->foreignUuid('page_section_builder_id')
                ->nullable()
                ->constrained('page_section_builders')
                ->cascadeOnDelete();
        });

        Schema::rename('news_tag', 'news_category');
        Schema::rename('news_tags', 'news_categories');
        Schema::rename('news_tag_translations', 'news_categories_translations');

        Schema::table('news_categories', static function (Blueprint $table): void {
            $table->dropColumn('color');
        });

        Schema::table('news_categories_translations', static function (Blueprint $table): void {
            $table->renameColumn('news_tag_id', 'news_categories_id');
        });

        Schema::table('news_category', static function (Blueprint $table): void {
            $table->renameColumn('news_tag_id', 'news_categories_id');
        });
    }
};
