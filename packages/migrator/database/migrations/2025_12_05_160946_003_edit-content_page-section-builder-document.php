<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderDocumentMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderDocumentMigration::class)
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
                    'page_section_builder_id' => '0199b99f-fad3-731d-8194-02450144c02c',
                    'document_id' => '0199bdc5-682c-702e-ba37-4152d7ef14ae',
                    'sort' => 0,
                ],
                1 => [
                    'page_section_builder_id' => '0199b99f-fad3-731d-8194-02450144c02c',
                    'document_id' => '01994dc2-031e-7014-a014-d81823af6104',
                    'sort' => 1,
                ],
                2 => [
                    'page_section_builder_id' => '0199b99f-fad3-731d-8194-02450144c02c',
                    'document_id' => '01994dc2-c8dd-71c8-8e94-686ad6d39a2d',
                    'sort' => 2,
                ],
            ],
        ];
    }
};
