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
        Schema::create('page_section_builders', static function (Blueprint $table): void {
            $table->uuid('id');
            $table->primary('id');
            $table->unique('id');
            $table->integer('sort')->default(500);
            $table->string('type');
            $table->boolean('active')->default(true);
            $table->boolean('is_header')->nullable();
            $table->boolean('search_index')->default(false);
            $table->foreignUuid('page_builder_id')->constrained('page_builders', indexName: 'idx_page_section_builders_page_builder_id')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_section_builders');
    }
};
