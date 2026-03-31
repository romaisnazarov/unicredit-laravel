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
                    'id' => '0198131a-846d-73f7-9b6c-d2fb2f9536f7',
                    'active' => false,
                    'sort' => 400,
                    'url' => '/private-banking/nagrady',
                    'menu_type_id' => '01981319-6f61-714d-82ed-073bbaa74838',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '0198131a-1ad5-70c4-8716-fd25cd0fc33f',
                    'active' => false,
                    'sort' => 200,
                    'url' => '/private-banking/mezhdunarodnaya-set',
                    'menu_type_id' => '01981319-6f61-714d-82ed-073bbaa74838',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '0198131a-5c61-7151-93b6-6a8f26ac7c76',
                    'active' => false,
                    'sort' => 300,
                    'url' => '/private-banking/meropriyatiya-i-partnery',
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
                    'title' => 'Международная сеть',
                    'locale' => 'ru',
                    'menu_id' => '0198131a-1ad5-70c4-8716-fd25cd0fc33f',
                ],
                1 => [
                    'title' => 'Награды',
                    'locale' => 'ru',
                    'menu_id' => '0198131a-846d-73f7-9b6c-d2fb2f9536f7',
                ],
                2 => [
                    'title' => 'Мероприятия и партнеры',
                    'locale' => 'ru',
                    'menu_id' => '0198131a-5c61-7151-93b6-6a8f26ac7c76',
                ],
            ],
        ];
    }
};
