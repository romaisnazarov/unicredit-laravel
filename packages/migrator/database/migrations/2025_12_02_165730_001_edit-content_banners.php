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
                    'bullets' => [
                    ],
                    'banner_id' => '019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Business.Online для банков (резидентов РФ) (Корпоративным клиентам)',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/02/faefbf3a4af6a2f437aa01c88a5605f98ec22215.webp',
                    'key' => 'translation|ru|019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'original_name' => 'faefbf3a4af6a2f437aa01c88a5605f98ec22215.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/12/02/faefbf3a4af6a2f437aa01c88a5605f98ec22215.webp',
                    'key' => 'translation|ru|019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'original_name' => 'faefbf3a4af6a2f437aa01c88a5605f98ec22215.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/12/02/21065a69fa7ff279134cfa53799e80e991114008.webp',
                    'key' => 'translation|ru|019adf59-be1a-73fc-94f3-5e26e3020c10',
                    'original_name' => '21065a69fa7ff279134cfa53799e80e991114008.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
