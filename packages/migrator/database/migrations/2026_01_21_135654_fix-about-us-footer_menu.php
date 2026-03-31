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
                    'id' => '0197d08e-68a0-70d8-b9a9-56501eecaab8',
                    'active' => true,
                    'sort' => 10,
                    'url' => '/o-nas/ustoychivoe-razvitie',
                    'menu_type_id' => '0197d07c-8a05-73f8-b130-c03175e26a6a',
                    'parent_id' => '0197d08d-5a5e-738d-b806-8f3a7976965b',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                    'target_blank' => false,
                    'page_builder_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Банк, ориентированный<br> на устойчивое развитие',
                    'locale' => 'ru',
                    'menu_id' => '0197d08e-68a0-70d8-b9a9-56501eecaab8',
                ],
            ],
        ];
    }
};
