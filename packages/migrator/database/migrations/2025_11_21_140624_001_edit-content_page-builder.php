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
                    'id' => '01985b2a-e93f-71bd-9034-e58db6825ca3',
                    'sort' => 90,
                    'active' => false,
                    'url_pattern' => 'raschetnyy-schet',
                    'parent_id' => '01985640-a407-7297-9e74-20c5ea3f24d2',
                    'site_section_type_id' => '87b78660-d8af-42c1-8d19-8834c0987a8b',
                    'search_index' => false,
                    'route_name' => '01985b2a-e93f-71bd-9034-e58db6825ca3',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 498,
                    '_rgt' => 499,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Расчетный счет',
                    'description' => null,
                    'page_builder_id' => '01985b2a-e93f-71bd-9034-e58db6825ca3',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
