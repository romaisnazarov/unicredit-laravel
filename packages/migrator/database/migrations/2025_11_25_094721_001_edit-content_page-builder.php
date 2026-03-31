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
                    'id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'sort' => 40,
                    'active' => true,
                    'url_pattern' => 'private-banking',
                    'parent_id' => null,
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'search_index' => false,
                    'route_name' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 493,
                    '_rgt' => 526,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Главная страница',
                    'description' => null,
                    'page_builder_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'locale' => 'ru',
                    'navigation_name' => 'Главная',
                ],
            ]
        ];
    }
};
