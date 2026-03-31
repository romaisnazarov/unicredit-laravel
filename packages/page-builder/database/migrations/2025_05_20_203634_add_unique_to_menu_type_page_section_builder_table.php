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
        Schema::table('menu_type_page_section_builder', static function (Blueprint $table): void {
            $table->unique(['page_section_builder_id', 'position'], 'menu_type_page_section_builder_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_type_page_section_builder', static function (Blueprint $table): void {
            $table->dropUnique('menu_type_page_section_builder_unique');
        });
    }
};
