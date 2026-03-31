<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionUniversalCardCategoryCategoryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionUniversalCardCategoryCategoryMigration::class)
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
                    'page_section_builder_id' => '019a34bc-1dd3-7165-b1fb-45d2dc630ed1',
                    'category_card_id' => '019a34c0-98c2-735e-a5c7-905f62c29524',
                ],
                1 => [
                    'page_section_builder_id' => '019a34e8-8cc1-73d0-b002-a6a1b5896061',
                    'category_card_id' => '019a34e9-2314-72bc-b507-3cf3157451b3',
                ],
                2 => [
                    'page_section_builder_id' => '019a355c-6288-7132-8a1d-8a5256d71bca',
                    'category_card_id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                ],
            ],
        ];
    }
};
