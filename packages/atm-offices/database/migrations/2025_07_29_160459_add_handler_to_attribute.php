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
        Schema::table('attributes', static function (Blueprint $table): void {
            $table->unsignedSmallInteger('type')->nullable();
        });

        Schema::table('attribute_values', static function (Blueprint $table): void {
            $table->json('options')->nullable();
            $table->dropColumn('icon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attributes', static function (Blueprint $table): void {
            $table->dropColumn('type');
        });

        Schema::table('attribute_values', static function (Blueprint $table): void {
            $table->dropColumn('options');
            $table->string('icon')->nullable();
        });
    }
};
