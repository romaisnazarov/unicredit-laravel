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
                    'id' => '1df136ac-b6e6-4996-9f7d-c08250ae7578',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'potrebitelskiy-kredit',
                    'parent_id' => '019aa0c3-f167-7166-b504-48ca5d43e096',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '9e319d81-8ccc-4602-b17e-6af1bc659b03',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => [
                        'version' => 1.1,
                        'title' => 'Потребительский кредит v.1.1',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 297,
                    '_rgt' => 298,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Потребительский кредит',
                    'description' => null,
                    'page_builder_id' => '1df136ac-b6e6-4996-9f7d-c08250ae7578',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
