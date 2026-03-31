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
                    'id' => '9e218b6a-8b89-4da1-9d13-ea033d9ac3d3',
                    'active' => true,
                    'sort' => 300,
                    'url' => 'https://www.unicreditgroup.eu/en/investors.html',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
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
                    'title' => 'Инвесторам',
                    'locale' => 'ru',
                    'menu_id' => '9e218b6a-8b89-4da1-9d13-ea033d9ac3d3',
                ],
            ],
        ];
    }
};
