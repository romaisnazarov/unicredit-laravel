<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabMigration::class)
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
                    'id' => '019a1647-ff01-725b-8177-8749406aa9e3',
                    'template' => null,
                ],
                1 => [
                    'id' => '019a1648-e475-718a-bd4e-6d31e121f375',
                    'template' => null,
                ],
                2 => [
                    'id' => '019a166e-8ea7-73b9-a972-0b1ae6b8afa0',
                    'template' => null,
                ],
                3 => [
                    'id' => '019a167b-33a7-71fa-8b41-cb4500127dae',
                    'template' => null,
                ],
                4 => [
                    'id' => '019a167b-c31f-703e-9a48-b308016b897f',
                    'template' => null,
                ],
                5 => [
                    'id' => '019a167c-1ecf-7122-9333-97bd1d7a6027',
                    'template' => null,
                ],
                6 => [
                    'id' => '019a167c-a47a-7240-8699-074e3e03aecf',
                    'template' => null,
                ],
                7 => [
                    'id' => '019a167c-ec52-713f-8052-6ebc55238023',
                    'template' => null,
                ],
                8 => [
                    'id' => '019a167d-2ff4-7377-9c97-7cc783f26b1c',
                    'template' => null,
                ],
                9 => [
                    'id' => '019a167d-6be3-714b-b168-9c8e3975c97d',
                    'template' => null,
                ],
                10 => [
                    'id' => '019a167e-0260-71c3-b4fb-bbb64f67993f',
                    'template' => null,
                ],
                11 => [
                    'id' => '019a167e-7125-72aa-a4e8-f2dfe9ed4010',
                    'template' => null,
                ],
                12 => [
                    'id' => '019a168d-80e2-7148-a09f-40e1ad2ddf74',
                    'template' => null,
                ],
                13 => [
                    'id' => '019a168d-d0ca-7012-8bba-f6b61ddad5e6',
                    'template' => null,
                ],
                14 => [
                    'id' => '019a168e-0fd7-7317-843b-24c4534e9073',
                    'template' => null,
                ],
                15 => [
                    'id' => '019a168e-5186-71cd-b9f5-f8d3515f004a',
                    'template' => null,
                ],
                16 => [
                    'id' => '019a168e-870a-7350-8da1-87b1ba0f974e',
                    'template' => null,
                ],
                17 => [
                    'id' => '019a168e-e2a6-732a-9e29-78b2a43676ac',
                    'template' => null,
                ],
                18 => [
                    'id' => '019a1690-01d0-7042-b4bf-61c3c69c93ef',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Офисы',
                    'information_tab_id' => '019a1647-ff01-725b-8177-8749406aa9e3',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                1 => [
                    'title' => 'Офисы',
                    'information_tab_id' => '019a1647-ff01-725b-8177-8749406aa9e3',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                2 => [
                    'title' => 'Погашение кредитов',
                    'information_tab_id' => '019a1648-e475-718a-bd4e-6d31e121f375',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                3 => [
                    'title' => 'Погашение кредитов',
                    'information_tab_id' => '019a1648-e475-718a-bd4e-6d31e121f375',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                4 => [
                    'title' => 'МОСКВА',
                    'information_tab_id' => '019a166e-8ea7-73b9-a972-0b1ae6b8afa0',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                5 => [
                    'title' => 'МОСКВА',
                    'information_tab_id' => '019a166e-8ea7-73b9-a972-0b1ae6b8afa0',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                6 => [
                    'title' => 'ЕКАТЕРИНБУРГ',
                    'information_tab_id' => '019a167b-33a7-71fa-8b41-cb4500127dae',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                7 => [
                    'title' => 'ЕКАТЕРИНБУРГ',
                    'information_tab_id' => '019a167b-33a7-71fa-8b41-cb4500127dae',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                8 => [
                    'title' => 'КАЛУГА',
                    'information_tab_id' => '019a167b-c31f-703e-9a48-b308016b897f',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                9 => [
                    'title' => 'КАЛУГА',
                    'information_tab_id' => '019a167b-c31f-703e-9a48-b308016b897f',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                10 => [
                    'title' => 'КЕМЕРОВО',
                    'information_tab_id' => '019a167c-1ecf-7122-9333-97bd1d7a6027',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                11 => [
                    'title' => 'КЕМЕРОВО',
                    'information_tab_id' => '019a167c-1ecf-7122-9333-97bd1d7a6027',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                12 => [
                    'title' => 'НИЖНИЙ НОВГОРОД',
                    'information_tab_id' => '019a167c-a47a-7240-8699-074e3e03aecf',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                13 => [
                    'title' => 'НИЖНИЙ НОВГОРОД',
                    'information_tab_id' => '019a167c-a47a-7240-8699-074e3e03aecf',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                14 => [
                    'title' => 'НОВОСИБИРСК',
                    'information_tab_id' => '019a167c-ec52-713f-8052-6ebc55238023',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                15 => [
                    'title' => 'НОВОСИБИРСК',
                    'information_tab_id' => '019a167c-ec52-713f-8052-6ebc55238023',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                16 => [
                    'title' => 'РОСТОВ-НА-ДОНУ',
                    'information_tab_id' => '019a167d-2ff4-7377-9c97-7cc783f26b1c',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                17 => [
                    'title' => 'РОСТОВ-НА-ДОНУ',
                    'information_tab_id' => '019a167d-2ff4-7377-9c97-7cc783f26b1c',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                18 => [
                    'title' => 'САНКТ-ПЕТЕРБУРГ',
                    'information_tab_id' => '019a167d-6be3-714b-b168-9c8e3975c97d',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                19 => [
                    'title' => 'САНКТ-ПЕТЕРБУРГ',
                    'information_tab_id' => '019a167d-6be3-714b-b168-9c8e3975c97d',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                20 => [
                    'title' => 'УФА',
                    'information_tab_id' => '019a167e-0260-71c3-b4fb-bbb64f67993f',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                21 => [
                    'title' => 'УФА',
                    'information_tab_id' => '019a167e-0260-71c3-b4fb-bbb64f67993f',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                22 => [
                    'title' => 'ЧЕЛЯБИНСК',
                    'information_tab_id' => '019a167e-7125-72aa-a4e8-f2dfe9ed4010',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                23 => [
                    'title' => 'ЧЕЛЯБИНСК',
                    'information_tab_id' => '019a167e-7125-72aa-a4e8-f2dfe9ed4010',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                24 => [
                    'title' => 'ВОЛГОГРАД',
                    'information_tab_id' => '019a168d-80e2-7148-a09f-40e1ad2ddf74',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                25 => [
                    'title' => 'ВОЛГОГРАД',
                    'information_tab_id' => '019a168d-80e2-7148-a09f-40e1ad2ddf74',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                26 => [
                    'title' => 'ВОРОНЕЖ',
                    'information_tab_id' => '019a168d-d0ca-7012-8bba-f6b61ddad5e6',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                27 => [
                    'title' => 'ВОРОНЕЖ',
                    'information_tab_id' => '019a168d-d0ca-7012-8bba-f6b61ddad5e6',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                28 => [
                    'title' => 'КРАСНОДАР',
                    'information_tab_id' => '019a168e-0fd7-7317-843b-24c4534e9073',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                29 => [
                    'title' => 'КРАСНОДАР',
                    'information_tab_id' => '019a168e-0fd7-7317-843b-24c4534e9073',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                30 => [
                    'title' => 'ПЕРМЬ',
                    'information_tab_id' => '019a168e-5186-71cd-b9f5-f8d3515f004a',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                31 => [
                    'title' => 'ПЕРМЬ',
                    'information_tab_id' => '019a168e-5186-71cd-b9f5-f8d3515f004a',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                32 => [
                    'title' => 'САМАРА',
                    'information_tab_id' => '019a168e-870a-7350-8da1-87b1ba0f974e',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                33 => [
                    'title' => 'САМАРА',
                    'information_tab_id' => '019a168e-870a-7350-8da1-87b1ba0f974e',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                34 => [
                    'title' => 'СТАВРОПОЛЬ',
                    'information_tab_id' => '019a168e-e2a6-732a-9e29-78b2a43676ac',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                35 => [
                    'title' => 'СТАВРОПОЛЬ',
                    'information_tab_id' => '019a168e-e2a6-732a-9e29-78b2a43676ac',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
                36 => [
                    'title' => 'ОБЩИЙ СПИСОК АДРЕСОВ БЕСПЛАТНОГО ПОГАШЕНИЯ КРЕДИТОВ В РЕГИОНАХ',
                    'information_tab_id' => '019a1690-01d0-7042-b4bf-61c3c69c93ef',
                    'locale' => 'ru',
                    'subtitle' => null,
                ],
                37 => [
                    'title' => 'ОБЩИЙ СПИСОК АДРЕСОВ БЕСПЛАТНОГО ПОГАШЕНИЯ КРЕДИТОВ В РЕГИОНАХ',
                    'information_tab_id' => '019a1690-01d0-7042-b4bf-61c3c69c93ef',
                    'locale' => 'en',
                    'subtitle' => null,
                ],
            ],
        ];
    }
};
