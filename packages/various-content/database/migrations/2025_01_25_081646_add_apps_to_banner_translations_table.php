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
            $table->string('tab_title')->nullable();
            $table->text('qr_title')->nullable();
            $table->json('apps_list')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banner_translations', static function (Blueprint $table): void {
            $table->dropColumn('tab_title');
            $table->dropColumn('qr_title');
            $table->dropColumn('apps_list');
        });
    }
};
