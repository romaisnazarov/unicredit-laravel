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
                    'id' => 287,
                    'page_title' => 'Потребительский кредит | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Потребительский кредит | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Обслуживание потребительского кредита',
                    ],
                    'og_data' => [
                        'og:title' => 'Потребительский кредит | ЮниКредит Банк',
                        'og:url' => '/kredity-i-ipoteka/potrebitelskiy-kredit/',
                        'og:description' => 'Обслуживание потребительского кредита',
                        'og:image' => [
                            0 => '5f8c343aa2f959aabeb1622d56b2f39d17265754',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:43:42.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '1df136ac-b6e6-4996-9f7d-c08250ae7578',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/3bd3c5241d40348da504976d4e5f41c006ac45df.webp',
                    'key' => 'seo|287',
                    'original_name' => '1.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
