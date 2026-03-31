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
                    'id' => 99,
                    'page_title' => 'Специальный счет участника электронных закупок по 44-ФЗ, 223-ФЗ | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Специальный счет участника электронных закупок по 44-ФЗ, 223-ФЗ | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Счет, открываемый участнику закупки в банке для размещения средств в обеспечение заявки на участие в электронной форме в открытом конкурсе, конкурсе с ограниченным участием, двухэтапном конкурсе, электронном аукционе.',
                    ],
                    'og_data' => [
                        'og:title' => 'Специальный счет участника электронных закупок по 44-ФЗ, 223-ФЗ | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/spetsial-nye-bankovskie-scheta-dlya-biznesa/',
                        'og:description' => 'Счет, открываемый участнику закупки в банке для размещения средств в обеспечение заявки на участие в электронной форме в открытом конкурсе, конкурсе с ограниченным участием, двухэтапном конкурсе, электронном аукционе.',
                        'og:image' => [
                            0 => '36b2c8a7d680f3b043fcf25bdad04312281318d8',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T10:52:32.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01980d2e-c925-731a-844d-b2755d0d9fce',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 246,
                    'page_title' => 'В рублях и валюте',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'В рублях и валюте | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => 'В рублях и валюте | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute/',
                        'og:description' => null,
                        'og:image' => [
                            0 => '8fdf86731d52c90ca16e77998ef8ba72ff310502',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T10:58:11.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0197ee3e-ee1a-71e0-8840-1e2c1fd97496',
                    'hide_from_sitemap' => false,
                ],
                2 => [
                    'id' => 250,
                    'page_title' => 'Расчетно-кассовое обслуживание для юридических лиц и ИП | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Расчетно-кассовое обслуживание для юридических лиц и ИП | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'РКО ЮниКредит Банка для юр.лиц и ИП. Услуги и тарифы расчетно-кассового обслуживания для малого и среднего бизнеса.',
                    ],
                    'og_data' => [
                        'og:title' => 'Расчетно-кассовое обслуживание для юридических лиц и ИП | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/',
                        'og:description' => 'РКО ЮниКредит Банка для юр.лиц и ИП. Услуги и тарифы расчетно-кассового обслуживания для малого и среднего бизнеса.',
                        'og:image' => [
                            0 => '01e7711f3964d7bdd323cb44fa3779ee5d894534',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T10:46:49.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0197ee3c-584b-727f-acd6-f964fd3bf282',
                    'hide_from_sitemap' => false,
                ],
                3 => [
                    'id' => 251,
                    'page_title' => 'ЮниКредит Банк | Банковские услуги для малого и среднего бизнеса',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'ЮниКредит Банк | Банковские услуги для малого и среднего бизнеса',
                        'meta_keywords' => null,
                        'meta_description' => 'Банковские услуги для малого и среднего бизнеса. Все, что нужно для бизнеса.',
                    ],
                    'og_data' => [
                        'og:title' => 'ЮниКредит Банк | Банковские услуги для малого и среднего бизнеса',
                        'og:url' => '/malomy-biznesy/',
                        'og:description' => 'Банковские услуги для малого и среднего бизнеса. Все, что нужно для бизнеса.',
                        'og:image' => [
                            0 => 'b9155b95b4d70fd6696bcb6c6dabd4c2caa41f6a',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T10:42:14.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0197c78c-6284-70bb-82f7-68ee5dcf3eca',
                    'hide_from_sitemap' => false,
                ],
                4 => [
                    'id' => 483,
                    'page_title' => 'Расчетный счет',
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
                        'og:title' => 'Расчетный счет',
                        'og:url' => null,
                        'og:description' => null,
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-20T10:45:46.000000Z',
                    'updated_at' => '2025-11-20T10:46:29.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019aa0de-ca27-7004-800c-d23c82781f0d',
                    'hide_from_sitemap' => false,
                ],
                5 => [
                    'id' => 484,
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
                    'created_at' => '2025-11-20T10:54:27.000000Z',
                    'updated_at' => '2025-11-20T10:54:27.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019aa0e6-bae4-731d-840f-d6342ee53d9c',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/18/3635b4e7c5da6ef7cf1c6b90b07493b97d7bbfb0.webp',
                    'key' => 'seo|99',
                    'original_name' => 'banner-mmb-special-accounts-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/18/e749103b515561c8e08396cc5144aba2606ae33c.webp',
                    'key' => 'seo|246',
                    'original_name' => 'banner-mmb-transfer-background-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                2 => [
                    'path' => '2025/11/18/0f60c701b63b483153addd8af58195ec8f999bb7.webp',
                    'key' => 'seo|250',
                    'original_name' => 'banner-mmb-rko-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                3 => [
                    'path' => '2025/11/18/b160ec930fec7f1a6aef13b614a35736d4d51e7d.webp',
                    'key' => 'seo|251',
                    'original_name' => 'banner-mmb-main-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
