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
        Schema::table('page_builders', static function (Blueprint $table): void {
            $table->boolean('hide_navigation')->default(false);
            $table->boolean('hide_from_search')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_builders', static function (Blueprint $table): void {
            $table->dropColumn('hide_navigation', 'hide_from_search');
        });
    }
};
