<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use PDPhilip\OpenSearch\Schema\IndexBlueprint;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (class_exists(PDPhilip\OpenSearch\Schema\Schema::class) && $this->hasConnection()) {
            PDPhilip\OpenSearch\Schema\Schema::create('pages', static function (IndexBlueprint $index): void {
                $index->text('title');
                $index->text('body');
                $index->keyword('locale');
                $index->keyword('link');
                $index->keyword('page_id');
                $index->keyword('site_section_id');
                $index->keyword('entity_name');
                $index->keyword('entity_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (class_exists(PDPhilip\OpenSearch\Schema\Schema::class) && $this->hasConnection()) {
            PDPhilip\OpenSearch\Schema\Schema::deleteIfExists('pages');
        }
    }

    public function hasConnection(): bool
    {
        try {
            return (bool)DB::connection('opensearch')->getPdo();
        } catch (PDOException $exception) {
            return false;
        }
    }
};
