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
                    'page_section_builder_id' => '019abf0d-8c68-717a-84db-14254999d4f1',
                    'document_id' => '0198a3bf-4c4a-717d-805a-5e919b17e790',
                    'sort' => 0,
                ],
                1 => [
                    'page_section_builder_id' => '019abf0d-8c68-717a-84db-14254999d4f1',
                    'document_id' => '019956f3-3b07-730a-9619-95d68813d6c8',
                    'sort' => 1,
                ],
            ],
        ];
    }
};
