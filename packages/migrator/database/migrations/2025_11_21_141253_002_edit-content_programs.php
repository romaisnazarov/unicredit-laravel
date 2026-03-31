<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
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
                    'id' => '019898f9-53cf-714b-93cf-07bf7b40e910',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                1 => [
                    'id' => '019898fd-eeb4-7199-862b-737dd603389b',
                    'active' => true,
                    'sort' => 200,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                2 => [
                    'id' => '019898ff-5837-72bf-b012-79167bece4b7',
                    'active' => true,
                    'sort' => 300,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                3 => [
                    'id' => '01989901-b29a-720c-914f-20c935c4968f',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                4 => [
                    'id' => '01989903-2750-716c-aac6-92be51b050ea',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Расчёты в рублях и иностранной валюте',
                    'description' => null,
                    'short_description' => 'Вы можете быстро рассчитываться со своими контрагентами при помощи услуги денежных переводов. Корпоративным клиентам также доступно кассовое обслуживание в рублях и иностранной валюте.',
                    'program_id' => '019898fd-eeb4-7199-862b-737dd603389b',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/raschety-v-rublyah-i-inostrannoy-valyute',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                1 => [
                    'title' => 'Валютный контроль',
                    'description' => null,
                    'short_description' => 'ЮниКредит Банк имеет одну из самых опытных команд валютного контроля и готов оказать вам всестороннюю поддержку в этом направлении.',
                    'program_id' => '019898ff-5837-72bf-b012-79167bece4b7',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/valyutnyy-kontrol',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                2 => [
                    'title' => 'Специальные банковские счета для корпоративных клиентов',
                    'description' => null,
                    'short_description' => 'Открывается участнику закупки в банке для размещения средств в обеспечение заявки на участие в открытом конкурсе в электронной форме, электронном аукционе.',
                    'program_id' => '01989901-b29a-720c-914f-20c935c4968f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/spetsial-nye-bankovskie-scheta-dlya-korporativnyh-klientov',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                3 => [
                    'title' => 'Залоговый счёт',
                    'description' => null,
                    'short_description' => 'Возможность залога прав (требований) на денежные средства, находящиеся на данном счёте и открывается для использования в качестве обеспечения обязательств по сделкам в ЮниКредит Банке.',
                    'program_id' => '01989903-2750-716c-aac6-92be51b050ea',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/zalogovyy-schyot',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                4 => [
                    'title' => 'Открытие и ведение счета',
                    'description' => '<p><span style="background-color: rgb(245, 245, 245); color: rgb(38, 38, 38);">Полный набор услуг по обслуживанию своих счётов и управлению денежными средствами. Для получения подробной информации необходимо обратиться к вашему персональному менеджеру.</span></p>',
                    'short_description' => 'Полный набор услуг по обслуживанию своих счётов и управлению денежными средствами. Для получения подробной информации необходимо обратиться к вашему персональному менеджеру.',
                    'program_id' => '019898f9-53cf-714b-93cf-07bf7b40e910',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/otkrytie-i-vedenie-scheta',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/8d9f5c578a47d848923fb11da93e185b13c7fdc7.webp',
                    'key' => 'translation|ru|019898fd-eeb4-7199-862b-737dd603389b',
                    'original_name' => 'card-corporate-rko-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/64d81ae11a53c7bf057351e3da4ca06150917c9b.webp',
                    'key' => 'translation|ru|019898fd-eeb4-7199-862b-737dd603389b',
                    'original_name' => 'card-corporate-rko-2-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/11/20/d85561b185e503f66009bf35ef38dd8449f1430f.webp',
                    'key' => 'translation|ru|019898fd-eeb4-7199-862b-737dd603389b',
                    'original_name' => 'card-corporate-rko-2-xs.webp',
                    'group' => 'news_xs',
                ],
                3 => [
                    'path' => '2025/11/20/13d9f4d9c1cd83315824840673479b8caf30d066.webp',
                    'key' => 'translation|ru|019898ff-5837-72bf-b012-79167bece4b7',
                    'original_name' => 'card-corporate-rko-3-xxl (1).webp',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/11/20/c6a150382f4299c9aa3407b7fdcf9ab7eef6c70f.webp',
                    'key' => 'translation|ru|019898ff-5837-72bf-b012-79167bece4b7',
                    'original_name' => 'card-corporate-rko-3-lg (1).webp',
                    'group' => 'news_lg',
                ],
                5 => [
                    'path' => '2025/11/20/50be56b8bb1a17ed47f8c0ae962fca0e039f299f.webp',
                    'key' => 'translation|ru|019898ff-5837-72bf-b012-79167bece4b7',
                    'original_name' => 'card-corporate-rko-3-xs (1).webp',
                    'group' => 'news_xs',
                ],
                6 => [
                    'path' => '2025/11/20/4573a7e9842ecbe9f6c5edc3f5a283b476aa3985.webp',
                    'key' => 'translation|ru|01989901-b29a-720c-914f-20c935c4968f',
                    'original_name' => 'card-corporate-rko-4-xxl.webp',
                    'group' => 'news_xxl',
                ],
                7 => [
                    'path' => '2025/11/20/25741b4cd17598d093e320e78b0d322663833aa0.webp',
                    'key' => 'translation|ru|01989901-b29a-720c-914f-20c935c4968f',
                    'original_name' => 'card-corporate-rko-4-lg.webp',
                    'group' => 'news_lg',
                ],
                8 => [
                    'path' => '2025/11/20/5be0bb0e785b82c8755327628471e7fae770f363.webp',
                    'key' => 'translation|ru|01989901-b29a-720c-914f-20c935c4968f',
                    'original_name' => 'card-corporate-rko-4-xs.webp',
                    'group' => 'news_xs',
                ],
                9 => [
                    'path' => '2025/11/20/3caa69c9cea56cf5e1db391f86516a70098f02fe.webp',
                    'key' => 'translation|ru|01989903-2750-716c-aac6-92be51b050ea',
                    'original_name' => 'card-corporate-rko-5-xxl.webp',
                    'group' => 'news_xxl',
                ],
                10 => [
                    'path' => '2025/11/20/47572e9ab360a9a57c30f3faa20386850cde4c84.webp',
                    'key' => 'translation|ru|01989903-2750-716c-aac6-92be51b050ea',
                    'original_name' => 'card-corporate-rko-5-lg.webp',
                    'group' => 'news_lg',
                ],
                11 => [
                    'path' => '2025/11/20/7b6c749555ed909e1fd35508afa4c3867540fcec.webp',
                    'key' => 'translation|ru|01989903-2750-716c-aac6-92be51b050ea',
                    'original_name' => 'card-corporate-rko-5-xs.webp',
                    'group' => 'news_xs',
                ],
                12 => [
                    'path' => '2025/11/20/52e514e35cc181f4e76a31a066c02f75cc53f537.webp',
                    'key' => 'translation|ru|019898f9-53cf-714b-93cf-07bf7b40e910',
                    'original_name' => 'card-corporate-rko-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                13 => [
                    'path' => '2025/11/20/e27f77f43802339cbcbcda1e77c5bee3dcc7c582.webp',
                    'key' => 'translation|ru|019898f9-53cf-714b-93cf-07bf7b40e910',
                    'original_name' => 'card-corporate-rko-1-lg.webp',
                    'group' => 'news_lg',
                ],
                14 => [
                    'path' => '2025/11/20/fb5e43208c99d3068120482b54d4060cd6c5b953.webp',
                    'key' => 'translation|ru|019898f9-53cf-714b-93cf-07bf7b40e910',
                    'original_name' => 'card-corporate-rko-1-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
