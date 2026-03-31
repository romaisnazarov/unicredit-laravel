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
                    'id' => '01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Кредитная карта для привилегированных клиентов',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/28/d50a89c8abbe817f23544c2263a9d509dd59977a.webp',
                    'key' => 'translation|ru|01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'original_name' => 'card-bank-black-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/10/28/40ae1d5e6b45b3d7e3cdba1153f71d2999d8563b.webp',
                    'key' => 'translation|ru|01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'original_name' => 'card-bank-black-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/10/28/1d005e75860b27131407af2a528f66b853018253.webp',
                    'key' => 'translation|ru|01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'original_name' => 'card-bank-black-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
