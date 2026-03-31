<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\WarningInfoMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\WarningInfoMigration::class)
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
                    'id' => '9e235b42-79a8-41b6-b861-66a44d98e21e',
                    'active' => true,
                    'locales' => [
                        0 => 'ru',
                        1 => 'en',
                    ],
                    'site_section_types' => [
                        0 => 'bf291314-09d9-47ac-aa68-a203759f6256',
                        1 => '9dd6f962-2206-47ad-82d5-ccc99597744d',
                        2 => '885c8c1f-6970-4d87-96d1-4cb053091829',
                        3 => '01987a7d-6200-736c-abb0-95a7f67f8fea',
                        4 => '87b78660-d8af-42c1-8d19-8834c0987a8b',
                        5 => '0198dcad-d09e-7230-b776-5d0af56fcdda',
                        6 => '0198eabd-69a6-710b-8c83-404ab57d0ede',
                        7 => '01995e98-68ba-7324-9a03-e260f75f90f0',
                    ],
                ],
            ],
            'translations' => [
                0 => [
                    'text' => 'Офисы в Санкт-Петербурге сегодня не работают.',
                    'button' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'link' => '/ru',
                        ],
                    ],
                    'locale' => 'ru',
                    'warning_info_id' => '9e235b42-79a8-41b6-b861-66a44d98e21e',
                ],
                1 => [
                    'text' => 'The offices in St. Petersburg are closed today.',
                    'button' => [
                        1 => [
                            'name' => 'To learn more',
                            'link' => '/en',
                        ],
                    ],
                    'locale' => 'en',
                    'warning_info_id' => '9e235b42-79a8-41b6-b861-66a44d98e21e',
                ],
            ],
        ];
    }
};
