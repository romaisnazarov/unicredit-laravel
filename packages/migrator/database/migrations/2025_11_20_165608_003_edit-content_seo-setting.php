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
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T13:55:40.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0197ee3e-ee1a-71e0-8840-1e2c1fd97496',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/4b760bdc175cc2f56aa018420d87717331a97408.webp',
                    'key' => 'seo|246',
                    'original_name' => 'banner-mmb-transfer-background-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
