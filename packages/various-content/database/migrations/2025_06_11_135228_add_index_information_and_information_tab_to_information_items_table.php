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
            $table->index(['information_id', 'information_tab_id'], 'info_items_info_tab_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('information_items', static function (Blueprint $table): void {
            $table->dropIndex('info_items_info_tab_index');
        });
    }
};
