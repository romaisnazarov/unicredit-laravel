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
                    'id' => '786725c1-39da-4fed-b022-68529a94d449',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'skachat-mobil-noe-prilozhenie-mobile-unicredit',
                    'parent_id' => 'e2e25559-2ab8-44f0-bbfa-447a74e958d4',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '0199a52b-70cd-72e7-a332-e758744ae9c3',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => [
                        'version' => 1.3,
                        'title' => 'Скачать мобильное приложение Mobile.UniCredit v.1.3',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 18,
                    '_rgt' => 19,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Скачать мобильное приложение Mobile.UniCredit',
                    'description' => null,
                    'page_builder_id' => '786725c1-39da-4fed-b022-68529a94d449',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
