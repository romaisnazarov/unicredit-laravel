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
                    'id' => '35253bcc-a22e-49dc-b51f-b09539a5a53d',
                    'sort' => 500,
                    'active' => false,
                    'url_pattern' => 'pressa-i-media',
                    'parent_id' => '9e1f2fb7-8a62-470e-b64e-f5f4e2126047',
                    'site_section_type_id' => '01987a7d-6200-736c-abb0-95a7f67f8fea',
                    'search_index' => true,
                    'route_name' => 'press-and-media',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 310,
                    '_rgt' => 317,
                ],
                1 => [
                    'id' => '9e5f8740-c1e6-48b3-aa6f-a00df5ef4f2b',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'novosti',
                    'parent_id' => '35253bcc-a22e-49dc-b51f-b09539a5a53d',
                    'site_section_type_id' => '01987a7d-6200-736c-abb0-95a7f67f8fea',
                    'search_index' => false,
                    'route_name' => 'news',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 311,
                    '_rgt' => 314,
                ],
                2 => [
                    'id' => 'fcc26fe3-2347-46b0-8876-14983e4c2f6b',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'kontakty-press-tsentra',
                    'parent_id' => '35253bcc-a22e-49dc-b51f-b09539a5a53d',
                    'site_section_type_id' => '01987a7d-6200-736c-abb0-95a7f67f8fea',
                    'search_index' => false,
                    'route_name' => 'press.center.contacts',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => [
                        'version' => 1.1,
                        'title' => 'Контакты пресс-центра v.1.1',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 315,
                    '_rgt' => 316,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Press center',
                    'description' => null,
                    'page_builder_id' => '35253bcc-a22e-49dc-b51f-b09539a5a53d',
                    'locale' => 'en',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                1 => [
                    'title' => 'Пресса и медиа',
                    'description' => null,
                    'page_builder_id' => '35253bcc-a22e-49dc-b51f-b09539a5a53d',
                    'locale' => 'ru',
                    'navigation_name' => 'Пресса и медиа',
                    'admin_title' => null,
                ],
                2 => [
                    'title' => 'Новости',
                    'description' => null,
                    'page_builder_id' => '9e5f8740-c1e6-48b3-aa6f-a00df5ef4f2b',
                    'locale' => 'ru',
                    'navigation_name' => 'Новости',
                    'admin_title' => null,
                ],
                3 => [
                    'title' => 'Press Center contacts',
                    'description' => null,
                    'page_builder_id' => 'fcc26fe3-2347-46b0-8876-14983e4c2f6b',
                    'locale' => 'en',
                    'navigation_name' => 'Press Center contacts',
                    'admin_title' => null,
                ],
                4 => [
                    'title' => 'Контакты пресс-центра',
                    'description' => null,
                    'page_builder_id' => 'fcc26fe3-2347-46b0-8876-14983e4c2f6b',
                    'locale' => 'ru',
                    'navigation_name' => 'Контакты пресс-центра',
                    'admin_title' => null,
                ],
            ],
        ];
    }
};
