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
                    'id' => '0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Срочные вклады',
                    'bullets' => [
                    ],
                    'banner_id' => '0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/05/b6ea3a5180435a57054c7e57787d257caf064a9e.webp',
                    'key' => 'translation|ru|0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'original_name' => '3a6c9d1881a52a4af857fdfa3e49eabbe3def820.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/12/05/f278397365e1af20174851129f3eb560441c8cca.webp',
                    'key' => 'translation|ru|0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'original_name' => 'photo_2025-12-05_14-32-48.webp',
                    'group' => 'banner_xs',
                ],
                2 => [
                    'path' => '2025/12/05/8b5d5da0cc19f42df40cec6289e14d9af0912d56.webp',
                    'key' => 'translation|ru|0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'original_name' => '3a6c9d1881a52a4af857fdfa3e49eabbe3def820 1.webp',
                    'group' => 'banner_lg',
                ],
            ],
        ];
    }
};
