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
        Schema::create('menu_type_page_section_builder', static function (Blueprint $table): void {
            $table->foreignUuid('menu_type_id')->constrained('menu_types')->cascadeOnDelete();
            $table->foreignUuid('page_section_builder_id')->constrained('page_section_builders')->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_type_page_section_builder');
    }
};
