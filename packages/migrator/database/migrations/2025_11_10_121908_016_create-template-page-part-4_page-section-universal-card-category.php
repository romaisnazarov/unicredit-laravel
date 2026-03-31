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
                    'page_section_builder_id' => '019a5e5e-3ba8-7038-8d19-cffe5b0cd8bf',
                    'category_card_id' => '019a5e67-e513-71b3-a93c-28e4821b2619',
                ],
                1 => [
                    'page_section_builder_id' => '019a5e5d-f309-7282-9fd4-ee6c1bedd730',
                    'category_card_id' => '019a5e62-8684-7390-9906-ec6282ca7cc6',
                ],
                2 => [
                    'page_section_builder_id' => '019a5e6d-80e2-736e-92b5-a7e52f1fe731',
                    'category_card_id' => '019a5e62-8684-7390-9906-ec6282ca7cc6',
                ],
                3 => [
                    'page_section_builder_id' => '019a5e6c-43b9-7010-8517-8e273209e0d5',
                    'category_card_id' => '019a5e6f-4c15-71b8-8f8b-0c06704101d1',
                ],
                4 => [
                    'page_section_builder_id' => '019a5e88-77be-739c-8977-cd99abd9de0d',
                    'category_card_id' => '019a5368-7720-72b0-9b4f-250a5a902b4d',
                ],
                5 => [
                    'page_section_builder_id' => '019a6c43-f4b2-7321-81b4-f786f16effa6',
                    'category_card_id' => '019a6c47-7558-73de-93f1-1bda6db18c07',
                ],
                6 => [
                    'page_section_builder_id' => '019a34bc-1dd3-7165-b1fb-45d2dc630ed1',
                    'category_card_id' => '019a34c0-98c2-735e-a5c7-905f62c29524',
                ],
                7 => [
                    'page_section_builder_id' => '019a34e8-8cc1-73d0-b002-a6a1b5896061',
                    'category_card_id' => '019a34e9-2314-72bc-b507-3cf3157451b3',
                ],
                8 => [
                    'page_section_builder_id' => '019a355c-6288-7132-8a1d-8a5256d71bca',
                    'category_card_id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                ],
                9 => [
                    'page_section_builder_id' => '019a5366-95a0-710a-ab06-6dc2fa52b52b',
                    'category_card_id' => '019a5368-7720-72b0-9b4f-250a5a902b4d',
                ],
            ],
        ];
    }
};
