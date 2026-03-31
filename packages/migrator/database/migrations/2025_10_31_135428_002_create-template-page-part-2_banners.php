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
                    'id' => '0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'active' => true,
                    'sort' => 100,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'App<br>Mobile.UniCredit',
                    'description' => 'Use banking services,<br>wherever you are, with a free mobile app for Android, iOS and Huawei.',
                    'button_caption' => 'Read more',
                    'button_link' => '#',
                    'tab_title' => 'Application',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'locale' => 'en',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Приложение<br>Mobile.UniCredit',
                    'description' => 'Пользуйтесь банковскими услугами,<br>где бы вы ни находились, с бесплатным мобильным приложением для Android, iOS и Huawei.',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/distantsionnoe-obsluzhivanie/',
                    'tab_title' => 'Приложение',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                2 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'button_caption' => 'Primary CTA',
                    'button_link' => '#',
                    'bullets' => [
                        0 => [
                            'title' => 'Benefit 1',
                            'description' => 'Text',
                            'button_caption' => '',
                            'button_link' => '',
                        ],
                        1 => [
                            'title' => 'Benefit 2',
                            'description' => 'Text',
                            'button_caption' => '',
                            'button_link' => '',
                        ],
                        2 => [
                            'title' => 'Benefit 3',
                            'description' => 'Text',
                            'button_caption' => '',
                            'button_link' => '',
                        ],
                    ],
                    'banner_id' => '019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'data' => [
                        'description_bullets' => [
                            1 => [
                                'text' => 'Bullet',
                            ],
                            2 => [
                                'text' => 'Bullet',
                            ],
                            3 => [
                                'text' => 'Bullet',
                            ],
                        ],
                    ],
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/29/947404d5e1a797a16ee322e1fa2ff42abe98e7f6.png',
                    'key' => 'translation|en|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'fake-3840x1200.png',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/10/29/3359c4f8ac98b81c6ce9a2dc7158344bc095373f.png',
                    'key' => 'translation|en|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'fake-2880x1200.png',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/10/29/ce47cf36dc9177f2a6d63d9de5036369f698c835.png',
                    'key' => 'translation|en|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'fake-750x960.png',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/10/29/e16b24d1b734be5b89f28fe6b7116b4c582359f1.png',
                    'key' => 'translation|en|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'fake-80x80.png',
                    'group' => 'banner_qr',
                ],
                4 => [
                    'path' => '2025/10/29/15ee51aa9ba47e1350017e0e26a3697b4f3312ee.webp',
                    'key' => 'translation|ru|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'banner-tabs-app-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                5 => [
                    'path' => '2025/10/29/402b7dd23571dd20c7a601bdeab1c7768782b4d4.webp',
                    'key' => 'translation|ru|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'banner-tabs-app-lg.webp',
                    'group' => 'banner_lg',
                ],
                6 => [
                    'path' => '2025/10/29/7221a69dcbed16f54907c44921b8a1806f2aa582.webp',
                    'key' => 'translation|ru|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'banner-tabs-app-xs.webp',
                    'group' => 'banner_xs',
                ],
                7 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xxl',
                ],
                8 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_lg',
                ],
                9 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
