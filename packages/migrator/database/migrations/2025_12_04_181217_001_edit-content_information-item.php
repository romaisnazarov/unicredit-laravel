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
                    'id' => '0198a2e0-d29d-7122-987b-316609aaae30',
                    'active' => true,
                    'type' => 'text',
                    'sort' => 4,
                    'information_id' => '0198a2a4-6b36-73fc-8364-d11b11eb47ec',
                    'information_tab_id' => '0198a2a4-acc9-7014-b844-3c7a3484544a',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'text' => null,
                    ],
                    'information_item_id' => '0198a2e0-d29d-7122-987b-316609aaae30',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'text' => 'Подробную информацию по&nbsp;системе Business.Online вы&nbsp;найдёте на&nbsp;сайте поддержки <br><a href="https://support.unicredit.ru/sc/v2/index.html" target="_blank">https://support.unicredit.ru</a>',
                    ],
                    'information_item_id' => '0198a2e0-d29d-7122-987b-316609aaae30',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
            ],
        ];
    }
};
