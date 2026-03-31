<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramMigration::class)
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
                    'page_section_builder_id' => '019a39a1-8a95-702f-a4c8-46df62307518',
                    'program_id' => '019a39ad-e6e7-72e6-a45e-ed79ccc22ca5',
                ],
                1 => [
                    'page_section_builder_id' => '019a39e2-f8a1-7066-bf78-b093cb649255',
                    'program_id' => '019a39e1-cf99-724e-bd19-f58f89ee390a',
                ],
            ],
        ];
    }
};
