<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderInformationMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderInformationMigration::class)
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
                    'page_section_builder_id' => '019a6c1d-7066-70a0-b249-40d0a0b72f8b',
                    'information_id' => '9e59eb59-2167-4994-9a4d-055cada024f7',
                ],
                1 => [
                    'page_section_builder_id' => '019a6c53-e986-7310-8293-89452cb0f199',
                    'information_id' => '9e3f7c30-e0e6-4c40-a605-7e74e2d1ec9a',
                ],
                2 => [
                    'page_section_builder_id' => '019a6c6d-664a-7296-8309-7d465dae0d41',
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                ],
                3 => [
                    'page_section_builder_id' => '019a6c95-abdf-70d4-9f79-6ceb633a2786',
                    'information_id' => '019a6c99-aa00-70b0-adb9-c7c48bae9585',
                ],
                4 => [
                    'page_section_builder_id' => '019a3420-bb5d-7004-ba6b-02599fdf7c3a',
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                ],
                5 => [
                    'page_section_builder_id' => '019a344e-b59c-72f4-bb03-f786af3046b9',
                    'information_id' => '019a3452-26a4-72a5-a896-b6e1f94f0af1',
                ],
            ],
        ];
    }
};
