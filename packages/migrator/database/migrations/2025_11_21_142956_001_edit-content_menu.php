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
                    'id' => '019a9cac-040a-70a5-ad36-fe449892a7fe',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/korporativnym-klientam/drugie-uslugi/lizing',
                    'menu_type_id' => '0198566f-1cca-708e-afdc-ea83fb8a9595',
                    'parent_id' => '019a9caa-c276-711a-ae79-8b27bda18a9a',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '019a9cad-7d16-70aa-9dc4-f172c9d0aca1',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/korporativnym-klientam/drugie-uslugi/finansirovanie-torgovli',
                    'menu_type_id' => '0198566f-1cca-708e-afdc-ea83fb8a9595',
                    'parent_id' => '019a9caa-c276-711a-ae79-8b27bda18a9a',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Лизинг',
                    'locale' => 'ru',
                    'menu_id' => '019a9cac-040a-70a5-ad36-fe449892a7fe',
                ],
                1 => [
                    'title' => 'Финансирование торговли',
                    'locale' => 'ru',
                    'menu_id' => '019a9cad-7d16-70aa-9dc4-f172c9d0aca1',
                ],
            ],
        ];
    }
};
