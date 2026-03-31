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
                    'id' => 302,
                    'page_title' => 'Финансовым институтам — взаимодействие с финансовыми учреждениями | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Финансовым институтам — взаимодействие с финансовыми учреждениями | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Управление «Финансовые учреждения» является подразделением, ответственным за комплексное взаимодействие с финансовыми учреждениями, такими как: центральные и коммерческие банки, банки развития, управляющие активами, пенсионные фонды и страховые компании и т.д.',
                    ],
                    'og_data' => [
                        'og:title' => 'Финансовым институтам — взаимодействие с финансовыми учреждениями | ЮниКредит Банк',
                        'og:url' => '/finansovym-institutam/',
                        'og:description' => 'Управление «Финансовые учреждения» является подразделением, ответственным за комплексное взаимодействие с финансовыми учреждениями, такими как: центральные и коммерческие банки, банки развития, управляющие активами, пенсионные фонды и страховые компании и т.д.',
                        'og:image' => [
                            0 => '21ee874bdd6ade70cffd168e556497ac5a697561',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-28T07:14:46.000000Z',
                    'updated_at' => '2025-10-28T08:15:16.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '638053bb-25f1-40b0-ba62-d0da5308e7d6',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/28/515da6886bdbcc6d189c43e9fe6c244233579bae.webp',
                    'key' => 'seo|302',
                    'original_name' => 'banner-fi-main-page-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
