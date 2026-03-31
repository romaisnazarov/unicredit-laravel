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
        Schema::create('coin_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->json('content');
            $table->foreignUuid('coin_id')->constrained('coins')->cascadeOnDelete();
            $table->string('locale')->index();

            $table->unique(['coin_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coin_translations');
    }
};
