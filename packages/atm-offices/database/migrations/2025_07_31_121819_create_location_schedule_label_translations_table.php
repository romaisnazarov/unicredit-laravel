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
        Schema::create('location_schedule_label_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('name');

            $table->foreignUuid('location_schedule_label_id')->constrained('location_schedule_labels')->cascadeOnDelete();
            $table->string('locale');

            $table->unique(['location_schedule_label_id', 'locale'], 'schedule_label_id_locale_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('location_schedule_label_translations');
    }
};
