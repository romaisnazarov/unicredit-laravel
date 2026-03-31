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
            $table->string('admin_title')->nullable()->after('title');
        });

        Schema::table('page_builder_translations', static function (Blueprint $table): void {
            $table->string('admin_title')->nullable()->after('title');
        });

        Schema::table('banner_translations', static function (Blueprint $table): void {
            $table->string('admin_title')->nullable()->after('title');
        });

        Schema::table('benefit_translations', static function (Blueprint $table): void {
            $table->string('admin_title')->nullable()->after('title');
        });

        Schema::table('program_translations', static function (Blueprint $table): void {
            $table->string('admin_title')->nullable()->after('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_translations', static function (Blueprint $table): void {
            $table->dropColumn('admin_title');
        });

        Schema::table('page_builder_translations', static function (Blueprint $table): void {
            $table->dropColumn('admin_title');
        });

        Schema::table('banner_translations', static function (Blueprint $table): void {
            $table->dropColumn('admin_title');
        });

        Schema::table('benefit_translations', static function (Blueprint $table): void {
            $table->dropColumn('admin_title');
        });

        Schema::table('program_translations', static function (Blueprint $table): void {
            $table->dropColumn('admin_title');
        });
    }
};
