<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->down($this->getMigrationData());
    }

    protected function getAttachmentPath(): string
    {
        return implode('/', [
            __DIR__,
            'attachments',
            basename(__FILE__, '.php')
        ]);
    }

    protected function getMigrationData(): array
    {
        return [
            'version' => '0.0.2',
            'items' => [
                0 => [
                    'id' => '0197c7bc-fa7b-702f-b53e-79abfb3894ff',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'parent_id' => '0197c7bb-b7bd-70f6-8db0-e092199c6559',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                1 => [
                    'id' => '0197c7bd-c3a8-719b-8e83-345c8a287615',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'parent_id' => '0197c7bc-fa7b-702f-b53e-79abfb3894ff',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Расчетно-кассовое обслуживание',
                    'locale' => 'ru',
                    'menu_id' => '0197c7bc-fa7b-702f-b53e-79abfb3894ff',
                ],
                1 => [
                    'title' => 'Переводы в рублях и валюте',
                    'locale' => 'ru',
                    'menu_id' => '0197c7bd-c3a8-719b-8e83-345c8a287615',
                ],
            ],
        ];
    }
};
