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
        Schema::table('banner_translations', static function (Blueprint $table): void {
            $table->dropColumn('data');
            $table->string('button_link')->nullable();
            $table->string('button_caption')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banner_translations', static function (Blueprint $table): void {
            $table->json('data')->nullable();
            $table->dropColumn('button_link');
            $table->dropColumn('button_caption');
        });
    }
};
