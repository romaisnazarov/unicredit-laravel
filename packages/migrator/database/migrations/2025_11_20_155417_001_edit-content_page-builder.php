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
                    'id' => '3588f540-9793-4065-a302-90978f441f2b',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'pogashenie-kredita',
                    'parent_id' => '019aa0d4-917b-72c5-a758-31f924a200da',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '019928fd-6496-72d9-b97e-46fa286afdc3',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '1',
                        'footer:base' => '1',
                    ],
                    'version_data' => [
                        'version' => 1.1,
                        'title' => 'Погашение кредита v.1.1',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 299,
                    '_rgt' => 300,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Погашение кредита',
                    'description' => null,
                    'page_builder_id' => '3588f540-9793-4065-a302-90978f441f2b',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                1 => [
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
