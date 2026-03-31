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
                    'id' => '9e2170a9-a330-431d-a028-756748331f31',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/o-nas/pressa-i-media/novosti',
                    'menu_type_id' => '9e21706a-4e44-48cd-abfe-8870ff3285d0',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '9e217134-74d7-47af-b4cd-b600c0948bc7',
                    'active' => true,
                    'sort' => 400,
                    'url' => '/o-nas/upravlenie/rekvizity',
                    'menu_type_id' => '9e21706a-4e44-48cd-abfe-8870ff3285d0',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '9e21715a-6906-4c4a-9b3b-aacc3e547941',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/o-nas/pressa-i-media/kontakty-press-tsentra',
                    'menu_type_id' => '9e21706a-4e44-48cd-abfe-8870ff3285d0',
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
                    'title' => 'Новости',
                    'locale' => 'ru',
                    'menu_id' => '9e2170a9-a330-431d-a028-756748331f31',
                ],
                1 => [
                    'title' => 'Реквизиты',
                    'locale' => 'ru',
                    'menu_id' => '9e217134-74d7-47af-b4cd-b600c0948bc7',
                ],
                2 => [
                    'title' => 'Контакты',
                    'locale' => 'ru',
                    'menu_id' => '9e21715a-6906-4c4a-9b3b-aacc3e547941',
                ],
            ],
        ];
    }
};
