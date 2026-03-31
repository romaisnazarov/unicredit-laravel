<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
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
                    'id' => '0195cc82-3709-72ff-81e1-f2ec5d44874d',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 1,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
                1 => [
                    'id' => '0195cc8b-ec84-7177-af55-2ab608a1a85f',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 5,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Marco Radice (Chairman of the Supervisory Board)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«In 2019, UniCredit Group successfully completed the implementation of the Transform 2019 strategic plan. This achievement was a merit of all the Group’s subdivisions, and the Russian UniCredit Bank played a major role in the weighty contribution of CEE Division to overall excellent results.»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Mikhail Alekseev (Chairman of the Management Board)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«In 2019, the Bank’s net profit amounted to RUB 17.7 billion, while the Bank managed to raise both the return on equity and the return on assets. The success of 2019 allowed the Bank to meet 2020 with a sufficient margin of safety that will help it to survive during challenging periods in the economy.»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '0195cc8b-ec84-7177-af55-2ab608a1a85f',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Марко Радиче (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«В 2019 году Группа UniCredit успешно завершила реализацию стратегического плана Transform 2019. Это достижение — заслуга всех подразделений Группы, и российский ЮниКредит Банк сыграл немалую роль в значимом вкладе Подразделения ЦВЕ в общие отличные результаты.»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«В 2019 году чистая прибыль Банка составила 17,7 миллиарда рублей, при этом Банку удалось улучшить как рентабельность собственных средств, так и рентабельность активов. Достигнутые в 2019 году успехи позволили Банку встретить 2020 год с достаточным запасом прочности, который поможет ему успешно пройти через непростые периоды в экономике.»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '0195cc8b-ec84-7177-af55-2ab608a1a85f',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                2 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Erich Hampel (Chairman of the Supervisory Board)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«Throughout the year, UniCredit Bank took part in the UniCredit Group’s flagship projects aimed at transforming our business to the demands of the present»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Mikhail Alekseev (Chairman of the Management Board)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«During 2015, UniCredit Bank paid particular attention to the digital transformation of its business in order to meet changing expectations of modern customers. We will remain focused on further digitalisation of our business in the future.»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '0195cc82-3709-72ff-81e1-f2ec5d44874d',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                3 => [
                    'data' => [
                        'items' => [
                            2 => [
                                'text' => 'Марко Радиче (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            3 => [
                                'text' => '«Среди российских компаний ЮниКредит Банк одним из первых оперативно отреагировал на требования сложного периода и в течение года, основываясь на подходе Группы UniCredit, принимал решения, опираясь не на даты, а на данные.»',
                                'format' => 'text',
                            ],
                            4 => [
                                'text' => 'Кирилл Жуков-Емельянов (Председатель Правления)',
                                'format' => 'title',
                            ],
                            5 => [
                                'text' => '«От лица Правления я хочу поблагодарить всех сотрудников ЮниКредит Банка за их вклад в результаты деятельности Банка и Группы UniCredit, а также наших клиентов и партнеров, совместно с которыми мы справились с новыми вызовами.»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '0195cc82-3709-72ff-81e1-f2ec5d44874d',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/26/3c6ea1f8950571b0b41ecb6d68206cd387659e61.webp',
                    'key' => 'translation|en|0195cc8b-ec84-7177-af55-2ab608a1a85f',
                    'original_name' => 'annualy-2019.webp',
                    'group' => 'information_item_xxl',
                ],
                1 => [
                    'path' => '2025/11/26/3c6ea1f8950571b0b41ecb6d68206cd387659e61.webp',
                    'key' => 'translation|en|0195cc8b-ec84-7177-af55-2ab608a1a85f',
                    'original_name' => 'annualy-2019.webp',
                    'group' => 'information_item_lg',
                ],
                2 => [
                    'path' => '2025/11/26/3c6ea1f8950571b0b41ecb6d68206cd387659e61.webp',
                    'key' => 'translation|en|0195cc8b-ec84-7177-af55-2ab608a1a85f',
                    'original_name' => 'annualy-2019.webp',
                    'group' => 'information_item_xs',
                ],
                3 => [
                    'path' => '2025/11/26/96614f4af42d5d0e79ee941f1d6fc65c83a17a4e.webp',
                    'key' => 'translation|ru|0195cc8b-ec84-7177-af55-2ab608a1a85f',
                    'original_name' => '32fae890b821c7bbc84e444672d73a7a19465221.webp',
                    'group' => 'information_item_xxl',
                ],
                4 => [
                    'path' => '2025/11/26/96614f4af42d5d0e79ee941f1d6fc65c83a17a4e.webp',
                    'key' => 'translation|ru|0195cc8b-ec84-7177-af55-2ab608a1a85f',
                    'original_name' => '32fae890b821c7bbc84e444672d73a7a19465221.webp',
                    'group' => 'information_item_lg',
                ],
                5 => [
                    'path' => '2025/11/26/96614f4af42d5d0e79ee941f1d6fc65c83a17a4e.webp',
                    'key' => 'translation|ru|0195cc8b-ec84-7177-af55-2ab608a1a85f',
                    'original_name' => '32fae890b821c7bbc84e444672d73a7a19465221.webp',
                    'group' => 'information_item_xs',
                ],
                6 => [
                    'path' => '2025/11/26/d8ff94ebb26b5d15ac01edb26dc50bdb10cfd27f.webp',
                    'key' => 'translation|en|0195cc82-3709-72ff-81e1-f2ec5d44874d',
                    'original_name' => 'annualy-2020.webp',
                    'group' => 'information_item_xxl',
                ],
                7 => [
                    'path' => '2025/11/26/d8ff94ebb26b5d15ac01edb26dc50bdb10cfd27f.webp',
                    'key' => 'translation|en|0195cc82-3709-72ff-81e1-f2ec5d44874d',
                    'original_name' => 'annualy-2020.webp',
                    'group' => 'information_item_lg',
                ],
                8 => [
                    'path' => '2025/11/26/d8ff94ebb26b5d15ac01edb26dc50bdb10cfd27f.webp',
                    'key' => 'translation|en|0195cc82-3709-72ff-81e1-f2ec5d44874d',
                    'original_name' => 'annualy-2020.webp',
                    'group' => 'information_item_xs',
                ],
                9 => [
                    'path' => '2025/11/26/1f304b8db86a5b23973488a1219ca222c1174baa.webp',
                    'key' => 'translation|ru|0195cc82-3709-72ff-81e1-f2ec5d44874d',
                    'original_name' => '735b05c186d8bf81f1eb48239da4d5081d43948f (1).webp',
                    'group' => 'information_item_xxl',
                ],
                10 => [
                    'path' => '2025/11/26/1f304b8db86a5b23973488a1219ca222c1174baa.webp',
                    'key' => 'translation|ru|0195cc82-3709-72ff-81e1-f2ec5d44874d',
                    'original_name' => '735b05c186d8bf81f1eb48239da4d5081d43948f (1).webp',
                    'group' => 'information_item_lg',
                ],
                11 => [
                    'path' => '2025/11/26/1f304b8db86a5b23973488a1219ca222c1174baa.webp',
                    'key' => 'translation|ru|0195cc82-3709-72ff-81e1-f2ec5d44874d',
                    'original_name' => '735b05c186d8bf81f1eb48239da4d5081d43948f (1).webp',
                    'group' => 'information_item_xs',
                ],
            ],
        ];
    }
};
