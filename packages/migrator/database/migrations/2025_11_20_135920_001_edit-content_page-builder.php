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
                    'id' => '0197ee3e-ee1a-71e0-8840-1e2c1fd97496',
                    'sort' => 500,
                    'active' => true,
                    'url_pattern' => 'perevody-v-rublyah-i-valyute',
                    'parent_id' => '0197f361-746c-70c5-8884-8763cc650887',
                    'site_section_type_id' => '9dd6f962-2206-47ad-82d5-ccc99597744d',
                    'search_index' => false,
                    'route_name' => '0197ee3e-ee1a-71e0-8840-1e2c1fd97496',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 421,
                    '_rgt' => 422,
                ],
                1 => [
                    'id' => '019aa0de-ca27-7004-800c-d23c82781f0d',
                    'sort' => 500,
                    'active' => false,
                    'url_pattern' => 'raschetnyy-schet',
                    'parent_id' => '0197c78c-6284-70bb-82f7-68ee5dcf3eca',
                    'site_section_type_id' => '9dd6f962-2206-47ad-82d5-ccc99597744d',
                    'search_index' => false,
                    'route_name' => '019aa0de-ca27-7004-800c-d23c82781f0d',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 458,
                    '_rgt' => 459,
                ]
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
                1 => [
                    'title' => 'Специальные банковские счета для бизнеса',
                    'description' => null,
                    'page_builder_id' => '01980d2e-c925-731a-844d-b2755d0d9fce',
                    'locale' => 'ru',
                    'navigation_name' => 'Специальный счет',
                    'admin_title' => null,
                ],
                2 => [
                    'title' => 'Переводы в рублях и валюте',
                    'description' => null,
                    'page_builder_id' => '0197ee3e-ee1a-71e0-8840-1e2c1fd97496',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => null,
                ],
                3 => [
                    'title' => 'Расчетный счет',
                    'description' => null,
                    'page_builder_id' => '019aa0de-ca27-7004-800c-d23c82781f0d',
                    'locale' => 'ru',
                    'navigation_name' => null,
                    'admin_title' => 'Расчетный счет (Малый бизнес)',
                ]
            ],
        ];
    }
};
