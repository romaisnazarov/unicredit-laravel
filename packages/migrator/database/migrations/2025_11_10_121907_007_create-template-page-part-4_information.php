<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationMigration::class)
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
                    'id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'title' => 'Информационный элемент для шаблона страниц (headline (1/3) + text block (3/4))',
                    'tab_count' => null,
                    'tab_mobile_type' => 'row',
                ],
                1 => [
                    'id' => '019a6c99-aa00-70b0-adb9-c7c48bae9585',
                    'title' => 'Информационный элемент для шаблона страниц (headline (1/3) + FUTURE HIGLIGHT-4 (3/4))',
                    'tab_count' => null,
                    'tab_mobile_type' => 'row',
                ],
            ],
        ];
    }
};
