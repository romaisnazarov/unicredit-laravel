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
                    'id' => '9e116f48-cfac-4262-9943-6aecf5c8e448',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/vklady-i-investitsii/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent',
                    'menu_type_id' => '9e116992-42e9-4f75-895c-05600468cff6',
                    'parent_id' => '9e116b9c-f444-49c8-bfd6-b6ecb8365045',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 2,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Вклады',
                    'locale' => 'ru',
                    'menu_id' => '9e116f48-cfac-4262-9943-6aecf5c8e448',
                ],
                1 => [
                    'title' => 'Deposits',
                    'locale' => 'en',
                    'menu_id' => '9e116f48-cfac-4262-9943-6aecf5c8e448',
                ],
            ],
        ];
    }
};
