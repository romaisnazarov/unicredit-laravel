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
                    'id' => '019aa02a-7846-726d-90dd-73b9f882a23e',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/o-nas/pressa-i-media/kontakty-press-tsentra',
                    'menu_type_id' => '0197d07c-512b-72f0-ab0b-574c3cba51fc',
                    'parent_id' => '0197d07f-5ee1-7043-a1d7-7859d5241db5',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '019aa029-e3e5-7364-a069-2f487b8ab865',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/o-nas/pressa-i-media/novosti',
                    'menu_type_id' => '0197d07c-512b-72f0-ab0b-574c3cba51fc',
                    'parent_id' => '0197d07f-5ee1-7043-a1d7-7859d5241db5',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Новости',
                    'locale' => 'ru',
                    'menu_id' => '019aa029-e3e5-7364-a069-2f487b8ab865',
                ],
                1 => [
                    'title' => 'Контакты пресс-центра',
                    'locale' => 'ru',
                    'menu_id' => '019aa02a-7846-726d-90dd-73b9f882a23e',
                ],
            ],
        ];
    }
};
