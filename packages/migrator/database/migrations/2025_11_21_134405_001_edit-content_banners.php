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
                    'id' => '01985698-05e1-73d9-9652-ec75d9aababd',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Стираем границы для вашего бизнеса',
                    'description' => 'Обслуживание внешнеэкономической деятельности: широкий набор услуг по обслуживанию внешнеэкономической деятельности и гибкий подход к потребностям клиента',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/valyutnyy-kontrol',
                    'bullets' => [
                    ],
                    'banner_id' => '01985698-05e1-73d9-9652-ec75d9aababd',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/3f03285215a31c7df5ee23e54be55cc122f829db.webp',
                    'key' => 'translation|ru|01985698-05e1-73d9-9652-ec75d9aababd',
                    'original_name' => 'corporate-slider-1-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/e73e8955ffb2540c9cdfc2bed03ec697d0ac90c4.webp',
                    'key' => 'translation|ru|01985698-05e1-73d9-9652-ec75d9aababd',
                    'original_name' => 'corporate-slider-1-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/20/f493eb0ac7ffc5079adec184ead233c5dadf21d2.webp',
                    'key' => 'translation|ru|01985698-05e1-73d9-9652-ec75d9aababd',
                    'original_name' => 'corporate-slider-1-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
