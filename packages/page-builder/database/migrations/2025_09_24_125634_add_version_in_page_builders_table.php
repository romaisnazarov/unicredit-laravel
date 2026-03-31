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
            $table->renameColumn('is_draft', 'is_draft_version');
            $table->json('version_data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_builders', static function (Blueprint $table): void {
            $table->renameColumn('is_draft_version', 'is_draft');
            $table->dropColumn(['version_data']);
        });
    }
};
