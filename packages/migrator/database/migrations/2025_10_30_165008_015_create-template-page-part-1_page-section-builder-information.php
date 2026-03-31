<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderInformationMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderInformationMigration::class)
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
                    'page_section_builder_id' => '019a3420-bb5d-7004-ba6b-02599fdf7c3a',
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                ],
                1 => [
                    'page_section_builder_id' => '019a344e-b59c-72f4-bb03-f786af3046b9',
                    'information_id' => '019a3452-26a4-72a5-a896-b6e1f94f0af1',
                ],
            ],
        ];
    }
};
