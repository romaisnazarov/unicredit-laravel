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
                    'id' => '9e11a893-0c5a-484f-8590-dc6516f061c2',
                    'active' => true,
                    'sort' => 590,
                    'url' => '/servisy/pogashenie-kredita',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'parent_id' => '9e11a818-20a2-413b-baa8-b991942acb69',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '9e11a84f-eae2-4459-b08f-b5ed0d19fd7b',
                    'active' => true,
                    'sort' => 520,
                    'url' => '/zaemschikam/potrebitelskiy-kredit',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'parent_id' => '9e11a818-20a2-413b-baa8-b991942acb69',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '9e11a86b-e94c-49bb-beeb-aea05c77bdda',
                    'active' => true,
                    'sort' => 540,
                    'url' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/kreditniye-kanikuli-353fz',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'parent_id' => '9e11a818-20a2-413b-baa8-b991942acb69',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                3 => [
                    'id' => '9e11a85c-c26f-492b-8387-fc0445b38325',
                    'active' => true,
                    'sort' => 530,
                    'url' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/restrukturizatsiya-kredita',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'parent_id' => '9e11a818-20a2-413b-baa8-b991942acb69',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                4 => [
                    'id' => '9e11a8ac-01d1-4fa1-b594-9542bcd0aec6',
                    'active' => true,
                    'sort' => 570,
                    'url' => '/pomosch-po-deystvuyuschemu-kreditu/insurance',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'parent_id' => '9e11a818-20a2-413b-baa8-b991942acb69',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                5 => [
                    'id' => '9e11a877-c0ac-478e-afd4-c3c984ef2d58',
                    'active' => true,
                    'sort' => 580,
                    'url' => '/zaemschikam/kak-pogashat-kredit',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'parent_id' => '9e11a818-20a2-413b-baa8-b991942acb69',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                6 => [
                    'id' => '9e11a844-f0b4-4cfd-b4f3-d2d1c44e3c81',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/zaemschikam/avtokredit',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'parent_id' => '9e11a818-20a2-413b-baa8-b991942acb69',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Автокредит',
                    'locale' => 'ru',
                    'menu_id' => '9e11a844-f0b4-4cfd-b4f3-d2d1c44e3c81',
                ],
                1 => [
                    'title' => 'Реструктуризация кредита',
                    'locale' => 'ru',
                    'menu_id' => '9e11a85c-c26f-492b-8387-fc0445b38325',
                ],
                2 => [
                    'title' => 'Потребительский кредит',
                    'locale' => 'ru',
                    'menu_id' => '9e11a84f-eae2-4459-b08f-b5ed0d19fd7b',
                ],
                3 => [
                    'title' => 'Кредитные каникулы',
                    'locale' => 'ru',
                    'menu_id' => '9e11a86b-e94c-49bb-beeb-aea05c77bdda',
                ],
                4 => [
                    'title' => 'Погашение кредитов онлайн',
                    'locale' => 'ru',
                    'menu_id' => '9e11a893-0c5a-484f-8590-dc6516f061c2',
                ],
                5 => [
                    'title' => 'Car loan',
                    'locale' => 'en',
                    'menu_id' => '9e11a844-f0b4-4cfd-b4f3-d2d1c44e3c81',
                ],
                6 => [
                    'title' => 'Consumer credit',
                    'locale' => 'en',
                    'menu_id' => '9e11a84f-eae2-4459-b08f-b5ed0d19fd7b',
                ],
                7 => [
                    'title' => 'Loan restructuring',
                    'locale' => 'en',
                    'menu_id' => '9e11a85c-c26f-492b-8387-fc0445b38325',
                ],
                8 => [
                    'title' => 'Credit holidays',
                    'locale' => 'en',
                    'menu_id' => '9e11a86b-e94c-49bb-beeb-aea05c77bdda',
                ],
                9 => [
                    'title' => 'Loan repayment methods',
                    'locale' => 'en',
                    'menu_id' => '9e11a877-c0ac-478e-afd4-c3c984ef2d58',
                ],
                10 => [
                    'title' => 'Repayment of loans online',
                    'locale' => 'en',
                    'menu_id' => '9e11a893-0c5a-484f-8590-dc6516f061c2',
                ],
                11 => [
                    'title' => 'Insurance companies that meet<br class="d-none@md"> Bank requirements',
                    'locale' => 'en',
                    'menu_id' => '9e11a8ac-01d1-4fa1-b594-9542bcd0aec6',
                ],
                12 => [
                    'title' => 'Страховые компании, соответствующие<br class="d-none@md"> требованиям Банка',
                    'locale' => 'ru',
                    'menu_id' => '9e11a8ac-01d1-4fa1-b594-9542bcd0aec6',
                ],
                13 => [
                    'title' => 'Способы погашения кредита',
                    'locale' => 'ru',
                    'menu_id' => '9e11a877-c0ac-478e-afd4-c3c984ef2d58',
                ],
            ],
        ];
    }
};
