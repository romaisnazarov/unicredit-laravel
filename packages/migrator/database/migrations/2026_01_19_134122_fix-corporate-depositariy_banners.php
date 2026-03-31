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
                    'id' => '019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '0198c756-7a03-7057-8beb-4f790cca8485',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Депозитарий <br class=\'d-none d-block@xs\'>и ЭДО<br>  для корпоративных клиентов',
                    'bullets' => [
                    ],
                    'banner_id' => '0198c756-7a03-7057-8beb-4f790cca8485',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Депозитарий и ЭДО  для корпоративных клиентов',
                ],
                1 => [
                    'title' => 'Наполняю мир искусством',
                    'description' => 'Мир Supreme: особые условия посещения одного из крупнейших мировых музеев — ГМИИ им А.С. Пушкина в Москве',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/private-banking/karty/bankovskie-karty/mir-supreme-debetovaya-karta-dlya-privilegirovannyh-klientov/#97390874',
                    'bullets' => [
                    ],
                    'banner_id' => '019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2026/01/15/c70deed4312eba26707e7c37c45186a03b4bd0aa.webp',
                    'key' => 'translation|ru|0198c756-7a03-7057-8beb-4f790cca8485',
                    'original_name' => 'corporate-depositori-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2026/01/15/6b3994d1a0ed628aa4d6ada939eceb9fb992ccce.webp',
                    'key' => 'translation|ru|0198c756-7a03-7057-8beb-4f790cca8485',
                    'original_name' => 'corporate-depositori-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2026/01/15/cb532c47389312233921d60268a1739bb271ae7f.webp',
                    'key' => 'translation|ru|0198c756-7a03-7057-8beb-4f790cca8485',
                    'original_name' => 'corporate-depositori-xs.webp',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2026/01/15/27546f00f878de4977ce5c885c6de5c890d89061.webp',
                    'key' => 'translation|ru|019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'original_name' => '5ca089d9cac73e797f81731c897892549df941d1_469.webp',
                    'group' => 'banner_xs',
                ],
                4 => [
                    'path' => '2026/01/15/814891069d2af892e870e42e370d1acf002c1bb4.webp',
                    'key' => 'translation|ru|019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'original_name' => 'a1ba585dba859adce3fcbea5015598766b949108_934.webp',
                    'group' => 'banner_xxl',
                ],
                5 => [
                    'path' => '2026/01/15/d9100961a7b8433f91e5650271de780b450a722c.webp',
                    'key' => 'translation|ru|019812f5-9358-71fb-bbe3-f8d17dcbac18',
                    'original_name' => 'af715bb597356265d2eb504a4c92960191ca71ee_790.webp',
                    'group' => 'banner_lg',
                ],
            ],
        ];
    }
};
