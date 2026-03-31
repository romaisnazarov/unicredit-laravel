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
        Schema::create('searchables', static function (Blueprint $table): void {
            $table->id();
            $table->string('type');
            $table->string('searchable_id');
            $table->string('searchable_type');
            $table->string('column');
            $table->text('value');
            $table->index(['type', 'column']);
            $table->index('value');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('searchables');
    }
};
