<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use My\Module\Nestedset\NestedSet;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('page_builders', static function (Blueprint $table): void {
            $table->uuid('id');
            $table->primary('id');
            $table->unique('id');
            $table->boolean('active')->default(true);
            $table->integer('sort')->default(500);
            $table->string('url_pattern')->nullable();
            $table->boolean('search_index')->default(false);
            $table->foreignUuid('site_section_type_id')->constrained('site_section_types', indexName: 'idx_page_builders_site_section_type_id')->nullOnDelete();
            NestedSet::columns($table);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_builders');
    }
};
