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
                    'id' => '01985a63-1618-72a4-b4a8-a9724b8f40bc',
                    'active' => false,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Business.Online для банков (резидентов РФ)',
                    'description' => 'Система дистанционного банковского обслуживания (ДБО), основанная на веб-технологиях и используемая UniCredit Group во всех странах Центральной и Восточной Европы.',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/korporativnym-klientam/onlayn-obsluzhivanie/distantsionnoe-obsluzhivanie',
                    'tab_title' => 'Интернет-банк',
                    'bullets' => [
                    ],
                    'banner_id' => '019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Business.Online для банков (резидентов РФ) (Корпоративным клиентам)',
                ],
                1 => [
                    'title' => 'Business.Online для&nbsp;банков (резидентов РФ)',
                    'description' => 'Система дистанционного банковского обслуживания (ДБО), основанная на веб-технологиях и используемая UniCredit Group во всех странах Центральной и Восточной Европы.',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/finansovym-institutam/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'tab_title' => 'Интернет банк',
                    'bullets' => [
                    ],
                    'banner_id' => '01985a63-1618-72a4-b4a8-a9724b8f40bc',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/03/2d31925e6888641bcbed797acab19dedebffbce7.webp',
                    'key' => 'translation|ru|019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'original_name' => 'faefbf3a4af6a2f437aa01c88a5605f98ec22215.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/12/03/2d31925e6888641bcbed797acab19dedebffbce7.webp',
                    'key' => 'translation|ru|019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'original_name' => 'faefbf3a4af6a2f437aa01c88a5605f98ec22215.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/12/03/60763eef3eae1dcff0d2eb1811818f13569d5945.webp',
                    'key' => 'translation|ru|019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'original_name' => '21065a69fa7ff279134cfa53799e80e991114008.webp',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/12/03/2d31925e6888641bcbed797acab19dedebffbce7.webp',
                    'key' => 'translation|ru|01985a63-1618-72a4-b4a8-a9724b8f40bc',
                    'original_name' => 'banner-mmb-main-lg.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/12/03/2d31925e6888641bcbed797acab19dedebffbce7.webp',
                    'key' => 'translation|ru|01985a63-1618-72a4-b4a8-a9724b8f40bc',
                    'original_name' => 'banner-mmb-main-lg.webp',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/12/03/60763eef3eae1dcff0d2eb1811818f13569d5945.webp',
                    'key' => 'translation|ru|01985a63-1618-72a4-b4a8-a9724b8f40bc',
                    'original_name' => 'banner-mmb-main-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
