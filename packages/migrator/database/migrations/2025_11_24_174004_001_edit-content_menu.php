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
                    'id' => '0198a302-14f5-708b-9a80-ac22bea76cb1',
                    'active' => true,
                    'sort' => 500,
                    'url' => 'http://localhost/malomy-biznesy/raschetnyy-schet/spetsial-nye-bankovskie-scheta-dlya-biznesa#9f0e08d8',
                    'menu_type_id' => '0198a300-6e7b-72bc-8465-2186862921e2',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Документы для открытия специального счета',
                    'locale' => 'ru',
                    'menu_id' => '0198a302-14f5-708b-9a80-ac22bea76cb1',
                ],
            ],
        ];
    }
};
