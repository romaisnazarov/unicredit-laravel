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
                    'id' => '01981319-eee7-70e6-96db-8d395160b294',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/private-banking/o-private-banking/kto-my-i-kakie-uslugi-predostavlyaem',
                    'menu_type_id' => '01981319-6f61-714d-82ed-073bbaa74838',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Кто мы и какие услуги предоставляем',
                    'locale' => 'ru',
                    'menu_id' => '01981319-eee7-70e6-96db-8d395160b294',
                ],
            ],
        ];
    }
};
