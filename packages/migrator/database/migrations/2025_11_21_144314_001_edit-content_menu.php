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
                    'id' => '019a96ae-5a97-7388-ac31-db7b68782ae2',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/private-banking/karty/bankovskie-karty',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'parent_id' => '019a96a0-cdef-72ad-9046-d33ed7b80904',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                1 => [
                    'id' => '0199e755-35b7-7065-b28d-37c93a42f0a9',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/private-banking/o-private-banking/kto-my-i-kakie-uslugi-predostavlyaem',
                    'menu_type_id' => '019812d1-44eb-7157-8733-8b17b2350719',
                    'parent_id' => '019812d3-2fa1-7164-a167-c0d54518efe3',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Кто мы и какие услуги предоставляем',
                    'locale' => 'ru',
                    'menu_id' => '0199e755-35b7-7065-b28d-37c93a42f0a9',
                ],
                1 => [
                    'title' => 'Банковские карты',
                    'locale' => 'ru',
                    'menu_id' => '019a96ae-5a97-7388-ac31-db7b68782ae2',
                ],
            ],
        ];
    }
};
