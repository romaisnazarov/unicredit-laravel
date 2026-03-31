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
                    'page_section_builder_id' => '019abfc3-7eac-7201-8e01-59827d261bd6',
                    'banner_id' => '019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'sort' => 0,
                    'template' => null,
                ],
                1 => [
                    'page_section_builder_id' => '019ae999-20e9-7144-b701-b1276ee9c184',
                    'banner_id' => '019ae99b-830b-7214-8b0b-693a7d8a4d1e',
                    'sort' => 0,
                    'template' => null,
                ],
            ],
        ];
    }
};
