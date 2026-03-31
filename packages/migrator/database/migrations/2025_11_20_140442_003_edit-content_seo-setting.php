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
                    'id' => 101,
                    'page_title' => 'Новости',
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
                        'og:title' => 'Новости',
                        'og:url' => '/o-nas/novosti/',
                        'og:description' => null,
                        'og:image' => [
                            0 => '85e089edc931694c97bfadd03ee25c1720f5dc06',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T11:01:19.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '9e5f8740-c1e6-48b3-aa6f-a00df5ef4f2b',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 149,
                    'page_title' => 'Пресса и медиа',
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
                        'og:title' => 'Пресса и медиа',
                        'og:url' => '/o-nas/pressa-i-media/',
                        'og:description' => null,
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T11:00:54.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '35253bcc-a22e-49dc-b51f-b09539a5a53d',
                    'hide_from_sitemap' => false,
                ],
                2 => [
                    'id' => 420,
                    'page_title' => 'Контакты пресс-центра | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Контакты пресс-центра | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Контакты пресс-центра',
                    ],
                    'og_data' => [
                        'og:title' => 'Контакты пресс-центра | ЮниКредит Банк',
                        'og:url' => '/o-nas/kontakty-press-tsentra/',
                        'og:description' => 'Контакты пресс-центра',
                        'og:image' => [
                            0 => '6701d79f705ec1da9848ed486414df6e57f05f40',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T10:44:06.000000Z',
                    'updated_at' => '2025-11-20T11:03:58.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => 'fcc26fe3-2347-46b0-8876-14983e4c2f6b',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/18/9e3f55755c429bf7b277a5f189747316b202affa.webp',
                    'key' => 'seo|101',
                    'original_name' => 'banner-news-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/18/b97b1fc196c2d1fc58e3291aeac524276d5b0f37.webp',
                    'key' => 'seo|420',
                    'original_name' => 'photo_2025-10-19_18-32-15.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
