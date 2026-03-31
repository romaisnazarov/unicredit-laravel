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
                    'id' => '4ca49db0-bed6-4ffd-b5c7-e36c27e85d7b',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'avtokredit',
                    'parent_id' => '019aa0c3-f167-7166-b504-48ca5d43e096',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => 'car_loan',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => [
                        'version' => 1.1,
                        'title' => 'Автокредит v.1.1',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 289,
                    '_rgt' => 290,
                ],
                1 => [
                    'id' => 'acb366b7-1372-4420-afe2-740c5926fd2d',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'pomosch-po-deystvuyuschemu-kreditu',
                    'parent_id' => '019aa0c3-f167-7166-b504-48ca5d43e096',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '01993e51-40bf-73e9-9555-320538d7610e',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => [
                        'version' => 1.1,
                        'title' => 'Помощь по действующему кредиту v.1.1',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 291,
                    '_rgt' => 298,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Car loan',
                    'description' => null,
                    'page_builder_id' => '4ca49db0-bed6-4ffd-b5c7-e36c27e85d7b',
                    'locale' => 'en',
                    'navigation_name' => 'Car loan',
                    'admin_title' => null,
                ],
                1 => [
                    'title' => 'Автокредит',
                    'description' => null,
                    'page_builder_id' => '4ca49db0-bed6-4ffd-b5c7-e36c27e85d7b',
                    'locale' => 'ru',
                    'navigation_name' => 'Автокредит',
                    'admin_title' => null,
                ],
                2 => [
                    'title' => 'Помощь по действующему кредиту',
                    'description' => null,
                    'page_builder_id' => 'acb366b7-1372-4420-afe2-740c5926fd2d',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
