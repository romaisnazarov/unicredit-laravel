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
            $table->boolean('is_draft')->default(false);
            $table->foreignUuid('copy_id')->nullable()->constrained('page_builders')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_builders', static function (Blueprint $table): void {
            $table->dropColumn('is_draft');
            $table->dropColumn('copy_id');
        });
    }
};
