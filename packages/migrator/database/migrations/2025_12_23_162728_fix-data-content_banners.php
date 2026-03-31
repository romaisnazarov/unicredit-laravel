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
                    'id' => '0199b977-2b54-7064-8742-2458db293181',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Ресктруктуризация кредита',
                    'description' => 'Легче дышать с новыми условиями: реструктуризация<br>вашего кредита!',
                    'button_caption' => 'Перейти',
                    'button_link' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/restrukturizatsiya-kredita',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Получите дополнительную<br>выгоду с картой Cash&Back',
                    'description' => 'до 7% кэшбэк рублями',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/karty/debetovye-karty/cashback',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b977-2b54-7064-8742-2458db293181',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/22/01bb4c216260e5e183c856a4cb2d0facb5f2a1c4.webp',
                    'key' => 'translation|ru|0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'original_name' => 'cubes-credit-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/12/22/da58b941a252cb4afcdff604e1c8d944532c2aa6.webp',
                    'key' => 'translation|ru|0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'original_name' => 'cubes-credit-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/12/22/7478868342edf0b6db404ac207576c65379212a6.webp',
                    'key' => 'translation|ru|0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'original_name' => 'cubes-credit-xs.webp',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/12/22/ecc716cab86dab16ba0f7c41852764f2d8d4d477.webp',
                    'key' => 'translation|ru|0199b977-2b54-7064-8742-2458db293181',
                    'original_name' => 'benefit-card-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/12/22/61356d2e1c588446fc887ac47ee4368582ca62cb.webp',
                    'key' => 'translation|ru|0199b977-2b54-7064-8742-2458db293181',
                    'original_name' => 'benefit-card-lg.webp',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/12/22/dc854c8fbbd1c32358a96004f43a1fc002227412.webp',
                    'key' => 'translation|ru|0199b977-2b54-7064-8742-2458db293181',
                    'original_name' => 'benefit-card-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
