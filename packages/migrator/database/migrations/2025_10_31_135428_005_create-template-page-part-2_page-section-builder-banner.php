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
                    'page_section_builder_id' => '019a3954-d477-7202-aea3-718b268c3dab',
                    'banner_id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'sort' => 500,
                    'template' => 'solid',
                ],
                1 => [
                    'page_section_builder_id' => '019a3954-d477-7202-aea3-718b268c3dab',
                    'banner_id' => '9e21c5fb-7480-4ec6-ae4b-f9aeff44b46d',
                    'sort' => 501,
                    'template' => 'split',
                ],
                2 => [
                    'page_section_builder_id' => '019a396f-d6f3-7070-bfb0-5b26876b850c',
                    'banner_id' => '9e13ca92-7e36-41c2-af3c-e48f20cfc2e3',
                    'sort' => 500,
                    'template' => 'app',
                ],
                3 => [
                    'page_section_builder_id' => '019a396f-d6f3-7070-bfb0-5b26876b850c',
                    'banner_id' => '9e21c5fb-7480-4ec6-ae4b-f9aeff44b46d',
                    'sort' => 501,
                    'template' => 'split',
                ],
                4 => [
                    'page_section_builder_id' => '019a38c1-3271-7283-baaf-4b77e9bb4752',
                    'banner_id' => '0199b94c-a401-7141-b22a-ec9a3d31618d',
                    'sort' => 0,
                    'template' => null,
                ],
                5 => [
                    'page_section_builder_id' => '019a38c8-31b4-726f-9793-26b85018fd66',
                    'banner_id' => '019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'sort' => 0,
                    'template' => null,
                ],
                6 => [
                    'page_section_builder_id' => '019a3948-a12c-7297-b2a4-38752f3208c0',
                    'banner_id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'sort' => 500,
                    'template' => 'solid_small',
                ],
                7 => [
                    'page_section_builder_id' => '019a3948-a12c-7297-b2a4-38752f3208c0',
                    'banner_id' => '019a346a-d401-73c4-bd15-65510838f5ee',
                    'sort' => 501,
                    'template' => 'solid_small',
                ],
            ],
        ];
    }
};
