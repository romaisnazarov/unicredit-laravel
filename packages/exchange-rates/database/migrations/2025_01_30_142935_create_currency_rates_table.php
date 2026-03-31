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
        Schema::create('currency_rates', static function (Blueprint $table): void {
            $table->id();
            $table->string('external_id');
            $table->string('currency_debit', 3);
            $table->string('currency_credit', 3);
            $table->string('rate_type');
            $table->float('buy_rate');
            $table->float('sell_rate');
            $table->string('branches')->nullable();
            $table->timestamp('date_from')->nullable();
            $table->timestamp('date_to')->nullable();
            $table->timestamps();

            $table->index(['currency_debit', 'currency_credit', 'rate_type', 'date_to']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_rates');
    }
};
