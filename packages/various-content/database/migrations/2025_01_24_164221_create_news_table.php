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
        Schema::create('news', static function (Blueprint $table): void {
            $table->uuid('id')->primary()->unique();
            $table->boolean('active')->default(true);
            $table->integer('sort')->default(500);
            $table->foreignUuid('page_section_builder_id')
                ->nullable()
                ->constrained('page_section_builders')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
