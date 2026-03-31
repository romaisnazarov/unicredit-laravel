<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('page_section_builder_documents')
            ->whereIn('id', [229, 154])
            ->delete();

        DB::table('page_section_builders')
            ->where('id', '01980a5e-b31c-7080-a6e8-76f827634798')
            ->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
