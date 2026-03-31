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
                    'page_section_builder_id' => '0199b98a-6510-7131-be98-958f1c8932ef',
                    'document_id' => '9e35db5b-3053-4c85-b3f3-88dd9c2400df',
                    'sort' => 0,
                ],
                1 => [
                    'page_section_builder_id' => '0199b98a-6510-7131-be98-958f1c8932ef',
                    'document_id' => '9e35dba7-8978-403d-b950-421140fc5350',
                    'sort' => 1,
                ],
            ],
        ];
    }
};
