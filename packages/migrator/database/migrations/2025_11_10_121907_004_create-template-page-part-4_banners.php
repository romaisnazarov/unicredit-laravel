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
                    'id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '019a6c5f-4ca8-70c4-a337-476e0e57e2ed',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                2 => [
                    'id' => '019a6c61-6f9a-708d-a646-2253a3e8e596',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'button_caption' => 'Primary CTA',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'locale' => 'ru',
                    'description_position_top' => true,
                    'button_target_blank' => false,
                    'admin_title' => 'Пустой баннер 1',
                ],
                1 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'footnote_description' => 'Disclaimer',
                    'bullets' => [
                    ],
                    'banner_id' => '019a6c5f-4ca8-70c4-a337-476e0e57e2ed',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Пустой баннер (photo+text)',
                ],
                2 => [
                    'title' => 'Title',
                    'bullets' => [
                    ],
                    'banner_id' => '019a6c61-6f9a-708d-a646-2253a3e8e596',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Пустой баннер 2 (photo+text)',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/07/bfb0b21231ac713a34119cc2e40f158ba97916ed.jpg',
                    'key' => 'translation|ru|019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/07/bfb0b21231ac713a34119cc2e40f158ba97916ed.jpg',
                    'key' => 'translation|ru|019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/10/d6d69d57e93a8d02c8b23b6c1fed5817ff98be01.jpg',
                    'key' => 'translation|ru|019a6c5f-4ca8-70c4-a337-476e0e57e2ed',
                    'original_name' => 'Banner.jpg',
                    'group' => 'banner_xxl',
                ],
                3 => [
                    'path' => '2025/11/10/d6d69d57e93a8d02c8b23b6c1fed5817ff98be01.jpg',
                    'key' => 'translation|ru|019a6c61-6f9a-708d-a646-2253a3e8e596',
                    'original_name' => 'Banner.jpg',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
