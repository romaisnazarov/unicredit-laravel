<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemDocumentMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemDocumentMigration::class)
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
                    'information_item_id' => '019adf62-c5e6-7227-8b9b-2d3baaacacc1',
                    'document_id' => '019adf64-0585-70f2-91cb-dfe1e8d40a2a',
                    'sort' => 0,
                ],
                1 => [
                    'information_item_id' => '019adf62-c5e6-7227-8b9b-2d3baaacacc1',
                    'document_id' => '019adf64-fe1f-73b6-a19b-393d0c3595a5',
                    'sort' => 0,
                ],
            ],
        ];
    }
};
