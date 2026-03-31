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
                    'id' => 109,
                    'page_title' => 'Private Banking в России | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Private Banking в России | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Private Banking в России от ЮниКредит Банка',
                    ],
                    'og_data' => [
                        'og:title' => 'Private Banking в России | ЮниКредит Банк',
                        'og:url' => '/private-banking/',
                        'og:description' => 'Private Banking в России от ЮниКредит Банка',
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T08:57:05.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 112,
                    'page_title' => 'Mir Supreme — Дебетовая карта для привилегированных клиентов | UniCredit Private Banking Russia',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Mir Supreme — Дебетовая карта для привилегированных клиентов | UniCredit Private Banking Russia',
                        'meta_keywords' => null,
                        'meta_description' => 'Для ЮниКредит Банка это замечательная возможность соединить интерес к искусству и культуре, который разделяют наши клиенты, с банковскими услугами высокого уровня',
                    ],
                    'og_data' => [
                        'og:title' => 'Mir Supreme — Дебетовая карта для привилегированных клиентов | UniCredit Private Banking Russia',
                        'og:url' => '/mir-supreme-debetovaya-karta-dlya-privilegirovannyh-klientov/',
                        'og:description' => 'Для ЮниКредит Банка это замечательная возможность соединить интерес к искусству и культуре, который разделяют наши клиенты, с банковскими услугами высокого уровня',
                        'og:image' => [
                            0 => '0f70f2e3e042dbff0fd6781f133a472fde23a757',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T10:05:56.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'hide_from_sitemap' => false,
                ],
                2 => [
                    'id' => 115,
                    'page_title' => 'UniCredit Private Banking Russia — кто мы и какие услуги предоставляем | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'UniCredit Private Banking Russia — кто мы и какие услуги предоставляем | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Цель UniCredit Private Banking Russia — обеспечение стабильности и безопасности клиентских активов, их сохранение и приумножение в долгосрочной перспективе.',
                    ],
                    'og_data' => [
                        'og:title' => 'UniCredit Private Banking Russia — кто мы и какие услуги предоставляем | ЮниКредит Банк',
                        'og:url' => '/private-banking/kto-my-i-kakie-uslugi-predostavlyaem/',
                        'og:description' => 'Цель UniCredit Private Banking Russia — обеспечение стабильности и безопасности клиентских активов, их сохранение и приумножение в долгосрочной перспективе.',
                        'og:image' => [
                            0 => '14c017490938eeae1b496762cf4a58cf89fda21a',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T10:00:28.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'hide_from_sitemap' => false,
                ],
                3 => [
                    'id' => 238,
                    'page_title' => 'Кредитная карта для привилегированных клиентов | UniCredit Private Banking Russia',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Кредитная карта для привилегированных клиентов | UniCredit Private Banking Russia',
                        'meta_keywords' => null,
                        'meta_description' => 'Кредитная карта для привилегированных клиентов',
                    ],
                    'og_data' => [
                        'og:title' => 'Кредитная карта для привилегированных клиентов | UniCredit Private Banking Russia',
                        'og:url' => '/korporativnym-klientam/kreditnaya-karta-dlya-privilegirovannyh-klientov/',
                        'og:description' => 'Кредитная карта для привилегированных клиентов',
                        'og:image' => [
                            0 => '2738ac0cd9260ab0be88238e51c13e5f48ae832b',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T10:06:59.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01997af8-ce06-7285-8a98-5c48cf20bd7a',
                    'hide_from_sitemap' => false,
                ],
                4 => [
                    'id' => 476,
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
                    'created_at' => '2025-11-20T10:00:05.000000Z',
                    'updated_at' => '2025-11-20T10:00:05.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019aa0b4-f490-736d-9f41-9673c71ebb43',
                    'hide_from_sitemap' => false,
                ],
                5 => [
                    'id' => 477,
                    'page_title' => 'Карты (Private banking)',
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
                        'og:title' => 'Карты (Private banking)',
                        'og:url' => null,
                        'og:description' => null,
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-20T10:03:14.000000Z',
                    'updated_at' => '2025-11-20T10:03:41.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019aa0b7-da21-72f4-b3b0-5621676cdc57',
                    'hide_from_sitemap' => false,
                ],
                6 => [
                    'id' => 478,
                    'page_title' => 'Банковские карты',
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
                        'og:title' => 'Банковские карты',
                        'og:url' => '/private-banking/bankovskie-karty/',
                        'og:description' => null,
                        'og:image' => [
                            0 => '4327c8686921d532b2b2e9ebf520ea7ede568977',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-20T10:04:05.000000Z',
                    'updated_at' => '2025-11-20T10:04:05.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01981d24-1a90-71f9-989d-dc6558d8bdb1',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/18/533f80172342c11fa7fc63933c5e641c7af5d656.webp',
                    'key' => 'seo|112',
                    'original_name' => '5ca089d9cac73e797f81731c897892549df941d1_469.webp',
                    'group' => 'banner_xs',
                ],
                1 => [
                    'path' => '2025/11/18/bab40bda5e90031d786e41956041f51c14e9e877.webp',
                    'key' => 'seo|115',
                    'original_name' => 'private-who-are-we-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                2 => [
                    'path' => '2025/11/18/ba5b16e1926472053a468ef686a8bc25e7cd329e.webp',
                    'key' => 'seo|238',
                    'original_name' => '3ae475fbc94f7cbd0dcd95d425db4c789589b70e_729.webp',
                    'group' => 'banner_xxl',
                ],
                3 => [
                    'path' => '2025/11/18/9aa4bb8587fbedc2dc29e12e93b1cbe6ee8c6cc6.webp',
                    'key' => 'seo|478',
                    'original_name' => 'banner-private-bank-cards-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
