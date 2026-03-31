<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\UniversalCardCategoryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\UniversalCardCategoryMigration::class)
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
                    'id' => '019a34c0-98c2-735e-a5c7-905f62c29524',
                    'title' => 'Карточки для шаблона',
                ],
                1 => [
                    'id' => '019a34e9-2314-72bc-b507-3cf3157451b3',
                    'title' => 'Карточки для шаблона страниц (3)',
                ],
                2 => [
                    'id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                    'title' => 'Категория карточек для шаблона (4)',
                ],
            ],
        ];
    }
};
