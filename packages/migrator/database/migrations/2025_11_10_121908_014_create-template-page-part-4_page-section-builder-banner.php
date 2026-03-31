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
                    'page_section_builder_id' => '019a5e96-7a81-73e0-af7f-6995b7014cb1',
                    'banner_id' => '9e3f4b74-1d48-4aba-ab83-5f2b279a558f',
                    'sort' => 0,
                    'template' => null,
                ],
                1 => [
                    'page_section_builder_id' => '019a5e9d-58a4-72d6-b95b-b21cb1e364b2',
                    'banner_id' => '9e57e769-30fd-410c-9e50-87049f244289',
                    'sort' => 0,
                    'template' => null,
                ],
                2 => [
                    'page_section_builder_id' => '019a6c57-7203-71ed-bdd0-28b5687aa9c0',
                    'banner_id' => '019a6c5f-4ca8-70c4-a337-476e0e57e2ed',
                    'sort' => 500,
                    'template' => 'solid',
                ],
                3 => [
                    'page_section_builder_id' => '019a6c57-7203-71ed-bdd0-28b5687aa9c0',
                    'banner_id' => '019a6c61-6f9a-708d-a646-2253a3e8e596',
                    'sort' => 501,
                    'template' => 'solid',
                ],
                4 => [
                    'page_section_builder_id' => '019a6c57-3058-7397-a474-1d52f9ab4cc6',
                    'banner_id' => '019a6c5f-4ca8-70c4-a337-476e0e57e2ed',
                    'sort' => 0,
                    'template' => null,
                ],
                5 => [
                    'page_section_builder_id' => '01995ee6-fd7f-70ce-bfd8-91758d227376',
                    'banner_id' => '9e13cbcc-bea6-43eb-8122-def33e828988',
                    'sort' => 0,
                    'template' => null,
                ],
                6 => [
                    'page_section_builder_id' => '019a3014-4d8a-70ad-9579-555fa5e68b57',
                    'banner_id' => '019a2fb1-0c6b-7091-86f1-e4efe862756b',
                    'sort' => 0,
                    'template' => null,
                ],
                7 => [
                    'page_section_builder_id' => '019a38c1-3271-7283-baaf-4b77e9bb4752',
                    'banner_id' => '0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'sort' => 0,
                    'template' => null,
                ],
                8 => [
                    'page_section_builder_id' => '019a38c8-31b4-726f-9793-26b85018fd66',
                    'banner_id' => '019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'sort' => 0,
                    'template' => null,
                ],
            ],
        ];
    }
};
