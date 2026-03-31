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
        Schema::table('programs', static function (Blueprint $table): void {
            $table->foreignUuid('program_category_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('programs')->whereNull('program_category_id')->delete();
        Schema::table('programs', static function (Blueprint $table): void {
            $table->foreignUuid('program_category_id')->nullable('false')->change();
        });
    }
};
