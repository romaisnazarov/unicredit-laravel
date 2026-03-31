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
                    'id' => '0196c9df-654b-7376-930f-c82f99815da4',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/o-nas/pressa-i-media/kontakty-press-tsentra',
                    'menu_type_id' => '9e239a5b-ec32-41f1-84f6-4aaf426391e7',
                    'parent_id' => '9e239aff-b947-406f-a607-8f3e2c3474ef',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                1 => [
                    'id' => '0196c9de-7c2b-733f-90f7-774cef6fe12a',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/o-nas/pressa-i-media/novosti',
                    'menu_type_id' => '9e239a5b-ec32-41f1-84f6-4aaf426391e7',
                    'parent_id' => '9e239aff-b947-406f-a607-8f3e2c3474ef',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Новости',
                    'locale' => 'ru',
                    'menu_id' => '0196c9de-7c2b-733f-90f7-774cef6fe12a',
                ],
                1 => [
                    'title' => 'Контакты пресс-центра',
                    'locale' => 'ru',
                    'menu_id' => '0196c9df-654b-7376-930f-c82f99815da4',
                ],
            ],
        ];
    }
};
