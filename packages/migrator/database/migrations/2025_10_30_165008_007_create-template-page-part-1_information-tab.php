<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabMigration::class)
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
                    'id' => '019a3423-0452-7199-9f0f-bff6ad387929',
                    'template' => null,
                ],
                1 => [
                    'id' => '019a3424-5f1c-701e-9657-89bc1c3c732f',
                    'template' => 'main',
                ],
                2 => [
                    'id' => '019a3424-8a0c-7385-a27f-1c9986e262fd',
                    'template' => 'main',
                ],
                3 => [
                    'id' => '019a3454-33bc-7329-994c-8e5bedf3807b',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'DEFAULT',
                    'information_tab_id' => '019a3423-0452-7199-9f0f-bff6ad387929',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                1 => [
                    'title' => 'DEFAULT',
                    'information_tab_id' => '019a3423-0452-7199-9f0f-bff6ad387929',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                2 => [
                    'title' => 'SELECTED',
                    'information_tab_id' => '019a3424-5f1c-701e-9657-89bc1c3c732f',
                    'locale' => 'ru',
                    'subtitle' => 'DETAIL',
                ],
                3 => [
                    'title' => 'SELECTED',
                    'information_tab_id' => '019a3424-5f1c-701e-9657-89bc1c3c732f',
                    'locale' => 'en',
                    'subtitle' => 'DETAIL',
                ],
                4 => [
                    'title' => 'TAB',
                    'information_tab_id' => '019a3424-8a0c-7385-a27f-1c9986e262fd',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                5 => [
                    'title' => 'TAB',
                    'information_tab_id' => '019a3424-8a0c-7385-a27f-1c9986e262fd',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                6 => [
                    'title' => 'DISABLED',
                    'information_tab_id' => '019a3454-33bc-7329-994c-8e5bedf3807b',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                7 => [
                    'title' => 'DISABLED',
                    'information_tab_id' => '019a3454-33bc-7329-994c-8e5bedf3807b',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
            ],
        ];
    }
};
