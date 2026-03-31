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
        Schema::create('site_dictionary_translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('text')->nullable();
            $table->string('locale')->index();
            $table->foreignUuid('site_dictionary_id')->index()->constrained('site_dictionaries')->cascadeOnDelete();

            $table->unique(['site_dictionary_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_dictionary_translations');
    }
};
