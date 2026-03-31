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
                    'page_section_builder_id' => '019a5340-28c7-72a4-9151-b83f9e0c41f4',
                    'category_card_id' => '019a34c0-98c2-735e-a5c7-905f62c29524',
                ],
                1 => [
                    'page_section_builder_id' => '019a534f-c50e-7073-bd23-c4a07f65d23b',
                    'category_card_id' => '019a5354-e62f-7236-9432-c42b916d579b',
                ],
                2 => [
                    'page_section_builder_id' => '019a5366-95a0-710a-ab06-6dc2fa52b52b',
                    'category_card_id' => '019a5368-7720-72b0-9b4f-250a5a902b4d',
                ],
            ],
        ];
    }
};
