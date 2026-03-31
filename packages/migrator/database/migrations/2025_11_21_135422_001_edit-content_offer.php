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
                    'id' => '01997a99-7195-7064-b9ba-e7aa629f1526',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                ],
                1 => [
                    'id' => '01997ade-5013-700a-920d-cf41ebd2b482',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Лизинг',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/drugie-uslugi/lizing',
                        ],
                    ],
                    'offer_id' => '01997a99-7195-7064-b9ba-e7aa629f1526',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'Финансирование торговли',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/drugie-uslugi/finansirovanie-torgovli',
                        ],
                    ],
                    'offer_id' => '01997ade-5013-700a-920d-cf41ebd2b482',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/f7784c2bedad7e5d5dd32eb7c67a76d62c1fa5d3.webp',
                    'key' => 'translation|ru|01997a99-7195-7064-b9ba-e7aa629f1526',
                    'original_name' => 'finance1-cards-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/ea19ffade76fce2841f03c268dc49b6774a11888.webp',
                    'key' => 'translation|ru|01997a99-7195-7064-b9ba-e7aa629f1526',
                    'original_name' => 'finance1-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                2 => [
                    'path' => '2025/11/20/198a81362cdccfc5cfcc1487f73e4a517f28e420.webp',
                    'key' => 'translation|ru|01997a99-7195-7064-b9ba-e7aa629f1526',
                    'original_name' => 'finance1-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
                3 => [
                    'path' => '2025/11/20/9f3c327494e233277796b5bdd40ae01ef507b746.webp',
                    'key' => 'translation|ru|01997ade-5013-700a-920d-cf41ebd2b482',
                    'original_name' => 'finance2-cards-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                4 => [
                    'path' => '2025/11/20/257521a11300cc7c872bca7694b37e5befd61ea3.webp',
                    'key' => 'translation|ru|01997ade-5013-700a-920d-cf41ebd2b482',
                    'original_name' => 'finance2-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                5 => [
                    'path' => '2025/11/20/588d21f72c28e9bbca1390ef8e7ab213ee3160d6.webp',
                    'key' => 'translation|ru|01997ade-5013-700a-920d-cf41ebd2b482',
                    'original_name' => 'finance2-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
