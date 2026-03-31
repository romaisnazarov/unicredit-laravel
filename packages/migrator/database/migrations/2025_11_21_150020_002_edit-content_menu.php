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
                    'id' => '9e1514c0-e0ad-448b-9066-197d538cc395',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/o-nas/pressa-i-media/kontakty-press-tsentra',
                    'menu_type_id' => '9e15149c-a5c8-4032-beaa-019b103c01b5',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '9e1514d4-a657-4e2c-8040-b25fe70b1445',
                    'active' => true,
                    'sort' => 110,
                    'url' => '/o-nas/upravlenie/reytingi-i-nagrady',
                    'menu_type_id' => '9e15149c-a5c8-4032-beaa-019b103c01b5',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Реквизиты',
                    'locale' => 'ru',
                    'menu_id' => '9e1514d4-a657-4e2c-8040-b25fe70b1445',
                ],
                1 => [
                    'title' => 'Contacts',
                    'locale' => 'en',
                    'menu_id' => '9e1514c0-e0ad-448b-9066-197d538cc395',
                ],
                2 => [
                    'title' => 'Requisites',
                    'locale' => 'en',
                    'menu_id' => '9e1514d4-a657-4e2c-8040-b25fe70b1445',
                ],
                3 => [
                    'title' => 'Контакты',
                    'locale' => 'ru',
                    'menu_id' => '9e1514c0-e0ad-448b-9066-197d538cc395',
                ],
            ],
        ];
    }
};
