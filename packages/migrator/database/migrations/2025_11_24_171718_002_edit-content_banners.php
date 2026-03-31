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
                    'id' => '01979beb-18d3-7345-a1bb-a89a212eeab9',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '0197c792-00d6-7159-be09-5701e63f3f9b',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                2 => [
                    'id' => '0197c97e-f6b0-7008-b71d-806dc38c607e',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Интернет-банк<br>Business.Online',
                    'description' => 'Интернет-банк, который позволит вам совершать банковские операции и управлять деньгами.',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/malomy-biznesy/distantsionnoe-obsluzhivanie-biznesa',
                    'bullets' => [
                    ],
                    'banner_id' => '01979beb-18d3-7345-a1bb-a89a212eeab9',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Расчетный счет',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/otkrytie-scheta',
                    'bullets' => [
                    ],
                    'banner_id' => '0197c97e-f6b0-7008-b71d-806dc38c607e',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                2 => [
                    'title' => 'Надежный банк для<br> малого бизнеса',
                    'description' => 'Ваш успех — наше общее дело',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie',
                    'bullets' => [
                    ],
                    'banner_id' => '0197c792-00d6-7159-be09-5701e63f3f9b',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/52269a1c5578264dd8efc058af51614619c05366.webp',
                    'key' => 'translation|ru|01979beb-18d3-7345-a1bb-a89a212eeab9',
                    'original_name' => 'banner-mmb-main-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/1035c5729cc6bd9861a7037747458d26109abea7.webp',
                    'key' => 'translation|ru|01979beb-18d3-7345-a1bb-a89a212eeab9',
                    'original_name' => 'banner-mmb-main-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/21/3ea2a001a8c2ebff6f7fc71394d2b4aaebf8c6c6.webp',
                    'key' => 'translation|ru|01979beb-18d3-7345-a1bb-a89a212eeab9',
                    'original_name' => 'banner-mmb-main-xs.webp',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/11/21/61a5036d09f22c72fa3fea16ac15ccb9ccce5529.webp',
                    'key' => 'translation|ru|0197c97e-f6b0-7008-b71d-806dc38c607e',
                    'original_name' => 'card-banner-mmb-current-account-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/11/21/4bd473cb55f2c80a5b7314a350fb27d4cfb9c211.webp',
                    'key' => 'translation|ru|0197c97e-f6b0-7008-b71d-806dc38c607e',
                    'original_name' => 'card-banner-mmb-current-account-lg.webp',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/11/21/1a56a2939dc9dd2f6934782886a4ffdcc1938b71.webp',
                    'key' => 'translation|ru|0197c97e-f6b0-7008-b71d-806dc38c607e',
                    'original_name' => 'card-banner-mmb-current-account-xs.webp',
                    'group' => 'banner_xs',
                ],
                6 => [
                    'path' => '2025/11/21/e1d84ec11eb3cbe70ccdac0657e6a4861cc428cc.webp',
                    'key' => 'translation|ru|0197c792-00d6-7159-be09-5701e63f3f9b',
                    'original_name' => 'banner-mmb-main-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                7 => [
                    'path' => '2025/11/21/e36ce9384c54406444e09ad4a90490184b52db5a.webp',
                    'key' => 'translation|ru|0197c792-00d6-7159-be09-5701e63f3f9b',
                    'original_name' => 'banner-mmb-main-lg.webp',
                    'group' => 'banner_lg',
                ],
                8 => [
                    'path' => '2025/11/21/5aed60e67b6548788e046ab92fecc5834c44f85e.webp',
                    'key' => 'translation|ru|0197c792-00d6-7159-be09-5701e63f3f9b',
                    'original_name' => 'banner-mmb-main-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
