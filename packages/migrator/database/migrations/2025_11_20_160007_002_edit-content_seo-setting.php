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
                    'id' => 250,
                    'page_title' => 'Расчетно-кассовое обслуживание для юридических лиц и ИП | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Расчетно-кассовое обслуживание для юридических лиц и ИП | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'РКО ЮниКредит Банка для юр.лиц и ИП. Услуги и тарифы расчетно-кассового обслуживания для малого и среднего бизнеса.',
                    ],
                    'og_data' => [
                        'og:title' => 'Расчетно-кассовое обслуживание для юридических лиц и ИП | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/',
                        'og:description' => 'РКО ЮниКредит Банка для юр.лиц и ИП. Услуги и тарифы расчетно-кассового обслуживания для малого и среднего бизнеса.',
                        'og:image' => [
                            0 => '01e7711f3964d7bdd323cb44fa3779ee5d894534',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T13:00:02.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '0197ee3c-584b-727f-acd6-f964fd3bf282',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/3b64356bfa753972d1bc21015a398a2b91a6af23.webp',
                    'key' => 'seo|250',
                    'original_name' => 'banner-mmb-rko-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
