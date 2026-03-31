<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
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
            'version' => '0.0.1',
            'items' => [
                0 => [
                    'id' => '0199be41-03fe-725d-89e2-568a70fac840',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-03f2-70bb-89e2-2c295fe4a5dc',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Корпоративные финансы',
                    'description' => 'Корпоративные финансы и рынки капитала — полный спектр консультационных услуг',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/korporativnye-finansy',
                        ],
                    ],
                    'offer_id' => '0199be41-03fe-725d-89e2-568a70fac840',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/18/11ab9f784abefc76f6d40ef118bfb5e06aff3b39.webp',
                    'key' => 'translation|ru|0199be41-03fe-725d-89e2-568a70fac840',
                    'original_name' => 'fi-main-page-card-5-lg.webp',
                    'group' => 'offer_lg',
                ],
                1 => [
                    'path' => '2025/11/18/9fc4958f5866f604bb4c6044f7ffa1e36760cb4b.webp',
                    'key' => 'translation|ru|0199be41-03fe-725d-89e2-568a70fac840',
                    'original_name' => 'fi-main-page-card-5-xs.webp',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
