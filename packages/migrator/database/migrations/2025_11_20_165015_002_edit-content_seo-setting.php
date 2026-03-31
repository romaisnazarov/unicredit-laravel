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
                    'id' => 304,
                    'page_title' => 'Вклады в рублях для физических лиц под процент | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Вклады в рублях для физических лиц под процент | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Вклады для физических лиц в ЮниКредит Банке. Вклады в рублях до 2% годовых 📈',
                    ],
                    'og_data' => [
                        'og:title' => 'Вклады в рублях для физических лиц под процент | ЮниКредит Банк',
                        'og:url' => '/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent/',
                        'og:description' => 'Вклады для физических лиц в ЮниКредит Банке. Вклады в рублях до 2% годовых 📈',
                        'og:image' => [
                            0 => '2b4783a6285f9af1d1404f2ed566001ca2babd06',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T13:48:29.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0199be9d-90ae-7120-9c36-c420dcb51335',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/06050d32aadd2398bca4368c3e659aee4a6b1981.jpg',
                    'key' => 'seo|304',
                    'original_name' => 'photo_2025-10-08_11-35-20.jpg',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
