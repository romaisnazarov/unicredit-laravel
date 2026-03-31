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
            ->where('id', '0198082b-2b92-71c6-a6ef-7fe138b08fcd')
            ->update([
                'parent_id' => '019aa0de-ca27-7004-800c-d23c82781f0d'
            ]);

        DB::table('page_builders')
            ->where('id', '0198096c-b946-7093-8821-34c50d791e16')
            ->update([
                'active' => false
            ]);

        DB::table('page_builders')
            ->where('id', '0198182d-4604-72fb-a6a8-ee2f07d71338')
            ->update([
                'active' => false
            ]);

        DB::table('page_section_builders')
            ->where('id', '0199bdd7-4a93-714d-8677-46c0545165ce')
            ->update([
                'active' => false
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
