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
        Schema::create('page_section_builder_program_categories', static function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('section_builder_id')->constrained('page_section_builders')->cascadeOnDelete();
            $table->foreignUuid('program_category_id')->constrained('program_categories')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_section_builder_program_categories');
    }
};
