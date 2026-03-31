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
                    'id' => 292,
                    'page_title' => 'Кредитные карты: помощь по действующему кредиту | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Кредитные карты: помощь по действующему кредиту | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Информация о кредитных каникулах и другая полезная информация',
                    ],
                    'og_data' => [
                        'og:title' => 'Кредитные карты: помощь по действующему кредиту | ЮниКредит Банк',
                        'og:url' => '/pomosch-po-deystvuyuschemu-kreditu/',
                        'og:description' => 'Информация о кредитных каникулах и другая полезная информация',
                        'og:image' => [
                            0 => 'e6f030e92994e031c2fba3899d3badc90d1249f4',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:47:09.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => 'acb366b7-1372-4420-afe2-740c5926fd2d',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 318,
                    'page_title' => 'Автокредит | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Автокредит | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Обслуживание автокредита в ЮниКредит Банке',
                    ],
                    'og_data' => [
                        'og:title' => 'Автокредит | ЮниКредит Банк',
                        'og:url' => '/kredity-i-ipoteka/avtokredit/',
                        'og:description' => 'Обслуживание автокредита в ЮниКредит Банке',
                        'og:image' => [
                            0 => '5c99c39cc8c62ea375f9c5d7ae82762363e6b7ca',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:46:30.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '4ca49db0-bed6-4ffd-b5c7-e36c27e85d7b',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/a9f9caab4d8f96ba25ff91a57086d23cbda80566.jpg',
                    'key' => 'seo|292',
                    'original_name' => 'cq5dam.web.1920.1920.jpg',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/af652f0f1397fd52edcde633df30e87231e16abb.webp',
                    'key' => 'seo|318',
                    'original_name' => 'banner-background-autocredit-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
