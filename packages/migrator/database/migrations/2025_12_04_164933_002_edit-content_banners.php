<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\BannersMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\BannersMigration::class)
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
            'version' => '0.0.2',
            'items' => [
                0 => [
                    'id' => '019ae99b-830b-7214-8b0b-693a7d8a4d1e',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Private Banking',
                    'description' => 'UniCredit Private Banking Russia<br> 
Кто мы и какие услуги предоставляем',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/private-banking/o-private-banking/kto-my-i-kakie-uslugi-predostavlyaem',
                    'bullets' => [
                    ],
                    'banner_id' => '019ae99b-830b-7214-8b0b-693a7d8a4d1e',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/04/bd5f9149c8d1031440e3006f03711a39a705bc4e.webp',
                    'key' => 'translation|ru|019ae99b-830b-7214-8b0b-693a7d8a4d1e',
                    'original_name' => '1920x1040__pb_main25.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/12/04/bd5f9149c8d1031440e3006f03711a39a705bc4e.webp',
                    'key' => 'translation|ru|019ae99b-830b-7214-8b0b-693a7d8a4d1e',
                    'original_name' => '1920x1040__pb_main25.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/12/04/bd5f9149c8d1031440e3006f03711a39a705bc4e.webp',
                    'key' => 'translation|ru|019ae99b-830b-7214-8b0b-693a7d8a4d1e',
                    'original_name' => '1920x1040__pb_main25.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
