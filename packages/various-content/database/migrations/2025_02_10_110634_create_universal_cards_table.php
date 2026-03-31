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
        Schema::create('universal_cards', static function (Blueprint $table): void {
            $table->uuid('id');
            $table->primary('id');
            $table->unique('id');
            $table->boolean('active')->default(false);
            $table->smallInteger('sort')->default(0);
            $table->string('icon')->nullable();
            $table->foreignUuid('universal_card_section_category_id')->constrained('universal_card_section_categories')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universal_cards');
    }
};
