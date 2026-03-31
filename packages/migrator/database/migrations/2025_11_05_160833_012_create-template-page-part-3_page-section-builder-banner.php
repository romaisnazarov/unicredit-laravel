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
                    'page_section_builder_id' => '019a5292-c58b-7347-b9de-6c9d21bfdcc7',
                    'banner_id' => '019a52a2-947a-711a-978a-2cbdc3ee3543',
                    'sort' => 10,
                    'template' => 'solid',
                ],
                2 => [
                    'page_section_builder_id' => '019a5292-c58b-7347-b9de-6c9d21bfdcc7',
                    'banner_id' => '019a52a3-5927-7393-af59-8babc34431eb',
                    'sort' => 20,
                    'template' => 'solid',
                ],
                3 => [
                    'page_section_builder_id' => '019a539d-e7a5-7018-bbed-01265f16f2a7',
                    'banner_id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'sort' => 10,
                    'template' => 'split_big',
                ],
                4 => [
                    'page_section_builder_id' => '019a539d-e7a5-7018-bbed-01265f16f2a7',
                    'banner_id' => '019a53a1-4fe3-70f7-85f1-be75a77dd071',
                    'sort' => 20,
                    'template' => 'split_big',
                ],
                5 => [
                    'page_section_builder_id' => '019a539d-e7a5-7018-bbed-01265f16f2a7',
                    'banner_id' => '019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'sort' => 30,
                    'template' => 'split_big',
                ],
                6 => [
                    'page_section_builder_id' => '019a539d-e7a5-7018-bbed-01265f16f2a7',
                    'banner_id' => '019a538b-63dc-72aa-9c33-e922491aa556',
                    'sort' => 40,
                    'template' => 'split_big',
                ],
                7 => [
                    'page_section_builder_id' => '019a52b3-0b11-7199-8254-50bec2625151',
                    'banner_id' => '019a52a2-947a-711a-978a-2cbdc3ee3543',
                    'sort' => 10,
                    'template' => 'split',
                ],
                8 => [
                    'page_section_builder_id' => '019a52b3-0b11-7199-8254-50bec2625151',
                    'banner_id' => '019a52a3-5927-7393-af59-8babc34431eb',
                    'sort' => 20,
                    'template' => 'split',
                ],
                9 => [
                    'page_section_builder_id' => '019a52b3-0b11-7199-8254-50bec2625151',
                    'banner_id' => '019a52b7-129e-7016-b82d-43acc220d693',
                    'sort' => 30,
                    'template' => 'split',
                ],
                10 => [
                    'page_section_builder_id' => '019a5387-580d-737c-8f1a-13e43bbe9ae8',
                    'banner_id' => '019a538b-63dc-72aa-9c33-e922491aa556',
                    'sort' => 10,
                    'template' => 'split_big',
                ],
                11 => [
                    'page_section_builder_id' => '019a5387-580d-737c-8f1a-13e43bbe9ae8',
                    'banner_id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'sort' => 20,
                    'template' => 'split_big',
                ],
                12 => [
                    'page_section_builder_id' => '019a5387-580d-737c-8f1a-13e43bbe9ae8',
                    'banner_id' => '019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'sort' => 30,
                    'template' => 'split_big',
                ],
                13 => [
                    'page_section_builder_id' => '01995ee6-fd7f-70ce-bfd8-91758d227376',
                    'banner_id' => '9e13cbcc-bea6-43eb-8122-def33e828988',
                    'sort' => 0,
                    'template' => null,
                ],
            ],
        ];
    }
};
