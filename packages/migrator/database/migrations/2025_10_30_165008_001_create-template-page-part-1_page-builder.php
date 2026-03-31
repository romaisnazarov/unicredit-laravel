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
                    'id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'shablon-stranitsy',
                    'parent_id' => null,
                    'site_section_type_id' => '01995e98-68ba-7324-9a03-e260f75f90f0',
                    'search_index' => false,
                    'route_name' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 613,
                    '_rgt' => 614,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Шаблон страницы',
                    'description' => null,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
