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
        Schema::create('news_categories', static function (Blueprint $table): void {
            $table->uuid('id');
            $table->primary('id');
            $table->unique('id');
            $table->boolean('active')->default(true);
            $table->integer('sort')->default(500);
            $table->timestamps();
        });
        Schema::create('news_categories_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->foreignUuid('news_categories_id')->constrained('news_categories')->cascadeOnDelete();
            $table->string('locale')->index();
            $table->timestamps();
        });

        Schema::create('news_category', static function (Blueprint $table): void {
            $table->foreignUuid('news_id')->constrained('news')->cascadeOnDelete();
            $table->foreignUuid('news_categories_id')->constrained('news_categories')->cascadeOnDelete()->nu;
            $table->integer('sort')->default(500);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_category');
        Schema::dropIfExists('news_categories_translations');
        Schema::dropIfExists('news_categories');
    }
};
