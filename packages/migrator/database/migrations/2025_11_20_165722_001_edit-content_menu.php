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
                    'id' => '0197c7be-193c-71fa-aaeb-c6e7d90610d3',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/obnovlenie-dannyh',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'parent_id' => '0197c7bd-2a98-72b5-9fd3-d99136227630',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Обновление идентификационных данных',
                    'locale' => 'ru',
                    'menu_id' => '0197c7be-193c-71fa-aaeb-c6e7d90610d3',
                ],
            ],
        ];
    }
};
