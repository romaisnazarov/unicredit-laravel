<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramCategoryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramCategoryMigration::class)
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
                    'id' => '9e2d8d8b-0dc3-4612-9bf4-91cdf77314c4',
                    'active' => true,
                    'sort' => 111,
                ],
                1 => [
                    'id' => '9e2d8df4-07f0-453c-b117-34c8d2bc0211',
                    'active' => true,
                    'sort' => 222,
                ],
                2 => [
                    'id' => '9e3367f2-f56d-4d24-a174-7d7c2492917f',
                    'active' => true,
                    'sort' => 300,
                ],
                3 => [
                    'id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                    'active' => true,
                    'sort' => 500,
                ],
                4 => [
                    'id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                    'active' => true,
                    'sort' => 500,
                ],
                5 => [
                    'id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                    'active' => true,
                    'sort' => 500,
                ],
                6 => [
                    'id' => '9e4c0624-e77f-42ef-aa58-8f30463b2bfd',
                    'active' => true,
                    'sort' => 500,
                ],
                7 => [
                    'id' => '9e4bd8ce-67ed-4868-bff3-e267f75ee237',
                    'active' => true,
                    'sort' => 500,
                ],
                8 => [
                    'id' => '9e4e161b-6a03-4012-8ef0-df582e88ab13',
                    'active' => true,
                    'sort' => 500,
                ],
                9 => [
                    'id' => '9e5171c5-05bd-4bda-b9bc-3b49557bf73c',
                    'active' => true,
                    'sort' => 500,
                ],
                10 => [
                    'id' => '9e5006d4-7e36-4635-86ae-1f97494d566b',
                    'active' => true,
                    'sort' => 500,
                ],
                11 => [
                    'id' => '9e51eae8-c8bf-4963-881f-805448a654b8',
                    'active' => true,
                    'sort' => 500,
                ],
                12 => [
                    'id' => '9e51fde5-e33f-44f6-8515-46d1054b7db7',
                    'active' => true,
                    'sort' => 500,
                ],
                13 => [
                    'id' => '9e521c1a-7beb-4781-b593-1eee694046d3',
                    'active' => true,
                    'sort' => 500,
                ],
                14 => [
                    'id' => '9e681008-3183-4ced-979d-00e07759c07d',
                    'active' => true,
                    'sort' => 500,
                ],
                15 => [
                    'id' => '01980a3c-64de-72ff-8342-959c216216b8',
                    'active' => true,
                    'sort' => 500,
                ],
                16 => [
                    'id' => '01981d29-fc5a-73ff-a220-7f3b9643f124',
                    'active' => true,
                    'sort' => 500,
                ],
                17 => [
                    'id' => '01997ba7-2bb7-7218-ae3a-156f2f6da53f',
                    'active' => true,
                    'sort' => 500,
                ],
                18 => [
                    'id' => '019980b8-65df-71a8-95dd-ed3e3afcba49',
                    'active' => true,
                    'sort' => 500,
                ],
                19 => [
                    'id' => '0199b950-354a-71e3-984d-dd4cc3afc454',
                    'active' => true,
                    'sort' => 222,
                ],
                20 => [
                    'id' => '0199b95a-536f-7055-b0fd-b76f58ce3d6d',
                    'active' => true,
                    'sort' => 500,
                ],
                21 => [
                    'id' => '0199b95e-fa2a-7027-a3bb-2961d473d462',
                    'active' => true,
                    'sort' => 500,
                ],
                22 => [
                    'id' => '0199b95e-facd-7311-b52a-6b32f20b1737',
                    'active' => true,
                    'sort' => 500,
                ],
                23 => [
                    'id' => '0199b960-b448-72df-a55f-28976104843f',
                    'active' => true,
                    'sort' => 500,
                ],
                24 => [
                    'id' => '0199b962-c271-71b7-a128-8351def4e37a',
                    'active' => true,
                    'sort' => 500,
                ],
                25 => [
                    'id' => '0199b96f-ca95-7062-8663-ef09bcff20a7',
                    'active' => true,
                    'sort' => 111,
                ],
                26 => [
                    'id' => '0199b982-9f6a-73d4-8145-13b7b3b9e62b',
                    'active' => true,
                    'sort' => 300,
                ],
                27 => [
                    'id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                    'active' => true,
                    'sort' => 500,
                ],
                28 => [
                    'id' => '0199ba02-2395-72c0-acc0-66a03420af14',
                    'active' => true,
                    'sort' => 500,
                ],
                29 => [
                    'id' => '0199be85-90a3-7042-80b7-9bab7afc72b1',
                    'active' => true,
                    'sort' => 500,
                ],
                30 => [
                    'id' => '0199c881-ceda-731c-844d-ce73fb23af65',
                    'active' => true,
                    'sort' => 500,
                ],
                31 => [
                    'id' => '019898f8-11ae-7158-8394-711c6891143e',
                    'active' => true,
                    'sort' => 500,
                ],
                32 => [
                    'id' => '0199f981-0937-7181-ac50-3b48e8ea8269',
                    'active' => true,
                    'sort' => 500,
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 1,
                    'title' => 'Автокредит',
                    'program_categories_id' => '9e2d8d8b-0dc3-4612-9bf4-91cdf77314c4',
                    'locale' => 'ru',
                ],
                1 => [
                    'id' => 2,
                    'title' => 'Программы страхования',
                    'program_categories_id' => '9e2d8df4-07f0-453c-b117-34c8d2bc0211',
                    'locale' => 'ru',
                ],
                2 => [
                    'id' => 3,
                    'title' => 'Ипотечные программы',
                    'program_categories_id' => '9e3367f2-f56d-4d24-a174-7d7c2492917f',
                    'locale' => 'ru',
                ],
                3 => [
                    'id' => 4,
                    'title' => 'Кредитные карты',
                    'program_categories_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                    'locale' => 'ru',
                ],
                4 => [
                    'id' => 5,
                    'title' => 'Credit cards',
                    'program_categories_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                    'locale' => 'en',
                ],
                5 => [
                    'id' => 6,
                    'title' => 'Привилегии c картой EXTRA',
                    'program_categories_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                    'locale' => 'ru',
                ],
                6 => [
                    'id' => 7,
                    'title' => 'Дебетовые карты',
                    'program_categories_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                    'locale' => 'ru',
                ],
                7 => [
                    'id' => 8,
                    'title' => 'О партнере [Семейное страхование]',
                    'program_categories_id' => '9e4c0624-e77f-42ef-aa58-8f30463b2bfd',
                    'locale' => 'ru',
                ],
                8 => [
                    'id' => 9,
                    'title' => 'Лучшее - детям',
                    'program_categories_id' => '9e4bd8ce-67ed-4868-bff3-e267f75ee237',
                    'locale' => 'ru',
                ],
                9 => [
                    'id' => 10,
                    'title' => 'Программы на выбор',
                    'program_categories_id' => '9e4e161b-6a03-4012-8ef0-df582e88ab13',
                    'locale' => 'ru',
                ],
                10 => [
                    'id' => 11,
                    'title' => 'Программы ДМС и Финансовой поддержки',
                    'program_categories_id' => '9e5171c5-05bd-4bda-b9bc-3b49557bf73c',
                    'locale' => 'ru',
                ],
                11 => [
                    'id' => 12,
                    'title' => 'Медицина без границ. Особенности программы',
                    'program_categories_id' => '9e5006d4-7e36-4635-86ae-1f97494d566b',
                    'locale' => 'ru',
                ],
                12 => [
                    'id' => 13,
                    'title' => 'Программы инвестиционного страхования',
                    'program_categories_id' => '9e51eae8-c8bf-4963-881f-805448a654b8',
                    'locale' => 'ru',
                ],
                13 => [
                    'id' => 14,
                    'title' => 'Программы доверительного управления',
                    'program_categories_id' => '9e51fde5-e33f-44f6-8515-46d1054b7db7',
                    'locale' => 'ru',
                ],
                14 => [
                    'id' => 15,
                    'title' => 'О партнере [РЕСО]',
                    'program_categories_id' => '9e521c1a-7beb-4781-b593-1eee694046d3',
                    'locale' => 'ru',
                ],
                15 => [
                    'id' => 16,
                    'title' => 'Банкоматы и терминалы[Дистанционное обслуживание]',
                    'program_categories_id' => '9e681008-3183-4ced-979d-00e07759c07d',
                    'locale' => 'ru',
                ],
                16 => [
                    'id' => 17,
                    'title' => 'Мы предлагаем [Малому бизнесу]',
                    'program_categories_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                    'locale' => 'ru',
                ],
                17 => [
                    'id' => 18,
                    'title' => 'Банковские карты',
                    'program_categories_id' => '01981d29-fc5a-73ff-a220-7f3b9643f124',
                    'locale' => 'ru',
                ],
                18 => [
                    'id' => 20,
                    'title' => 'Условия PRIME',
                    'program_categories_id' => '01997ba7-2bb7-7218-ae3a-156f2f6da53f',
                    'locale' => 'ru',
                ],
                19 => [
                    'id' => 21,
                    'title' => 'Business.Online — видеоинструкции',
                    'program_categories_id' => '019980b8-65df-71a8-95dd-ed3e3afcba49',
                    'locale' => 'ru',
                ],
                20 => [
                    'id' => 22,
                    'title' => 'Программы страхования',
                    'program_categories_id' => '0199b950-354a-71e3-984d-dd4cc3afc454',
                    'locale' => 'ru',
                ],
                21 => [
                    'id' => 23,
                    'title' => 'Лучшее - детям',
                    'program_categories_id' => '0199b95a-536f-7055-b0fd-b76f58ce3d6d',
                    'locale' => 'ru',
                ],
                22 => [
                    'id' => 24,
                    'title' => 'О партнере [Семейное страхование]',
                    'program_categories_id' => '0199b95e-fa2a-7027-a3bb-2961d473d462',
                    'locale' => 'ru',
                ],
                23 => [
                    'id' => 25,
                    'title' => 'Программы ДМС и Финансовой поддержки',
                    'program_categories_id' => '0199b95e-facd-7311-b52a-6b32f20b1737',
                    'locale' => 'ru',
                ],
                24 => [
                    'id' => 26,
                    'title' => 'О партнере [Семейное страхование]',
                    'program_categories_id' => '0199b960-b448-72df-a55f-28976104843f',
                    'locale' => 'ru',
                ],
                25 => [
                    'id' => 27,
                    'title' => 'О партнере [РЕСО]',
                    'program_categories_id' => '0199b962-c271-71b7-a128-8351def4e37a',
                    'locale' => 'ru',
                ],
                26 => [
                    'id' => 28,
                    'title' => 'Автокредит',
                    'program_categories_id' => '0199b96f-ca95-7062-8663-ef09bcff20a7',
                    'locale' => 'ru',
                ],
                27 => [
                    'id' => 29,
                    'title' => 'Ипотечные программы',
                    'program_categories_id' => '0199b982-9f6a-73d4-8145-13b7b3b9e62b',
                    'locale' => 'ru',
                ],
                28 => [
                    'id' => 30,
                    'title' => 'Кредитные карты',
                    'program_categories_id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                    'locale' => 'ru',
                ],
                29 => [
                    'id' => 31,
                    'title' => 'Credit cards',
                    'program_categories_id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                    'locale' => 'en',
                ],
                30 => [
                    'id' => 32,
                    'title' => 'Программы доверительного управления',
                    'program_categories_id' => '0199ba02-2395-72c0-acc0-66a03420af14',
                    'locale' => 'ru',
                ],
                31 => [
                    'id' => 33,
                    'title' => 'Детские карты',
                    'program_categories_id' => '0199be85-90a3-7042-80b7-9bab7afc72b1',
                    'locale' => 'ru',
                ],
                32 => [
                    'id' => 34,
                    'title' => 'Детские карты',
                    'program_categories_id' => '0199c881-ceda-731c-844d-ce73fb23af65',
                    'locale' => 'ru',
                ],
                33 => [
                    'id' => 19,
                    'title' => 'Продукты и услуги',
                    'program_categories_id' => '019898f8-11ae-7158-8394-711c6891143e',
                    'locale' => 'ru',
                ],
                34 => [
                    'id' => 35,
                    'title' => 'qr-code',
                    'program_categories_id' => '0199f981-0937-7181-ac50-3b48e8ea8269',
                    'locale' => 'ru',
                ],
            ],
        ];
    }
};
