<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SiteSectionTypeMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SiteSectionTypeMigration::class)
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
                    'id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'code' => 'personal',
                    'active' => true,
                    'sort' => 100,
                ],
                1 => [
                    'id' => '9dd6f962-2206-47ad-82d5-ccc99597744d',
                    'code' => 'business',
                    'active' => true,
                    'sort' => 200,
                ],
                2 => [
                    'id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'code' => 'private',
                    'active' => true,
                    'sort' => 200,
                ],
                3 => [
                    'id' => '01987a7d-6200-736c-abb0-95a7f67f8fea',
                    'code' => 'about',
                    'active' => true,
                    'sort' => 500,
                ],
                4 => [
                    'id' => '0198dcad-d09e-7230-b776-5d0af56fcdda',
                    'code' => 'finance',
                    'active' => true,
                    'sort' => 500,
                ],
                5 => [
                    'id' => '0198eabd-69a6-710b-8c83-404ab57d0ede',
                    'code' => 'general',
                    'active' => true,
                    'sort' => 500,
                ],
                6 => [
                    'id' => '01995e98-68ba-7324-9a03-e260f75f90f0',
                    'code' => 'technical',
                    'active' => true,
                    'sort' => 500,
                ],
                7 => [
                    'id' => '87b78660-d8af-42c1-8d19-8834c0987a8b',
                    'code' => 'corporate',
                    'active' => true,
                    'sort' => 200,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Частным клиентам',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'Personal clients',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                    'locale' => 'en',
                ],
                2 => [
                    'title' => 'Малому бизнесу',
                    'site_section_type_id' => '9dd6f962-2206-47ad-82d5-ccc99597744d',
                    'locale' => 'ru',
                ],
                3 => [
                    'title' => 'For small businesses',
                    'site_section_type_id' => '9dd6f962-2206-47ad-82d5-ccc99597744d',
                    'locale' => 'en',
                ],
                4 => [
                    'title' => 'For corporate clients',
                    'site_section_type_id' => '87b78660-d8af-42c1-8d19-8834c0987a8b',
                    'locale' => 'en',
                ],
                5 => [
                    'title' => 'Private banking',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'locale' => 'ru',
                ],
                6 => [
                    'title' => 'Private banking',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                    'locale' => 'en',
                ],
                7 => [
                    'title' => 'О нас',
                    'site_section_type_id' => '01987a7d-6200-736c-abb0-95a7f67f8fea',
                    'locale' => 'ru',
                ],
                8 => [
                    'title' => 'Финансовым институтам',
                    'site_section_type_id' => '0198dcad-d09e-7230-b776-5d0af56fcdda',
                    'locale' => 'ru',
                ],
                9 => [
                    'title' => 'Общий',
                    'site_section_type_id' => '0198eabd-69a6-710b-8c83-404ab57d0ede',
                    'locale' => 'ru',
                ],
                10 => [
                    'title' => 'Служебные страницы',
                    'site_section_type_id' => '01995e98-68ba-7324-9a03-e260f75f90f0',
                    'locale' => 'ru',
                ],
                11 => [
                    'title' => 'Корпоративным клиентам',
                    'site_section_type_id' => '87b78660-d8af-42c1-8d19-8834c0987a8b',
                    'locale' => 'ru',
                ],
            ],
        ];
    }
};
