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
                    'id' => '019b2c0c-26e3-7389-8128-88c785ca9f6c',
                    'active' => true,
                    'hide_from_search' => false,
                    'legacy_url' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Правила применения рекомендательных технологий (п.2 ст.10.2-2 ФЗ О связи)',
                    'document_id' => '019b2c0c-26e3-7389-8128-88c785ca9f6c',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/17/8356634cb0bc749fc7d3da42973915c521f4cfef.pdf',
                    'key' => 'translation|ru|019b2c0c-26e3-7389-8128-88c785ca9f6c',
                    'original_name' => 'ucb_recommendation_technologies.pdf',
                    'group' => 'document',
                ],
            ],
        ];
    }
};
