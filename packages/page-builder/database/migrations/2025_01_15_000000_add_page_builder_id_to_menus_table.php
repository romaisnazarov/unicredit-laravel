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
            $table->foreignUuid('page_builder_id')
                ->nullable()
                ->after('url')
                ->constrained('page_builders')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', static function (Blueprint $table): void {
            $table->dropForeign(['page_builder_id']);
            $table->dropColumn('page_builder_id');
        });
    }
};
