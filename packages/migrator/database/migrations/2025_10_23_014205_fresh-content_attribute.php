<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Atm\Office\ContentMigrations\AttributeMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Atm\Office\ContentMigrations\AttributeMigration::class)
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
            'version' => '0.0.1',
            'items' => [
                0 => [
                    'id' => '01979c2c-af34-725f-ad06-6f8df1f1ad37',
                    'code' => 'currency',
                    'sort' => 0,
                    'created_at' => '2025-08-29T17:25:30.000000Z',
                    'updated_at' => '2025-08-29T17:26:11.000000Z',
                    'type' => null,
                ],
                1 => [
                    'id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'code' => 'services',
                    'sort' => 0,
                    'created_at' => '2025-08-01T04:49:25.000000Z',
                    'updated_at' => '2025-08-01T04:49:25.000000Z',
                    'type' => null,
                ],
                2 => [
                    'id' => '0197ac2e-b0e3-71c3-8833-08fe511fe1c5',
                    'code' => 'tags',
                    'sort' => 0,
                    'created_at' => '2025-08-29T17:25:30.000000Z',
                    'updated_at' => '2025-08-29T17:26:11.000000Z',
                    'type' => null,
                ],
                3 => [
                    'id' => '01979c2f-b66b-710a-91c1-9ddab8280795',
                    'code' => 'partners',
                    'sort' => 0,
                    'created_at' => '2025-08-29T17:25:30.000000Z',
                    'updated_at' => '2025-08-29T17:26:11.000000Z',
                    'type' => 2,
                ],
                4 => [
                    'id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'code' => 'underground',
                    'sort' => 0,
                    'created_at' => '2025-08-29T17:25:30.000000Z',
                    'updated_at' => '2025-08-29T17:26:11.000000Z',
                    'type' => 1,
                ],
            ],
            'translations' => [
                0 => [
                    'name' => 'Services',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'locale' => 'en',
                ],
                1 => [
                    'name' => 'Услуги',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'locale' => 'ru',
                ],
                2 => [
                    'name' => 'Валюты',
                    'attribute_id' => '01979c2c-af34-725f-ad06-6f8df1f1ad37',
                    'locale' => 'ru',
                ],
                3 => [
                    'name' => 'Currencies',
                    'attribute_id' => '01979c2c-af34-725f-ad06-6f8df1f1ad37',
                    'locale' => 'en',
                ],
                4 => [
                    'name' => 'Партнеры',
                    'attribute_id' => '01979c2f-b66b-710a-91c1-9ddab8280795',
                    'locale' => 'ru',
                ],
                5 => [
                    'name' => 'Partners',
                    'attribute_id' => '01979c2f-b66b-710a-91c1-9ddab8280795',
                    'locale' => 'en',
                ],
                6 => [
                    'name' => 'Метро',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'locale' => 'ru',
                ],
                7 => [
                    'name' => 'Теги',
                    'attribute_id' => '0197ac2e-b0e3-71c3-8833-08fe511fe1c5',
                    'locale' => 'ru',
                ],
                8 => [
                    'name' => 'Tags',
                    'attribute_id' => '0197ac2e-b0e3-71c3-8833-08fe511fe1c5',
                    'locale' => 'en',
                ],
                9 => [
                    'name' => 'Underground',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'locale' => 'en',
                ],
            ],
        ];
    }
};
