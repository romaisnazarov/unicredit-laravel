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
                    'id' => '0199b977-2b6a-72db-9289-e497a53b72da',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                2 => [
                    'id' => '0199b977-2aa0-70c9-9379-bf0935d2b8d2',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                3 => [
                    'id' => '0199b977-2a89-73dd-8cc6-52ddc8d51b1c',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                4 => [
                    'id' => '0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                5 => [
                    'id' => '0199b977-2b17-70e5-8570-889ec15aa863',
                    'active' => true,
                    'sort' => 400,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Как погашать<br>потребительский кредит?',
                    'description' => 'Гасите кредит без комиссии онлайн, в&nbsp;банкоматах и отделениях',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/zaemschikam/kak-pogashat-kredit',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b977-2b6a-72db-9289-e497a53b72da',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Автокредит',
                    'description' => 'Станьте владельцем автомобиля уже сегодня –<br>автокредит на лучших условиях!',
                    'button_caption' => 'Перейти',
                    'button_link' => '/zaemschikam/avtokredit',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b977-2aa0-70c9-9379-bf0935d2b8d2',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                2 => [
                    'title' => 'Ипотека',
                    'description' => 'Возьмите ипотеку со ставкой от 20%<br>и отпразднуйте новоселье вместе с нами',
                    'button_caption' => 'Перейти',
                    'button_link' => '/zaemschikam/ipoteka',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b977-2a89-73dd-8cc6-52ddc8d51b1c',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                3 => [
                    'title' => 'Ресктруктуризация кредита',
                    'description' => 'Легче дышать с новыми условиями: реструктуризация<br>вашего кредита!',
                    'button_caption' => 'Перейти',
                    'button_link' => '/zaemschikam/restrukturizatsiya-kredita',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                4 => [
                    'title' => 'Помощь по&nbsp;действующему<br>кредиту',
                    'button_caption' => 'Подробнее',
                    'button_link' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b977-2b17-70e5-8570-889ec15aa863',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                5 => [
                    'title' => 'Получите дополнительную<br>выгоду с картой Cash&Back',
                    'description' => 'до 7% кэшбэк рублями',
                    'button_caption' => 'Узнать больше',
                    'button_link' => '/#',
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
                    'path' => '2025/11/21/a939b825319e50cc3b2049d3b50725b85debeb1d.webp',
                    'key' => 'translation|ru|0199b977-2b6a-72db-9289-e497a53b72da',
                    'original_name' => 'pay-credit-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/f1bff4822da7f2615167a58c08b80c066aa76565.webp',
                    'key' => 'translation|ru|0199b977-2b6a-72db-9289-e497a53b72da',
                    'original_name' => 'pay-credit-xs.webp',
                    'group' => 'banner_xs',
                ],
                2 => [
                    'path' => '2025/11/21/0b08fa314f7b60f16393e922870657a23e37eb18.webp',
                    'key' => 'translation|ru|0199b977-2b6a-72db-9289-e497a53b72da',
                    'original_name' => 'pay-credit-lg.webp',
                    'group' => 'banner_lg',
                ],
                3 => [
                    'path' => '2025/11/21/af41598bd10669d60c2907c58b3fa1aa46f352ea.webp',
                    'key' => 'translation|ru|0199b977-2aa0-70c9-9379-bf0935d2b8d2',
                    'original_name' => 'car-credit-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/11/21/4e865fe925fda7fed28e62ba0a947991b5a439c2.webp',
                    'key' => 'translation|ru|0199b977-2aa0-70c9-9379-bf0935d2b8d2',
                    'original_name' => 'car-credit-xs.webp',
                    'group' => 'banner_xs',
                ],
                5 => [
                    'path' => '2025/11/21/e7357d2134ba349bf01dbca4e1b24a367cb7891e.webp',
                    'key' => 'translation|ru|0199b977-2aa0-70c9-9379-bf0935d2b8d2',
                    'original_name' => 'car-credit-lg.webp',
                    'group' => 'banner_lg',
                ],
                6 => [
                    'path' => '2025/11/21/00a810198e3c9db97db51b72e96a7fbe86737cdf.webp',
                    'key' => 'translation|ru|0199b977-2a89-73dd-8cc6-52ddc8d51b1c',
                    'original_name' => 'family-credit-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                7 => [
                    'path' => '2025/11/21/09c833dc96856dd3015fc527923d90f02430d27e.webp',
                    'key' => 'translation|ru|0199b977-2a89-73dd-8cc6-52ddc8d51b1c',
                    'original_name' => 'family-credit-lg.webp',
                    'group' => 'banner_lg',
                ],
                8 => [
                    'path' => '2025/11/21/0bc83cfbcf728ded0da92d554ddb6c52d1a9d65a.webp',
                    'key' => 'translation|ru|0199b977-2a89-73dd-8cc6-52ddc8d51b1c',
                    'original_name' => 'family-credit-xs.webp',
                    'group' => 'banner_xs',
                ],
                9 => [
                    'path' => '2025/11/21/6eefb1f30adc3c14749b7fc7b24dc2947bbf93b2.webp',
                    'key' => 'translation|ru|0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'original_name' => 'cubes-credit-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                10 => [
                    'path' => '2025/11/21/0cfcbf1231261e335ba15016251ebea5506a1c96.webp',
                    'key' => 'translation|ru|0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'original_name' => 'cubes-credit-lg.webp',
                    'group' => 'banner_lg',
                ],
                11 => [
                    'path' => '2025/11/21/7f9d4afe9e9566eade8f45b1b5cf2d1705aae55c.webp',
                    'key' => 'translation|ru|0199b977-2a6b-715f-a383-7c1e2123d4cf',
                    'original_name' => 'cubes-credit-xs.webp',
                    'group' => 'banner_xs',
                ],
                12 => [
                    'path' => '2025/11/21/8480cb7dc873ec3a8f1c62ff7fe33156749ed975.webp',
                    'key' => 'translation|ru|0199b977-2b17-70e5-8570-889ec15aa863',
                    'original_name' => 'wallet-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                13 => [
                    'path' => '2025/11/21/de6092abeb2eecfc958df984c3ad514213e6f48b.webp',
                    'key' => 'translation|ru|0199b977-2b17-70e5-8570-889ec15aa863',
                    'original_name' => 'wallet-lg.webp',
                    'group' => 'banner_lg',
                ],
                14 => [
                    'path' => '2025/11/21/9233d2f84f77d6ab59cdab00445525d250fdb1c4.webp',
                    'key' => 'translation|ru|0199b977-2b17-70e5-8570-889ec15aa863',
                    'original_name' => 'wallet-xs.webp',
                    'group' => 'banner_xs',
                ],
                15 => [
                    'path' => '2025/11/21/ed01ac30a4443f391adbff1e81f3aed279ebe85d.webp',
                    'key' => 'translation|ru|0199b977-2b54-7064-8742-2458db293181',
                    'original_name' => 'benefit-card-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                16 => [
                    'path' => '2025/11/21/d3edd281f15f95c9febfd3f556ec1ba8b876e7bd.webp',
                    'key' => 'translation|ru|0199b977-2b54-7064-8742-2458db293181',
                    'original_name' => 'benefit-card-lg.webp',
                    'group' => 'banner_lg',
                ],
                17 => [
                    'path' => '2025/11/21/a9ac9956d15610593bc03d2400b501207e6238e7.webp',
                    'key' => 'translation|ru|0199b977-2b54-7064-8742-2458db293181',
                    'original_name' => 'benefit-card-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
