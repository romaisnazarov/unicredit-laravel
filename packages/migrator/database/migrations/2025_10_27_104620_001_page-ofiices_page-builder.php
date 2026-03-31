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
                    'id' => '019a1610-e28e-725a-9bec-15a47c99a086',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'ofisy-i-bankomaty-spisok',
                    'parent_id' => null,
                    'site_section_type_id' => '0198eabd-69a6-710b-8c83-404ab57d0ede',
                    'search_index' => false,
                    'route_name' => '019a1610-e28e-725a-9bec-15a47c99a086',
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
                    'title' => 'Офисы и банкоматы (список)',
                    'description' => null,
                    'page_builder_id' => '019a1610-e28e-725a-9bec-15a47c99a086',
                    'locale' => 'ru',
                    'navigation_name' => null,
                ],
            ],
        ];
    }
};
