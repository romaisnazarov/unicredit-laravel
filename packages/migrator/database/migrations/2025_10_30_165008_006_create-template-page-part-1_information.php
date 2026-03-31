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
                    'id' => '019a3422-3088-714d-a643-df00f905af0f',
                    'title' => 'Для страницы шаблонов (STANDARD TABS)',
                    'tab_count' => null,
                    'tab_mobile_type' => 'row',
                ],
                1 => [
                    'id' => '019a3452-26a4-72a5-a896-b6e1f94f0af1',
                    'title' => 'Информационный элемент для шаблона страниц (vertical tabs)',
                    'tab_count' => null,
                    'tab_mobile_type' => 'row',
                ],
            ],
        ];
    }
};
