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
                    'id' => '0198138c-75f7-70bf-9fcc-6d704eb2a4e1',
                    'active' => true,
                    'sort' => 20,
                    'url' => '/karty/kreditnye-karty',
                    'menu_type_id' => '0198137f-bf03-72e5-a524-79d82314aa0b',
                    'parent_id' => '0198138b-96e7-73fe-91b0-8c0e195190ac',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Кредитная карта для привилегированных клиентов',
                    'locale' => 'ru',
                    'menu_id' => '0198138c-75f7-70bf-9fcc-6d704eb2a4e1',
                ],
            ],
        ];
    }
};
