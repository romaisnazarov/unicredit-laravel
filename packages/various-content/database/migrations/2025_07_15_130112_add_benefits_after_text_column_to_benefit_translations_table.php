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
        Schema::table('benefit_translations', static function (Blueprint $table): void {
            $table->boolean('benefits_after_text')
                ->default(false)
                ->nullable()
                ->after('benefits');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('benefit_translations', static function (Blueprint $table): void {
            $table->dropColumn('benefits_after_text');
        });
    }
};
