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
                    'id' => 18,
                    'page_title' => 'Страховой полис для корпоративной карты | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Страховой полис для корпоративной карты | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => 'Страховой полис для корпоративной карты | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/produkty-dlya-biznesa/kartochnye-resheniya/strahovanie/',
                        'og:description' => null,
                        'og:image' => [
                            0 => '9f3e602553c58ac6c0781eae66540508a576c77c',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-27T11:07:41.000000Z',
                    'updated_at' => '2025-10-27T12:07:17.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '000e556b-e449-4d6e-a59b-dbf6d1dce7f4',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 75,
                    'page_title' => 'Процентные ставки по депозитам для малого и среднего бизнеса | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Процентные ставки по депозитам для малого и среднего бизнеса | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'ЮниКредит Банк принимает денежные средства клиентов малого и среднего бизнеса в срочные вклады (депозиты). Руководствуясь принципом обеспечения максимальной надежности инвестирования привлекаемых таким образом денежных средств, банк размещает их на международном и внутреннем финансовых рынках с минимально возможным риском.',
                    ],
                    'og_data' => [
                        'og:title' => 'Процентные ставки по депозитам для малого и среднего бизнеса | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/produkty-dlya-biznesa/depozity/',
                        'og:description' => 'ЮниКредит Банк принимает денежные средства клиентов малого и среднего бизнеса в срочные вклады (депозиты). Руководствуясь принципом обеспечения максимальной надежности инвестирования привлекаемых таким образом денежных средств, банк размещает их на международном и внутреннем финансовых рынках с минимально возможным риском.',
                        'og:image' => [
                            0 => '710c9945936bb936cb138b80b691da447d1dc774',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-27T11:07:41.000000Z',
                    'updated_at' => '2025-10-27T11:49:01.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0197f318-d7f0-71c6-b869-222f382fdb1b',
                    'hide_from_sitemap' => false,
                ],
                2 => [
                    'id' => 165,
                    'page_title' => 'Бизнес-карта — Ключ к двум счетам. Удобно и выгодно для малого и среднего бизнеса | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Бизнес-карта — Ключ к двум счетам. Удобно и выгодно для малого и среднего бизнеса | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Оплачивайте расходы вашей компании корпоративной бизнес-картой. Снимайте и вносите наличные на расчетный счет через банкоматы.',
                    ],
                    'og_data' => [
                        'og:title' => 'Бизнес-карта — Ключ к двум счетам. Удобно и выгодно для малого и среднего бизнеса | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/produkty-dlya-biznesa/kartochnye-resheniya/biznes-karta/',
                        'og:description' => 'Оплачивайте расходы вашей компании корпоративной бизнес-картой. Снимайте и вносите наличные на расчетный счет через банкоматы.',
                        'og:image' => [
                            0 => 'fd2524d52c76508e2bcdd3ce7fb9cfa36634314c',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-27T11:07:41.000000Z',
                    'updated_at' => '2025-10-27T12:06:27.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01981531-b6b3-7274-9983-86706ec01a37',
                    'hide_from_sitemap' => false,
                ],
                3 => [
                    'id' => 167,
                    'page_title' => 'Конверсионные операции для бизнеса | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Конверсионные операции для бизнеса | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Конверсионные операции для юридических лиц и ИП',
                    ],
                    'og_data' => [
                        'og:title' => 'Конверсионные операции для бизнеса | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/produkty-dlya-biznesa/konversionnye-operatsii/',
                        'og:description' => 'Конверсионные операции для юридических лиц и ИП',
                        'og:image' => [
                            0 => 'a2fa13d460a637eda8136718efbb6caa1a43ba1a',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-27T11:07:41.000000Z',
                    'updated_at' => '2025-10-27T11:50:43.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01980e46-9cad-711f-bffb-36b83b4b324f',
                    'hide_from_sitemap' => false,
                ],
                4 => [
                    'id' => 212,
                    'page_title' => 'Валютный контроль для бизнеса | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Валютный контроль для бизнеса | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Валютный контроль для юридических лиц и ИП',
                    ],
                    'og_data' => [
                        'og:title' => 'Валютный контроль для бизнеса | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/produkty-dlya-biznesa/valyutnyy-kontrol/',
                        'og:description' => 'Валютный контроль для юридических лиц и ИП',
                        'og:image' => [
                            0 => '9319df5c7c309153924e542d39592c728ae34021',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-27T11:07:41.000000Z',
                    'updated_at' => '2025-10-27T11:50:12.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01980d7e-ffc3-72ae-be30-fd0a831a1c4f',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/27/dd7360963cd3c72644a0d60471f431c51e2b52c0.webp',
                    'key' => 'seo|18',
                    'original_name' => 'banner-mmb-insurance-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/10/27/3a04fecb6fc91ee294c4ba613913a4a5a81adca5.webp',
                    'key' => 'seo|75',
                    'original_name' => 'banner-mmb-deposits-for-business-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                2 => [
                    'path' => '2025/10/27/d80f4496677fb99fabdf15044363b6ccd270e9d7.webp',
                    'key' => 'seo|165',
                    'original_name' => 'banner-mmb-business-card-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                3 => [
                    'path' => '2025/10/27/aa69d8a69acc8f48a6e1fef08c1e12b74d34795b.webp',
                    'key' => 'seo|167',
                    'original_name' => 'banner-mmb-conversion-operations-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/10/27/9dfdd84366e7bfa834ac2a525aa8e8099a50a6df.webp',
                    'key' => 'seo|212',
                    'original_name' => 'banner-mmb-currency-control-lg.webp',
                    'group' => 'banner_lg',
                ],
            ],
        ];
    }
};
