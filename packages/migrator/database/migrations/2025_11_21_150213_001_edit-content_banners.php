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
                    'id' => '0199b94c-a395-709c-9122-84e6dd4181ab',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Mobile.UniCredit<br> always close by',
                    'button_caption' => 'Read more',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a395-709c-9122-84e6dd4181ab',
                    'locale' => 'en',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Mobile.UniCredit<br> всегда рядом',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a395-709c-9122-84e6dd4181ab',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/7dae6d751462d8d8c71b694a0efa934c3be756b6.png',
                    'key' => 'translation|en|0199b94c-a395-709c-9122-84e6dd4181ab',
                    'original_name' => 'fake-3840x1200.png',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/8a46325a600c20861be07f47768f4993c4fb0b89.png',
                    'key' => 'translation|en|0199b94c-a395-709c-9122-84e6dd4181ab',
                    'original_name' => 'fake-2880x1200.png',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/21/fa8d5f887a9a91a01fe21d0b0144526f9b5a6eda.png',
                    'key' => 'translation|en|0199b94c-a395-709c-9122-84e6dd4181ab',
                    'original_name' => 'fake-750x960.png',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/11/21/a3987a0ed49e3fad02a914c8a4c42644b52e8722.png',
                    'key' => 'translation|en|0199b94c-a395-709c-9122-84e6dd4181ab',
                    'original_name' => 'fake-80x80.png',
                    'group' => 'banner_qr',
                ],
                4 => [
                    'path' => '2025/11/21/e70cb8a7b79a882f2cc0219bf9ba19b77f4f353e.webp',
                    'key' => 'translation|ru|0199b94c-a395-709c-9122-84e6dd4181ab',
                    'original_name' => 'always-nearby-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                5 => [
                    'path' => '2025/11/21/d7ac4ed497652bdb9adcf7e5b31a16d46665fa5b.webp',
                    'key' => 'translation|ru|0199b94c-a395-709c-9122-84e6dd4181ab',
                    'original_name' => 'always-nearby-lg.webp',
                    'group' => 'banner_lg',
                ],
                6 => [
                    'path' => '2025/11/21/775106b7c09b0c390d9b40f41ec54d433d943111.webp',
                    'key' => 'translation|ru|0199b94c-a395-709c-9122-84e6dd4181ab',
                    'original_name' => 'always-nearby-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
