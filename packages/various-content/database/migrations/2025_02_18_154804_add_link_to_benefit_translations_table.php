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
        Schema::table('benefit_translations', static function (Blueprint $table): void {
            $table->string('link')->nullable();
            $table->string('link_caption')->nullable();
            $table->boolean('link_as_button')->nullable();
            $table->string('title_class')->nullable();
            $table->boolean('description_has_wrap')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('benefit_translations', static function (Blueprint $table): void {
            $table->dropColumn(['link', 'link_caption', 'link_as_button', 'description_has_wrap', 'title_class']);
        });
    }
};
