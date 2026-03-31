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
                    'id' => 368,
                    'page_title' => 'Переводы и операции по счетам (РКО) для физических лиц | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Переводы и операции по счетам (РКО) для физических лиц | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Расчетно-кассовое обслуживание (РКО) физических лиц. Тарифы банка на РКО для физических лиц. Стоимость обслуживание расчетного счета.',
                    ],
                    'og_data' => [
                        'og:title' => 'Переводы и операции по счетам (РКО) для физических лиц | ЮниКредит Банк',
                        'og:url' => '/raschetno-kassovoe-obsluzhivanie-rko-dlya-fizicheskih-lits/',
                        'og:description' => 'Расчетно-кассовое обслуживание (РКО) физических лиц. Тарифы банка на РКО для физических лиц. Стоимость обслуживание расчетного счета.',
                        'og:image' => [
                            0 => '5aeea7a5d17b994250fe5a316188b8ed70e7f0e1',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:49:19.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '8187fb21-f03d-4bf5-a1d4-0a0dda6bc26b',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/d1b9a57505acc89fa7c01285f522906d9a068a0a.jpeg',
                    'key' => 'seo|368',
                    'original_name' => 'cq5dam.web.1920.1920.jpeg',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
