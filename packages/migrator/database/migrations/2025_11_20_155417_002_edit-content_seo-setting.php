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
                    'id' => 286,
                    'page_title' => 'Погашение кредитов (оплата по кредиту) онлайн | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Погашение кредитов онлайн | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Погашение кредитов онлайн',
                    ],
                    'og_data' => [
                        'og:title' => 'Погашение кредитов онлайн | ЮниКредит Банк',
                        'og:url' => '/pogashenie-kredita/',
                        'og:description' => 'Погашение кредитов онлайн',
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:51:11.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '3588f540-9793-4065-a302-90978f441f2b',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 295,
                    'page_title' => 'Дистанционное обслуживание физических лиц | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Дистанционное обслуживание физических лиц | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Дистанционное банковское обслуживание ЮниКредит Банка, мобильное приложение, интернет-банк, обслуживание по телефону, банкоматы и терминалы',
                    ],
                    'og_data' => [
                        'og:title' => 'Дистанционное обслуживание физических лиц | ЮниКредит Банк',
                        'og:url' => '/distantsionnoe-obsluzhivanie/',
                        'og:description' => 'Дистанционное банковское обслуживание ЮниКредит Банка, мобильное приложение, интернет-банк, обслуживание по телефону, банкоматы и терминалы',
                        'og:image' => [
                            0 => 'bc0b95ad91ee786868e75871a9e698624f6e2082',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:53:53.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => 'c61e4a7d-b0d3-42ff-bc92-3ed677b2b769',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/56cb5254096839970eb1d4b01651f226b2c7a89d.webp',
                    'key' => 'seo|295',
                    'original_name' => 'banner-background-dbo-xxl.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
