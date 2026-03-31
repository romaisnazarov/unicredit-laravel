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
                    'id' => 290,
                    'page_title' => 'Способы погашения кредита. Погашение кредита онлайн | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Способы погашения кредита | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Погашение кредита онлайн. Выгодные условия по банковским продуктам и услугам для физических лиц, корпоративных клиентов и финансовых институтов.',
                    ],
                    'og_data' => [
                        'og:title' => 'Способы погашения кредита | ЮниКредит Банк',
                        'og:url' => '/kak-pogashat-kredit/',
                        'og:description' => 'Погашение кредита онлайн. Выгодные условия по банковским продуктам и услугам для физических лиц, корпоративных клиентов и финансовых институтов.',
                        'og:image' => [
                            0 => '1eac24e22af2bc323295981aeeb4b347a627a4ec',
                        ],
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-11-18T07:44:06.000000Z',
                    'updated_at' => '2025-11-20T12:48:43.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => 'a06bd3c0-9697-454e-b87e-4836d87651cc',
                    'hide_from_sitemap' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/8e43183d94ee31b02b7932c83d0dc6b4ccbbf2b2.webp',
                    'key' => 'seo|290',
                    'original_name' => '1.webp',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
