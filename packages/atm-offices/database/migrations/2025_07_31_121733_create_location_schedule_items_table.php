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
        Schema::create('location_schedule_items', static function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('location_schedule_id')->constrained('location_schedules')->cascadeOnDelete();
            $table->foreignUuid('location_schedule_label_id')->constrained('location_schedule_labels')->cascadeOnDelete();
            $table->foreignUuid('segment_time_id')->constrained('segment_times')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('location_schedule_items');
    }
};
