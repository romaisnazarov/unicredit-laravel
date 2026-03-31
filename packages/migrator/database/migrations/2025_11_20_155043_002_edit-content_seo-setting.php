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
                    'id' => 192,
                    'page_title' => 'Курсы валют',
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
                        'og:title' => 'Курсы валют',
                        'og:url' => '/kursy-valyut/',
                        'og:description' => null,
                        'og:image' => [
                            0 => '4f3cef878bcb0dfbd040e7eda85a582b8cdf6030',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:49:57.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '9e75fcfd-acf3-4a94-9d7e-f7c0bdeeb1b1',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 350,
                    'page_title' => 'Перевод денег с карты на карту — P2P переводы | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Перевод денег с карты на карту — P2P переводы | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Перевод с карты на карту онлайн. Сроки зачисления переводов денег на карту зависят от банка получателя и составляют от нескольких минут до трех рабочих дней. Это просто и удобно!',
                    ],
                    'og_data' => [
                        'og:title' => 'Перевод денег с карты на карту — P2P переводы | ЮниКредит Банк',
                        'og:url' => '/perevod-s-karty-na-kartu/',
                        'og:description' => 'Перевод с карты на карту онлайн. Сроки зачисления переводов денег на карту зависят от банка получателя и составляют от нескольких минут до трех рабочих дней. Это просто и удобно!',
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:50:37.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => 'a31b8c3a-217d-470d-ad07-d0a25bf0f225',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/9707202c0c2c85b9f9fcc9f9890801b1fef98a0d.webp',
                    'key' => 'seo|192',
                    'original_name' => 'banner-background-exchange-rates-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
