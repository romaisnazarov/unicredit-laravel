<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\FaqGroupMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\FaqGroupMigration::class)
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
                    'id' => '0199e340-0c49-718c-86f5-1d8a352e333d',
                    'title' => 'фывфывфыв',
                    'created_at' => '2025-10-14T15:04:09.000000Z',
                    'updated_at' => '2025-10-14T15:04:09.000000Z',
                ],
                1 => [
                    'id' => '0199e34c-9e20-738e-a71c-f84e8b5bad28',
                    'title' => 'ывываываыв',
                    'created_at' => '2025-10-14T15:17:53.000000Z',
                    'updated_at' => '2025-10-14T15:17:53.000000Z',
                ],
            ],
            'translations' => [
            ],
        ];
    }
};
