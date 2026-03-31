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
        Schema::table('banners', static function (Blueprint $table): void {
            $table->foreignUuid('setting_icon_id')
                ->nullable()
                ->constrained('settings');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', static function (Blueprint $table): void {
            $table->dropColumn('setting_icon_id');
        });
    }
};
