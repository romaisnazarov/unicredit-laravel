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
        Schema::table('news', static function (Blueprint $table): void {
            $table->string('slug')->nullable();
        });

        $newsWithoutSlugs = DB::table('news')->whereNull('slug')->get();
        $newsWithoutSlugs->each(static function (stdClass $news): void {
            $newsTranslation = DB::table('news_translations')->select('title')->where('news_id', $news->id)->first('title');
            DB::table('news')
                ->where('id', $news->id)
                ->update(['slug' => Str::slug(strip_tags($newsTranslation->title))]);
        });

        Schema::table('news', static function (Blueprint $table): void {
            $table->string('slug')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', static function (Blueprint $table): void {
            $table->dropColumn('slug');
        });
    }
};
