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
                    'id' => '019a969d-38c0-7157-aa90-f0e7cab647f9',
                    'active' => true,
                    'sort' => 500,
                    'url' => null,
                    'menu_type_id' => '019812d1-6dc1-700b-b5d5-bff907f9eedb',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => false,
                    'is_bold' => true,
                ],
                1 => [
                    'id' => '019a969f-e578-714b-a630-05800fc44f47',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/private-banking/strahovanie',
                    'menu_type_id' => '019812d1-6dc1-700b-b5d5-bff907f9eedb',
                    'parent_id' => '019a969d-38c0-7157-aa90-f0e7cab647f9',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                2 => [
                    'id' => '019a96a0-cdef-72ad-9046-d33ed7b80904',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => false,
                    'is_bold' => true,
                ],
                3 => [
                    'id' => '019a96a8-a5a0-7019-9177-b7832f5e97d0',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/private-banking/raschetno-kassovoe-obsluzhivanie',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'parent_id' => '019a96a0-cdef-72ad-9046-d33ed7b80904',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                4 => [
                    'id' => '019a96ae-5a97-7388-ac31-db7b68782ae2',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/private-banking/bankovskie-karty',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'parent_id' => '019a96a0-cdef-72ad-9046-d33ed7b80904',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                5 => [
                    'id' => '019a96af-1cb0-73b3-a044-8f926596a3ff',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/private-banking/sberezheniya-i-depozity',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'parent_id' => '019a96a0-cdef-72ad-9046-d33ed7b80904',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                6 => [
                    'id' => '0199e75b-1448-70a5-9132-49a622f507b4',
                    'active' => false,
                    'sort' => 300,
                    'url' => '/{locale}/private-banking/meropriyatiya-i-partnery/',
                    'menu_type_id' => '019812d1-44eb-7157-8733-8b17b2350719',
                    'parent_id' => '019812d3-2fa1-7164-a167-c0d54518efe3',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                7 => [
                    'id' => '0199e76d-9cdf-72ef-b203-4e2871d8c601',
                    'active' => false,
                    'sort' => 300,
                    'url' => '/{locale}/private-banking/investirovanie/',
                    'menu_type_id' => '019812d1-6dc1-700b-b5d5-bff907f9eedb',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                8 => [
                    'id' => '0199e764-3411-70a9-8514-43c6a9a7eece',
                    'active' => false,
                    'sort' => 200,
                    'url' => '/{locale}/private-banking/kreditnaya-karta-dlya-privilegirovannyh-klientov/',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'parent_id' => '0199e762-b3f9-7026-9c62-5617b54586eb',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                9 => [
                    'id' => '0199e762-b3f9-7026-9c62-5617b54586eb',
                    'active' => false,
                    'sort' => 200,
                    'url' => '#',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => false,
                    'is_bold' => true,
                ],
                10 => [
                    'id' => '0199e763-7e2c-72f5-bdda-8de4bfc6a2af',
                    'active' => false,
                    'sort' => 100,
                    'url' => '/{locale}/private-banking/mir-supreme-debetovaya-karta-dlya-privilegirovannyh-klientov/',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'parent_id' => '0199e762-b3f9-7026-9c62-5617b54586eb',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                11 => [
                    'id' => '0199e75b-a96a-73a0-8bf3-2aece24ac024',
                    'active' => false,
                    'sort' => 400,
                    'url' => '/{locale}/private-banking/nagrady/',
                    'menu_type_id' => '019812d1-44eb-7157-8733-8b17b2350719',
                    'parent_id' => '019812d3-2fa1-7164-a167-c0d54518efe3',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                12 => [
                    'id' => '0199e758-d4ef-7317-8c1e-f80e2e90c117',
                    'active' => false,
                    'sort' => 200,
                    'url' => '/{locale}/private-banking/mezhdunarodnaya-set/',
                    'menu_type_id' => '019812d1-44eb-7157-8733-8b17b2350719',
                    'parent_id' => '019812d3-2fa1-7164-a167-c0d54518efe3',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                13 => [
                    'id' => '019812dd-f088-7368-aa08-85eca01ed86b',
                    'active' => false,
                    'sort' => 20,
                    'url' => '/{locale}/private-banking/finansirovanie/',
                    'menu_type_id' => '019812d1-6dc1-700b-b5d5-bff907f9eedb',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                14 => [
                    'id' => '0199e76e-3735-738e-af47-c04db5ec52cd',
                    'active' => false,
                    'sort' => 400,
                    'url' => '/{locale}/private-banking/strahovanie/',
                    'menu_type_id' => '019812d1-6dc1-700b-b5d5-bff907f9eedb',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                15 => [
                    'id' => '019812da-6dc9-7184-9265-e9912896a3f9',
                    'active' => false,
                    'sort' => 100,
                    'url' => '/private-banking/raschetno-kassovoe-obsluzhivanie/',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                16 => [
                    'id' => '019812dd-6d7c-70f8-bc9a-fec0710bfdfe',
                    'active' => false,
                    'sort' => 10,
                    'url' => '/{locale}/private-banking/sberezheniya-i-depozity/',
                    'menu_type_id' => '019812d1-6dc1-700b-b5d5-bff907f9eedb',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Финансирование',
                    'locale' => 'ru',
                    'menu_id' => '019812dd-f088-7368-aa08-85eca01ed86b',
                ],
                1 => [
                    'title' => 'Сбережения и депозиты',
                    'locale' => 'ru',
                    'menu_id' => '019812dd-6d7c-70f8-bc9a-fec0710bfdfe',
                ],
                2 => [
                    'title' => 'Инвестирование',
                    'locale' => 'ru',
                    'menu_id' => '0199e76d-9cdf-72ef-b203-4e2871d8c601',
                ],
                3 => [
                    'title' => 'Страхование',
                    'locale' => 'ru',
                    'menu_id' => '0199e76e-3735-738e-af47-c04db5ec52cd',
                ],
                4 => [
                    'title' => 'Планирование и защита',
                    'locale' => 'ru',
                    'menu_id' => '019a969d-38c0-7157-aa90-f0e7cab647f9',
                ],
                5 => [
                    'title' => 'Решения в области страхования',
                    'locale' => 'ru',
                    'menu_id' => '019a969f-e578-714b-a630-05800fc44f47',
                ],
                6 => [
                    'title' => 'Банковские услуги',
                    'locale' => 'ru',
                    'menu_id' => '019a96a0-cdef-72ad-9046-d33ed7b80904',
                ],
                7 => [
                    'title' => 'Расчётно-кассовое обслуживание',
                    'locale' => 'ru',
                    'menu_id' => '019a96a8-a5a0-7019-9177-b7832f5e97d0',
                ],
                8 => [
                    'title' => 'Дебетовая карта Mir Supreme',
                    'locale' => 'ru',
                    'menu_id' => '0199e763-7e2c-72f5-bdda-8de4bfc6a2af',
                ],
                9 => [
                    'title' => 'Банковские карты',
                    'locale' => 'ru',
                    'menu_id' => '019a96ae-5a97-7388-ac31-db7b68782ae2',
                ],
                10 => [
                    'title' => 'Расчётно-кассовое обслуживание',
                    'locale' => 'ru',
                    'menu_id' => '019812da-6dc9-7184-9265-e9912896a3f9',
                ],
                11 => [
                    'title' => 'Кредитная карта для привилегированных клиентов',
                    'locale' => 'ru',
                    'menu_id' => '0199e764-3411-70a9-8514-43c6a9a7eece',
                ],
                12 => [
                    'title' => 'Банковские карты',
                    'locale' => 'ru',
                    'menu_id' => '0199e762-b3f9-7026-9c62-5617b54586eb',
                ],
                13 => [
                    'title' => 'Сбережения и депозиты',
                    'locale' => 'ru',
                    'menu_id' => '019a96af-1cb0-73b3-a044-8f926596a3ff',
                ],
                14 => [
                    'title' => 'Международная сеть',
                    'locale' => 'ru',
                    'menu_id' => '0199e758-d4ef-7317-8c1e-f80e2e90c117',
                ],
                15 => [
                    'title' => 'Мероприятия и партнеры',
                    'locale' => 'ru',
                    'menu_id' => '0199e75b-1448-70a5-9132-49a622f507b4',
                ],
                16 => [
                    'title' => 'Награды',
                    'locale' => 'ru',
                    'menu_id' => '0199e75b-a96a-73a0-8bf3-2aece24ac024',
                ],
            ],
        ];
    }
};
