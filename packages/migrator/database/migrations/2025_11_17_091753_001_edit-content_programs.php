<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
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
                    'id' => '01981d36-301b-728c-92d2-244e1e2a4614',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '01981d29-fc5a-73ff-a220-7f3b9643f124',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Кредитная карта',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '01981d36-301b-728c-92d2-244e1e2a4614',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'ПОДРОБНЕЕ',
                            'url' => '/karty/kreditnye-karty',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Специальные преимущества',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'ПОЛЕЗНЫЕ ВОЗМОЖНОСТИ,ПРИВИЛЕГИИ',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/28/d50a89c8abbe817f23544c2263a9d509dd59977a.webp',
                    'key' => 'translation|ru|01981d36-301b-728c-92d2-244e1e2a4614',
                    'original_name' => 'card-bank-black-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/10/28/40ae1d5e6b45b3d7e3cdba1153f71d2999d8563b.webp',
                    'key' => 'translation|ru|01981d36-301b-728c-92d2-244e1e2a4614',
                    'original_name' => 'card-bank-black-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/10/28/1d005e75860b27131407af2a528f66b853018253.webp',
                    'key' => 'translation|ru|01981d36-301b-728c-92d2-244e1e2a4614',
                    'original_name' => 'card-bank-black-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
