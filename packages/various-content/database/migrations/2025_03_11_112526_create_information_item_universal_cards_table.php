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
        Schema::create('information_item_universal_card_categories', static function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('information_item_id')->constrained('information_items')->cascadeOnDelete();
            $table->foreignUuid('universal_card_category_id')->constrained('universal_card_section_categories')->cascadeOnDelete();
            $table->string('template')->nullable();
            $table->integer('sort')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('information_item_universal_card_categories');
    }
};
