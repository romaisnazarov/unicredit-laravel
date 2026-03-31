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
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                1 => [
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '019812d1-44eb-7157-8733-8b17b2350719',
                    'position' => 1,
                ],
                2 => [
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'position' => 2,
                ],
                3 => [
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '019812d1-6dc1-700b-b5d5-bff907f9eedb',
                    'position' => 3,
                ],
                4 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                5 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '0198dd1a-ab92-72a7-935e-10420d89bda7',
                    'position' => 1,
                ],
                6 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '0198dd1b-0cb0-72ca-8ffe-3edfe04f5034',
                    'position' => 2,
                ],
                7 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '0198dd1a-6193-705f-8346-2d9a5b65419b',
                    'position' => 3,
                ],
                8 => [
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '019b2c40-e644-737e-b3c4-cbe390a2adbb',
                    'position' => 4,
                ],
                9 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '019b2c40-e644-737e-b3c4-cbe390a2adbb',
                    'position' => 4,
                ],
            ],
        ];
    }
};
