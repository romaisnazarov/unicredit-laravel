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
                    'id' => '0197cbb9-b587-7138-a823-4764e1ad95bd',
                    'active' => true,
                    'sort' => 10,
                    'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie',
                    'menu_type_id' => '0197cbb6-2092-73dd-8703-fe6d17dcc3ab',
                    'parent_id' => '0197cbb9-7910-712a-ae05-ff6b1030b428',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '0197cbba-26d1-735e-9321-073665a5568e',
                    'active' => true,
                    'sort' => 30,
                    'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/obnovlenie-dannyh',
                    'menu_type_id' => '0197cbb6-2092-73dd-8703-fe6d17dcc3ab',
                    'parent_id' => '0197cbb9-7910-712a-ae05-ff6b1030b428',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Расчетно-кассовое обслуживание',
                    'locale' => 'ru',
                    'menu_id' => '0197cbb9-b587-7138-a823-4764e1ad95bd',
                ],
                1 => [
                    'title' => 'Обновление идентификационных данных',
                    'locale' => 'ru',
                    'menu_id' => '0197cbba-26d1-735e-9321-073665a5568e',
                ],
            ],
        ];
    }
};
