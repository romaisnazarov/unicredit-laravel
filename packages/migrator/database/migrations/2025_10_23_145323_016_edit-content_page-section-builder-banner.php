<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderBannerMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderBannerMigration::class)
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
                    'page_section_builder_id' => '0198e1a2-c2f6-71ac-a8a7-047c887e2065',
                    'banner_id' => '0198e1a4-5a18-7303-a99b-289e2d0f56e8',
                    'sort' => 0,
                    'template' => null,
                ],
                1 => [
                    'page_section_builder_id' => '0199c2d8-8aec-702c-a738-53db34a571a7',
                    'banner_id' => '0199c2d8-8afd-7185-b0c8-10b520da2db4',
                    'sort' => 0,
                    'template' => null,
                ],
            ],
        ];
    }
};
