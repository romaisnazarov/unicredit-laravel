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
                    'id' => '0199b94c-a3e0-7194-88be-9ee58f2209d3',
                    'active' => true,
                    'sort' => 200,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Enter.UniCredit',
                    'description' => 'A modern online bank that allows you to bank and manage your money at&nbsp;any time and anywhere in the world.',
                    'button_caption' => 'Read more',
                    'button_link' => '#',
                    'tab_title' => 'Internet bank',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a3e0-7194-88be-9ee58f2209d3',
                    'locale' => 'en',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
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
                2 => [
                    'title' => 'Enter.UniCredit',
                    'description' => 'Cовременный интернет-банк, который позволит вам совершать банковские операции и управлять деньгами в&nbsp;любой момент времени и в любой точке мира.',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/onlayn-bank/distantsionnoe-obsluzhivanie/?tab=a3340922',
                    'tab_title' => 'Интернет банк',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a3e0-7194-88be-9ee58f2209d3',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                3 => [
                    'title' => 'Приложение<br>Mobile.UniCredit',
                    'description' => 'Пользуйтесь банковскими услугами,<br>где бы вы ни находились, с бесплатным мобильным приложением для Android, iOS и Huawei.',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'tab_title' => 'Приложение',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/7dae6d751462d8d8c71b694a0efa934c3be756b6.png',
                    'key' => 'translation|en|0199b94c-a3e0-7194-88be-9ee58f2209d3',
                    'original_name' => 'fake-3840x1200.png',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/8a46325a600c20861be07f47768f4993c4fb0b89.png',
                    'key' => 'translation|en|0199b94c-a3e0-7194-88be-9ee58f2209d3',
                    'original_name' => 'fake-2880x1200.png',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/21/fa8d5f887a9a91a01fe21d0b0144526f9b5a6eda.png',
                    'key' => 'translation|en|0199b94c-a3e0-7194-88be-9ee58f2209d3',
                    'original_name' => 'fake-750x960.png',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/11/21/7dae6d751462d8d8c71b694a0efa934c3be756b6.png',
                    'key' => 'translation|en|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'fake-3840x1200.png',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/11/21/8a46325a600c20861be07f47768f4993c4fb0b89.png',
                    'key' => 'translation|en|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'fake-2880x1200.png',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/11/21/fa8d5f887a9a91a01fe21d0b0144526f9b5a6eda.png',
                    'key' => 'translation|en|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'fake-750x960.png',
                    'group' => 'banner_xs',
                ],
                6 => [
                    'path' => '2025/11/21/a3987a0ed49e3fad02a914c8a4c42644b52e8722.png',
                    'key' => 'translation|en|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'fake-80x80.png',
                    'group' => 'banner_qr',
                ],
                7 => [
                    'path' => '2025/11/21/f4c6891af9e3a8a4808af2a77ba3780298bf431c.webp',
                    'key' => 'translation|ru|0199b94c-a3e0-7194-88be-9ee58f2209d3',
                    'original_name' => 'banner-card-dbo-tab2-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                8 => [
                    'path' => '2025/11/21/d9b0c31edbc84da7b74dc50868f496547e25200b.webp',
                    'key' => 'translation|ru|0199b94c-a3e0-7194-88be-9ee58f2209d3',
                    'original_name' => 'banner-card-dbo-tab2-lg.webp',
                    'group' => 'banner_lg',
                ],
                9 => [
                    'path' => '2025/11/21/2f45b1102335cedad78ed9b6de5f7ae0b44df386.webp',
                    'key' => 'translation|ru|0199b94c-a3e0-7194-88be-9ee58f2209d3',
                    'original_name' => 'banner-card-dbo-tab2-xs.webp',
                    'group' => 'banner_xs',
                ],
                10 => [
                    'path' => '2025/11/21/33a50a6cd4f76dbf3b9b26827b7766ee8bb63fc3.webp',
                    'key' => 'translation|ru|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'banner-tabs-app-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                11 => [
                    'path' => '2025/11/21/2f9ebf2832b25121c0c548e9a5cadef497b4b5a0.webp',
                    'key' => 'translation|ru|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'banner-tabs-app-lg.webp',
                    'group' => 'banner_lg',
                ],
                12 => [
                    'path' => '2025/11/21/e57646571998e5423d6fc3e46e233922fa65428b.webp',
                    'key' => 'translation|ru|0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'original_name' => 'banner-tabs-app-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
