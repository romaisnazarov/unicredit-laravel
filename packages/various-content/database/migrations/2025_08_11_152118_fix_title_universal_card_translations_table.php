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
        Schema::table('universal_card_translations', static function (Blueprint $table): void {
            $table->text('title')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('universal_card_translations')
            ->whereNull('title')
            ->update(['title' => '']);

        Schema::table('universal_card_translations', static function (Blueprint $table): void {
            $table->text('title')->nullable(false)->change();
        });
    }
};
