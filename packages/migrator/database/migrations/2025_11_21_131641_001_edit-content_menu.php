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
                    'id' => '0198ea8c-5fd3-7312-aa00-897c4352c0f7',
                    'active' => true,
                    'sort' => 200,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/raschety-v-rublyah-i-inostrannoy-valyute',
                    'menu_type_id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                1 => [
                    'id' => '0198ea8c-3283-726f-87a4-d243956ed51c',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/otkrytie-i-vedenie-scheta',
                    'menu_type_id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                2 => [
                    'id' => '0198ea8c-83d6-712f-8f2b-83b251dfc6f2',
                    'active' => true,
                    'sort' => 300,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/valyutnyy-kontrol',
                    'menu_type_id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                3 => [
                    'id' => '0198ea8c-ae72-7331-a2e5-d627989b94af',
                    'active' => true,
                    'sort' => 400,
                    'url' => 'korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/spetsial-nye-bankovskie-scheta-dlya-korporativnyh-klientov',
                    'menu_type_id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                4 => [
                    'id' => '0198ea8c-cb2b-7344-95bd-406ee16edf6c',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/vypiski-i-otchyoty',
                    'menu_type_id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                5 => [
                    'id' => '0198ea8c-eb8a-73ee-8101-7ff8497c8e7b',
                    'active' => true,
                    'sort' => 600,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/zalogovyy-schyot',
                    'menu_type_id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Открытие и ведение счета',
                    'locale' => 'ru',
                    'menu_id' => '0198ea8c-3283-726f-87a4-d243956ed51c',
                ],
                1 => [
                    'title' => 'Расчеты в рублях и валюте',
                    'locale' => 'ru',
                    'menu_id' => '0198ea8c-5fd3-7312-aa00-897c4352c0f7',
                ],
                2 => [
                    'title' => 'Валютный контроль',
                    'locale' => 'ru',
                    'menu_id' => '0198ea8c-83d6-712f-8f2b-83b251dfc6f2',
                ],
                3 => [
                    'title' => 'Специальные банковские счета',
                    'locale' => 'ru',
                    'menu_id' => '0198ea8c-ae72-7331-a2e5-d627989b94af',
                ],
                4 => [
                    'title' => 'Выписки и отчеты',
                    'locale' => 'ru',
                    'menu_id' => '0198ea8c-cb2b-7344-95bd-406ee16edf6c',
                ],
                5 => [
                    'title' => 'Залоговый счет',
                    'locale' => 'ru',
                    'menu_id' => '0198ea8c-eb8a-73ee-8101-7ff8497c8e7b',
                ],
            ],
        ];
    }
};
