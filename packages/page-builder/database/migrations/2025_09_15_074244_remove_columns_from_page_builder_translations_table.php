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
        Schema::table('page_builder_translations', static function (Blueprint $table): void {
            $table->dropColumn(['meta_title', 'meta_description']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_builder_translations', static function (Blueprint $table): void {
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
        });
    }
};
