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
                    'id' => '019a5e5f-b6fd-7356-a9ad-5f31b56cc46c',
                    'title' => 'Карточки для страницы шаблонов (2)',
                ],
                1 => [
                    'id' => '019a5e62-8684-7390-9906-ec6282ca7cc6',
                    'title' => 'Простые карточки для страницы шаблонов (3)',
                ],
                2 => [
                    'id' => '019a5e63-8b24-700f-a6ed-055708ca96e6',
                    'title' => 'Постер для шаблона страниц (4)',
                ],
                3 => [
                    'id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                    'title' => 'Простые карточки для шаблона (4)',
                ],
                4 => [
                    'id' => '019a5e67-e513-71b3-a93c-28e4821b2619',
                    'title' => 'Простые карточки для страницы шаблонов (4)',
                ],
                5 => [
                    'id' => '019a5e6f-4c15-71b8-8f8b-0c06704101d1',
                    'title' => 'Простые карточки для страницы шаблонов (2)',
                ],
                6 => [
                    'id' => '019a6c47-7558-73de-93f1-1bda6db18c07',
                    'title' => 'Карточки для страницы шаблонов (6)',
                ],
            ],
        ];
    }
};
