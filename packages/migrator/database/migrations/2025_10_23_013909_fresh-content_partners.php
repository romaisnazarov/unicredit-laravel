<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PartnerMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PartnerMigration::class)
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
                    'id' => '9e2f94b9-3118-4288-b670-ff66489bafce',
                    'active' => true,
                    'sort' => 100,
                ],
                1 => [
                    'id' => '9e2f9524-4a36-4a12-95ce-c7a378a90bcb',
                    'active' => true,
                    'sort' => 110,
                ],
                2 => [
                    'id' => '9e2f957f-8853-4468-9b3b-dc333bc75297',
                    'active' => true,
                    'sort' => 120,
                ],
                3 => [
                    'id' => '9e2f95fd-4383-49c8-96fa-44bed963cda9',
                    'active' => true,
                    'sort' => 130,
                ],
                4 => [
                    'id' => '9e2f960c-d0f8-4e4e-86c8-b9b82f5a102a',
                    'active' => true,
                    'sort' => 140,
                ],
                5 => [
                    'id' => '9e2f9624-71d0-40db-b797-4d9d88a07dee',
                    'active' => true,
                    'sort' => 150,
                ],
                6 => [
                    'id' => '9e2f9688-e4a8-4d84-b5cd-cc5d5a9db6c2',
                    'active' => true,
                    'sort' => 160,
                ],
                7 => [
                    'id' => '9e2f96b6-4b6f-4624-991e-01d0c5fd8626',
                    'active' => true,
                    'sort' => 170,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'ЦУМ',
                    'partner_id' => '9e2f94b9-3118-4288-b670-ff66489bafce',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'Utair',
                    'partner_id' => '9e2f9524-4a36-4a12-95ce-c7a378a90bcb',
                    'locale' => 'ru',
                ],
                2 => [
                    'title' => 'Аэрофлот Бонус',
                    'partner_id' => '9e2f957f-8853-4468-9b3b-dc333bc75297',
                    'locale' => 'ru',
                ],
                3 => [
                    'title' => 'Пятерочка',
                    'partner_id' => '9e2f95fd-4383-49c8-96fa-44bed963cda9',
                    'locale' => 'ru',
                ],
                4 => [
                    'title' => '36.6',
                    'partner_id' => '9e2f960c-d0f8-4e4e-86c8-b9b82f5a102a',
                    'locale' => 'ru',
                ],
                5 => [
                    'title' => 'РЖД Бонус',
                    'partner_id' => '9e2f9624-71d0-40db-b797-4d9d88a07dee',
                    'locale' => 'ru',
                ],
                6 => [
                    'title' => 'Перекресток',
                    'partner_id' => '9e2f9688-e4a8-4d84-b5cd-cc5d5a9db6c2',
                    'locale' => 'ru',
                ],
                7 => [
                    'title' => 'Аптеки Горздрав',
                    'partner_id' => '9e2f96b6-4b6f-4624-991e-01d0c5fd8626',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/08/29/92f85084465dea1da2def5c8ca6b89c97d90b28b.webp',
                    'key' => 'translation|ru|9e2f94b9-3118-4288-b670-ff66489bafce',
                    'original_name' => '1.webp',
                    'group' => 'partner',
                ],
                1 => [
                    'path' => '2025/08/29/87e6e2014ec94f5554a39ab71bf6c64a7149db33.webp',
                    'key' => 'translation|ru|9e2f9524-4a36-4a12-95ce-c7a378a90bcb',
                    'original_name' => '2.webp',
                    'group' => 'partner',
                ],
                2 => [
                    'path' => '2025/08/29/97b8fa7269700b17c342b26894e4ffdceef76d65.webp',
                    'key' => 'translation|ru|9e2f957f-8853-4468-9b3b-dc333bc75297',
                    'original_name' => '3.webp',
                    'group' => 'partner',
                ],
                3 => [
                    'path' => '2025/08/29/0e2297f0d7b78b0ca5149f82b61ac662ce65946f.webp',
                    'key' => 'translation|ru|9e2f95fd-4383-49c8-96fa-44bed963cda9',
                    'original_name' => '4.webp',
                    'group' => 'partner',
                ],
                4 => [
                    'path' => '2025/08/29/a35bda1efe9b432eb0e67f638f1d4ce8d9cdc8c7.webp',
                    'key' => 'translation|ru|9e2f960c-d0f8-4e4e-86c8-b9b82f5a102a',
                    'original_name' => '5.webp',
                    'group' => 'partner',
                ],
                5 => [
                    'path' => '2025/08/29/3c98a88cc7f5bf5f6c4548b0eab02574207d8e72.webp',
                    'key' => 'translation|ru|9e2f9624-71d0-40db-b797-4d9d88a07dee',
                    'original_name' => '6.webp',
                    'group' => 'partner',
                ],
                6 => [
                    'path' => '2025/08/29/f953a361a06caf995484488d4006a1715c3119a9.webp',
                    'key' => 'translation|ru|9e2f9688-e4a8-4d84-b5cd-cc5d5a9db6c2',
                    'original_name' => '7.webp',
                    'group' => 'partner',
                ],
                7 => [
                    'path' => '2025/08/29/4221a2784a1cd91b546fc970db2495ff319c5aff.webp',
                    'key' => 'translation|ru|9e2f96b6-4b6f-4624-991e-01d0c5fd8626',
                    'original_name' => '8.webp',
                    'group' => 'partner',
                ],
            ],
        ];
    }
};
