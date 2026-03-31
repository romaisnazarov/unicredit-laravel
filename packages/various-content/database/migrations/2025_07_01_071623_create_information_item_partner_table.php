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
        Schema::create('information_item_partner', static function (Blueprint $table): void {
            $table->uuid('information_item_id');
            $table->uuid('partner_id');
            $table->smallInteger('sort')->default(0);
            $table->primary(['information_item_id', 'partner_id']);
            $table->foreign('information_item_id')
                ->references('id')
                ->on('information_items')
                ->onDelete('cascade');

            $table->foreign('partner_id')
                ->references('id')
                ->on('partners')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('information_item_partner');
    }
};
