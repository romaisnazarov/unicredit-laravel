<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageSectionBuilderMenuMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageSectionBuilderMenuMigration::class)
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
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                1 => [
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '0197d07c-512b-72f0-ab0b-574c3cba51fc',
                    'position' => 1,
                ],
                2 => [
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '0197d07c-8a05-73f8-b130-c03175e26a6a',
                    'position' => 2,
                ],
                3 => [
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '0197d07c-6c80-7304-8df2-3833fcdef16b',
                    'position' => 3,
                ],
                4 => [
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'position' => 4,
                ],
                5 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                6 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '0197cbb6-2092-73dd-8703-fe6d17dcc3ab',
                    'position' => 1,
                ],
                7 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '0197cbb6-659c-7065-b3e4-036eec2f7ca4',
                    'position' => 2,
                ],
                8 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '0197cbb6-3ecc-709d-b5a4-99ea93b6f632',
                    'position' => 3,
                ],
                9 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'position' => 4,
                ],
                10 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                11 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '01985667-6d1d-7216-8fda-0a723789c84a',
                    'position' => 1,
                ],
                12 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '0198566c-3eb2-73c3-b009-dc6121682890',
                    'position' => 2,
                ],
                13 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '0198566f-1cca-708e-afdc-ea83fb8a9595',
                    'position' => 3,
                ],
                14 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'position' => 4,
                ],
            ],
        ];
    }
};
