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
                    'id' => '019b12bf-8ba8-7254-b817-0218f2e9b95d',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/o-nas/rekvizity',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '019b12bf-e844-70e6-92f4-615d6d077416',
                    'active' => true,
                    'sort' => 520,
                    'url' => '/o-nas/raskrytie-informatsii',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '019b12c1-6df5-70d3-b3fb-dfb46f1f5f49',
                    'active' => true,
                    'sort' => 530,
                    'url' => '/pravovaya-informatsiya',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                3 => [
                    'id' => '019b12c1-fa02-7252-97b3-f310dc2e6f77',
                    'active' => true,
                    'sort' => 540,
                    'url' => '/informatsiya-o-protsentnyh-stavkah-po-dogovoram-bankovskogo-vklada-s-fizicheskimi-litsami',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                4 => [
                    'id' => '019b12c2-6ab5-7339-9bc3-1d20f6efbf81',
                    'active' => true,
                    'sort' => 550,
                    'url' => '/o-nas/raskrytie-informatsii/raskrytie-informatsii-professionalnym-uchastnikom-rynka-tsennyh-bumag',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                5 => [
                    'id' => '019b12c3-f1c2-719a-9417-3bb57c719744',
                    'active' => true,
                    'sort' => 560,
                    'url' => '/',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                6 => [
                    'id' => '019b12c4-7315-706a-811e-79a0855cc7c1',
                    'active' => true,
                    'sort' => 570,
                    'url' => '/bezopasnost',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                7 => [
                    'id' => '019b12c5-a411-721a-a084-faae885ed03a',
                    'active' => true,
                    'sort' => 580,
                    'url' => '/ofisy-i-bankomaty',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                8 => [
                    'id' => '019b12c6-77aa-7139-be54-6211c3c26109',
                    'active' => true,
                    'sort' => 590,
                    'url' => '/',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                9 => [
                    'id' => '019b12c6-de12-728d-9f47-46cd9defad1e',
                    'active' => true,
                    'sort' => 600,
                    'url' => '/notariusam',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                10 => [
                    'id' => '019b12c9-bbd9-723f-9455-de3184b2330c',
                    'active' => true,
                    'sort' => 610,
                    'url' => '/o-nas/raskrytie-informatsii/soobscheniya-deponentam',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                11 => [
                    'id' => '019b12ca-596f-71e1-809f-67e78a5390de',
                    'active' => true,
                    'sort' => 620,
                    'url' => '/servisy/kursy-valyut',
                    'menu_type_id' => '019b12bc-9048-7190-bcf4-c6610c54c510',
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
                    'title' => 'Реквизиты',
                    'locale' => 'ru',
                    'menu_id' => '019b12bf-8ba8-7254-b817-0218f2e9b95d',
                ],
                1 => [
                    'title' => 'Раскрытие информации',
                    'locale' => 'ru',
                    'menu_id' => '019b12bf-e844-70e6-92f4-615d6d077416',
                ],
                2 => [
                    'title' => 'Правовая информация',
                    'locale' => 'ru',
                    'menu_id' => '019b12c1-6df5-70d3-b3fb-dfb46f1f5f49',
                ],
                3 => [
                    'title' => 'Информация о процентных ставках по договорам банковского вклада с физическими лицами',
                    'locale' => 'ru',
                    'menu_id' => '019b12c1-fa02-7252-97b3-f310dc2e6f77',
                ],
                4 => [
                    'title' => 'Раскрытие информации профессиональным участником рынка ценных бумаг',
                    'locale' => 'ru',
                    'menu_id' => '019b12c2-6ab5-7339-9bc3-1d20f6efbf81',
                ],
                5 => [
                    'title' => 'Безопасность',
                    'locale' => 'ru',
                    'menu_id' => '019b12c4-7315-706a-811e-79a0855cc7c1',
                ],
                6 => [
                    'title' => 'Офисы и банкоматы',
                    'locale' => 'ru',
                    'menu_id' => '019b12c5-a411-721a-a084-faae885ed03a',
                ],
                7 => [
                    'title' => 'Информация о праве на обращение к финансовому уполномоченному',
                    'locale' => 'ru',
                    'menu_id' => '019b12c6-77aa-7139-be54-6211c3c26109',
                ],
                8 => [
                    'title' => 'Нотариусам',
                    'locale' => 'ru',
                    'menu_id' => '019b12c6-de12-728d-9f47-46cd9defad1e',
                ],
                9 => [
                    'title' => 'Сообщения депонентам',
                    'locale' => 'ru',
                    'menu_id' => '019b12c9-bbd9-723f-9455-de3184b2330c',
                ],
                10 => [
                    'title' => 'Курсы валют',
                    'locale' => 'ru',
                    'menu_id' => '019b12ca-596f-71e1-809f-67e78a5390de',
                ],
                11 => [
                    'title' => 'Раскрытие информации на сайте агентства «Интерфакс»',
                    'locale' => 'ru',
                    'menu_id' => '019b12c3-f1c2-719a-9417-3bb57c719744',
                ],
            ],
        ];
    }
};
