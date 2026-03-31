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
        Schema::create('document_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->foreignUuid('document_id')->constrained('documents')->cascadeOnDelete();
            $table->string('locale')->index();

            $table->unique(['document_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_translations');
    }
};
