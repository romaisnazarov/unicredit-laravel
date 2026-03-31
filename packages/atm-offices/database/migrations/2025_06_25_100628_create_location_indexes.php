<?php

declare(strict_types=1);
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('locations', static function ($table): void {
            $table->index(['lat', 'lon', 'type', 'locale'], 'idx_locations_lat_lon_type_locale');
        });


        Schema::table('attribute_value_location', static function ($table): void {
            $table->index('location_id', 'idx_avl_location_id');
        });


        Schema::table('attribute_value_location', static function ($table): void {
            $table->index('attribute_value_id', 'idx_avl_attribute_value_id');
        });
    }

    public function down(): void
    {
        Schema::table('locations', static function ($table): void {
            $table->dropIndex('idx_locations_lat_lon_type_locale');
        });

        Schema::table('attribute_value_location', static function ($table): void {
            $table->dropIndex('idx_avl_location_id');
            $table->dropIndex('idx_avl_attribute_value_id');
        });
    }
};
