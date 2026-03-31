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
            $table->text('post_description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('UPDATE universal_card_translations 
                      SET post_description = LEFT(post_description, 255) 
                      WHERE LENGTH(post_description) > 255');

        Schema::table('universal_card_translations', static function (Blueprint $table): void {
            $table->string('post_description')->nullable()->change();
        });
    }
};
