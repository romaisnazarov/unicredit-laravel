<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderMigration::class)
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
            'version' => '0.0.1',
            'items' => [
                0 => [
                    'id' => '9e75fcfd-acf3-4a94-9d7e-f7c0bdeeb1b1',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'kursy-valyut',
                    'parent_id' => '019aa0d4-917b-72c5-a758-31f924a200da',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => 'exchange_rates',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 299,
                    '_rgt' => 300,
                ],
                1 => [
                    'id' => 'a31b8c3a-217d-470d-ad07-d0a25bf0f225',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'perevod-s-karty-na-kartu',
                    'parent_id' => '019aa0d4-917b-72c5-a758-31f924a200da',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '01992878-99b6-72ce-b56a-cf8c26d8cd8f',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '1',
                        'footer:base' => '1',
                    ],
                    'version_data' => [
                        'version' => 1.1,
                        'title' => 'Перевод с карты на карту v.1.1',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 301,
                    '_rgt' => 302,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Exchange rates',
                    'description' => null,
                    'page_builder_id' => '9e75fcfd-acf3-4a94-9d7e-f7c0bdeeb1b1',
                    'locale' => 'en',
                    'navigation_name' => 'Exchange rates',
                    'admin_title' => null,
                ],
                1 => [
                    'title' => 'Перевод с карты на карту',
                    'description' => null,
                    'page_builder_id' => 'a31b8c3a-217d-470d-ad07-d0a25bf0f225',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                2 => [
                    'title' => 'Курсы валют',
                    'description' => null,
                    'page_builder_id' => '9e75fcfd-acf3-4a94-9d7e-f7c0bdeeb1b1',
                    'locale' => 'ru',
                    'navigation_name' => 'Курсы валют',
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
