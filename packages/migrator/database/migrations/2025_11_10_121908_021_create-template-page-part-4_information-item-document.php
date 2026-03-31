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
                    'information_item_id' => '019a6c84-7247-7067-820a-be040c0dde9c',
                    'document_id' => '9e2faf05-5c94-463f-8cc1-8d657f02c0f9',
                    'sort' => 0,
                ],
                1 => [
                    'information_item_id' => '019a6c84-7247-7067-820a-be040c0dde9c',
                    'document_id' => '0198a336-fdf5-703e-8a8a-9d5aff39f6d4',
                    'sort' => 1,
                ],
            ],
        ];
    }
};
