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
                    'id' => '01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-ab05-73e6-90fa-e6c363bdb118',
                ],
                1 => [
                    'id' => '01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-ab05-73e6-90fa-e6c363bdb118',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Финансовые рынки',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/finansovye-rynki/produkty-i-operatsii-na-finansovyh-rynkah',
                        ],
                    ],
                    'offer_id' => '01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'Депозитарий',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/depozitariy/depozitariy-i-edo-dlya-korporativnyh-klientov?tab=a61e099c',
                        ],
                    ],
                    'offer_id' => '01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/892375c6387e5f73f0ac2e3c4f5ccd8924049e2a.webp',
                    'key' => 'translation|ru|01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'original_name' => 'invest-cards-2-lg.webp',
                    'group' => 'offer_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/892375c6387e5f73f0ac2e3c4f5ccd8924049e2a.webp',
                    'key' => 'translation|ru|01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'original_name' => 'invest-cards-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                2 => [
                    'path' => '2025/11/20/55eb99b316a74eb0eb2deae975e40e123c0b13c5.webp',
                    'key' => 'translation|ru|01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'original_name' => 'invest-cards-2-xs.webp',
                    'group' => 'offer_xs',
                ],
                3 => [
                    'path' => '2025/11/20/255b6f3ac0bab4f8c70b8d0a6f4e203a5928f292.webp',
                    'key' => 'translation|ru|01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'original_name' => 'invest-cards-1-lg.webp',
                    'group' => 'offer_xxl',
                ],
                4 => [
                    'path' => '2025/11/20/255b6f3ac0bab4f8c70b8d0a6f4e203a5928f292.webp',
                    'key' => 'translation|ru|01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'original_name' => 'invest-cards-1-lg.webp',
                    'group' => 'offer_lg',
                ],
                5 => [
                    'path' => '2025/11/20/55075edf99089b9c3ed9107f9feb02b6d05c3a91.webp',
                    'key' => 'translation|ru|01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'original_name' => 'invest-cards-1-xs.webp',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
