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
                    'id' => '019a5339-ea63-71bd-8dac-5fcf8fb0acb3',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 50,
                    'information_id' => '019a52eb-cdec-7016-9255-eea4987251ec',
                    'information_tab_id' => '019a532f-d257-7246-b388-d46eec07bb33',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Text and image',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => 'Lorem ipsum consectetur adipiscing elit. Suspendisse interdum pellentesque nisi sit amet elementum. Integer consectetur eros non nibh. Lorem ipsum consectetur adipiscing elit.',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '019a5339-ea63-71bd-8dac-5fcf8fb0acb3',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/05/257309ab71601b304c90569f3cc7f7a5393ee964.jpg',
                    'key' => 'translation|ru|019a5339-ea63-71bd-8dac-5fcf8fb0acb3',
                    'original_name' => 'Card.jpg',
                    'group' => 'information_item_xxl',
                ],
            ],
        ];
    }
};
