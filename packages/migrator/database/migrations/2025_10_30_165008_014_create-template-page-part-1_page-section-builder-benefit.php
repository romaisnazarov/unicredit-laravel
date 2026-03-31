<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderBenefitMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderBenefitMigration::class)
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
                    'page_section_builder_id' => '019a34bc-1dd3-7165-b1fb-45d2dc630ed1',
                    'benefit_id' => '019a34be-bc98-7391-bead-237fa19328c1',
                ],
                1 => [
                    'page_section_builder_id' => '019a34e8-8cc1-73d0-b002-a6a1b5896061',
                    'benefit_id' => '019a34be-bc98-7391-bead-237fa19328c1',
                ],
                2 => [
                    'page_section_builder_id' => '019a355c-6288-7132-8a1d-8a5256d71bca',
                    'benefit_id' => '019a34be-bc98-7391-bead-237fa19328c1',
                ],
            ],
        ];
    }
};
