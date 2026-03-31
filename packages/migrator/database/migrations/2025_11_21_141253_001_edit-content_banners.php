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
                    'id' => '019898e1-d82a-707d-814a-2d494e8a3364',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '019898dd-778c-71bc-aa8b-8ec1396c391a',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Идентификация входящих платежей',
                    'description' => 'Решение для компаний, деятельность которых связана с обработкой большого количества платежей.',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/identifikatsiya-vhodyaschih-platezhey',
                    'bullets' => [
                    ],
                    'banner_id' => '019898e1-d82a-707d-814a-2d494e8a3364',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Выписки и отчёты',
                    'description' => 'Большой выбор форматов предоставления выписки. Помимо стандартной бумажной выписки, Клиенты могут получать расширенную выписку.',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/vypiski-i-otchyoty',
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
                    'path' => '2025/11/20/bce1eda992d1b33150ecf8ba62ad7eaae91e74f4.webp',
                    'key' => 'translation|ru|019898e1-d82a-707d-814a-2d494e8a3364',
                    'original_name' => 'card-banner-corporate-rko-2-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/9d040c4f9ec75fc501614cb8ae0b6a033e2cef35.webp',
                    'key' => 'translation|ru|019898e1-d82a-707d-814a-2d494e8a3364',
                    'original_name' => 'card-banner-corporate-rko-2-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/20/147d5ca7d2313a8cbd6d95caad9e469d68a19730.webp',
                    'key' => 'translation|ru|019898e1-d82a-707d-814a-2d494e8a3364',
                    'original_name' => 'card-banner-corporate-rko-2-xs.webp',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/11/20/995e49bc0826c918531eea2eb2ccb786cfd0f69d.webp',
                    'key' => 'translation|ru|019898dd-778c-71bc-aa8b-8ec1396c391a',
                    'original_name' => 'card-banner-corporate-rko-1-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/11/20/f013838032b83973a56a8e4d64d008e37826153e.webp',
                    'key' => 'translation|ru|019898dd-778c-71bc-aa8b-8ec1396c391a',
                    'original_name' => 'card-banner-corporate-rko-1-lg.webp',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/11/20/f9a7ef9f33bb268104710d0fdb85f5b790bdf411.webp',
                    'key' => 'translation|ru|019898dd-778c-71bc-aa8b-8ec1396c391a',
                    'original_name' => 'card-banner-corporate-rko-1-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
