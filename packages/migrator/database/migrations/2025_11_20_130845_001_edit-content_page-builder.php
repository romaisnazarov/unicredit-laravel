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
                    'id' => '019aa0b4-f490-736d-9f41-9673c71ebb43',
                    'sort' => 500,
                    'active' => false,
                    'url_pattern' => 'o-private-banking',
                    'parent_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'search_index' => false,
                    'route_name' => '019aa0b4-f490-736d-9f41-9673c71ebb43',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 474,
                    '_rgt' => 477,
                ],
                1 => [
                    'id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'kto-my-i-kakie-uslugi-predostavlyaem',
                    'parent_id' => '019aa0b4-f490-736d-9f41-9673c71ebb43',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'search_index' => false,
                    'route_name' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 475,
                    '_rgt' => 476,
                ],
                2 => [
                    'id' => '019aa0b7-da21-72f4-b3b0-5621676cdc57',
                    'sort' => 500,
                    'active' => false,
                    'url_pattern' => 'karty',
                    'parent_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'search_index' => false,
                    'route_name' => '019aa0b7-da21-72f4-b3b0-5621676cdc57',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 478,
                    '_rgt' => 485,
                ],
                3 => [
                    'id' => '01981d24-1a90-71f9-989d-dc6558d8bdb1',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'bankovskie-karty',
                    'parent_id' => '019aa0b7-da21-72f4-b3b0-5621676cdc57',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'search_index' => false,
                    'route_name' => '01981d24-1a90-71f9-989d-dc6558d8bdb1',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 479,
                    '_rgt' => 484,
                ],
                4 => [
                    'id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'mir-supreme-debetovaya-karta-dlya-privilegirovannyh-klientov',
                    'parent_id' => '01981d24-1a90-71f9-989d-dc6558d8bdb1',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'search_index' => false,
                    'route_name' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 480,
                    '_rgt' => 481,
                ],
                5 => [
                    'id' => '01997af8-ce06-7285-8a98-5c48cf20bd7a',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'kreditnaya-karta-dlya-privilegirovannyh-klientov',
                    'parent_id' => '01981d24-1a90-71f9-989d-dc6558d8bdb1',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'search_index' => false,
                    'route_name' => '01997af8-ce06-7285-8a98-5c48cf20bd7a',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 482,
                    '_rgt' => 483,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Кто мы и какие услуги предоставляем',
                    'description' => null,
                    'page_builder_id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                1 => [
                    'title' => 'Банковские карты',
                    'description' => null,
                    'page_builder_id' => '01981d24-1a90-71f9-989d-dc6558d8bdb1',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                2 => [
                    'title' => 'Mir Supreme — Дебетовая карта для привилегированных клиентов',
                    'description' => null,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                3 => [
                    'title' => 'Кредитная карта для привилегированных клиентов',
                    'description' => null,
                    'page_builder_id' => '01997af8-ce06-7285-8a98-5c48cf20bd7a',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                4 => [
                    'title' => 'О Private banking',
                    'description' => null,
                    'page_builder_id' => '019aa0b4-f490-736d-9f41-9673c71ebb43',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                5 => [
                    'title' => 'Карты',
                    'description' => null,
                    'page_builder_id' => '019aa0b7-da21-72f4-b3b0-5621676cdc57',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => 'Карты (Private banking)',
                ],
            ],
        ];
    }
};
