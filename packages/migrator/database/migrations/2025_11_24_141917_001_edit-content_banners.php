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
                    'id' => '0199b94c-a473-70b1-9a82-19b74dc9c4ad',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '0199b94c-a494-73f5-9c7a-eca128a260b7',
                    'active' => true,
                    'sort' => 2,
                    'setting_icon_id' => null,
                ],
                2 => [
                    'id' => '0199b94c-a451-7342-8ab1-7997937c87d0',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                3 => [
                    'id' => '0199b94c-a4a8-7191-a936-55428b3b7294',
                    'active' => true,
                    'sort' => 3,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Investing <br> in my future',
                    'description' => 'Life insurance with trust management<br>
«Investor 4.1»',
                    'button_caption' => 'Read more',
                    'button_link' => '/en/vklady-i-investitsii/investitsionnoe-strahovanie/strahovanie-zhizni-s-doveritelnym-upravleniem-investor-41/',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a473-70b1-9a82-19b74dc9c4ad',
                    'locale' => 'en',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Мобильное приложение',
                    'description' => 'Скачайте приложение Mobile.UniCredit и зарегистрируйтесь по номеру карты или счета. Совершайте переводы внутри банка или внешние, заказывайте справки и получайте консультации в онлайн-чате.',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a494-73f5-9c7a-eca128a260b7',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                2 => [
                    'title' => 'Страхование жизни с доверительным управлением',
                    'description' => 'Cтратегия с потенциалом повышенного дохода',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a4a8-7191-a936-55428b3b7294',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                3 => [
                    'title' => 'Investing <br> in my future',
                    'description' => 'Life insurance with trust management<br>
«Investor 4.1»',
                    'button_caption' => 'Read more',
                    'button_link' => '/en/vklady-i-investitsii/investitsionnoe-strahovanie/strahovanie-zhizni-s-doveritelnym-upravleniem-investor-41/',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a451-7342-8ab1-7997937c87d0',
                    'locale' => 'en',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                4 => [
                    'title' => 'Погашение кредитов онлайн',
                    'description' => 'Пользуйтесь приложением Mobile.UniCredit и оплачивайте кредиты без посещения отделения банка – вносите ежемесячные платежи или создавайте заявки на досрочные погашения, следите за графиком платежей, заказывайте справки',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a473-70b1-9a82-19b74dc9c4ad',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                5 => [
                    'title' => 'Дистанционное обслуживание',
                    'description' => 'Пользуйтесь приложением Mobile.UniCredit и оплачивайте кредиты без посещения отделения банка – вносите ежемесячные платежи или создавайте заявки на досрочные погашения, следите за графиком платежей, заказывайте справки',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b94c-a451-7342-8ab1-7997937c87d0',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/7dae6d751462d8d8c71b694a0efa934c3be756b6.png',
                    'key' => 'translation|en|0199b94c-a473-70b1-9a82-19b74dc9c4ad',
                    'original_name' => 'fake-3840x1200.png',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/8a46325a600c20861be07f47768f4993c4fb0b89.png',
                    'key' => 'translation|en|0199b94c-a473-70b1-9a82-19b74dc9c4ad',
                    'original_name' => 'fake-2880x1200.png',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/21/fa8d5f887a9a91a01fe21d0b0144526f9b5a6eda.png',
                    'key' => 'translation|en|0199b94c-a473-70b1-9a82-19b74dc9c4ad',
                    'original_name' => 'fake-750x960.png',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/11/21/007c2250f86e463f09fe4af161153e53daaf4ebe.webp',
                    'key' => 'translation|ru|0199b94c-a494-73f5-9c7a-eca128a260b7',
                    'original_name' => 'banner-main-3-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/11/21/effc2ea34d358a255a1dc066336dcca41d120637.webp',
                    'key' => 'translation|ru|0199b94c-a494-73f5-9c7a-eca128a260b7',
                    'original_name' => 'banner-main-3-lg.webp',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/11/21/bdcbf994add5a916cee0483f20a950a70c5dcd61.webp',
                    'key' => 'translation|ru|0199b94c-a494-73f5-9c7a-eca128a260b7',
                    'original_name' => 'banner-main-3-xs.webp',
                    'group' => 'banner_xs',
                ],
                6 => [
                    'path' => '2025/11/21/ba466a2374b4e9b9b6724c8cf2ee43496baf97ed.webp',
                    'key' => 'translation|ru|0199b94c-a4a8-7191-a936-55428b3b7294',
                    'original_name' => 'banner-main-4-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                7 => [
                    'path' => '2025/11/21/4862d905c122797b54107e9d0fc29e073809e12b.webp',
                    'key' => 'translation|ru|0199b94c-a4a8-7191-a936-55428b3b7294',
                    'original_name' => 'banner-main-4-lg.webp',
                    'group' => 'banner_lg',
                ],
                8 => [
                    'path' => '2025/11/21/5d07d0d4dff4572d7e614e11c9ce42a18b56e0eb.webp',
                    'key' => 'translation|ru|0199b94c-a4a8-7191-a936-55428b3b7294',
                    'original_name' => 'banner-main-4-xs.webp',
                    'group' => 'banner_xs',
                ],
                9 => [
                    'path' => '2025/11/21/7dae6d751462d8d8c71b694a0efa934c3be756b6.png',
                    'key' => 'translation|en|0199b94c-a451-7342-8ab1-7997937c87d0',
                    'original_name' => 'fake-3840x1200.png',
                    'group' => 'banner_xxl',
                ],
                10 => [
                    'path' => '2025/11/21/8a46325a600c20861be07f47768f4993c4fb0b89.png',
                    'key' => 'translation|en|0199b94c-a451-7342-8ab1-7997937c87d0',
                    'original_name' => 'fake-2880x1200.png',
                    'group' => 'banner_lg',
                ],
                11 => [
                    'path' => '2025/11/21/fa8d5f887a9a91a01fe21d0b0144526f9b5a6eda.png',
                    'key' => 'translation|en|0199b94c-a451-7342-8ab1-7997937c87d0',
                    'original_name' => 'fake-750x960.png',
                    'group' => 'banner_xs',
                ],
                12 => [
                    'path' => '2025/11/21/c1f81ba85f05e30e96872104fc6f350b19df1476.webp',
                    'key' => 'translation|ru|0199b94c-a473-70b1-9a82-19b74dc9c4ad',
                    'original_name' => 'banner-main-2-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                13 => [
                    'path' => '2025/11/21/751a7c3ed82c312014614bc26c03cbc4ded9214a.webp',
                    'key' => 'translation|ru|0199b94c-a473-70b1-9a82-19b74dc9c4ad',
                    'original_name' => 'banner-main-2-lg.webp',
                    'group' => 'banner_lg',
                ],
                14 => [
                    'path' => '2025/11/21/26b7fe0b4bf71357e8ac2339439db4da58f5bf84.webp',
                    'key' => 'translation|ru|0199b94c-a473-70b1-9a82-19b74dc9c4ad',
                    'original_name' => 'banner-main-2-xs.webp',
                    'group' => 'banner_xs',
                ],
                15 => [
                    'path' => '2025/11/21/a2bd3dfa583c6e1bfadb99236d7adfdb5f120b61.webp',
                    'key' => 'translation|ru|0199b94c-a451-7342-8ab1-7997937c87d0',
                    'original_name' => 'banner-main-1-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                16 => [
                    'path' => '2025/11/21/44710a0efbf7f5a21af7f4c840e5d46353fef7bb.webp',
                    'key' => 'translation|ru|0199b94c-a451-7342-8ab1-7997937c87d0',
                    'original_name' => 'banner-main-1-lg.webp',
                    'group' => 'banner_lg',
                ],
                17 => [
                    'path' => '2025/11/21/e7a4c4cccaf0c0ef500a4ab926e34f3be38de0ad.webp',
                    'key' => 'translation|ru|0199b94c-a451-7342-8ab1-7997937c87d0',
                    'original_name' => 'banner-main-1-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
