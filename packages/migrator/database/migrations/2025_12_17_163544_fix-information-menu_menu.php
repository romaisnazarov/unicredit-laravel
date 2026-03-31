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
                    'id' => '9e11aa19-756f-41f5-972f-ab8084dacafa',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/onlayn-bank/distantsionnoe-obsluzhivanie?tab=a3340922',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                    'target_blank' => false,
                ],
                1 => [
                    'id' => '9e11aa3b-8be3-47b2-81f2-43d13e521006',
                    'active' => true,
                    'sort' => 520,
                    'url' => '/onlayn-bank/distantsionnoe-obsluzhivanie?tab=a2c108f7',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                    'target_blank' => false,
                ],
                2 => [
                    'id' => '9e11aa29-29f0-4ac2-8534-4d81f3f2431c',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/onlayn-bank/distantsionnoe-obsluzhivanie?tab=add50982',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                    'target_blank' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Интернет-банк',
                    'locale' => 'ru',
                    'menu_id' => '9e11aa19-756f-41f5-972f-ab8084dacafa',
                ],
                1 => [
                    'title' => 'Обслуживание по телефону',
                    'locale' => 'ru',
                    'menu_id' => '9e11aa29-29f0-4ac2-8534-4d81f3f2431c',
                ],
                2 => [
                    'title' => 'СБП',
                    'locale' => 'ru',
                    'menu_id' => '9e11aa3b-8be3-47b2-81f2-43d13e521006',
                ],
                3 => [
                    'title' => 'Online banking',
                    'locale' => 'en',
                    'menu_id' => '9e11aa19-756f-41f5-972f-ab8084dacafa',
                ],
                4 => [
                    'title' => 'Phone service',
                    'locale' => 'en',
                    'menu_id' => '9e11aa29-29f0-4ac2-8534-4d81f3f2431c',
                ],
                5 => [
                    'title' => 'SBP',
                    'locale' => 'en',
                    'menu_id' => '9e11aa3b-8be3-47b2-81f2-43d13e521006',
                ],
            ],
        ];
    }
};
