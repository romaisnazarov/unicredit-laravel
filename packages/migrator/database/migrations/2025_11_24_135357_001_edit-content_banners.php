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
                    'id' => '0198a251-034f-7061-9045-a71e58bb7f85',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Business.Online',
                    'description' => 'Система дистанционного банковского обслуживания (ДБО), основанная на веб-технологиях и используемая UniCredit Group во всех странах Центральной и Восточной Европы.',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/korporativnym-klientam/onlayn-obsluzhivanie/distantsionnoe-obsluzhivanie/business-online',
                    'bullets' => [
                    ],
                    'banner_id' => '0198a251-034f-7061-9045-a71e58bb7f85',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/12345284cbb97bc9605fdce46496575a754babd6.webp',
                    'key' => 'translation|ru|0198a251-034f-7061-9045-a71e58bb7f85',
                    'original_name' => 'corporate-dbo-1-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/04c1168484a8948feac0ab88a8e0cb2a76e9485b.webp',
                    'key' => 'translation|ru|0198a251-034f-7061-9045-a71e58bb7f85',
                    'original_name' => 'corporate-dbo-1-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/21/c83db02119d5fa869181c4a0f87298309540712a.webp',
                    'key' => 'translation|ru|0198a251-034f-7061-9045-a71e58bb7f85',
                    'original_name' => 'corporate-dbo-1-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
