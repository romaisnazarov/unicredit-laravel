<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SettingMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SettingMigration::class)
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
            'version' => '0.0.1',
            'items' => [
                0 => [
                    'id' => '9e159231-3bd6-4288-aa29-51e98cc0db5f',
                    'code' => 'online_chat_working_hours',
                    'type' => 1,
                ],
                1 => [
                    'id' => '9e157032-5a39-42dc-b280-cbc577fa0a2d',
                    'code' => 'phone_number_by_russia',
                    'type' => 1,
                ],
                2 => [
                    'id' => '9e1599ff-7383-47f3-88b2-0d4447d10f7a',
                    'code' => 'phone_number',
                    'type' => 1,
                ],
                3 => [
                    'id' => '9e15a049-95ec-4c53-869b-ebf2c00d63ff',
                    'code' => 'login_personal_account_link',
                    'type' => 1,
                ],
                4 => [
                    'id' => '9e35ff6a-ad9a-4bda-8325-afc77e16a4fe',
                    'code' => 'mobile_app_qr_title',
                    'type' => 1,
                ],
                5 => [
                    'id' => '9e3602e8-2d8c-4a38-9656-1f42a3f2b2a7',
                    'code' => 'deposit_insurance_system_picture',
                    'type' => 2,
                ],
                6 => [
                    'id' => '9e35fc78-2f82-40d2-9d35-79ba16992dde',
                    'code' => 'mobile_app_qr_picture',
                    'type' => 2,
                ],
                7 => [
                    'id' => '019808eb-bcc0-7185-aae5-0159c7eb3a3e',
                    'code' => 'sbp-picture',
                    'type' => 2,
                ],
                8 => [
                    'id' => '9e159190-fdc3-4e69-807c-5a5230d0b587',
                    'code' => 'mobile_app_huawei_link',
                    'type' => 1,
                ],
                9 => [
                    'id' => '9e159163-0721-4564-aa88-cbf9b860bf11',
                    'code' => 'mobile_app_play_market_link',
                    'type' => 1,
                ],
                10 => [
                    'id' => '9e1591dd-96ff-42e5-a199-80fe33678e4c',
                    'code' => 'mobile_app_appstore_link',
                    'type' => 1,
                ],
                11 => [
                    'id' => '9e159b82-9072-4380-b2be-de62ed229355',
                    'code' => 'x_social_link',
                    'type' => 1,
                ],
                12 => [
                    'id' => '9e159ba7-aad4-4e0c-8efd-68f29a249b59',
                    'code' => 'youtube_link',
                    'type' => 1,
                ],
                13 => [
                    'id' => '9e159bef-448a-4cc8-ab2a-21cb7793eca3',
                    'code' => 'vk_social_link',
                    'type' => 1,
                ],
            ],
            'languages' => [
                0 => [
                    'value' => [
                        'value' => 'пн-пт. 5:00-20:00',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e159231-3bd6-4288-aa29-51e98cc0db5f',
                ],
                1 => [
                    'value' => [
                        'value' => '8 800 700-10-20',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e157032-5a39-42dc-b280-cbc577fa0a2d',
                ],
                2 => [
                    'value' => [
                        'value' => '8 800 700-10-20',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e157032-5a39-42dc-b280-cbc577fa0a2d',
                ],
                3 => [
                    'value' => [
                        'value' => '+7 495 258-72-00',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e1599ff-7383-47f3-88b2-0d4447d10f7a',
                ],
                4 => [
                    'value' => [
                        'value' => '+7 495 258-72-00',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e1599ff-7383-47f3-88b2-0d4447d10f7a',
                ],
                5 => [
                    'value' => [
                        'value' => 'Mon-Fri. 5:00-20:00',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e159231-3bd6-4288-aa29-51e98cc0db5f',
                ],
                6 => [
                    'value' => [
                        'value' => 'login/personal/account/link',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e15a049-95ec-4c53-869b-ebf2c00d63ff',
                ],
                7 => [
                    'value' => [
                        'value' => 'login/personal/account/link',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e15a049-95ec-4c53-869b-ebf2c00d63ff',
                ],
                8 => [
                    'value' => [
                        'value' => 'Отсканируйте QR-код,<br>чтобы скачать приложение',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e35ff6a-ad9a-4bda-8325-afc77e16a4fe',
                ],
                9 => [
                    'value' => [
                        'value' => 'Scan the QR code,<br>to download the application',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e35ff6a-ad9a-4bda-8325-afc77e16a4fe',
                ],
                10 => [
                    'value' => [
                        'value' => 462,
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e3602e8-2d8c-4a38-9656-1f42a3f2b2a7',
                ],
                11 => [
                    'value' => [
                        'value' => 461,
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e3602e8-2d8c-4a38-9656-1f42a3f2b2a7',
                ],
                12 => [
                    'value' => [
                        'value' => 464,
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e35fc78-2f82-40d2-9d35-79ba16992dde',
                ],
                13 => [
                    'value' => [
                        'value' => 463,
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e35fc78-2f82-40d2-9d35-79ba16992dde',
                ],
                14 => [
                    'value' => [
                        'value' => 2923,
                        'image_text' => 'СБП <br>Система быстрых платежей',
                    ],
                    'locale' => 'en',
                    'setting_id' => '019808eb-bcc0-7185-aae5-0159c7eb3a3e',
                ],
                15 => [
                    'value' => [
                        'value' => 2924,
                        'image_text' => 'СБП <br>Система быстрых платежей',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '019808eb-bcc0-7185-aae5-0159c7eb3a3e',
                ],
                16 => [
                    'value' => [
                        'value' => 'https://appgallery.huawei.com/#/app/C103291991',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e159190-fdc3-4e69-807c-5a5230d0b587',
                ],
                17 => [
                    'value' => [
                        'value' => 'https://appgallery.huawei.com/#/app/C103291991',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e159190-fdc3-4e69-807c-5a5230d0b587',
                ],
                18 => [
                    'value' => [
                        'value' => 'https://play.google.com/store/apps/details?id=ru.unicredit.android',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e159163-0721-4564-aa88-cbf9b860bf11',
                ],
                19 => [
                    'value' => [
                        'value' => 'https://play.google.com/store/apps/details?id=ru.unicredit.android',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e159163-0721-4564-aa88-cbf9b860bf11',
                ],
                20 => [
                    'value' => [
                        'value' => 'https://apps.apple.com/ru/app/%D1%8E%D0%BD%D0%B8%D0%BA%D1%80%D0%B5%D0%B4%D0%B8%D1%82-%D0%B1%D0%B0%D0%BD%D0%BA/id1486800854',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e1591dd-96ff-42e5-a199-80fe33678e4c',
                ],
                21 => [
                    'value' => [
                        'value' => 'https://apps.apple.com/ru/app/%D1%8E%D0%BD%D0%B8%D0%BA%D1%80%D0%B5%D0%B4%D0%B8%D1%82-%D0%B1%D0%B0%D0%BD%D0%BA/id1486800854',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e1591dd-96ff-42e5-a199-80fe33678e4c',
                ],
                22 => [
                    'value' => [
                        'value' => 'http://www.youtube.com/unicreditbankrussia',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e159ba7-aad4-4e0c-8efd-68f29a249b59',
                ],
                23 => [
                    'value' => [
                        'value' => 'http://www.youtube.com/unicreditbankrussia',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e159ba7-aad4-4e0c-8efd-68f29a249b59',
                ],
                24 => [
                    'value' => [
                        'value' => 'http://vk.com/unicreditbank',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e159bef-448a-4cc8-ab2a-21cb7793eca3',
                ],
                25 => [
                    'value' => [
                        'value' => 'http://vk.com/unicreditbank',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e159bef-448a-4cc8-ab2a-21cb7793eca3',
                ],
                26 => [
                    'value' => [
                        'value' => 'https://twitter.com/unicreditrussia',
                    ],
                    'locale' => 'ru',
                    'setting_id' => '9e159b82-9072-4380-b2be-de62ed229355',
                ],
                27 => [
                    'value' => [
                        'value' => 'https://twitter.com/unicreditrussia',
                    ],
                    'locale' => 'en',
                    'setting_id' => '9e159b82-9072-4380-b2be-de62ed229355',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/08/29/b298a70612b4d996e1d3ea702fd08b658ee62c50.png',
                    'key' => 'translation|ru|9e3602e8-2d8c-4a38-9656-1f42a3f2b2a7',
                    'original_name' => 'insure.png',
                    'group' => '',
                ],
                1 => [
                    'path' => '2025/08/29/b298a70612b4d996e1d3ea702fd08b658ee62c50.png',
                    'key' => 'translation|en|9e3602e8-2d8c-4a38-9656-1f42a3f2b2a7',
                    'original_name' => 'insure.png',
                    'group' => '',
                ],
                2 => [
                    'path' => '2025/08/29/76c60852e06f365266aaf70373708604f531a5b1.png',
                    'key' => 'translation|ru|9e35fc78-2f82-40d2-9d35-79ba16992dde',
                    'original_name' => 'card-app-qr.png',
                    'group' => '',
                ],
                3 => [
                    'path' => '2025/08/29/76c60852e06f365266aaf70373708604f531a5b1.png',
                    'key' => 'translation|en|9e35fc78-2f82-40d2-9d35-79ba16992dde',
                    'original_name' => 'card-app-qr.png',
                    'group' => '',
                ],
                4 => [
                    'path' => '2025/08/29/b5eef2348309b9e14d8b1e530e95e6a6614ceab4.webp',
                    'key' => 'translation|en|019808eb-bcc0-7185-aae5-0159c7eb3a3e',
                    'original_name' => 'sbp-logo.webp',
                    'group' => '',
                ],
                5 => [
                    'path' => '2025/08/29/b5eef2348309b9e14d8b1e530e95e6a6614ceab4.webp',
                    'key' => 'translation|ru|019808eb-bcc0-7185-aae5-0159c7eb3a3e',
                    'original_name' => 'sbp-logo.webp',
                    'group' => '',
                ],
            ],
        ];
    }
};
