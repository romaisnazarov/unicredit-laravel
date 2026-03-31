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
                    'id' => '019a9ccd-f09b-72a6-bb62-c7fac227db99',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/finansovym-institutam/investbankovskie-uslugi/finansovye-rynki-i-obligatsii',
                    'menu_type_id' => '0198dd1a-6193-705f-8346-2d9a5b65419b',
                    'parent_id' => '0198dd1b-cd6b-718c-8b95-1cade76ae69a',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '019a9cce-87fd-7288-bcc5-fa04ef5fbbeb',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/finansovym-institutam/investbankovskie-uslugi/korporativnye-finansy',
                    'menu_type_id' => '0198dd1a-6193-705f-8346-2d9a5b65419b',
                    'parent_id' => '0198dd1b-cd6b-718c-8b95-1cade76ae69a',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Финансовые рынки',
                    'locale' => 'ru',
                    'menu_id' => '019a9ccd-f09b-72a6-bb62-c7fac227db99',
                ],
                1 => [
                    'title' => 'Корпоративные финансы',
                    'locale' => 'ru',
                    'menu_id' => '019a9cce-87fd-7288-bcc5-fa04ef5fbbeb',
                ],
            ],
        ];
    }
};
