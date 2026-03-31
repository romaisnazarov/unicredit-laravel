<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SiteDictionaryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\SiteDictionaryMigration::class)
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
                    'id' => '9e113535-256e-4497-b195-8ae16f4af045',
                    'code' => 'ios_android_huawei',
                ],
            ],
            'languages' => [
                0 => [
                    'text' => 'Android, Huawei, iOS',
                    'locale' => 'ru',
                    'site_dictionary_id' => '9e113535-256e-4497-b195-8ae16f4af045',
                ],
                1 => [
                    'text' => 'Android, Huawei, iOS',
                    'locale' => 'en',
                    'site_dictionary_id' => '9e113535-256e-4497-b195-8ae16f4af045',
                ],
            ],
        ];
    }
};
