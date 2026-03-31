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
        Schema::table('menus', static function (Blueprint $table): void {
            $table->boolean('is_bold')->default(false)->nullable();
            $table->boolean('is_link')->default(true)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', static function (Blueprint $table): void {
            $table->dropColumn('is_bold');
            $table->dropColumn('is_link');
        });
    }
};
