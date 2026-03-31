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
        Schema::table('information_items', static function (Blueprint $table): void {
            $table->string('template')->nullable();
        });
        Schema::table('information_tab_translations', static function (Blueprint $table): void {
            $table->string('subtitle')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('information_items', static function (Blueprint $table): void {
            $table->dropColumn('template');
        });
        Schema::table('information_tab_translations', static function (Blueprint $table): void {
            $table->dropColumn('subtitle');
        });
    }
};
