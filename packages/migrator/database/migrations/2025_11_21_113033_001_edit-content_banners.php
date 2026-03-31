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
                    'id' => '019898dd-778c-71bc-aa8b-8ec1396c391a',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Выписки и отчёты',
                    'description' => 'Большой выбор форматов предоставления выписки. Помимо стандартной бумажной выписки, Клиенты могут получать расширенную выписку.',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/korporativnym-klientam/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/vypiski-i-otchyoty',
                    'bullets' => [
                    ],
                    'banner_id' => '019898dd-778c-71bc-aa8b-8ec1396c391a',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/995e49bc0826c918531eea2eb2ccb786cfd0f69d.webp',
                    'key' => 'translation|ru|019898dd-778c-71bc-aa8b-8ec1396c391a',
                    'original_name' => 'card-banner-corporate-rko-1-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/f013838032b83973a56a8e4d64d008e37826153e.webp',
                    'key' => 'translation|ru|019898dd-778c-71bc-aa8b-8ec1396c391a',
                    'original_name' => 'card-banner-corporate-rko-1-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/20/f9a7ef9f33bb268104710d0fdb85f5b790bdf411.webp',
                    'key' => 'translation|ru|019898dd-778c-71bc-aa8b-8ec1396c391a',
                    'original_name' => 'card-banner-corporate-rko-1-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
