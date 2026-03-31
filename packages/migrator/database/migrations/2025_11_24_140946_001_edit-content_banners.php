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
                    'id' => '019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '019812f9-f367-7209-8d4a-7f1739b9d27c',
                    'active' => false,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                2 => [
                    'id' => '01981315-2036-7095-92a6-e6b186f274f7',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Инвестирую <br> в свое будущее',
                    'description' => 'Страхование жизни с доверительным управлением
«Инвестор 4.1»',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/vklady-i-investitsii/investitsionnoe-strahovanie/strahovanie-zhizni-s-doveritelnym-upravleniem-investor-41',
                    'bullets' => [
                    ],
                    'banner_id' => '019812f9-f367-7209-8d4a-7f1739b9d27c',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Банковские карты',
                    'description' => 'Используйте наши специальные банковские карты, разработанные с учётом ваших потребностей. Обеспечьте себе удобство и безопасность в финансовых операциях',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/private-banking/karty/bankovskie-karty',
                    'bullets' => [
                    ],
                    'banner_id' => '01981315-2036-7095-92a6-e6b186f274f7',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                2 => [
                    'title' => 'Наполняю мир искусством',
                    'description' => 'Мир Supreme: особые условия посещения одного из крупнейших мировых музеев — ГМИИ им А.С. Пушкина в Москве',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/private-banking/karty/bankovskie-karty/mir-supreme-debetovaya-karta-dlya-privilegirovannyh-klientov',
                    'bullets' => [
                    ],
                    'banner_id' => '019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/f05e7c1e787ac809006b8c6b7a6821041a1aee21.webp',
                    'key' => 'translation|ru|019812f9-f367-7209-8d4a-7f1739b9d27c',
                    'original_name' => 'slide-private-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/8fb8cfc9550a5eb980cfaf694f60f020d20d8fb4.webp',
                    'key' => 'translation|ru|019812f9-f367-7209-8d4a-7f1739b9d27c',
                    'original_name' => 'slide-private-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/21/9edd9412768a33cc29fe53f3135428727e481cdb.webp',
                    'key' => 'translation|ru|019812f9-f367-7209-8d4a-7f1739b9d27c',
                    'original_name' => 'slide-private-xs.webp',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/11/21/dc541e299bfc068f5425e70b102c9a60cc9cc1f3.webp',
                    'key' => 'translation|ru|01981315-2036-7095-92a6-e6b186f274f7',
                    'original_name' => 'banner-private-main-page-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/11/21/c9a02e83cbe8b8717f80ab868b3394b7a49a49d7.webp',
                    'key' => 'translation|ru|01981315-2036-7095-92a6-e6b186f274f7',
                    'original_name' => 'banner-private-main-page-lg.webp',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/11/21/6db3d832ebbd01096aea24dac4373f379550a8d0.webp',
                    'key' => 'translation|ru|01981315-2036-7095-92a6-e6b186f274f7',
                    'original_name' => 'banner-private-main-page-xs.webp',
                    'group' => 'banner_xs',
                ],
                6 => [
                    'path' => '2025/11/21/8f49c7e745c3f6ca4d1ea82671a1d7164cb1ad84.webp',
                    'key' => 'translation|ru|019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'original_name' => '5ca089d9cac73e797f81731c897892549df941d1_469.webp',
                    'group' => 'banner_xs',
                ],
                7 => [
                    'path' => '2025/11/21/307eaf8b07a6a0a36b215652facf79186deefcb8.webp',
                    'key' => 'translation|ru|019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'original_name' => 'a1ba585dba859adce3fcbea5015598766b949108_934.webp',
                    'group' => 'banner_xxl',
                ],
                8 => [
                    'path' => '2025/11/21/379e322293cadde8597e6e41a9b2d3629551c28a.webp',
                    'key' => 'translation|ru|019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'original_name' => 'af715bb597356265d2eb504a4c92960191ca71ee_790.webp',
                    'group' => 'banner_lg',
                ],
            ],
        ];
    }
};
