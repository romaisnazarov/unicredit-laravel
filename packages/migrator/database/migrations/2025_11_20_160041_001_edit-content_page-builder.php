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
                    'id' => '01980d2e-c925-731a-844d-b2755d0d9fce',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'spetsial-nye-bankovskie-scheta-dlya-biznesa',
                    'parent_id' => '019aa0de-ca27-7004-800c-d23c82781f0d',
                    'site_section_type_id' => '9dd6f962-2206-47ad-82d5-ccc99597744d',
                    'search_index' => false,
                    'route_name' => '01980d2e-c925-731a-844d-b2755d0d9fce',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 457,
                    '_rgt' => 458,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Специальные банковские счета для бизнеса',
                    'description' => null,
                    'page_builder_id' => '01980d2e-c925-731a-844d-b2755d0d9fce',
                    'locale' => 'ru',
                    'navigation_name' => 'Специальный счет',
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
