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
        Schema::create('site_section_type_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->foreignUuid('site_section_type_id')->constrained('site_section_types', indexName: 'idx_site_section_type_translation_site_section_type_id')->cascadeOnDelete();
            $table->string('locale')->index();

            $table->unique(['site_section_type_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_section_type_translations');
    }
};
