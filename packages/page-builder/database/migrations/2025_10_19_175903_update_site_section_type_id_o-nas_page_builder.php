<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        PageBuilder::where('id', '01995666-8bfc-73ce-807e-2ef49f775b68')
            ->update(['site_section_type_id' => '01987a7d-6200-736c-abb0-95a7f67f8fea']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
