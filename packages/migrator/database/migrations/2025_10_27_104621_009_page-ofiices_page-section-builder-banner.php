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
                    'page_section_builder_id' => '019a1629-2397-7166-b12c-46bd96015744',
                    'banner_id' => '9e13cbcc-bea6-43eb-8122-def33e828988',
                    'sort' => 0,
                    'template' => null,
                ],
                1 => [
                    'page_section_builder_id' => '019a1c84-4305-729c-b1ab-a1cf80ba1271',
                    'banner_id' => '019a1c88-6699-7338-94c1-d94a3973202c',
                    'sort' => 0,
                    'template' => null,
                ],
            ],
        ];
    }
};
