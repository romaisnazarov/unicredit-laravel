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
                    'id' => '0197c7bf-09e4-73b8-84e9-29eeddfe1eba',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute#a41508c7',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'parent_id' => '0197c7bb-f426-73b9-9853-d21dcef2b051',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Система быстрых платежей',
                    'locale' => 'ru',
                    'menu_id' => '0197c7bf-09e4-73b8-84e9-29eeddfe1eba',
                ],
            ],
        ];
    }
};
