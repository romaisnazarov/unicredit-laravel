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
                    'page_section_builder_id' => '0199b988-f776-7160-adc5-a839b09fcb91',
                    'document_id' => '01994d44-09a0-71a4-b2c5-0eb61a239c43',
                    'sort' => 0,
                ],
                1 => [
                    'page_section_builder_id' => '0199b988-f776-7160-adc5-a839b09fcb91',
                    'document_id' => '01994d44-8f48-7374-8bdf-404eaf4aabb5',
                    'sort' => 1,
                ],
            ],
        ];
    }
};
