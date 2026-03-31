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
                    'id' => '9e216dca-0900-45fb-979d-1ef15925f579',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '0198e1a4-5a18-7303-a99b-289e2d0f56e8',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Генеральная лицензия  № 1 Банка России',
                    'description' => '#date#',
                    'bullets' => [
                    ],
                    'banner_id' => '9e216dca-0900-45fb-979d-1ef15925f579',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Финансовым институтам',
                    'description' => 'Комплексное взаимодействие с финансовыми учреждениями',
                    'bullets' => [
                    ],
                    'banner_id' => '0198e1a4-5a18-7303-a99b-289e2d0f56e8',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/09/16/afc1860769301b2216f1454c3657062d13b198be.jpeg',
                    'key' => 'translation|ru|9e216dca-0900-45fb-979d-1ef15925f579',
                    'original_name' => 'оценка.jpeg',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/09/16/afc1860769301b2216f1454c3657062d13b198be.jpeg',
                    'key' => 'translation|ru|9e216dca-0900-45fb-979d-1ef15925f579',
                    'original_name' => 'оценка.jpeg',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/09/16/afc1860769301b2216f1454c3657062d13b198be.jpeg',
                    'key' => 'translation|ru|9e216dca-0900-45fb-979d-1ef15925f579',
                    'original_name' => 'оценка.jpeg',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/09/16/fb12a350ed5119dcc3353d7426ece371aac905fc.webp',
                    'key' => 'translation|ru|0198e1a4-5a18-7303-a99b-289e2d0f56e8',
                    'original_name' => 'banner-fi-main-page-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/09/16/881f49d4d3d0950d9b6b0d3db13f4496e2f2bc95.webp',
                    'key' => 'translation|ru|0198e1a4-5a18-7303-a99b-289e2d0f56e8',
                    'original_name' => 'banner-fi-main-page-lg.webp',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/09/16/d3ef63627f98c4fdf738de16968c681eed14ad13.webp',
                    'key' => 'translation|ru|0198e1a4-5a18-7303-a99b-289e2d0f56e8',
                    'original_name' => 'banner-fi-main-page-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
