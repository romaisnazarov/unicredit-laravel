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
        Schema::create('menu_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('locale')->index();
            $table->foreignUuid('menu_id')->constrained('menus', indexName: 'idx_menu_translations_menu_id')->cascadeOnDelete();

            $table->unique(['menu_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_translations');
    }
};
