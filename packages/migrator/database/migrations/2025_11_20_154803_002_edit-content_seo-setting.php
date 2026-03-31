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
                    'id' => 361,
                    'page_title' => 'Ипотечные кредиты | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Ипотечные кредиты | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Обслуживание ипотечного кредита',
                    ],
                    'og_data' => [
                        'og:title' => 'Ипотечные кредиты | ЮниКредит Банк',
                        'og:url' => '/kredity-i-ipoteka/ipoteka/',
                        'og:description' => 'Обслуживание ипотечного кредита',
                        'og:image' => [
                            0 => 'cc4ae758d264f7116cb043b6a5169d25b506cc97',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:48:00.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '993a347f-66d9-4f71-8342-e0c6b4ee44c2',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/21ce7ad90610bf0332ee26e666ea807e3ec1e7dc.webp',
                    'key' => 'seo|361',
                    'original_name' => 'banner-background-hypothec-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
