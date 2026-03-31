<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('seo_settings', static function (Blueprint $table): void {
            $table->string('model_type')->nullable();
            $table->uuid('model_id')->nullable();

            $table->index(['model_type', 'model_id']);
        });

        DB::table('seo_settings')->update([
            'model_type' => PageBuilder::class,
            'model_id' => DB::raw('page_builder_id')
        ]);

        Schema::table('seo_settings', static function (Blueprint $table): void {
            $table->dropForeign('idx_seo_settings_page_builder_id');
            $table->dropColumn('page_builder_id');

            $table->string('model_type')->nullable(false)->change();
            $table->uuid('model_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('seo_settings', static function (Blueprint $table): void {
            $table->uuid('page_builder_id')->nullable()->after('id');
        });

        DB::table('seo_settings')
            ->where('model_type', '!=', PageBuilder::class)
            ->delete();

        $pageIds = DB::table('page_builders')->pluck('id');

        DB::table('seo_settings')
            ->where('model_type', PageBuilder::class)
            ->whereIn('model_id', $pageIds)
            ->update(['page_builder_id' => DB::raw('model_id')]);

        DB::table('seo_settings')
            ->where('model_type', PageBuilder::class)
            ->whereNotIn('model_id', $pageIds)
            ->delete();

        Schema::table('seo_settings', static function (Blueprint $table): void {
            $table->foreign('page_builder_id')
                ->references('id')
                ->on('page_builders')
                ->cascadeOnDelete();
        });

        Schema::table('seo_settings', static function (Blueprint $table): void {
            $table->dropMorphs('model');
        });
    }
};
