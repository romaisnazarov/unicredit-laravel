<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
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
            'version' => '0.0.2',
            'items' => [
                0 => [
                    'id' => '0198dd10-b0a7-722a-b038-25c5dc0ad011',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd0e-af3c-7332-ac74-656e3ee42067',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Расчетно-кассовое обслуживание для небанковских фининститутов',
                    'locale' => 'ru',
                    'menu_id' => '0198dd10-b0a7-722a-b038-25c5dc0ad011',
                ],
            ],
        ];
    }
};
