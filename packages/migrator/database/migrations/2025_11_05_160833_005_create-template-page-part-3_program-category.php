<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramCategoryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramCategoryMigration::class)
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
                    'id' => '019a53f8-2f32-72a2-b73f-083c165048aa',
                    'active' => true,
                    'sort' => 500,
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 36,
                    'title' => 'Программы для страницы шаблонов',
                    'program_categories_id' => '019a53f8-2f32-72a2-b73f-083c165048aa',
                    'locale' => 'ru',
                ],
            ],
        ];
    }
};
