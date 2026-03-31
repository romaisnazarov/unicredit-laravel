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
        Schema::create('information_item_translations', static function (Blueprint $table): void {
            $table->id();
            $table->json('data')->nullable();
            $table->foreignUuid('information_item_id')->constrained('information_items')->cascadeOnDelete();
            $table->string('locale')->index();

            $table->unique(['information_item_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('information_item_translations');
    }
};
