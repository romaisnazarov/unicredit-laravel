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
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                1 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '0198dd1a-ab92-72a7-935e-10420d89bda7',
                    'position' => 1,
                ],
                2 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '0198dd1b-0cb0-72ca-8ffe-3edfe04f5034',
                    'position' => 2,
                ],
                3 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '0198dd1a-6193-705f-8346-2d9a5b65419b',
                    'position' => 3,
                ],
                4 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
            ],
        ];
    }
};
