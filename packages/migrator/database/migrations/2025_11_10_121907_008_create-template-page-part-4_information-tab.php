<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabMigration::class)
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
                    'id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
                1 => [
                    'id' => '019a6c88-38a1-7251-ab6b-4f628eb05108',
                    'template' => 'main',
                ],
                2 => [
                    'id' => '019a6c88-5b3c-7225-aa26-04f26a8849aa',
                    'template' => 'main',
                ],
                3 => [
                    'id' => '019a6c88-a3a5-70be-b1b3-9e385b0c5a6e',
                    'template' => 'main',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Accordion 1',
                    'information_tab_id' => '019a6c88-38a1-7251-ab6b-4f628eb05108',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                1 => [
                    'title' => 'Accordion 1',
                    'information_tab_id' => '019a6c88-38a1-7251-ab6b-4f628eb05108',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                2 => [
                    'title' => 'Accordion 2',
                    'information_tab_id' => '019a6c88-5b3c-7225-aa26-04f26a8849aa',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                3 => [
                    'title' => 'Accordion 2',
                    'information_tab_id' => '019a6c88-5b3c-7225-aa26-04f26a8849aa',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                4 => [
                    'title' => 'Accordion 3',
                    'information_tab_id' => '019a6c88-a3a5-70be-b1b3-9e385b0c5a6e',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                5 => [
                    'title' => 'Accordion 3',
                    'information_tab_id' => '019a6c88-a3a5-70be-b1b3-9e385b0c5a6e',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                6 => [
                    'title' => 'Title',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                7 => [
                    'title' => 'Title',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
            ],
        ];
    }
};
