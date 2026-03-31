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
                    'id' => '019a5e76-82d6-7170-9346-4362ff2adbfb',
                    'active' => true,
                    'sort' => 500,
                    'url' => '#',
                    'menu_type_id' => '019a5e76-10ad-7220-b8aa-a382010db1a4',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                1 => [
                    'id' => '019a5e76-aa14-70cf-9c4b-90e57abc30d0',
                    'active' => true,
                    'sort' => 500,
                    'url' => '#',
                    'menu_type_id' => '019a5e76-10ad-7220-b8aa-a382010db1a4',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                2 => [
                    'id' => '019a5e76-d8b0-71a9-86dd-102dd665ea02',
                    'active' => true,
                    'sort' => 500,
                    'url' => '#',
                    'menu_type_id' => '019a5e76-10ad-7220-b8aa-a382010db1a4',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                3 => [
                    'id' => '019a5e76-f261-7141-b153-ab106107531f',
                    'active' => true,
                    'sort' => 500,
                    'url' => '#',
                    'menu_type_id' => '019a5e76-10ad-7220-b8aa-a382010db1a4',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                4 => [
                    'id' => '019a5e77-1677-7235-a375-9f706f592a19',
                    'active' => true,
                    'sort' => 500,
                    'url' => 'subtitle',
                    'menu_type_id' => '019a5e76-10ad-7220-b8aa-a382010db1a4',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Subtitle',
                    'locale' => 'ru',
                    'menu_id' => '019a5e76-82d6-7170-9346-4362ff2adbfb',
                ],
                1 => [
                    'title' => 'Subtitle',
                    'locale' => 'ru',
                    'menu_id' => '019a5e76-aa14-70cf-9c4b-90e57abc30d0',
                ],
                2 => [
                    'title' => 'Subtitle',
                    'locale' => 'ru',
                    'menu_id' => '019a5e76-d8b0-71a9-86dd-102dd665ea02',
                ],
                3 => [
                    'title' => 'Subtitle',
                    'locale' => 'ru',
                    'menu_id' => '019a5e76-f261-7141-b153-ab106107531f',
                ],
                4 => [
                    'title' => 'Subtitle',
                    'locale' => 'ru',
                    'menu_id' => '019a5e77-1677-7235-a375-9f706f592a19',
                ],
            ],
        ];
    }
};
