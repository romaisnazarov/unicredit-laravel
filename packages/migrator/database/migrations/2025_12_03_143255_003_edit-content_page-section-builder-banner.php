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
                    'page_section_builder_id' => '019ae3f9-d6dc-72bb-a88a-dba1b1e928d8',
                    'banner_id' => '019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'sort' => 500,
                    'template' => 'base',
                ],
                1 => [
                    'page_section_builder_id' => '019ae3f9-d6dc-72bb-a88a-dba1b1e928d8',
                    'banner_id' => '01985a65-9dfa-716b-8210-a40d9a348923',
                    'sort' => 501,
                    'template' => 'base',
                ],
            ],
        ];
    }
};
