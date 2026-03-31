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
                    'id' => '0197ee3c-584b-727f-acd6-f964fd3bf282',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'raschetno-kassovoe-obsluzhivanie',
                    'parent_id' => '019aa0de-ca27-7004-800c-d23c82781f0d',
                    'site_section_type_id' => '9dd6f962-2206-47ad-82d5-ccc99597744d',
                    'search_index' => false,
                    'route_name' => '0197ee3c-584b-727f-acd6-f964fd3bf282',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 447,
                    '_rgt' => 458,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Расчетно-кассовое обслуживание',
                    'description' => null,
                    'page_builder_id' => '0197ee3c-584b-727f-acd6-f964fd3bf282',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
