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
        Schema::create('report_processes', static function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('dc', 4);
            $table->smallInteger('state')->default(0);
            $table->string('info')->nullable();
            $table->text('error_info')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_processes');
    }
};
