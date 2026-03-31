<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderDocumentMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderDocumentMigration::class)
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
                    'page_section_builder_id' => '019a6c53-b59c-7334-80cc-9d6fe92e142e',
                    'document_id' => '9e2faf05-5c94-463f-8cc1-8d657f02c0f9',
                    'sort' => 0,
                ],
                1 => [
                    'page_section_builder_id' => '019a6c53-b59c-7334-80cc-9d6fe92e142e',
                    'document_id' => '0198a336-fdf5-703e-8a8a-9d5aff39f6d4',
                    'sort' => 1,
                ],
                2 => [
                    'page_section_builder_id' => '019a6c53-b59c-7334-80cc-9d6fe92e142e',
                    'document_id' => '9e2fb024-a87c-4819-97a8-6eb0104d838b',
                    'sort' => 2,
                ],
                3 => [
                    'page_section_builder_id' => '019a6c53-b59c-7334-80cc-9d6fe92e142e',
                    'document_id' => '9e2fb553-0134-43e8-96c2-232cf148ed2b',
                    'sort' => 3,
                ],
                4 => [
                    'page_section_builder_id' => '019a6c53-b59c-7334-80cc-9d6fe92e142e',
                    'document_id' => '9e2fb576-017d-47ea-b350-725a1aed66b3',
                    'sort' => 4,
                ],
                5 => [
                    'page_section_builder_id' => '019a6c53-b59c-7334-80cc-9d6fe92e142e',
                    'document_id' => '9e2fb595-2f61-4bb5-a862-e4e3d080bc4b',
                    'sort' => 5,
                ],
                6 => [
                    'page_section_builder_id' => '019a6c53-b59c-7334-80cc-9d6fe92e142e',
                    'document_id' => '9e3db135-0915-4d9c-8cf8-1cc533e68168',
                    'sort' => 6,
                ],
            ],
        ];
    }
};
