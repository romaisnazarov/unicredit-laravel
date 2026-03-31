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
                    'id' => '0199be9d-90ae-7120-9c36-c420dcb51335',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent',
                    'parent_id' => '9e23978b-fec8-4482-8d25-d7a3c5170057',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '0199be9d-90ae-7120-9c36-c420dcb51335',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => [
                        'version' => 1,
                        'title' => 'Вклады в рублях для физических лиц под процент v.1',
                        'author' => 'Roman',
                        'description' => null,
                    ],
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 169,
                    '_rgt' => 174,
                ],
                1 => [
                    'id' => '019aa0c3-f167-7166-b504-48ca5d43e096',
                    'sort' => 500,
                    'active' => false,
                    'url_pattern' => 'zaemschikam',
                    'parent_id' => 'e2e25559-2ab8-44f0-bbfa-447a74e958d4',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '019aa0c3-f167-7166-b504-48ca5d43e096',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 298,
                    '_rgt' => 299,
                ],
                2 => [
                    'id' => '019aa0d0-bf73-71c2-8e80-2ecad6dfab56',
                    'sort' => 500,
                    'active' => false,
                    'url_pattern' => 'perevody',
                    'parent_id' => 'e2e25559-2ab8-44f0-bbfa-447a74e958d4',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '019aa0d0-bf73-71c2-8e80-2ecad6dfab56',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 300,
                    '_rgt' => 301,
                ],
                3 => [
                    'id' => '019aa0d4-917b-72c5-a758-31f924a200da',
                    'sort' => 500,
                    'active' => false,
                    'url_pattern' => 'servisy',
                    'parent_id' => 'e2e25559-2ab8-44f0-bbfa-447a74e958d4',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '019aa0d4-917b-72c5-a758-31f924a200da',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 302,
                    '_rgt' => 303,
                ],
                4 => [
                    'id' => '019aa0d8-8ab5-7335-a254-f42f2594eb82',
                    'sort' => 500,
                    'active' => false,
                    'url_pattern' => 'onlayn-bank',
                    'parent_id' => 'e2e25559-2ab8-44f0-bbfa-447a74e958d4',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'search_index' => false,
                    'route_name' => '019aa0d8-8ab5-7335-a254-f42f2594eb82',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 304,
                    '_rgt' => 305,
                ]
            ],
            'languages' => [
                0 => [
                    'title' => 'Exchange rates',
                    'description' => null,
                    'page_builder_id' => '9e75fcfd-acf3-4a94-9d7e-f7c0bdeeb1b1',
                    'locale' => 'en',
                    'navigation_name' => 'Exchange rates',
                    'admin_title' => null,
                ],
                1 => [
                    'title' => 'Car loan',
                    'description' => null,
                    'page_builder_id' => '4ca49db0-bed6-4ffd-b5c7-e36c27e85d7b',
                    'locale' => 'en',
                    'navigation_name' => 'Car loan',
                    'admin_title' => null,
                ],
                2 => [
                    'title' => 'Потребительский кредит',
                    'description' => null,
                    'page_builder_id' => '1df136ac-b6e6-4996-9f7d-c08250ae7578',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                3 => [
                    'title' => 'Автокредит',
                    'description' => null,
                    'page_builder_id' => '4ca49db0-bed6-4ffd-b5c7-e36c27e85d7b',
                    'locale' => 'ru',
                    'navigation_name' => 'Автокредит',
                    'admin_title' => null,
                ],
                4 => [
                    'title' => 'Ипотека',
                    'description' => null,
                    'page_builder_id' => '993a347f-66d9-4f71-8342-e0c6b4ee44c2',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                5 => [
                    'title' => 'Расчетно-кассовое обслуживание (РКО) для физических лиц',
                    'description' => null,
                    'page_builder_id' => '8187fb21-f03d-4bf5-a1d4-0a0dda6bc26b',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                6 => [
                    'title' => 'Перевод с карты на карту',
                    'description' => null,
                    'page_builder_id' => 'a31b8c3a-217d-470d-ad07-d0a25bf0f225',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                7 => [
                    'title' => 'Погашение кредита',
                    'description' => null,
                    'page_builder_id' => '3588f540-9793-4065-a302-90978f441f2b',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                8 => [
                    'title' => 'Дистанционное обслуживание',
                    'description' => null,
                    'page_builder_id' => 'c61e4a7d-b0d3-42ff-bc92-3ed677b2b769',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                9 => [
                    'title' => 'Как погашать кредит',
                    'description' => null,
                    'page_builder_id' => 'a06bd3c0-9697-454e-b87e-4836d87651cc',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                10 => [
                    'title' => 'Вклады в рублях для физических лиц под процент',
                    'description' => null,
                    'page_builder_id' => '0199be9d-90ae-7120-9c36-c420dcb51335',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                11 => [
                    'title' => 'Заемщикам',
                    'description' => null,
                    'page_builder_id' => '019aa0c3-f167-7166-b504-48ca5d43e096',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                12 => [
                    'title' => 'Помощь по действующему кредиту',
                    'description' => null,
                    'page_builder_id' => 'acb366b7-1372-4420-afe2-740c5926fd2d',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                13 => [
                    'title' => 'Переводы',
                    'description' => null,
                    'page_builder_id' => '019aa0d0-bf73-71c2-8e80-2ecad6dfab56',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                14 => [
                    'title' => 'Сервисы',
                    'description' => null,
                    'page_builder_id' => '019aa0d4-917b-72c5-a758-31f924a200da',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                15 => [
                    'title' => 'Курсы валют',
                    'description' => null,
                    'page_builder_id' => '9e75fcfd-acf3-4a94-9d7e-f7c0bdeeb1b1',
                    'locale' => 'ru',
                    'navigation_name' => 'Курсы валют',
                    'admin_title' => null,
                ],
                16 => [
                    'title' => 'Онлайн-банк',
                    'description' => null,
                    'page_builder_id' => '019aa0d8-8ab5-7335-a254-f42f2594eb82',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => 'Онлайн-банк (Частным клиентам)',
                ],
            ],
        ];
    }
};
