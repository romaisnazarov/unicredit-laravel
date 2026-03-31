<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferCategoryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferCategoryMigration::class)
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
                    'id' => '0199bd9f-f49d-730f-8f7a-bd6be6c11064',
                    'active' => false,
                    'sort' => 300,
                    'page_section_builder_id' => '0199bd9f-f409-73d7-a116-16dd92ee060a',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Premium',
                    'offer_category_id' => '0199bd9f-f49d-730f-8f7a-bd6be6c11064',
                    'locale' => 'en',
                    'data' => null,
                ],
                1 => [
                    'title' => 'Premium',
                    'offer_category_id' => '0199bd9f-f49d-730f-8f7a-bd6be6c11064',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
            ],
        ];
    }
};
