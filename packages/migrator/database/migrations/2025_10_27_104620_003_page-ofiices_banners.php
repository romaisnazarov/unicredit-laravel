<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\BannersMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\BannersMigration::class)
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
                    'id' => '019a1c88-6699-7338-94c1-d94a3973202c',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Точки обслуживания клиентов',
                    'description' => 'Юникредит Банка',
                    'bullets' => [
                    ],
                    'banner_id' => '019a1c88-6699-7338-94c1-d94a3973202c',
                    'locale' => 'ru',
                    'description_position_top' => true,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/25/6e713891b30c780e2478927edad250b29e3ed0bb.webp',
                    'key' => 'translation|ru|019a1c88-6699-7338-94c1-d94a3973202c',
                    'original_name' => 'banner-office-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/10/25/02a8683d729d4b2aa4bef61945519b5729f22d4c.webp',
                    'key' => 'translation|ru|019a1c88-6699-7338-94c1-d94a3973202c',
                    'original_name' => 'banner-office-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/10/25/6376e9822f97a0409ed90da93df47960808aa3b2.webp',
                    'key' => 'translation|ru|019a1c88-6699-7338-94c1-d94a3973202c',
                    'original_name' => 'banner-office-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
