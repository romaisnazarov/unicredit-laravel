<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabMigration::class)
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
                    'id' => '019a532f-d257-7246-b388-d46eec07bb33',
                    'template' => 'main',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Постер',
                    'information_tab_id' => '019a532f-d257-7246-b388-d46eec07bb33',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                1 => [
                    'title' => 'Постер',
                    'information_tab_id' => '019a532f-d257-7246-b388-d46eec07bb33',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
            ],
        ];
    }
};
