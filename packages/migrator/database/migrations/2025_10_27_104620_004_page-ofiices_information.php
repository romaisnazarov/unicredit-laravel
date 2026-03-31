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
                    'id' => '019a1647-5eff-7306-aecc-2a8055937475',
                    'title' => 'Табы[Офисы и банкоматы]',
                    'tab_count' => null,
                    'tab_mobile_type' => 'row',
                ],
                1 => [
                    'id' => '019a168b-eb34-7116-961f-874eece73bb5',
                    'title' => 'Адреса точек для погашение кредитов [Офисы и банкоматы]',
                    'tab_count' => null,
                    'tab_mobile_type' => 'row',
                ],
                2 => [
                    'id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'title' => 'Адреса банкоматов [Офисы и банкоматы]',
                    'tab_count' => null,
                    'tab_mobile_type' => 'column',
                ],
            ],
        ];
    }
};
