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
        Schema::create('content_changes', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            ;
            $table->string('model_class');
            $table->string('model_id');
            $table->string('slug');
            $table->enum('action', ['created', 'updated', 'deleted', 'insert']);
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'processed_at']);
            $table->index(['model_class', 'model_id']);
            $table->index('slug');
            $table->index('action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_changes');
    }
};
