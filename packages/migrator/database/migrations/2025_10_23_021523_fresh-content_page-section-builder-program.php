<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramMigration::class)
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
                    'page_section_builder_id' => '9e57bf43-66ae-45a6-b3c4-78516a8342f6',
                    'program_id' => '9e57c57b-04e5-4a46-9465-b501028c957a',
                ],
                1 => [
                    'page_section_builder_id' => '9e59c481-fe03-434b-8cc1-eb5e51424a4c',
                    'program_id' => '9e59a50b-017d-4ddf-b052-1d5c0377f710',
                ],
                2 => [
                    'page_section_builder_id' => '01980827-5468-730e-b7e9-3a79a128cda9',
                    'program_id' => '0198082a-5a81-72e2-b621-e597821d1310',
                ],
                3 => [
                    'page_section_builder_id' => '01997b10-a5a5-73c9-8cab-22543ada2973',
                    'program_id' => '01997b13-1b2d-739e-9e4b-419cae74ccc1',
                ],
                4 => [
                    'page_section_builder_id' => '0199b8ba-e6f8-7317-8084-7c95530fd987',
                    'program_id' => '0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                ],
                5 => [
                    'page_section_builder_id' => '0199b8bb-a0b5-721b-a7f0-654a8d68a3b3',
                    'program_id' => '0199b8bb-a0ce-7035-b26e-51baf8074e35',
                ],
                6 => [
                    'page_section_builder_id' => '0199b913-0b30-718d-a31d-5968664f0751',
                    'program_id' => '0199b913-0baa-7014-b0b0-96921ae8e935',
                ],
                7 => [
                    'page_section_builder_id' => '0199ba07-9b00-715e-95b9-ac84a2c6c089',
                    'program_id' => '0199ba07-9b1b-7058-af9b-d7e09cfa0cc6',
                ],
            ],
        ];
    }
};
