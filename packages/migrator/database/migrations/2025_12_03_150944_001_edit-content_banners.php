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
                    'path' => '2025/12/03/8eb6e1a30c584cccf09ef22741bc09fa8d3765b6.webp',
                    'key' => 'translation|ru|0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'original_name' => 'photo_2025-12-03_16-02-54.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/12/03/7fb36eb9bd1ac50e65a3f48c1d76b611972cd378.webp',
                    'key' => 'translation|ru|0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'original_name' => 'photo_2025-12-03_16-03-03.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/12/03/c2ded5e0afa734e4e061130ecec20a10af7ef557.webp',
                    'key' => 'translation|ru|0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'original_name' => 'photo_2025-12-03_16-03-11.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
