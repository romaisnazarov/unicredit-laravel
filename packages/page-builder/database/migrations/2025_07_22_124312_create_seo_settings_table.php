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
        Schema::create('seo_settings', static function (Blueprint $table): void {
            $table->id();
            $table->string('page_title')->nullable();
            $table->string('redirect_url')->nullable();
            $table->boolean('noindex')->default(false);
            $table->boolean('nofollow')->default(false);
            $table->json('canonical_alternate')->nullable();
            $table->json('meta_data')->nullable();
            $table->json('og_data')->nullable();
            $table->foreignUuid('page_builder_id')->constrained('page_builders', indexName: 'idx_seo_settings_page_builder_id')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_settings');
    }
};
