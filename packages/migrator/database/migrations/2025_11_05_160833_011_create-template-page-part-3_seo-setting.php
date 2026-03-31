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
                    'id' => 457,
                    'page_title' => 'Финансовая поддержка',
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
                        'og:title' => 'Финансовая поддержка',
                        'og:url' => '/programmy-strahovaniya/meditsina-bez-granits/finansovaya-podderzhka/',
                        'og:description' => null,
                        'og:image' => [
                            0 => '504cf6ff7e56885f2eeee0a37d791979fdce76ac',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-31T10:56:43.000000Z',
                    'updated_at' => '2025-11-05T12:20:29.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '9e4fdaf8-0807-475a-a5fd-49b4dd1348d4',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/31/568284ef186e694c1046660f8ed8296e17ef858c.webp',
                    'key' => 'seo|457',
                    'original_name' => 'banner-medicine-financial-support-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
