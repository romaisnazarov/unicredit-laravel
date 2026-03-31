<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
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
                    'id' => '0199be41-0411-71ee-b4bb-2dc7a828c044',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-03f2-70bb-89e2-2c295fe4a5dc',
                ],
                1 => [
                    'id' => '0199be41-03fe-725d-89e2-568a70fac840',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-03f2-70bb-89e2-2c295fe4a5dc',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Финансовые рынки',
                    'description' => 'Широкий спектр продуктов для работы  на денежном, валютном и процентном рынках',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/investbankovskie-uslugi/finansovye-rynki-i-obligatsii',
                        ],
                    ],
                    'offer_id' => '0199be41-0411-71ee-b4bb-2dc7a828c044',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'Корпоративные финансы',
                    'description' => 'Корпоративные финансы и рынки капитала — полный спектр консультационных услуг',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/investbankovskie-uslugi/korporativnye-finansy',
                        ],
                    ],
                    'offer_id' => '0199be41-03fe-725d-89e2-568a70fac840',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/9edf5d761aab531572097fc82f2a262691437ff1.webp',
                    'key' => 'translation|ru|0199be41-0411-71ee-b4bb-2dc7a828c044',
                    'original_name' => 'fi-main-page-card-4-lg.webp',
                    'group' => 'offer_lg',
                ],
                1 => [
                    'path' => '2025/11/20/ad261f5eb1fe9d9e90670eb2ac5b4cd4efeb9af0.webp',
                    'key' => 'translation|ru|0199be41-0411-71ee-b4bb-2dc7a828c044',
                    'original_name' => 'fi-main-page-card-4-xs.webp',
                    'group' => 'offer_xs',
                ],
                2 => [
                    'path' => '2025/11/20/95aee9cec9983e2e91b43e95dd46d5e9558450ad.webp',
                    'key' => 'translation|ru|0199be41-03fe-725d-89e2-568a70fac840',
                    'original_name' => 'fi-main-page-card-5-lg.webp',
                    'group' => 'offer_lg',
                ],
                3 => [
                    'path' => '2025/11/20/6e3310ede7aa478d020ac33be7ea90e5e7a19c16.webp',
                    'key' => 'translation|ru|0199be41-03fe-725d-89e2-568a70fac840',
                    'original_name' => 'fi-main-page-card-5-xs.webp',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
