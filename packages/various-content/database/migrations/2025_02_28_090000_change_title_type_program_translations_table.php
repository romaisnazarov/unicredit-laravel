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
        Schema::table('program_translations', static function (Blueprint $table): void {
            $table->text('title')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('program_translations', static function (Blueprint $table): void {
            DB::select('UPDATE program_translations
            SET title = LEFT(title, 255)
            WHERE LENGTH(title) > 255;');
            $table->string('title')->change();
        });
    }
};
