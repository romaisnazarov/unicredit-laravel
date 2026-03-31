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
                    'id' => '01985a2e-753b-70cd-80eb-c5ab23b211d4',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/otkrytie-i-vedenie-scheta',
                    'menu_type_id' => '01985a2e-0f0c-7238-8f5c-5f657ebadc8c',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '01985a2e-a21e-7203-a72a-57529e50bf4c',
                    'active' => true,
                    'sort' => 200,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/raschety-v-rublyah-i-inostrannoy-valyute',
                    'menu_type_id' => '01985a2e-0f0c-7238-8f5c-5f657ebadc8c',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '01985a2f-a8ea-73d3-9e9c-72c50c657615',
                    'active' => true,
                    'sort' => 700,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/identifikatsiya-vhodyaschih-platezhey',
                    'menu_type_id' => '01985a2e-0f0c-7238-8f5c-5f657ebadc8c',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                3 => [
                    'id' => '01985a2e-c8f9-73f5-b862-7556047021c1',
                    'active' => true,
                    'sort' => 300,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/valyutnyy-kontrol',
                    'menu_type_id' => '01985a2e-0f0c-7238-8f5c-5f657ebadc8c',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                4 => [
                    'id' => '01985a2f-0189-70b1-9214-ba8a6d46881c',
                    'active' => true,
                    'sort' => 400,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/spetsial-nye-bankovskie-scheta-dlya-korporativnyh-klientov',
                    'menu_type_id' => '01985a2e-0f0c-7238-8f5c-5f657ebadc8c',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                5 => [
                    'id' => '01985a2f-327e-73a2-b455-05dc8125eb26',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/vypiski-i-otchyoty',
                    'menu_type_id' => '01985a2e-0f0c-7238-8f5c-5f657ebadc8c',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                6 => [
                    'id' => '01985a2f-6953-7069-a17a-cf96d71510b9',
                    'active' => true,
                    'sort' => 600,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/zalogovyy-schyot',
                    'menu_type_id' => '01985a2e-0f0c-7238-8f5c-5f657ebadc8c',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Валютный контроль',
                    'locale' => 'ru',
                    'menu_id' => '01985a2e-c8f9-73f5-b862-7556047021c1',
                ],
                1 => [
                    'title' => 'Специальные банковские счета',
                    'locale' => 'ru',
                    'menu_id' => '01985a2f-0189-70b1-9214-ba8a6d46881c',
                ],
                2 => [
                    'title' => 'Выписки и отчеты',
                    'locale' => 'ru',
                    'menu_id' => '01985a2f-327e-73a2-b455-05dc8125eb26',
                ],
                3 => [
                    'title' => 'Залоговый счет',
                    'locale' => 'ru',
                    'menu_id' => '01985a2f-6953-7069-a17a-cf96d71510b9',
                ],
                4 => [
                    'title' => 'Идентификация входящих платежей',
                    'locale' => 'ru',
                    'menu_id' => '01985a2f-a8ea-73d3-9e9c-72c50c657615',
                ],
                5 => [
                    'title' => 'Открытие и ведение счета',
                    'locale' => 'ru',
                    'menu_id' => '01985a2e-753b-70cd-80eb-c5ab23b211d4',
                ],
                6 => [
                    'title' => 'Расчеты в рублях и валюте',
                    'locale' => 'ru',
                    'menu_id' => '01985a2e-a21e-7203-a72a-57529e50bf4c',
                ],
            ],
        ];
    }
};
