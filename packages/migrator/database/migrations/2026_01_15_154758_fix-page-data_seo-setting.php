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
                    'id' => 285,
                    'page_title' => 'Скачать мобильное приложение Mobile.UniCredit',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Скачать мобильное приложение Mobile.UniCredit | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => 'Скачать мобильное приложение Mobile.UniCredit | ЮниКредит Банк',
                        'og:url' => '/skachat-mobil-noe-prilozhenie-mobile-unicredit',
                        'og:description' => null,
                        'og:image' => [
                            0 => 'c1ad83985cf9463dc08db047f3e95f4b390c7421',
                        ],
                        'og:site_name' => 'unicredit',
                        'og:type' => 'website',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-12-27T12:20:38.000000Z',
                    'updated_at' => '2025-12-29T14:59:46.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '786725c1-39da-4fed-b022-68529a94d449',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/27/ad832ec981e38edd3c92fffbcef7d0a83b961c01.webp',
                    'key' => 'seo|285',
                    'original_name' => 'online-services-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
