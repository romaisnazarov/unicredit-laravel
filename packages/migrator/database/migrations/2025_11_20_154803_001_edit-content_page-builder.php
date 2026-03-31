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
                    'id' => '993a347f-66d9-4f71-8342-e0c6b4ee44c2',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'ipoteka',
                    'parent_id' => '019aa0c3-f167-7166-b504-48ca5d43e096',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '993a347f-66d9-4f71-8342-e0c6b4ee44c2',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => [
                        'version' => 1.1,
                        'title' => 'Ипотека v.1.1',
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
                    'title' => 'Ипотека',
                    'description' => null,
                    'page_builder_id' => '993a347f-66d9-4f71-8342-e0c6b4ee44c2',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
