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
            $table->string('post_description')->nullable();
            $table->text('title')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropColumns('universal_card_translations', ['post_description']);

        Schema::table('universal_card_translations', static function (Blueprint $table): void {
            $table->dropColumn('title');
        });
    }
};
