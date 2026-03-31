<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuTypeMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuTypeMigration::class)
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
                    'id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'title' => 'Верхнее меню в header',
                    'active' => true,
                    'enable_icons' => true,
                    'enable_cnt_columns' => false,
                ],
                1 => [
                    'id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'title' => 'Нижнее мобильное меню в header',
                    'active' => true,
                    'enable_icons' => true,
                    'enable_cnt_columns' => false,
                ],
                2 => [
                    'id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'title' => 'Информационное меню в футере',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                3 => [
                    'id' => '019a5e76-10ad-7220-b8aa-a382010db1a4',
                    'title' => 'Меню для страницы шаблонов',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => true,
                ],
                4 => [
                    'id' => '9e77dfa6-0acd-4b19-8809-6c1ea55ed26f',
                    'title' => 'секция АО ЮниКредит Банк как эмитент',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                5 => [
                    'id' => '01985641-7859-72fa-9145-4af4d75e213a',
                    'title' => 'Нижнее меню в header - Корпоративным клиентам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                6 => [
                    'id' => '0198566c-3eb2-73c3-b009-dc6121682890',
                    'title' => 'Среднее меню в футере - Корпоративным клиентам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                7 => [
                    'id' => '01985667-6d1d-7216-8fda-0a723789c84a',
                    'title' => 'Левое меню в футере -Корпоративным клиентам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                8 => [
                    'id' => '01985a2e-0f0c-7238-8f5c-5f657ebadc8c',
                    'title' => 'секция Расчетно-кассовое обслуживание для корпоративных клиентов',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                9 => [
                    'id' => '0198a300-6e7b-72bc-8465-2186862921e2',
                    'title' => 'секция Список необходимых документов',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                10 => [
                    'id' => '0198137f-bf03-72e5-a524-79d82314aa0b',
                    'title' => 'Нижнее меню в header - Private banking',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                11 => [
                    'id' => '01961fe9-b5cf-7319-b929-bb5dc1c032a0',
                    'title' => 'Нижнее мобильное меню в header - О нас',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                12 => [
                    'id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'title' => 'Нижнее меню в header - Малому бизнесу',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                13 => [
                    'id' => '0197cbb6-2092-73dd-8703-fe6d17dcc3ab',
                    'title' => 'Левое меню в футере - Малому бизнесу',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                14 => [
                    'id' => '0197cbb6-3ecc-709d-b5a4-99ea93b6f632',
                    'title' => 'Правое меню в футере - Малому бизнесу',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                15 => [
                    'id' => '0197cbb6-659c-7065-b3e4-036eec2f7ca4',
                    'title' => 'Среднее меню в футере - Малому бизнесу',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                16 => [
                    'id' => '0197d07c-512b-72f0-ab0b-574c3cba51fc',
                    'title' => 'Левое меню в футере - О нас',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                17 => [
                    'id' => '0197d07c-6c80-7304-8df2-3833fcdef16b',
                    'title' => 'Правое меню в футере - О нас',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                18 => [
                    'id' => '0197d07c-8a05-73f8-b130-c03175e26a6a',
                    'title' => 'Среднее меню в футере - О нас',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                19 => [
                    'id' => '019812d1-6dc1-700b-b5d5-bff907f9eedb',
                    'title' => 'Правое меню в футере - Private banking',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                20 => [
                    'id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'title' => 'Среднее меню в футере - Private banking',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                21 => [
                    'id' => '0198dd1a-6193-705f-8346-2d9a5b65419b',
                    'title' => 'Правое меню в футере - Финансовым институтам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                22 => [
                    'id' => '0198dd1b-0cb0-72ca-8ffe-3edfe04f5034',
                    'title' => 'Среднее меню в футере - Финансовым институтам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                23 => [
                    'id' => '0198dd1a-ab92-72a7-935e-10420d89bda7',
                    'title' => 'Левое меню в футере - Финансовым институтам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                24 => [
                    'id' => '0199fc94-24ed-72dd-972e-49396ddbbee3',
                    'title' => 'Нижнее меню в футере - Корпоративным клиентам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                25 => [
                    'id' => '019812d1-44eb-7157-8733-8b17b2350719',
                    'title' => 'Левое меню в футере - Private banking',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                26 => [
                    'id' => '9e116992-42e9-4f75-895c-05600468cff6',
                    'title' => 'Нижнее меню в header - Частным клиентам',
                    'active' => true,
                    'enable_icons' => true,
                    'enable_cnt_columns' => true,
                ],
                27 => [
                    'id' => '9e11a595-b342-40af-91e5-11df00c5a007',
                    'title' => 'Правое меню в футере - Частным клиентам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                28 => [
                    'id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'title' => 'Среднее меню в футере - Частным клиентам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                29 => [
                    'id' => '9e11a561-c237-495c-82b0-c0fb38b6529a',
                    'title' => 'Левое меню в футере - Частным клиентам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                30 => [
                    'id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'title' => 'Нижнее меню в футере - Частным клиентам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                31 => [
                    'id' => '0198566f-1cca-708e-afdc-ea83fb8a9595',
                    'title' => 'Правое меню в футере - Корпоративным клиентам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                32 => [
                    'id' => '9e239a5b-ec32-41f1-84f6-4aaf426391e7',
                    'title' => 'Нижнее меню в header - О нас',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                33 => [
                    'id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'title' => 'секция Расчетно-кассовое обслуживание для небанковских фининститутов',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => true,
                ],
                34 => [
                    'id' => '9e15149c-a5c8-4032-beaa-019b103c01b5',
                    'title' => 'секция UniCredit — панъевропейский коммерческий банк',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                35 => [
                    'id' => '01981319-6f61-714d-82ed-073bbaa74838',
                    'title' => 'секция О UniCredit Private Banking Russia',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                36 => [
                    'id' => '9e21706a-4e44-48cd-abfe-8870ff3285d0',
                    'title' => 'секция ЮниКредит Банк является российским банком',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                37 => [
                    'id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'title' => 'секция Группа UniCredit — панъевропейский коммерческий банк',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
                38 => [
                    'id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'title' => 'Нижнее меню в header - Финансовым институтам',
                    'active' => true,
                    'enable_icons' => false,
                    'enable_cnt_columns' => false,
                ],
            ],
        ];
    }
};
