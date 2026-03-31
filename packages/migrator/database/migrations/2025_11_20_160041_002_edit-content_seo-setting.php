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
                    'id' => 99,
                    'page_title' => 'Специальный счет участника электронных закупок по 44-ФЗ, 223-ФЗ | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Специальный счет участника электронных закупок по 44-ФЗ, 223-ФЗ | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Счет, открываемый участнику закупки в банке для размещения средств в обеспечение заявки на участие в электронной форме в открытом конкурсе, конкурсе с ограниченным участием, двухэтапном конкурсе, электронном аукционе.',
                    ],
                    'og_data' => [
                        'og:title' => 'Специальный счет участника электронных закупок по 44-ФЗ, 223-ФЗ | ЮниКредит Банк',
                        'og:url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/spetsial-nye-bankovskie-scheta-dlya-biznesa/',
                        'og:description' => 'Счет, открываемый участнику закупки в банке для размещения средств в обеспечение заявки на участие в электронной форме в открытом конкурсе, конкурсе с ограниченным участием, двухэтапном конкурсе, электронном аукционе.',
                        'og:image' => [
                            0 => '36b2c8a7d680f3b043fcf25bdad04312281318d8',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T13:00:31.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '01980d2e-c925-731a-844d-b2755d0d9fce',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/20d81460ce2faea2a51c0f8b7618611bc128ce10.webp',
                    'key' => 'seo|99',
                    'original_name' => 'banner-mmb-special-accounts-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
