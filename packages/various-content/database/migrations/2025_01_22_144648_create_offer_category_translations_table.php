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
        Schema::create('offer_category_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->foreignUuid('offer_category_id')->constrained('offer_categories')->cascadeOnDelete();
            $table->string('locale')->index();

            $table->unique(['offer_category_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offer_category_translations');
    }
};
