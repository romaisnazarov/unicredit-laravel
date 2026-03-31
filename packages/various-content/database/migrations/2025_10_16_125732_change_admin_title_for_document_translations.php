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
        Schema::table('document_translations', static function (Blueprint $table): void {
            $table->text('admin_title')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $translations = DB::table('document_translations')
            ->whereRaw('LENGTH(admin_title) > 255')
            ->get();

        foreach ($translations as $translation) {
            DB::table('document_translations')
                ->where('id', $translation->id)
                ->update([
                    'admin_title' => mb_substr($translation->admin_title, 0, 252).'...'
                ]);
        }

        Schema::table('document_translations', static function (Blueprint $table): void {
            $table->string('admin_title', 255)->nullable()->change();
        });
    }
};
