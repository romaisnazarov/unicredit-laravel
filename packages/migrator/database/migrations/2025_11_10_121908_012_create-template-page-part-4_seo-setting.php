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
                    'id' => 465,
                    'page_title' => 'Шаблон страницы',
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
                        'og:title' => 'Шаблон страницы',
                        'og:url' => '/shablon-stranitsy/',
                        'og:description' => null,
                        'og:image' => [
                            0 => 'e1f79f39dfe505a71ca75087b2eda1eea98a72ee',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicreditbank.ru',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-07T12:46:30.000000Z',
                    'updated_at' => '2025-11-07T12:49:24.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/07/c2dd615c47261d240727202e294047e176d63b3b.webp',
                    'key' => 'seo|465',
                    'original_name' => 'banner-group-unicredit-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
