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
                    'id' => 'c61e4a7d-b0d3-42ff-bc92-3ed677b2b769',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'distantsionnoe-obsluzhivanie',
                    'parent_id' => '019aa0d8-8ab5-7335-a254-f42f2594eb82',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '9e6795a4-0f47-4a63-bf10-1d39f99a1cac',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => [
                        'version' => 1.3,
                        'title' => 'Дистанционное обслуживание v.1.3',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 303,
                    '_rgt' => 304,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Дистанционное обслуживание',
                    'description' => null,
                    'page_builder_id' => 'c61e4a7d-b0d3-42ff-bc92-3ed677b2b769',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
