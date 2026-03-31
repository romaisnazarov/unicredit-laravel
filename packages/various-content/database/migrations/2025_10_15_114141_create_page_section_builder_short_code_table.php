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
        Schema::create('page_section_builder_short_code', static function (Blueprint $table): void {
            $table->uuid('page_section_builder_id');
            $table->uuid('short_code_id');
            $table->integer('count');
            $table->primary(['page_section_builder_id', 'short_code_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_section_builder_short_code');
    }
};
