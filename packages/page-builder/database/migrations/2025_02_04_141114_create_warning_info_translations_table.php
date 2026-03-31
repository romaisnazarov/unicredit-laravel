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
        Schema::create('warning_info_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('text');
            $table->json('button')->nullable();
            $table->string('locale')->index();
            $table->foreignUuid('warning_info_id')->index()->constrained('warning_infos')->cascadeOnDelete();

            $table->unique(['warning_info_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warning_info_translations');
    }
};
