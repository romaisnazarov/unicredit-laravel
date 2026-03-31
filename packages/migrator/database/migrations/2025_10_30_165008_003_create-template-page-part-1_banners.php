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
                    'id' => '019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                2 => [
                    'id' => '019a346a-d401-73c4-bd15-65510838f5ee',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Lorem ipsum dolor',
                    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse interdum pellentesque nisi sit amet.',
                    'button_caption' => 'Primary CTA',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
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
                ],
                2 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'button_caption' => 'Primary CTA',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a346a-d401-73c4-bd15-65510838f5ee',
                    'locale' => 'ru',
                    'description_position_top' => true,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/29/8d4ff86bcea46fac8e34a069f9091a684a92f95c.webp',
                    'key' => 'translation|ru|019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'original_name' => 'banner-group-unicredit-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/10/29/11b7feb9f6d109f16a8786595e2672d89054d2c9.webp',
                    'key' => 'translation|ru|019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'original_name' => 'banner-group-unicredit-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/10/29/d1c5362c68a7a9bfdff0f33bb369cad65ef9765a.webp',
                    'key' => 'translation|ru|019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'original_name' => 'banner-group-unicredit-xs.webp',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xs',
                ],
                6 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a346a-d401-73c4-bd15-65510838f5ee',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xxl',
                ],
                7 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a346a-d401-73c4-bd15-65510838f5ee',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_lg',
                ],
                8 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a346a-d401-73c4-bd15-65510838f5ee',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
