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
                    'id' => 235,
                    'page_title' => 'Корпоративные, таможенные карты и эквайринг | ЮниКредит Банка',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Карточные решения | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => 'Корпоративные, таможенные карты и эквайринг',
                    ],
                    'og_data' => [
                        'og:title' => 'Карточные решения | ЮниКредит Банк',
                        'og:url' => '/private-banking/korporativnye-tamozhennye-karty-i-ekvayring/',
                        'og:description' => 'Корпоративные, таможенные карты и эквайринг',
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-09-18T16:53:50.000000Z',
                    'updated_at' => '2025-10-21T14:28:07.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => '019960f7-19a7-72b3-babe-cec4da94d01e',
                    'hide_from_sitemap' => false,
                ],
                1 => [
                    'id' => 359,
                    'page_title' => 'Мобильный банк Mobile.UniCredit — как начать пользоваться? | ЮниКредит Банк',
                    'noindex' => false,
                    'nofollow' => false,
                    'canonical_alternate' => [
                        'page_url' => null,
                        'page_lang' => null,
                    ],
                    'meta_data' => [
                        'meta_title' => 'Мобильный банк Mobile.UniCredit — как начать пользоваться? | ЮниКредит Банк',
                        'meta_keywords' => null,
                        'meta_description' => null,
                    ],
                    'og_data' => [
                        'og:title' => 'Мобильный банк Mobile.UniCredit — как начать пользоваться? | ЮниКредит Банк',
                        'og:url' => '/pol-zuytes-onlayn-servisami-eto-prosto-distantsionnoe-obsluzhivanie/',
                        'og:description' => null,
                        'og:type' => 'website',
                        'og:site_name' => 'unicredit',
                        'og:locale' => 'ru_Ru',
                    ],
                    'created_at' => '2025-10-06T05:39:31.000000Z',
                    'updated_at' => '2025-10-21T14:28:10.000000Z',
                    'redirect' => false,
                    'redirect_page_builder_id' => null,
                    'model_type' => 'Tech\\Page\\Builder\\Model\\PageBuilders\\PageBuilder',
                    'model_id' => 'a06ca94d-b951-42f5-b440-113b984e5246',
                    'hide_from_sitemap' => false,
                ],
            ],
        ];
    }
};
