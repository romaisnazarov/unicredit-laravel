<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SiteDictionaryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SiteDictionaryMigration::class)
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
                    'id' => '9e112ccf-2b35-455e-8997-921f176284b6',
                    'code' => 'enter',
                ],
                1 => [
                    'id' => '9e113472-61b8-4333-893c-02bb7e21ee42',
                    'code' => 'search',
                ],
                2 => [
                    'id' => '9e113516-45bc-4f2f-927d-c122c1214c8c',
                    'code' => 'mobile_application',
                ],
                3 => [
                    'id' => '9e113535-256e-4497-b195-8ae16f4af045',
                    'code' => 'ios_android_huawei',
                ],
                4 => [
                    'id' => '9e11356c-354c-4f47-abdd-47165205f552',
                    'code' => 'free_calls_russia',
                ],
                5 => [
                    'id' => '9e113595-531c-41e9-ab49-24a5e6352780',
                    'code' => 'online_chat',
                ],
                6 => [
                    'id' => '9e1135e1-9dc1-45ab-a3e9-cbb854e27236',
                    'code' => 'unicredit_bank_general_license',
                ],
                7 => [
                    'id' => '9e1f25f8-ce71-44a6-bcf7-594c60046682',
                    'code' => 'all_news',
                ],
                8 => [
                    'id' => '9e1f26f7-8ed5-44f3-a1de-dc201982536f',
                    'code' => 'read',
                ],
                9 => [
                    'id' => '9e4feac3-6409-41d5-8ccb-9215e6196c97',
                    'code' => 'exchange_rates',
                ],
                10 => [
                    'id' => '9e4feadb-c02b-4378-80a4-aaa32510a51e',
                    'code' => 'purchase',
                ],
                11 => [
                    'id' => '9e4feae8-b359-41e6-bb99-3878f979739b',
                    'code' => 'sale',
                ],
                12 => [
                    'id' => '9e65e04e-b3f6-40bc-82bd-a6b68e0f870d',
                    'code' => 'to-home',
                ],
                13 => [
                    'id' => '9e762251-1a95-48c8-9f18-4d6cbdf46a15',
                    'code' => 'currency',
                ],
                14 => [
                    'id' => '9e76227e-2275-471c-83c3-497b20333615',
                    'code' => 'unit',
                ],
                15 => [
                    'id' => '9e7622e3-6820-4529-807b-962cab9b703a',
                    'code' => 'currency_rates_archive_saves_text',
                ],
                16 => [
                    'id' => '9e762595-bc9d-4b43-9fd1-44852085328d',
                    'code' => 'back_list_currencies',
                ],
                17 => [
                    'id' => 'b0c543f7-77d5-48f3-a752-044b87dc8078',
                    'code' => 'export_csv',
                ],
                18 => [
                    'id' => '06607c78-4cdb-41e6-881b-32ce40e82f9d',
                    'code' => 'export_xlsx',
                ],
                19 => [
                    'id' => '9e945e91-49e2-4e37-80e3-4115dbb2521e',
                    'code' => 'more',
                ],
                20 => [
                    'id' => '01967cc5-beca-704a-889c-3ff96d457f60',
                    'code' => 'more_details',
                ],
                21 => [
                    'id' => '019752e3-32c1-70d4-929c-55953c4f2a3a',
                    'code' => 'show_more',
                ],
                22 => [
                    'id' => '019859f5-426e-735e-89a3-5ff125c47a6a',
                    'code' => 'news_search',
                ],
                23 => [
                    'id' => '01985a02-51e4-70e2-9d6b-e71a7170bbea',
                    'code' => 'find',
                ],
                24 => [
                    'id' => '0198f573-4dc8-721b-b5d2-56f86553556c',
                    'code' => 'auth_enter',
                ],
                25 => [
                    'id' => '0198f574-7cc9-7173-8923-1e716545b538',
                    'code' => 'auth_enter_title',
                ],
                26 => [
                    'id' => '0198f574-b15c-73e8-b2da-cfcb31328b35',
                    'code' => 'auth_business',
                ],
                27 => [
                    'id' => '0198f575-0cd9-7237-b905-09e3d7d7e529',
                    'code' => 'auth_business_title',
                ],
                28 => [
                    'id' => '0198f575-3e26-72ab-8844-be1254c29e0e',
                    'code' => 'auth_mobile',
                ],
                29 => [
                    'id' => '0198f575-c3fd-72a5-94e6-d515aaa6d494',
                    'code' => 'auth_mobile_title',
                ],
                30 => [
                    'id' => '0198f5b5-8cae-708f-86ba-a3f45c2513aa',
                    'code' => 'cookie_text',
                ],
                31 => [
                    'id' => '0198f5ba-0ef0-711f-a58c-cf1941e8b9f0',
                    'code' => 'cookie_button',
                ],
                32 => [
                    'id' => '019901d2-386c-7002-b604-d1495b6d4f32',
                    'code' => 'atms',
                ],
                33 => [
                    'id' => '019901d1-8f9f-73e1-bc6b-0ba9169b51c9',
                    'code' => 'branches',
                ],
                34 => [
                    'id' => '019901d3-2a56-702f-b49d-df579676c7aa',
                    'code' => 'available_now',
                ],
                35 => [
                    'id' => '019901dc-0943-7229-b6c5-5485680b1469',
                    'code' => 'working_hours',
                ],
                36 => [
                    'id' => '019901dc-a07b-717c-93a2-489b5b7c493b',
                    'code' => 'get_direction',
                ],
                37 => [
                    'id' => '019901dc-f30c-706b-a51f-80c7c0dde8f7',
                    'code' => 'phone',
                ],
                38 => [
                    'id' => '019901dd-c08e-7131-91bf-6fe4f64078b6',
                    'code' => 'additional_information',
                ],
                39 => [
                    'id' => '019901ff-61ae-7279-8394-d837ab57a12c',
                    'code' => 'city_address',
                ],
                40 => [
                    'id' => '01990202-7d4a-70fa-9373-8a2a14bf69a9',
                    'code' => 'by_list',
                ],
                41 => [
                    'id' => '01990202-dd63-7030-a2cf-4e04b5851b0c',
                    'code' => 'on_map',
                ],
                42 => [
                    'id' => '01992803-fbe2-731a-b2f2-2de91e2a05a0',
                    'code' => 'site_search',
                ],
                43 => [
                    'id' => '0199280f-bbcc-7069-a842-0543add4da50',
                    'code' => 'tab_pages',
                ],
                44 => [
                    'id' => '01992810-2af8-7309-aca2-d151545b0393',
                    'code' => 'tab_documents',
                ],
                45 => [
                    'id' => '0199308d-a28a-730d-8768-df7571edb129',
                    'code' => 'search_by_rate',
                ],
                46 => [
                    'id' => '01994deb-ccd5-732b-9d06-3d3a9df83666',
                    'code' => 'data_is_current',
                ],
                47 => [
                    'id' => '01995c99-4f4b-71a8-956d-76cf985d1fdd',
                    'code' => 'rates_not_found',
                ],
                48 => [
                    'id' => '01995c99-c293-738e-8486-22ddceed9fd2',
                    'code' => 'rates_loading_error',
                ],
            ],
            'languages' => [
                0 => [
                    'text' => 'Войти',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e112ccf-2b35-455e-8997-921f176284b6',
                ],
                1 => [
                    'text' => 'Enter',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e112ccf-2b35-455e-8997-921f176284b6',
                ],
                2 => [
                    'text' => 'Поиск',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e113472-61b8-4333-893c-02bb7e21ee42',
                ],
                3 => [
                    'text' => 'Search',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e113472-61b8-4333-893c-02bb7e21ee42',
                ],
                4 => [
                    'text' => 'Мобильное приложение',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e113516-45bc-4f2f-927d-c122c1214c8c',
                ],
                5 => [
                    'text' => 'The mobile app',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e113516-45bc-4f2f-927d-c122c1214c8c',
                ],
                6 => [
                    'text' => 'iOS, Android, Huawei',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e113535-256e-4497-b195-8ae16f4af045',
                ],
                7 => [
                    'text' => 'iOS, Android, Huawei',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e113535-256e-4497-b195-8ae16f4af045',
                ],
                8 => [
                    'text' => 'Бесплатно для звонков по России',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e11356c-354c-4f47-abdd-47165205f552',
                ],
                9 => [
                    'text' => 'Free for calls in Russia',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e11356c-354c-4f47-abdd-47165205f552',
                ],
                10 => [
                    'text' => 'Онлайн-чат',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e113595-531c-41e9-ab49-24a5e6352780',
                ],
                11 => [
                    'text' => 'Online Chat',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e113595-531c-41e9-ab49-24a5e6352780',
                ],
                12 => [
                    'text' => 'АО&nbsp;ЮниКредит Банк<br> Генеральная лицензия №1&nbsp;Банка России',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e1135e1-9dc1-45ab-a3e9-cbb854e27236',
                ],
                13 => [
                    'text' => 'JSC UniCredit Bank<br> General License No. 1 of the Bank of Russia',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e1135e1-9dc1-45ab-a3e9-cbb854e27236',
                ],
                14 => [
                    'text' => 'Все новости',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e1f25f8-ce71-44a6-bcf7-594c60046682',
                ],
                15 => [
                    'text' => 'All news',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e1f25f8-ce71-44a6-bcf7-594c60046682',
                ],
                16 => [
                    'text' => 'Читать',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e1f26f7-8ed5-44f3-a1de-dc201982536f',
                ],
                17 => [
                    'text' => 'Read',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e1f26f7-8ed5-44f3-a1de-dc201982536f',
                ],
                18 => [
                    'text' => 'Курсы валют',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e4feac3-6409-41d5-8ccb-9215e6196c97',
                ],
                19 => [
                    'text' => 'Exchange rates',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e4feac3-6409-41d5-8ccb-9215e6196c97',
                ],
                20 => [
                    'text' => 'Покупка',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e4feadb-c02b-4378-80a4-aaa32510a51e',
                ],
                21 => [
                    'text' => 'Purchase',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e4feadb-c02b-4378-80a4-aaa32510a51e',
                ],
                22 => [
                    'text' => 'Продажа',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e4feae8-b359-41e6-bb99-3878f979739b',
                ],
                23 => [
                    'text' => 'Sale',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e4feae8-b359-41e6-bb99-3878f979739b',
                ],
                24 => [
                    'text' => 'На главную',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e65e04e-b3f6-40bc-82bd-a6b68e0f870d',
                ],
                25 => [
                    'text' => 'Home',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e65e04e-b3f6-40bc-82bd-a6b68e0f870d',
                ],
                26 => [
                    'text' => 'Экспорт CSV',
                    'locale' => 'ru',
                    'site_dictionary_id' => 'b0c543f7-77d5-48f3-a752-044b87dc8078',
                ],
                27 => [
                    'text' => 'Export CSV',
                    'locale' => 'en',
                    'site_dictionary_id' => 'b0c543f7-77d5-48f3-a752-044b87dc8078',
                ],
                28 => [
                    'text' => 'Экспорт XLSX',
                    'locale' => 'ru',
                    'site_dictionary_id' => '06607c78-4cdb-41e6-881b-32ce40e82f9d',
                ],
                29 => [
                    'text' => 'Export XLSX',
                    'locale' => 'en',
                    'site_dictionary_id' => '06607c78-4cdb-41e6-881b-32ce40e82f9d',
                ],
                30 => [
                    'text' => 'Валюта',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e762251-1a95-48c8-9f18-4d6cbdf46a15',
                ],
                31 => [
                    'text' => 'Currency',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e762251-1a95-48c8-9f18-4d6cbdf46a15',
                ],
                32 => [
                    'text' => 'Единица',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e76227e-2275-471c-83c3-497b20333615',
                ],
                33 => [
                    'text' => 'Unit',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e76227e-2275-471c-83c3-497b20333615',
                ],
                34 => [
                    'text' => 'В архиве сохранены последние изменения курсов валют за выбранную дату и не отображены изменения в течение дня.',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e7622e3-6820-4529-807b-962cab9b703a',
                ],
                35 => [
                    'text' => 'The archive saves the latest exchange rate changes for the selected date and does not display changes during the day.',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e7622e3-6820-4529-807b-962cab9b703a',
                ],
                36 => [
                    'text' => 'Обратно к списку валют',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e762595-bc9d-4b43-9fd1-44852085328d',
                ],
                37 => [
                    'text' => 'Back to the list of currencies',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e762595-bc9d-4b43-9fd1-44852085328d',
                ],
                38 => [
                    'text' => 'Ещё',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e945e91-49e2-4e37-80e3-4115dbb2521e',
                ],
                39 => [
                    'text' => 'more',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e945e91-49e2-4e37-80e3-4115dbb2521e',
                ],
                40 => [
                    'text' => 'Подробнее',
                    'locale' => 'ru',
                    'site_dictionary_id' => '01967cc5-beca-704a-889c-3ff96d457f60',
                ],
                41 => [
                    'text' => 'More detailed',
                    'locale' => 'en',
                    'site_dictionary_id' => '01967cc5-beca-704a-889c-3ff96d457f60',
                ],
                42 => [
                    'text' => 'Показать&nbsp;ещё',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019752e3-32c1-70d4-929c-55953c4f2a3a',
                ],
                43 => [
                    'text' => 'Show&nbsp;more',
                    'locale' => 'en',
                    'site_dictionary_id' => '019752e3-32c1-70d4-929c-55953c4f2a3a',
                ],
                44 => [
                    'text' => 'Поиск по новостям',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019859f5-426e-735e-89a3-5ff125c47a6a',
                ],
                45 => [
                    'text' => 'News search',
                    'locale' => 'en',
                    'site_dictionary_id' => '019859f5-426e-735e-89a3-5ff125c47a6a',
                ],
                46 => [
                    'text' => 'Найти',
                    'locale' => 'ru',
                    'site_dictionary_id' => '01985a02-51e4-70e2-9d6b-e71a7170bbea',
                ],
                47 => [
                    'text' => 'Find',
                    'locale' => 'en',
                    'site_dictionary_id' => '01985a02-51e4-70e2-9d6b-e71a7170bbea',
                ],
                48 => [
                    'text' => 'Enter.UniCredit',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0198f573-4dc8-721b-b5d2-56f86553556c',
                ],
                49 => [
                    'text' => 'Enter.UniCredit',
                    'locale' => 'en',
                    'site_dictionary_id' => '0198f573-4dc8-721b-b5d2-56f86553556c',
                ],
                50 => [
                    'text' => 'Modern online banking for individuals',
                    'locale' => 'en',
                    'site_dictionary_id' => '0198f574-7cc9-7173-8923-1e716545b538',
                ],
                51 => [
                    'text' => 'Business.Online',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0198f574-b15c-73e8-b2da-cfcb31328b35',
                ],
                52 => [
                    'text' => 'Business.Online',
                    'locale' => 'en',
                    'site_dictionary_id' => '0198f574-b15c-73e8-b2da-cfcb31328b35',
                ],
                53 => [
                    'text' => 'Интернет-банк для юридических лиц',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0198f575-0cd9-7237-b905-09e3d7d7e529',
                ],
                54 => [
                    'text' => 'Online banking for legal entities',
                    'locale' => 'en',
                    'site_dictionary_id' => '0198f575-0cd9-7237-b905-09e3d7d7e529',
                ],
                55 => [
                    'text' => 'Mobile.UniCredit',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0198f575-3e26-72ab-8844-be1254c29e0e',
                ],
                56 => [
                    'text' => 'Mobile.UniCredit',
                    'locale' => 'en',
                    'site_dictionary_id' => '0198f575-3e26-72ab-8844-be1254c29e0e',
                ],
                57 => [
                    'text' => 'Мобильное приложение для физических лиц',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0198f575-c3fd-72a5-94e6-d515aaa6d494',
                ],
                58 => [
                    'text' => 'Mobile application for individuals',
                    'locale' => 'en',
                    'site_dictionary_id' => '0198f575-c3fd-72a5-94e6-d515aaa6d494',
                ],
                59 => [
                    'text' => 'Современный интернет-банк для физических лиц',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0198f574-7cc9-7173-8923-1e716545b538',
                ],
                60 => [
                    'text' => 'АО ЮниКредит Банк может использовать <a href="#!">файлы «cookie»</a> с целью повышения удобства пользования веб-сайтом. От них можно отказаться, изменив настройки вашего браузера.',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0198f5b5-8cae-708f-86ba-a3f45c2513aa',
                ],
                61 => [
                    'text' => 'UniCredit Bank JSC may use <a href="#!">cookies</a> in order to improve the user-friendliness of the website. You can opt out of them by changing your browser settings.',
                    'locale' => 'en',
                    'site_dictionary_id' => '0198f5b5-8cae-708f-86ba-a3f45c2513aa',
                ],
                62 => [
                    'text' => 'Хорошо',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0198f5ba-0ef0-711f-a58c-cf1941e8b9f0',
                ],
                63 => [
                    'text' => 'Ok',
                    'locale' => 'en',
                    'site_dictionary_id' => '0198f5ba-0ef0-711f-a58c-cf1941e8b9f0',
                ],
                64 => [
                    'text' => 'Отделения',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019901d1-8f9f-73e1-bc6b-0ba9169b51c9',
                ],
                65 => [
                    'text' => 'Банкоматы',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019901d2-386c-7002-b604-d1495b6d4f32',
                ],
                66 => [
                    'text' => 'ATMs',
                    'locale' => 'en',
                    'site_dictionary_id' => '019901d2-386c-7002-b604-d1495b6d4f32',
                ],
                67 => [
                    'text' => 'Branches',
                    'locale' => 'en',
                    'site_dictionary_id' => '019901d1-8f9f-73e1-bc6b-0ba9169b51c9',
                ],
                68 => [
                    'text' => 'Сейчас доступно',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019901d3-2a56-702f-b49d-df579676c7aa',
                ],
                69 => [
                    'text' => 'Available now',
                    'locale' => 'en',
                    'site_dictionary_id' => '019901d3-2a56-702f-b49d-df579676c7aa',
                ],
                70 => [
                    'text' => 'Часы работы',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019901dc-0943-7229-b6c5-5485680b1469',
                ],
                71 => [
                    'text' => 'Working hours',
                    'locale' => 'en',
                    'site_dictionary_id' => '019901dc-0943-7229-b6c5-5485680b1469',
                ],
                72 => [
                    'text' => 'Как добраться',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019901dc-a07b-717c-93a2-489b5b7c493b',
                ],
                73 => [
                    'text' => 'Get direction',
                    'locale' => 'en',
                    'site_dictionary_id' => '019901dc-a07b-717c-93a2-489b5b7c493b',
                ],
                74 => [
                    'text' => 'Телефон',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019901dc-f30c-706b-a51f-80c7c0dde8f7',
                ],
                75 => [
                    'text' => 'Phone',
                    'locale' => 'en',
                    'site_dictionary_id' => '019901dc-f30c-706b-a51f-80c7c0dde8f7',
                ],
                76 => [
                    'text' => 'Дополнительная информация',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019901dd-c08e-7131-91bf-6fe4f64078b6',
                ],
                77 => [
                    'text' => 'Additional information',
                    'locale' => 'en',
                    'site_dictionary_id' => '019901dd-c08e-7131-91bf-6fe4f64078b6',
                ],
                78 => [
                    'text' => 'Введите город, адрес',
                    'locale' => 'ru',
                    'site_dictionary_id' => '019901ff-61ae-7279-8394-d837ab57a12c',
                ],
                79 => [
                    'text' => 'Enter city, address',
                    'locale' => 'en',
                    'site_dictionary_id' => '019901ff-61ae-7279-8394-d837ab57a12c',
                ],
                80 => [
                    'text' => 'Списком',
                    'locale' => 'ru',
                    'site_dictionary_id' => '01990202-7d4a-70fa-9373-8a2a14bf69a9',
                ],
                81 => [
                    'text' => 'List',
                    'locale' => 'en',
                    'site_dictionary_id' => '01990202-7d4a-70fa-9373-8a2a14bf69a9',
                ],
                82 => [
                    'text' => 'На карте',
                    'locale' => 'ru',
                    'site_dictionary_id' => '01990202-dd63-7030-a2cf-4e04b5851b0c',
                ],
                83 => [
                    'text' => 'Map',
                    'locale' => 'en',
                    'site_dictionary_id' => '01990202-dd63-7030-a2cf-4e04b5851b0c',
                ],
                84 => [
                    'text' => 'Поиск по сайту',
                    'locale' => 'ru',
                    'site_dictionary_id' => '01992803-fbe2-731a-b2f2-2de91e2a05a0',
                ],
                85 => [
                    'text' => 'Site search',
                    'locale' => 'en',
                    'site_dictionary_id' => '01992803-fbe2-731a-b2f2-2de91e2a05a0',
                ],
                86 => [
                    'text' => 'Страницы',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0199280f-bbcc-7069-a842-0543add4da50',
                ],
                87 => [
                    'text' => 'Pages',
                    'locale' => 'en',
                    'site_dictionary_id' => '0199280f-bbcc-7069-a842-0543add4da50',
                ],
                88 => [
                    'text' => 'Документы',
                    'locale' => 'ru',
                    'site_dictionary_id' => '01992810-2af8-7309-aca2-d151545b0393',
                ],
                89 => [
                    'text' => 'Documents',
                    'locale' => 'en',
                    'site_dictionary_id' => '01992810-2af8-7309-aca2-d151545b0393',
                ],
                90 => [
                    'text' => 'Поиск по валюте',
                    'locale' => 'ru',
                    'site_dictionary_id' => '0199308d-a28a-730d-8768-df7571edb129',
                ],
                91 => [
                    'text' => 'Search by rate',
                    'locale' => 'en',
                    'site_dictionary_id' => '0199308d-a28a-730d-8768-df7571edb129',
                ],
                92 => [
                    'text' => 'Данные актуальны на',
                    'locale' => 'ru',
                    'site_dictionary_id' => '01994deb-ccd5-732b-9d06-3d3a9df83666',
                ],
                93 => [
                    'text' => 'Data is current on',
                    'locale' => 'en',
                    'site_dictionary_id' => '01994deb-ccd5-732b-9d06-3d3a9df83666',
                ],
                94 => [
                    'text' => 'Курсы валют не найдены',
                    'locale' => 'ru',
                    'site_dictionary_id' => '01995c99-4f4b-71a8-956d-76cf985d1fdd',
                ],
                95 => [
                    'text' => 'Exchange rates not found',
                    'locale' => 'en',
                    'site_dictionary_id' => '01995c99-4f4b-71a8-956d-76cf985d1fdd',
                ],
                96 => [
                    'text' => 'Ошибка загрузки курсов валют',
                    'locale' => 'ru',
                    'site_dictionary_id' => '01995c99-c293-738e-8486-22ddceed9fd2',
                ],
                97 => [
                    'text' => 'Error loading currency rates',
                    'locale' => 'en',
                    'site_dictionary_id' => '01995c99-c293-738e-8486-22ddceed9fd2',
                ],
            ],
        ];
    }
};
