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
                    'page_section_builder_id' => '019a2fac-e2db-71f2-a405-e934344b5815',
                    'banner_id' => '019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'sort' => 0,
                    'template' => null,
                ],
                1 => [
                    'page_section_builder_id' => '019a2ffc-de27-7362-8a1e-25eaf3f4c76e',
                    'banner_id' => '019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'sort' => 10,
                    'template' => null,
                ],
                2 => [
                    'page_section_builder_id' => '019a2ffc-de27-7362-8a1e-25eaf3f4c76e',
                    'banner_id' => '01961e9f-d1bc-7246-b163-c7082235f60b',
                    'sort' => 20,
                    'template' => null,
                ],
                3 => [
                    'page_section_builder_id' => '019a3014-4d8a-70ad-9579-555fa5e68b57',
                    'banner_id' => '019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'sort' => 0,
                    'template' => null,
                ],
                4 => [
                    'page_section_builder_id' => '019a3019-68f9-70f1-8142-ed42cf55402a',
                    'banner_id' => '019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'sort' => 10,
                    'template' => null,
                ],
                5 => [
                    'page_section_builder_id' => '019a3019-68f9-70f1-8142-ed42cf55402a',
                    'banner_id' => '01961e9f-d1bc-7246-b163-c7082235f60b',
                    'sort' => 20,
                    'template' => null,
                ],
                6 => [
                    'page_section_builder_id' => '019a3462-634b-7276-82c4-72c430921ec8',
                    'banner_id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'sort' => 10,
                    'template' => 'solid_big',
                ],
                7 => [
                    'page_section_builder_id' => '019a3462-634b-7276-82c4-72c430921ec8',
                    'banner_id' => '019a346a-d401-73c4-bd15-65510838f5ee',
                    'sort' => 20,
                    'template' => 'solid_big',
                ],
            ],
        ];
    }
};
