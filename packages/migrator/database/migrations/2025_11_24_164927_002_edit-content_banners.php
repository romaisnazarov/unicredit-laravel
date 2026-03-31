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
                    'id' => '0199b982-a0c8-728a-aba8-cbd20fa29c81',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '0199b982-9f2c-7369-b1da-43591a2c3a5b',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                2 => [
                    'id' => '0199b9b3-067e-714c-b32b-4bf93379460c',
                    'active' => true,
                    'sort' => 100,
                    'setting_icon_id' => null,
                ],
                3 => [
                    'id' => '0199b982-9ebd-70d8-b494-a9f7abc08d70',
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
                    'banner_id' => '0199b9b3-067e-714c-b32b-4bf93379460c',
                    'locale' => 'en',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Погашайте ипотечный кредит',
                    'description' => 'Погашать ипотечный кредит можно без комиссии онлайн, в банкоматах и отделениях ЮниКредит Банка.',
                    'bullets' => [
                        0 => [
                            'title' => '',
                            'description' => '',
                            'button_caption' => 'Погасить',
                            'button_link' => '/zaemschikam/kak-pogashat-kredit',
                        ],
                    ],
                    'banner_id' => '0199b982-9ebd-70d8-b494-a9f7abc08d70',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                2 => [
                    'title' => 'Помощь <br>по&nbsp;действующему кредиту',
                    'description' => 'Кредитные каникулы, реструктуризация, реализация залога, изменение даты платежа и важные сведения о последствиях процедуры банкротства для действующего кредита',
                    'button_caption' => 'Перейти',
                    'button_link' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b982-9f2c-7369-b1da-43591a2c3a5b',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                3 => [
                    'title' => 'Страхование',
                    'description' => '<p class="text-body primary-k3 mb-15">Страхование — это одно из условий гарантированной выплаты ипотеки, предусматривающее покрытие следующих рисков:</p>
<ul class="list mb-25 primary-k3">
								<li>Утраты жизни или&nbsp;трудоспособности заёмщика (поручителя&nbsp;— если&nbsp;применимо)</li>
								<li>Утраты или&nbsp;повреждения жилья</li>
								<li>Прекращения или&nbsp;ограничения права собственности на&nbsp;жильё (в&nbsp;течение первых трёх лет&nbsp;с&nbsp;даты государственной регистрации права собственности&nbsp;— если&nbsp;применимо)</li>
							</ul>',
                    'button_caption' => 'Выбрать',
                    'button_link' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/insurance',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b982-a0c8-728a-aba8-cbd20fa29c81',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                4 => [
                    'title' => 'Приложение<br>Mobile.UniCredit',
                    'description' => 'Пользуйтесь банковскими услугами,<br>где бы вы ни находились, с бесплатным мобильным приложением для Android, iOS и Huawei.',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'tab_title' => 'Приложение',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b9b3-067e-714c-b32b-4bf93379460c',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/7dae6d751462d8d8c71b694a0efa934c3be756b6.png',
                    'key' => 'translation|en|0199b9b3-067e-714c-b32b-4bf93379460c',
                    'original_name' => 'fake-3840x1200.png',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/8a46325a600c20861be07f47768f4993c4fb0b89.png',
                    'key' => 'translation|en|0199b9b3-067e-714c-b32b-4bf93379460c',
                    'original_name' => 'fake-2880x1200.png',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/21/fa8d5f887a9a91a01fe21d0b0144526f9b5a6eda.png',
                    'key' => 'translation|en|0199b9b3-067e-714c-b32b-4bf93379460c',
                    'original_name' => 'fake-750x960.png',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/11/21/a3987a0ed49e3fad02a914c8a4c42644b52e8722.png',
                    'key' => 'translation|en|0199b9b3-067e-714c-b32b-4bf93379460c',
                    'original_name' => 'fake-80x80.png',
                    'group' => 'banner_qr',
                ],
                4 => [
                    'path' => '2025/11/21/7d2fca2ce5ab6d3bdd273a63784d8c4fe9e345b9.webp',
                    'key' => 'translation|ru|0199b982-9ebd-70d8-b494-a9f7abc08d70',
                    'original_name' => 'banner-product-hypothec-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                5 => [
                    'path' => '2025/11/21/dac0155ca04de21bc4f18955b13064589adf86ab.webp',
                    'key' => 'translation|ru|0199b982-9ebd-70d8-b494-a9f7abc08d70',
                    'original_name' => 'banner-product-hypothec-lg.webp',
                    'group' => 'banner_lg',
                ],
                6 => [
                    'path' => '2025/11/21/de3b1596b6ce91d60106f4191dc9bcfdbdb9e718.webp',
                    'key' => 'translation|ru|0199b982-9ebd-70d8-b494-a9f7abc08d70',
                    'original_name' => 'banner-product-hypothec-xs.webp',
                    'group' => 'banner_xs',
                ],
                7 => [
                    'path' => '2025/11/21/c523d2f39a5949eabb3f588daa8b99d3e655f6bd.webp',
                    'key' => 'translation|ru|0199b982-9f2c-7369-b1da-43591a2c3a5b',
                    'original_name' => 'card-image-hypothec-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                8 => [
                    'path' => '2025/11/21/ce2bfd205831501f1bddf3651d75cd0bd856ce55.webp',
                    'key' => 'translation|ru|0199b982-9f2c-7369-b1da-43591a2c3a5b',
                    'original_name' => 'card-image-hypothec-lg.webp',
                    'group' => 'banner_lg',
                ],
                9 => [
                    'path' => '2025/11/21/262eaaf39e0799fc32cfcdb945bb47185669c04b.webp',
                    'key' => 'translation|ru|0199b982-9f2c-7369-b1da-43591a2c3a5b',
                    'original_name' => 'card-image-hypothec-xs.webp',
                    'group' => 'banner_xs',
                ],
                10 => [
                    'path' => '2025/11/21/f57410eae1b1fab8627143958ae5555e770653e7.webp',
                    'key' => 'translation|ru|0199b982-a0c8-728a-aba8-cbd20fa29c81',
                    'original_name' => 'banner-hypothec-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                11 => [
                    'path' => '2025/11/21/50cff1d56952db52bec7827da566ce1c41c23030.webp',
                    'key' => 'translation|ru|0199b982-a0c8-728a-aba8-cbd20fa29c81',
                    'original_name' => 'banner-hypothec-lg.webp',
                    'group' => 'banner_lg',
                ],
                12 => [
                    'path' => '2025/11/21/cbe60c81ca1faad990662a3d2deb448a154f0a18.webp',
                    'key' => 'translation|ru|0199b982-a0c8-728a-aba8-cbd20fa29c81',
                    'original_name' => 'banner-hypothec-xs.webp',
                    'group' => 'banner_xs',
                ],
                13 => [
                    'path' => '2025/11/21/33a50a6cd4f76dbf3b9b26827b7766ee8bb63fc3.webp',
                    'key' => 'translation|ru|0199b9b3-067e-714c-b32b-4bf93379460c',
                    'original_name' => 'banner-tabs-app-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                14 => [
                    'path' => '2025/11/21/2f9ebf2832b25121c0c548e9a5cadef497b4b5a0.webp',
                    'key' => 'translation|ru|0199b9b3-067e-714c-b32b-4bf93379460c',
                    'original_name' => 'banner-tabs-app-lg.webp',
                    'group' => 'banner_lg',
                ],
                15 => [
                    'path' => '2025/11/21/e57646571998e5423d6fc3e46e233922fa65428b.webp',
                    'key' => 'translation|ru|0199b9b3-067e-714c-b32b-4bf93379460c',
                    'original_name' => 'banner-tabs-app-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
