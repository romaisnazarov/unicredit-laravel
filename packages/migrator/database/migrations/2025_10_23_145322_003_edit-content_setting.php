<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SettingMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SettingMigration::class)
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
                    'id' => '0199dc9e-308d-720d-8f8b-284b0f59a9fb',
                    'code' => 'script',
                    'type' => 1,
                ],
            ],
            'languages' => [
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/09/16/c052b97221f0bb78a362658c9ca131a059b0d003.png',
                    'key' => 'translation|en|9e3602e8-2d8c-4a38-9656-1f42a3f2b2a7',
                    'original_name' => 'insure.png',
                    'group' => '',
                ],
                1 => [
                    'path' => '2025/09/16/c052b97221f0bb78a362658c9ca131a059b0d003.png',
                    'key' => 'translation|ru|9e3602e8-2d8c-4a38-9656-1f42a3f2b2a7',
                    'original_name' => 'insure.png',
                    'group' => '',
                ],
                2 => [
                    'path' => '2025/09/16/fb1ad31c6d5f880d51027b24a3c0cb5829e6d3f9.png',
                    'key' => 'translation|en|9e35fc78-2f82-40d2-9d35-79ba16992dde',
                    'original_name' => 'card-app-qr.png',
                    'group' => '',
                ],
                3 => [
                    'path' => '2025/09/16/fb1ad31c6d5f880d51027b24a3c0cb5829e6d3f9.png',
                    'key' => 'translation|ru|9e35fc78-2f82-40d2-9d35-79ba16992dde',
                    'original_name' => 'card-app-qr.png',
                    'group' => '',
                ],
                4 => [
                    'path' => '2025/09/16/a47a0cd244be6f12ac89ecf4c7eb918f4e267308.webp',
                    'key' => 'translation|en|019808eb-bcc0-7185-aae5-0159c7eb3a3e',
                    'original_name' => 'sbp-logo.webp',
                    'group' => '',
                ],
                5 => [
                    'path' => '2025/09/16/a47a0cd244be6f12ac89ecf4c7eb918f4e267308.webp',
                    'key' => 'translation|ru|019808eb-bcc0-7185-aae5-0159c7eb3a3e',
                    'original_name' => 'sbp-logo.webp',
                    'group' => '',
                ],
            ],
        ];
    }
};
