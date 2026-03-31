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
                    'id' => '01985a05-52eb-7139-b738-b923889fb0a5',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-8243-73b5-a913-7a1a835fbcb8',
                ],
                1 => [
                    'id' => '01985a05-b5fb-7296-aea0-ba862156f7b9',
                    'active' => false,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '019856a7-8243-73b5-a913-7a1a835fbcb8',
                ],
                2 => [
                    'id' => '019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-8243-73b5-a913-7a1a835fbcb8',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Срочные вклады',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/depozity/depozity',
                        ],
                    ],
                    'offer_id' => '01985a05-52eb-7139-b738-b923889fb0a5',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'Облигации',
                    'description' => 'Полный спектр услуг по выпуску, размещению и обслуживанию облигационных займов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/depozity/obligatsii',
                        ],
                    ],
                    'offer_id' => '01985a05-b5fb-7296-aea0-ba862156f7b9',
                    'locale' => 'ru',
                ],
                2 => [
                    'title' => 'Облигации',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/depozity/obligatsii',
                        ],
                    ],
                    'offer_id' => '019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/4c85757d8d8f6e2864952ff799c94ab911a0ac2f.webp',
                    'key' => 'translation|ru|01985a05-52eb-7139-b738-b923889fb0a5',
                    'original_name' => 'acommodation-cards-lg.webp',
                    'group' => 'offer_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/4c85757d8d8f6e2864952ff799c94ab911a0ac2f.webp',
                    'key' => 'translation|ru|01985a05-52eb-7139-b738-b923889fb0a5',
                    'original_name' => 'acommodation-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                2 => [
                    'path' => '2025/11/20/b284b6f31bfe85af6d4b8dfbae46673d5936f92e.webp',
                    'key' => 'translation|ru|01985a05-52eb-7139-b738-b923889fb0a5',
                    'original_name' => 'acommodation-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
                3 => [
                    'path' => '2025/11/20/32752616b7969ecc75689b0c115df2e4600f4c5a.png',
                    'key' => 'translation|ru|019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'original_name' => 'bonds-xxl.png',
                    'group' => 'offer_xxl',
                ],
                4 => [
                    'path' => '2025/11/20/be0b2bbee8e90fdc4c1f0e1b48a535f8dc02e5de.png',
                    'key' => 'translation|ru|019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'original_name' => 'bonds-lg.png',
                    'group' => 'offer_lg',
                ],
                5 => [
                    'path' => '2025/11/20/d1fdbf34c5725dabe3508a3fd217df08f3582df8.png',
                    'key' => 'translation|ru|019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'original_name' => 'bonds-xs.png',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
