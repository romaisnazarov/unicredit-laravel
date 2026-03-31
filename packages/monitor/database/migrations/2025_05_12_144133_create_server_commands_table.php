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
        Schema::dropIfExists('server_commands');
        Schema::create('server_commands', static function (Blueprint $table): void {
            $table->id();
            $table->string('dc', 4);
            $table->string('name', 50);
            $table->string('slug');
            $table->smallInteger('status')->nullable();
            $table->text('output')->nullable();
            $table->timestamp('executed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('server_commands');
    }
};
