<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\DocumentMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\DocumentMigration::class)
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
                    'id' => '019980eb-135d-7188-9609-b18fb9ca389e',
                    'active' => true,
                    'hide_from_search' => false,
                    'legacy_url' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Приложение № 5 к Правилам электронного документооборота с использованием системы «Business.Online»',
                    'document_id' => '019980eb-135d-7188-9609-b18fb9ca389e',
                    'locale' => 'en',
                ],
                1 => [
                    'title' => 'Приложение № 5 к Правилам электронного документооборота с использованием системы «Business.Online»',
                    'document_id' => '019980eb-135d-7188-9609-b18fb9ca389e',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/27/42674f15e0becfb7f6174f5fa945e56317ee2bc2.docx',
                    'key' => 'translation|en|019980eb-135d-7188-9609-b18fb9ca389e',
                    'original_name' => 'ucb_businessonline_rules__WithAcc.docx',
                    'group' => 'document',
                ],
                1 => [
                    'path' => '2025/12/27/42674f15e0becfb7f6174f5fa945e56317ee2bc2.docx',
                    'key' => 'translation|ru|019980eb-135d-7188-9609-b18fb9ca389e',
                    'original_name' => 'ucb_businessonline_rules__WithAcc.docx',
                    'group' => 'document',
                ],
            ],
        ];
    }
};
