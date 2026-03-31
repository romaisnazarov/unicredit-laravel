<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabSortMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabSortMigration::class)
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
                    'id' => '019a6c6e-8cf9-721e-868f-d22edcfde4f2',
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'sort' => 0,
                    'active' => true,
                ],
                1 => [
                    'id' => '019a6c99-c18d-7126-a361-0e237f88915b',
                    'information_id' => '019a6c99-aa00-70b0-adb9-c7c48bae9585',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'sort' => 0,
                    'active' => true,
                ],
            ],
        ];
    }
};
