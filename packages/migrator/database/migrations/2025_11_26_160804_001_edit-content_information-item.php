<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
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
                    'id' => '0199b98b-c6fa-73ce-84b5-b2c9279fdaa1',
                    'active' => true,
                    'type' => 'text',
                    'sort' => 50,
                    'information_id' => '0199b98b-c678-7299-99ac-361a5bc05f5b',
                    'information_tab_id' => '9e416e9c-7ef0-40da-a43a-dcbc58548105',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'text' => 'Погашать кредитную карту можно без комиссии <a href="/zaemschikam/kak-pogashat-kredit">онлайн, в банкоматах и отделениях ЮниКредит Банка</a>.',
                    ],
                    'information_item_id' => '0199b98b-c6fa-73ce-84b5-b2c9279fdaa1',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'text' => 'Погашать кредитную карту можно без комиссии <a href="/zaemschikam/kak-pogashat-kredit">онлайн, в банкоматах и отделениях ЮниКредит Банка</a>.',
                    ],
                    'information_item_id' => '0199b98b-c6fa-73ce-84b5-b2c9279fdaa1',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
            ],
        ];
    }
};
