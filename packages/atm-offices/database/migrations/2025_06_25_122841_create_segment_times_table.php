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
        Schema::create('segment_times', static function (Blueprint $table): void {
            $table->uuid('id');
            $table->primary('id');
            $table->unique('id');
            $table->unsignedSmallInteger('day');
            $table->time('start');
            $table->time('end');
            $table->timestamps();

            $table->unique(['day', 'start', 'end']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('segment_times');
    }
};
