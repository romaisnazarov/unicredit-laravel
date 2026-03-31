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
                    'id' => '0199be41-0523-705a-9a0a-2c4cf79a8b79',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Business.Online для&nbsp;банков (резидентов РФ)',
                    'description' => 'Система дистанционного банковского обслуживания (ДБО), основанная на веб-технологиях и используемая UniCredit Group во всех странах Центральной и Восточной Европы.',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/finansovym-institutam/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'tab_title' => 'Интернет банк',
                    'bullets' => [
                    ],
                    'banner_id' => '0199be41-0523-705a-9a0a-2c4cf79a8b79',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/c4fa1dfdb01d361a929ac5b3e3e0df2dd2315e16.webp',
                    'key' => 'translation|ru|0199be41-0523-705a-9a0a-2c4cf79a8b79',
                    'original_name' => 'banner-mmb-main-lg.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/c4fa1dfdb01d361a929ac5b3e3e0df2dd2315e16.webp',
                    'key' => 'translation|ru|0199be41-0523-705a-9a0a-2c4cf79a8b79',
                    'original_name' => 'banner-mmb-main-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/20/faf8178d2f097498106c157c84711ef5db020b59.webp',
                    'key' => 'translation|ru|0199be41-0523-705a-9a0a-2c4cf79a8b79',
                    'original_name' => 'banner-mmb-main-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
