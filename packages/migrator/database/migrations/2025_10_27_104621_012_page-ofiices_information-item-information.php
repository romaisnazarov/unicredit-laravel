<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemInformationMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemInformationMigration::class)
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
                    'information_item_id' => '019a166a-bd19-73fd-b27f-20233eeb6ef7',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                1 => [
                    'information_item_id' => '019a168a-f689-722d-9f79-e36f89088bc4',
                    'information_id' => '019a168b-eb34-7116-961f-874eece73bb5',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
            ],
        ];
    }
};
