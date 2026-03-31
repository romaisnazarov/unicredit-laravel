<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\SeoSettingMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\SeoSettingMigration::class)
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
                    'id' => 86,
                    'page_title' => 'Торговое и экспортное финансирование | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Торговое и экспортное финансирование | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Торговое и экспортное финансирование',
                    ],
                    'og_data' => [
                        'og:title' => 'Торговое и экспортное финансирование',
                        'og:url' => '/finansovym-institutam/trade-export-finance/',
                        'og:description' => 'Торговое и экспортное финансирование',
                        'og:image' => [
                            0 => '6666bc04b269e2e93cc8a46cae98db8514ad4709',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T07:45:58.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0198ea7c-6449-7213-8fb0-d92af74f35be',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 206,
                    'page_title' => 'Депозитарные услуги и ЭДО для финансовых институтов | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Депозитарные услуги | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Депозитарные услуги и ЭДО для финансовых институтов',
                    ],
                    'og_data' => [
                        'og:title' => 'Депозитарные услуги | ЮниКредит Банк',
                        'og:url' => '/finansovym-institutam/depozitarnye-uslugi-i-edo-dlya-finansovyh-institutov/',
                        'og:description' => 'Депозитарные услуги и ЭДО для финансовых институтов',
                        'og:image' => [
                            0 => 'bc513d6272f3ea3bdf1cb44103a67a24e7506c5d',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T07:51:40.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0198ea9c-6473-71b5-ae38-331ed056cf56',
                    'hide_from_sitemap' => false,
                ],
                2 => [
                    'id' => 302,
                    'page_title' => 'Финансовым институтам — взаимодействие с финансовыми учреждениями | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Финансовым институтам — взаимодействие с финансовыми учреждениями | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Управление «Финансовые учреждения» является подразделением, ответственным за комплексное взаимодействие с финансовыми учреждениями, такими как: центральные и коммерческие банки, банки развития, управляющие активами, пенсионные фонды и страховые компании и т.д.',
                    ],
                    'og_data' => [
                        'og:title' => 'Финансовым институтам — взаимодействие с финансовыми учреждениями | ЮниКредит Банк',
                        'og:url' => '/finansovym-institutam/',
                        'og:description' => 'Управление «Финансовые учреждения» является подразделением, ответственным за комплексное взаимодействие с финансовыми учреждениями, такими как: центральные и коммерческие банки, банки развития, управляющие активами, пенсионные фонды и страховые компании и т.д.',
                        'og:image' => [
                            0 => '21ee874bdd6ade70cffd168e556497ac5a697561',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-28T04:14:46.000000Z',
                    'updated_at' => '2025-11-20T07:41:10.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '638053bb-25f1-40b0-ba62-d0da5308e7d6',
                    'hide_from_sitemap' => false,
                ],
                3 => [
                    'id' => 381,
                    'page_title' => 'Депозиты',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Депозиты | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => 'Депозиты | ЮниКредит Банк',
                        'og:url' => '/finansovym-institutam/depozity/',
                        'og:description' => null,
                        'og:image' => [
                            0 => 'e8244b63fc81b8567ece52ba2a5294693a80f3e2',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T07:56:41.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '678d993d-47c6-42fa-9155-83d387dceef8',
                    'hide_from_sitemap' => false,
                ],
                4 => [
                    'id' => 384,
                    'page_title' => 'Брокерские услуги',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Брокерские услуги | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => 'Брокерские услуги | ЮниКредит Банк',
                        'og:url' => '/finansovym-institutam/brokerskie-uslugi/',
                        'og:description' => null,
                        'og:image' => [
                            0 => 'b0e80c4cae28df7ed61a396597303e3800ed04c7',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T07:57:04.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => 'a59c010c-c6c2-45f2-9014-f10d55f0c9de',
                    'hide_from_sitemap' => false,
                ],
                5 => [
                    'id' => 386,
                    'page_title' => 'Операции на валютном и процентном рынках (Forex) | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Операции на валютном и процентном рынках | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Операции на валютном и процентном рынках (Forex)',
                    ],
                    'og_data' => [
                        'og:title' => 'Операции на валютном и процентном рынках | ЮниКредит Банк',
                        'og:url' => '/finansovym-institutam/operatsii-na-valyutnom-i-protsentnom-rynkah/',
                        'og:description' => 'Операции на валютном и процентном рынках (Forex)',
                        'og:image' => [
                            0 => '83b802d75bfa4379d1bd490840b5fcc91a928d4d',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T07:56:16.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '76c49de2-6d36-4da4-ac6d-2cff1c4882dd',
                    'hide_from_sitemap' => false,
                ],
                6 => [
                    'id' => 387,
                    'page_title' => 'Корпоративные финансы',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Корпоративные финансы | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => 'Корпоративные финансы | ЮниКредит Банк',
                        'og:url' => '/finansovym-institutam/korporativnye-finansy/',
                        'og:description' => null,
                        'og:image' => [
                            0 => '9179e274dd742e81af5d63c9fa1353c93295cc45',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T08:00:08.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '1aac8c8c-6746-4f01-b165-00d822801105',
                    'hide_from_sitemap' => false,
                ],
                7 => [
                    'id' => 389,
                    'page_title' => 'Финансовые рынки и облигации | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Финансовые рынки | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Финансовые рынки и облигации',
                    ],
                    'og_data' => [
                        'og:title' => 'Финансовые рынки | ЮниКредит Банк',
                        'og:url' => '/finansovym-institutam/finansovye-rynki-i-obligatsii/',
                        'og:description' => 'Финансовые рынки и облигации',
                        'og:image' => [
                            0 => 'ac89c132bd9a9a4e5ab6e607225c81d812baed01',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T07:59:54.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '8fc4ac86-491a-4380-92f2-6a05b86f4fea',
                    'hide_from_sitemap' => false,
                ],
                8 => [
                    'id' => 391,
                    'page_title' => 'Business.Online — система дистанционного банковского обслуживания для финансовых институтов | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Business.Online для финансовых институтов | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Система дистанционного банковского обслуживания (ДБО), используемая UniCredit Group во всех странах Центральной и Восточной Европы. Система построена аналогично другим системам ДБО, основанным на веб-технологиях.',
                    ],
                    'og_data' => [
                        'og:title' => 'Business.Online для финансовых институтов | ЮниКредит Банк',
                        'og:url' => '/finansovym-institutam/distantsionnoe-obsluzhivanie/',
                        'og:description' => 'Система дистанционного банковского обслуживания (ДБО), используемая UniCredit Group во всех странах Центральной и Восточной Европы. Система построена аналогично другим системам ДБО, основанным на веб-технологиях.',
                        'og:image' => [
                            0 => '19e8fa9cd95773d417ae8c99376834e7d8e62fbe',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T08:01:47.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => 'a9436947-b102-46d4-9475-7019131c8412',
                    'hide_from_sitemap' => false,
                ],
                9 => [
                    'id' => 466,
                    'page_title' => null,
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => null,
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => null,
                        'og:url' => null,
                        'og:description' => null,
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-20T07:45:30.000000Z',
                    'updated_at' => '2025-11-20T07:45:30.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019aa039-bfbd-70f5-97cc-ff62722e8968',
                    'hide_from_sitemap' => false,
                ],
                10 => [
                    'id' => 467,
                    'page_title' => null,
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => null,
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => null,
                        'og:url' => null,
                        'og:description' => null,
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-20T07:55:47.000000Z',
                    'updated_at' => '2025-11-20T07:55:47.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019aa043-28b1-7161-957c-d5bd7369ef0a',
                    'hide_from_sitemap' => false,
                ],
                11 => [
                    'id' => 468,
                    'page_title' => null,
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => null,
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => null,
                        'og:url' => null,
                        'og:description' => null,
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-20T07:59:26.000000Z',
                    'updated_at' => '2025-11-20T07:59:26.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019aa046-805e-71d9-a863-c2c9b3c41eb6',
                    'hide_from_sitemap' => false,
                ],
                12 => [
                    'id' => 469,
                    'page_title' => null,
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => null,
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => null,
                        'og:url' => null,
                        'og:description' => null,
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-20T08:01:29.000000Z',
                    'updated_at' => '2025-11-20T08:01:29.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019aa048-6311-7298-afbd-ab6ceed6b8db',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/18/6fa70a1b8b5c65bc85ea91952ccf78576f55d746.webp',
                    'key' => 'seo|86',
                    'original_name' => 'banner-trade-and-export-finance-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/18/8823c308bfe9905b55f1369f81437e439d01ea97.webp',
                    'key' => 'seo|206',
                    'original_name' => 'banner-depository-services-and-edi-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                2 => [
                    'path' => '2025/11/18/8a6aa01fb48375fe5fc9b1daea52476bd262f7f3.webp',
                    'key' => 'seo|302',
                    'original_name' => 'banner-fi-main-page-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                3 => [
                    'path' => '2025/11/18/b987201d40261a0b8ae0a50e92a532437df870ee.webp',
                    'key' => 'seo|381',
                    'original_name' => 'banner-fi-deposits-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/11/18/175a1a3192117a6f44c92184fb2940954640d377.webp',
                    'key' => 'seo|384',
                    'original_name' => 'banner-fi-brokerage-services-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                5 => [
                    'path' => '2025/11/18/030832b862bddb080fe68cf4e256822f0b804607.webp',
                    'key' => 'seo|386',
                    'original_name' => 'banner-operations-currency-interest-rate-markets-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                6 => [
                    'path' => '2025/11/18/9df714f7a371bca1156f1fe459cf567a27d35e5d.webp',
                    'key' => 'seo|387',
                    'original_name' => 'banner-fi-corporate-finance-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                7 => [
                    'path' => '2025/11/18/b170ade7d0f6afd4d432440f0aec0241a15c59c5.webp',
                    'key' => 'seo|389',
                    'original_name' => 'banner-fi-financial-markets-and-bonds-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                8 => [
                    'path' => '2025/11/18/f3b65b77be0dd03b6157df55331601de50b74d1c.webp',
                    'key' => 'seo|391',
                    'original_name' => 'banner-fi-dbo-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
