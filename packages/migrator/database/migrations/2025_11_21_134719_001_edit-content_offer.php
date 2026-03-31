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
                    'id' => '019856a8-c843-736c-837b-33f8ec51597a',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-5546-7312-87ed-c805efc581e0',
                ],
                1 => [
                    'id' => '019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-5546-7312-87ed-c805efc581e0',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Карточные решения',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/raschetnyy-biznes/kartochnye-resheniya',
                        ],
                    ],
                    'offer_id' => '019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'Управление ликвидностью',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/raschetnyy-biznes/upravlenie-likvidnost-yu',
                        ],
                    ],
                    'offer_id' => '019856a8-c843-736c-837b-33f8ec51597a',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/f0dcebaaac5c401e0b67f86b5beb192baef1772d.webp',
                    'key' => 'translation|ru|019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'original_name' => 'business-cards-2-lg.webp',
                    'group' => 'offer_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/f0dcebaaac5c401e0b67f86b5beb192baef1772d.webp',
                    'key' => 'translation|ru|019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'original_name' => 'business-cards-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                2 => [
                    'path' => '2025/11/20/ed585c2601ff7976b2336f280a7b0602ac979725.webp',
                    'key' => 'translation|ru|019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'original_name' => 'business-cards-2-xs.webp',
                    'group' => 'offer_xs',
                ],
                3 => [
                    'path' => '2025/11/20/934a2a30f71c86aa234bc3c520b804cf2f6a978b.webp',
                    'key' => 'translation|ru|019856a8-c843-736c-837b-33f8ec51597a',
                    'original_name' => 'business-cards-lg.webp',
                    'group' => 'offer_xxl',
                ],
                4 => [
                    'path' => '2025/11/20/934a2a30f71c86aa234bc3c520b804cf2f6a978b.webp',
                    'key' => 'translation|ru|019856a8-c843-736c-837b-33f8ec51597a',
                    'original_name' => 'business-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                5 => [
                    'path' => '2025/11/20/4799eec21c811cbbbbaeeed809d29ac79fd2eaeb.webp',
                    'key' => 'translation|ru|019856a8-c843-736c-837b-33f8ec51597a',
                    'original_name' => 'business-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
