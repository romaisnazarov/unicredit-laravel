<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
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
                    'id' => '019a9cc6-4abf-73fa-9e58-0106af3bb96e',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov',
                    'menu_type_id' => '0198dd1a-ab92-72a7-935e-10420d89bda7',
                    'parent_id' => '019a9cc5-0737-7387-a8c0-23649edff75b',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '0198dd1f-682e-73e4-9a3e-c90dc05a1f66',
                    'active' => true,
                    'sort' => 200,
                    'url' => '/finansovym-institutam/finansovye-rynki/depozity',
                    'menu_type_id' => '0198dd1b-0cb0-72ca-8ffe-3edfe04f5034',
                    'parent_id' => '0198dd1e-e204-71b2-919c-3913c7a348f8',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '0198dd1f-242d-73b8-968a-54b8da943d14',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/finansovym-institutam/finansovye-rynki/operatsii-na-valyutnom-i-protsentnom-rynkah',
                    'menu_type_id' => '0198dd1b-0cb0-72ca-8ffe-3edfe04f5034',
                    'parent_id' => '0198dd1e-e204-71b2-919c-3913c7a348f8',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                3 => [
                    'id' => '019a9cc7-7e1f-700d-bd8f-ba7e968e58b7',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/finansovym-institutam/tranzaktsionnyy-biznes/trade-export-finance',
                    'menu_type_id' => '0198dd1a-ab92-72a7-935e-10420d89bda7',
                    'parent_id' => '019a9cc5-0737-7387-a8c0-23649edff75b',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                4 => [
                    'id' => '019a9ccb-3948-72d1-a848-2d46fcb186bc',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/finansovym-institutam/finansovye-rynki/brokerskie-uslugi',
                    'menu_type_id' => '0198dd1b-0cb0-72ca-8ffe-3edfe04f5034',
                    'parent_id' => '0198dd1e-e204-71b2-919c-3913c7a348f8',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Расчётно-кассовое обслуживание',
                    'locale' => 'ru',
                    'menu_id' => '019a9cc6-4abf-73fa-9e58-0106af3bb96e',
                ],
                1 => [
                    'title' => 'Торговое и экспортное финансирование',
                    'locale' => 'ru',
                    'menu_id' => '019a9cc7-7e1f-700d-bd8f-ba7e968e58b7',
                ],
                2 => [
                    'title' => 'Операции на валютном и процентном рынках',
                    'locale' => 'ru',
                    'menu_id' => '0198dd1f-242d-73b8-968a-54b8da943d14',
                ],
                3 => [
                    'title' => 'Депозиты',
                    'locale' => 'ru',
                    'menu_id' => '0198dd1f-682e-73e4-9a3e-c90dc05a1f66',
                ],
                4 => [
                    'title' => 'Брокерские услуги',
                    'locale' => 'ru',
                    'menu_id' => '019a9ccb-3948-72d1-a848-2d46fcb186bc',
                ],
            ],
        ];
    }
};
