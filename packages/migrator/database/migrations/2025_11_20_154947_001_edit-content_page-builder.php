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
                    'id' => '8187fb21-f03d-4bf5-a1d4-0a0dda6bc26b',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'raschetno-kassovoe-obsluzhivanie-rko-dlya-fizicheskih-lits',
                    'parent_id' => '019aa0d0-bf73-71c2-8e80-2ecad6dfab56',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '019913fa-49e1-72e6-b457-f6df1bfe11d2',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => [
                        'version' => 1.1,
                        'title' => 'Расчетно-кассовое обслуживание (РКО) для физических лиц v.1.1',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 293,
                    '_rgt' => 300,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Расчетно-кассовое обслуживание (РКО) для физических лиц',
                    'description' => null,
                    'page_builder_id' => '8187fb21-f03d-4bf5-a1d4-0a0dda6bc26b',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
