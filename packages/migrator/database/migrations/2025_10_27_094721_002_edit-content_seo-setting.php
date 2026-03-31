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
                    'id' => 1,
                    'page_title' => 'Корпоративное кредитование',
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
                        'og:title' => 'Корпоративное кредитование',
                        'og:url' => '/korporativnym-klientam/korporativnoe-kreditovanie/',
                        'og:description' => null,
                        'og:image' => [
                            0 => '713b245be8b624af9d2380991a17d16d1c4e1e4e',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-27T06:36:24.000000Z',
                    'updated_at' => '2025-10-27T06:45:54.000000Z',
                    'redirect' => true,
                    'redirect_page_builder_id' => '01985640-a407-7297-9e74-20c5ea3f24d2',
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0198d1e2-1e13-71d6-8d00-ed0cf6329f2b',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 331,
                    'page_title' => 'ЮниКредит Банк | Корпоративный и инвестиционный банкинг',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'ЮниКредит Банк | Корпоративный и инвестиционный банкинг',
                        'meta_keywords' => null,
                        'meta_description' => 'Подразделение корпоративного и инвестиционного банкинга UniCredit предлагает стратегическое партнерство компаниям (средним, крупным и транснациональным), работающим во всех отраслях экономики, а также государственным организациям, финансовым учреждениям и институциональным инвесторам.',
                    ],
                    'og_data' => [
                        'og:title' => 'ЮниКредит Банк | Корпоративный и инвестиционный банкинг',
                        'og:url' => '/korporativnym-klientam/',
                        'og:description' => 'Подразделение корпоративного и инвестиционного банкинга UniCredit предлагает стратегическое партнерство компаниям (средним, крупным и транснациональным), работающим во всех отраслях экономики, а также государственным организациям, финансовым учреждениям и институциональным инвесторам.',
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-27T06:36:24.000000Z',
                    'updated_at' => '2025-10-27T06:46:26.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01985640-a407-7297-9e74-20c5ea3f24d2',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/27/aae9d9728d9f565ed31c97095df9e6f2e01152f4.webp',
                    'key' => 'seo|1',
                    'original_name' => 'banner-corporate-lending-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
