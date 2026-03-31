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
                    'id' => '0198ea8c-ae72-7331-a2e5-d627989b94af',
                    'active' => true,
                    'sort' => 400,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/spetsial-nye-bankovskie-scheta-dlya-korporativnyh-klientov',
                    'menu_type_id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Специальные банковские счета',
                    'locale' => 'ru',
                    'menu_id' => '0198ea8c-ae72-7331-a2e5-d627989b94af',
                ],
            ],
        ];
    }
};
