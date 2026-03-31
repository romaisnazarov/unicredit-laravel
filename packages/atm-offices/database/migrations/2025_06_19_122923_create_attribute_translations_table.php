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
        Schema::create('attribute_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('name');

            $table->foreignUuid('attribute_id')->constrained('attributes')->cascadeOnDelete();
            $table->string('locale')->index();

            $table->unique(['attribute_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attribute_translations');
    }
};
