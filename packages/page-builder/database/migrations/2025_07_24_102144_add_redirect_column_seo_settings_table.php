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
        Schema::table('seo_settings', static function (Blueprint $table): void {
            $table->boolean('redirect')->default(false);
            $table->dropColumn('redirect_url');
            $table->foreignUuid('redirect_page_builder_id')->constrained('page_builders')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seo_settings', static function (Blueprint $table): void {
            $table->dropColumn('redirect');
            $table->string('redirect_url')->nullable();
            $table->dropColumn('redirect_page_builder_id');
        });
    }
};
