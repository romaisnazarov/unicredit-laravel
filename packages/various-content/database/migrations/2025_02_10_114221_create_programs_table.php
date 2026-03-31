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
        Schema::create('programs', static function (Blueprint $table): void {
            $table->uuid('id')->primary()->unique();
            $table->boolean('active')->default(true);
            $table->integer('sort')->default(500);
            $table->foreignUuid('program_category_id')
                ->constrained('program_categories')
                ->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('program_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();

            $table->foreignUuid('program_id')
                ->constrained('programs')
                ->cascadeOnDelete();
            $table->string('locale')->index();
            $table->unique(['program_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_translations');
        Schema::dropIfExists('programs');
    }
};
