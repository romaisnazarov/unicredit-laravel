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
                    'id' => '0198a253-1938-70c1-9cc6-3998bc38fb8d',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Call-центр',
                    'description' => 'Номер телефона тех. поддержки для ЮЛ: <a href=\'tel:+74952587232\'>+7 495 258-72-32</a> / <a href=\'tel:+78007009932\'>8 800 700-99-32</a>, почта: <a href=\'mailto:support@unicredit.ru\'>support@unicredit.ru</a>.  
<br>Часы работы по Москве:  
<br>с 7:00 до 20:00 (пн-чт),  
<br>c 7:00 до 18:45 (пт).',
                    'bullets' => [
                    ],
                    'banner_id' => '0198a253-1938-70c1-9cc6-3998bc38fb8d',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/08/9787008444403f6aa515fc2ae04dfe6a18f3de99.webp',
                    'key' => 'translation|ru|0198a253-1938-70c1-9cc6-3998bc38fb8d',
                    'original_name' => 'corporate-dbo-2-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/12/08/280c56931974977f9082b4bc004eb32e66dddf4b.webp',
                    'key' => 'translation|ru|0198a253-1938-70c1-9cc6-3998bc38fb8d',
                    'original_name' => 'corporate-dbo-2-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/12/08/3262b714cc6ff41e1fbc4b28c56d3921eccd5705.webp',
                    'key' => 'translation|ru|0198a253-1938-70c1-9cc6-3998bc38fb8d',
                    'original_name' => 'corporate-dbo-2-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
