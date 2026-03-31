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
                    'id' => '019b12e4-4994-715b-bf42-f1436b426cda',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/o-nas/novosti/',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '019b12e5-2cbf-7219-b2cc-5204bb7db18f',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/o-nas/rekvizity',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '019b12e6-335f-711f-83e9-2d941dc23943',
                    'active' => true,
                    'sort' => 520,
                    'url' => '/o-nas/raskrytie-informatsii/',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                3 => [
                    'id' => '019b12e6-b318-7271-8950-995e06622c39',
                    'active' => true,
                    'sort' => 530,
                    'url' => '/pravovaya-informatsiya/',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                4 => [
                    'id' => '019b12e7-c10b-7246-a15b-32513cf17145',
                    'active' => true,
                    'sort' => 540,
                    'url' => '/informatsiya-o-protsentnyh-stavkah-po-dogovoram-bankovskogo-vklada-s-fizicheskimi-litsami',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                5 => [
                    'id' => '019b12e8-7f5f-71ee-937c-21b17e6afb71',
                    'active' => true,
                    'sort' => 550,
                    'url' => '/o-nas/raskrytie-informatsii/raskrytie-informatsii-professionalnym-uchastnikom-rynka-tsennyh-bumag/',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                6 => [
                    'id' => '019b12e9-0769-70b5-8b20-830babda27cd',
                    'active' => true,
                    'sort' => 560,
                    'url' => '/',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                7 => [
                    'id' => '019b12eb-2bcb-73f2-9447-bf7b38af9824',
                    'active' => true,
                    'sort' => 570,
                    'url' => '/bezopasnost/',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                8 => [
                    'id' => '019b12eb-9996-73fa-be02-77b1183d240d',
                    'active' => true,
                    'sort' => 580,
                    'url' => '/ofisy-i-bankomaty/',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                9 => [
                    'id' => '019b12ec-56e4-730e-962b-c4e3b963c4e0',
                    'active' => true,
                    'sort' => 590,
                    'url' => '/',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                10 => [
                    'id' => '019b12ed-0eb0-73f3-a6b1-979818109310',
                    'active' => true,
                    'sort' => 600,
                    'url' => '/notariusam',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                11 => [
                    'id' => '019b12ed-b18d-7095-944e-ec624b3355de',
                    'active' => true,
                    'sort' => 610,
                    'url' => '/o-nas/raskrytie-informatsii/soobscheniya-deponentam',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                12 => [
                    'id' => '019b12ee-8b91-7260-b110-74b6e164a9ae',
                    'active' => true,
                    'sort' => 620,
                    'url' => '/servisy/kursy-valyut',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                13 => [
                    'id' => '019b12f1-9e3a-7252-9812-f2e3d8f540fd',
                    'active' => true,
                    'sort' => 630,
                    'url' => '/kontakty/#9d0708c2',
                    'menu_type_id' => '019b12e0-5dcf-703d-b8a8-ccb91db1dfcc',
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
                    'title' => 'Новости',
                    'locale' => 'ru',
                    'menu_id' => '019b12e4-4994-715b-bf42-f1436b426cda',
                ],
                1 => [
                    'title' => 'Реквизиты',
                    'locale' => 'ru',
                    'menu_id' => '019b12e5-2cbf-7219-b2cc-5204bb7db18f',
                ],
                2 => [
                    'title' => 'Раскрытие информации',
                    'locale' => 'ru',
                    'menu_id' => '019b12e6-335f-711f-83e9-2d941dc23943',
                ],
                3 => [
                    'title' => 'Правовая информация',
                    'locale' => 'ru',
                    'menu_id' => '019b12e6-b318-7271-8950-995e06622c39',
                ],
                4 => [
                    'title' => 'Информация о процентных ставках по договорам банковского вклада с физическими лицами',
                    'locale' => 'ru',
                    'menu_id' => '019b12e7-c10b-7246-a15b-32513cf17145',
                ],
                5 => [
                    'title' => 'Раскрытие информации профессиональным участником рынка ценных бумаг',
                    'locale' => 'ru',
                    'menu_id' => '019b12e8-7f5f-71ee-937c-21b17e6afb71',
                ],
                6 => [
                    'title' => 'Раскрытие информации на сайте агентства «Интерфакс»',
                    'locale' => 'ru',
                    'menu_id' => '019b12e9-0769-70b5-8b20-830babda27cd',
                ],
                7 => [
                    'title' => 'Безопасность',
                    'locale' => 'ru',
                    'menu_id' => '019b12eb-2bcb-73f2-9447-bf7b38af9824',
                ],
                8 => [
                    'title' => 'Офисы и банкоматы',
                    'locale' => 'ru',
                    'menu_id' => '019b12eb-9996-73fa-be02-77b1183d240d',
                ],
                9 => [
                    'title' => 'Информация о праве на обращение к финансовому уполномоченному',
                    'locale' => 'ru',
                    'menu_id' => '019b12ec-56e4-730e-962b-c4e3b963c4e0',
                ],
                10 => [
                    'title' => 'Нотариусам',
                    'locale' => 'ru',
                    'menu_id' => '019b12ed-0eb0-73f3-a6b1-979818109310',
                ],
                11 => [
                    'title' => 'Сообщения депонентам',
                    'locale' => 'ru',
                    'menu_id' => '019b12ed-b18d-7095-944e-ec624b3355de',
                ],
                12 => [
                    'title' => 'Курсы валют',
                    'locale' => 'ru',
                    'menu_id' => '019b12ee-8b91-7260-b110-74b6e164a9ae',
                ],
                13 => [
                    'title' => 'Контакты для юрлиц',
                    'locale' => 'ru',
                    'menu_id' => '019b12f1-9e3a-7252-9812-f2e3d8f540fd',
                ],
            ],
        ];
    }
};
