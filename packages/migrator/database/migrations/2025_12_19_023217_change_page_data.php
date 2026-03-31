<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('page_builders')
            ->where('id', 'd434a191-999e-4a68-896c-d94e5c9d3fb9')
            ->update([
                'site_section_type_id' => '01987a7d-6200-736c-abb0-95a7f67f8fea',
                'parent_id' => 'e5db5398-830c-40e6-920d-5841cabdfe3b',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
