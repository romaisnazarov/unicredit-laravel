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
                    'id' => '019758fb-ae64-7310-8b6d-653671ddd199',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 8,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
                1 => [
                    'id' => '0197596d-41f6-7221-8048-eef30069e38c',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 23,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
                2 => [
                    'id' => '01975969-8b3d-71d2-b216-088b5b3a4696',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 14,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
                3 => [
                    'id' => '01975971-fb94-70b7-83ef-cce32ab91f3d',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 32,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
                4 => [
                    'id' => '0197596d-86e1-71ba-8df5-2ee4e2707445',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 26,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
                5 => [
                    'id' => '01975969-c636-7312-ac6d-6a57f05dd83c',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 17,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
                6 => [
                    'id' => '01975972-32e5-724b-bc79-e6ca45045a0d',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 29,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
                7 => [
                    'id' => '019758fd-1b35-7031-8196-f175ac42c6a3',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 11,
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                    'information_tab_id' => '0195c83c-7a72-7047-b8eb-e66184dcee5f',
                    'template' => null,
                ],
                8 => [
                    'id' => '0197596d-bd88-728e-b6e4-b9125c88e097',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 20,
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
                                'text' => 'Эрих Хампель (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«По итогам 2012 года ЮниКредит Банк продолжает оставаться крупнейшим российским банком с иностранным участием и одним из самых эффективных.»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«2012 год подтвердил сильные позиции ЮниКредит Банка на российском рынке банковских услуг. Чистая прибыль Банка после налогообложения по итогам года достигла 17,48 млрд рублей, что стало новым рекордом Банка за все время его существования.»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '0197596d-86e1-71ba-8df5-2ee4e2707445',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Эрих Хампель (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«По итогам 2011 года ЮниКредит Банк продолжает оставаться крупнейшим российским банком с иностранным участием и одним из самых эффективных. В течение 2011 года Банк успешно увеличил активы, кредитный портфель, а также объем средств, привлеченных от клиентов»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«ЮниКредит Банк по-прежнему является крупнейшим российским банком с иностранным капиталом и одним из самых прибыльных: чистая прибыль после налогообложения по итогам 2011 года достигла 15,79 млрд рублей, что стало рекордным показателем для Банка за все 22 года его работы в России»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '01975972-32e5-724b-bc79-e6ca45045a0d',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                2 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Эрих Хампель (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«2010 год для российских банков стал годом уверенного восстановления после финансового кризиса. В условиях достаточно жесткой конкуренции ЮниКредит Банк в очередной раз подтвердил свое звание одного из самых успешных российских банков, заработав 10,095 млрд рублей чистой прибыли. Это особенно важно, поскольку с точки зрения доходности банковской деятельности 2010 год был не менее сложным, чем 2009-й»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«2010 год стал годом напряженной борьбы за качественных клиентов. И в прошедшем году ЮниКредит Банк успешно использовал свое конкурентное преимущество – долгосрочные отношения с крупнейшими российскими компаниями и высокое качество сервиса»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '01975971-fb94-70b7-83ef-cce32ab91f3d',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                3 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Марко Радиче (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«Благодаря сбалансированной бизнес-модели и качественной клиентской базе Банк не испытал на себе существенного влияния неблагоприятных макроэкономических трендов и достиг основных плановых показателей.»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«К своему 30-летнему юбилею ЮниКредит Банк подошел одним из самых устойчивых и успешных банков России и возглавил рейтинг самых надежных российских банков.»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '019758fb-ae64-7310-8b6d-653671ddd199',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                4 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Эрих Хампель (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«В течение 2017 года банки региона ЦВЕ активно работали над выполнением целей и задач Transform 2019, и ЮниКредит Банк внес важный вклад в общие позитивные результаты»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«Огромный опыт, накопленный за 28 лет работы в России, высокопрофессиональная команда и надежная поддержка со стороны Группы дали нам возможность в 2017 году выполнить намеченные планы, следуя стратегии Группы UniCredit»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '019758fd-1b35-7031-8196-f175ac42c6a3',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                5 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Эрих Хампель (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«В 2016 году ЮниКредит Банк продолжил работать так же эффективно, как и в предыдущие годы, подтверждая свою надежность и приверженность интересам своих клиентов»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«За 27 лет работы на российском рынке мы создали прочнейшую базу для воплощения в жизнь целей Стратегического Плана Группы в России»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '01975969-8b3d-71d2-b216-088b5b3a4696',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                6 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Эрих Хампель (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«В течение года ЮниКредит Банк принимал участие в важнейших проектах Группы UniCredit, направленных на трансформацию нашего бизнеса в соответствии с требованиями времени. Сотрудники российского банка в очередной раз продемонстрировали высокий профессионализм, командный дух и преданность делу»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«В течение 2015 года ЮниКредит Банк уделял ключевое внимание цифровой трансформации своего бизнеса, с тем чтобы соответствовать изменившимся ожиданиям современных клиентов. Мы намерены уделять повышенное внимание диджитализации нашего бизнеса и в будущем»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '01975969-c636-7312-ac6d-6a57f05dd83c',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                7 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Эрих Хампель (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«Россия, как и прежде, остается важным рынком для Группы UniCredit, и достигнутые здесь результаты являются важным вкладом в общие результаты деятельности Группы»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«В непростом для российской экономики и банковского сектора 2014 году ЮниКредит Банк смог гибко адаптироваться к вызовам внешней среды, оптимизировать свою работу и добиться максимальной эффективности как в бизнес-процессах, так и в других сферах деятельности»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '0197596d-bd88-728e-b6e4-b9125c88e097',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                8 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Эрих Хампель (Председатель Наблюдательного совета)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«ЮниКредит Банк в прошедшем году стал одним из самых прибыльных банков Группы в Центральной и Восточной Европе»',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«Рекордному показателю прибыльности способствовал не только рост доходности бизнеса Банка, но также и непрерывная работа по повышению эффективности нашей деятельности, благодаря которой коэффициент отношения затрат к доходам снизился до 26,3%, и это – один из лучших показателей среди российских банков»',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '0197596d-41f6-7221-8048-eef30069e38c',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/26/624760d38c1caa856cbc4b589afbd79c695c89ac.webp',
                    'key' => 'translation|ru|0197596d-86e1-71ba-8df5-2ee4e2707445',
                    'original_name' => 'convertio.in_2198e2efce95a692a37f7bbafe8ea502a8f3d7cd.webp',
                    'group' => 'information_item_xxl',
                ],
                1 => [
                    'path' => '2025/11/26/624760d38c1caa856cbc4b589afbd79c695c89ac.webp',
                    'key' => 'translation|ru|0197596d-86e1-71ba-8df5-2ee4e2707445',
                    'original_name' => 'convertio.in_2198e2efce95a692a37f7bbafe8ea502a8f3d7cd.webp',
                    'group' => 'information_item_lg',
                ],
                2 => [
                    'path' => '2025/11/26/624760d38c1caa856cbc4b589afbd79c695c89ac.webp',
                    'key' => 'translation|ru|0197596d-86e1-71ba-8df5-2ee4e2707445',
                    'original_name' => 'convertio.in_2198e2efce95a692a37f7bbafe8ea502a8f3d7cd.webp',
                    'group' => 'information_item_xs',
                ],
                3 => [
                    'path' => '2025/11/26/9490bf7169e095269af4fa9831a176ac1c3a897f.webp',
                    'key' => 'translation|ru|01975972-32e5-724b-bc79-e6ca45045a0d',
                    'original_name' => 'convertio.in_49b22fa32a040a727a02c9fe1015ef200bfc8a2a.webp',
                    'group' => 'information_item_xxl',
                ],
                4 => [
                    'path' => '2025/11/26/9490bf7169e095269af4fa9831a176ac1c3a897f.webp',
                    'key' => 'translation|ru|01975972-32e5-724b-bc79-e6ca45045a0d',
                    'original_name' => 'convertio.in_49b22fa32a040a727a02c9fe1015ef200bfc8a2a.webp',
                    'group' => 'information_item_lg',
                ],
                5 => [
                    'path' => '2025/11/26/9490bf7169e095269af4fa9831a176ac1c3a897f.webp',
                    'key' => 'translation|ru|01975972-32e5-724b-bc79-e6ca45045a0d',
                    'original_name' => 'convertio.in_49b22fa32a040a727a02c9fe1015ef200bfc8a2a.webp',
                    'group' => 'information_item_xs',
                ],
                6 => [
                    'path' => '2025/11/26/fe33e8615fbc9278383005bb26c6666764085bba.webp',
                    'key' => 'translation|ru|01975971-fb94-70b7-83ef-cce32ab91f3d',
                    'original_name' => 'convertio.in_bdf58f47b89f82b86f9f5fb1836d55915b4cee42.webp',
                    'group' => 'information_item_xxl',
                ],
                7 => [
                    'path' => '2025/11/26/fe33e8615fbc9278383005bb26c6666764085bba.webp',
                    'key' => 'translation|ru|01975971-fb94-70b7-83ef-cce32ab91f3d',
                    'original_name' => 'convertio.in_bdf58f47b89f82b86f9f5fb1836d55915b4cee42.webp',
                    'group' => 'information_item_lg',
                ],
                8 => [
                    'path' => '2025/11/26/fe33e8615fbc9278383005bb26c6666764085bba.webp',
                    'key' => 'translation|ru|01975971-fb94-70b7-83ef-cce32ab91f3d',
                    'original_name' => 'convertio.in_bdf58f47b89f82b86f9f5fb1836d55915b4cee42.webp',
                    'group' => 'information_item_xs',
                ],
                9 => [
                    'path' => '2025/11/26/761e4cb858719782ff1efc477e9ac70110b9cc37.webp',
                    'key' => 'translation|ru|019758fb-ae64-7310-8b6d-653671ddd199',
                    'original_name' => 'eac65ccafa1f0fc4b8180102160f00109eabd832.webp',
                    'group' => 'information_item_xxl',
                ],
                10 => [
                    'path' => '2025/11/26/761e4cb858719782ff1efc477e9ac70110b9cc37.webp',
                    'key' => 'translation|ru|019758fb-ae64-7310-8b6d-653671ddd199',
                    'original_name' => 'eac65ccafa1f0fc4b8180102160f00109eabd832.webp',
                    'group' => 'information_item_lg',
                ],
                11 => [
                    'path' => '2025/11/26/761e4cb858719782ff1efc477e9ac70110b9cc37.webp',
                    'key' => 'translation|ru|019758fb-ae64-7310-8b6d-653671ddd199',
                    'original_name' => 'eac65ccafa1f0fc4b8180102160f00109eabd832.webp',
                    'group' => 'information_item_xs',
                ],
                12 => [
                    'path' => '2025/11/26/8287ad68449b14ae9718561487183908e7e6d489.webp',
                    'key' => 'translation|ru|019758fd-1b35-7031-8196-f175ac42c6a3',
                    'original_name' => 'b4b8b92fe20def80dc7ebdd6dab713b1abe0ee92.webp',
                    'group' => 'information_item_xxl',
                ],
                13 => [
                    'path' => '2025/11/26/8287ad68449b14ae9718561487183908e7e6d489.webp',
                    'key' => 'translation|ru|019758fd-1b35-7031-8196-f175ac42c6a3',
                    'original_name' => 'b4b8b92fe20def80dc7ebdd6dab713b1abe0ee92.webp',
                    'group' => 'information_item_lg',
                ],
                14 => [
                    'path' => '2025/11/26/8287ad68449b14ae9718561487183908e7e6d489.webp',
                    'key' => 'translation|ru|019758fd-1b35-7031-8196-f175ac42c6a3',
                    'original_name' => 'b4b8b92fe20def80dc7ebdd6dab713b1abe0ee92.webp',
                    'group' => 'information_item_xs',
                ],
                15 => [
                    'path' => '2025/11/26/b3902f90442493db9393ff528cd87763174b9246.webp',
                    'key' => 'translation|ru|01975969-8b3d-71d2-b216-088b5b3a4696',
                    'original_name' => 'add4bf0e4f3810e01b71bda6994ce2d1c1be6a7d.webp',
                    'group' => 'information_item_xxl',
                ],
                16 => [
                    'path' => '2025/11/26/b3902f90442493db9393ff528cd87763174b9246.webp',
                    'key' => 'translation|ru|01975969-8b3d-71d2-b216-088b5b3a4696',
                    'original_name' => 'add4bf0e4f3810e01b71bda6994ce2d1c1be6a7d.webp',
                    'group' => 'information_item_lg',
                ],
                17 => [
                    'path' => '2025/11/26/b3902f90442493db9393ff528cd87763174b9246.webp',
                    'key' => 'translation|ru|01975969-8b3d-71d2-b216-088b5b3a4696',
                    'original_name' => 'add4bf0e4f3810e01b71bda6994ce2d1c1be6a7d.webp',
                    'group' => 'information_item_xs',
                ],
                18 => [
                    'path' => '2025/11/26/1e69bf2042be8d70f6b3416d90ace2a2ea564124.webp',
                    'key' => 'translation|ru|01975969-c636-7312-ac6d-6a57f05dd83c',
                    'original_name' => '99c4969f8401a4bf42f4c4e6b03e7dacada558f7.webp',
                    'group' => 'information_item_xxl',
                ],
                19 => [
                    'path' => '2025/11/26/1e69bf2042be8d70f6b3416d90ace2a2ea564124.webp',
                    'key' => 'translation|ru|01975969-c636-7312-ac6d-6a57f05dd83c',
                    'original_name' => '99c4969f8401a4bf42f4c4e6b03e7dacada558f7.webp',
                    'group' => 'information_item_lg',
                ],
                20 => [
                    'path' => '2025/11/26/1e69bf2042be8d70f6b3416d90ace2a2ea564124.webp',
                    'key' => 'translation|ru|01975969-c636-7312-ac6d-6a57f05dd83c',
                    'original_name' => '99c4969f8401a4bf42f4c4e6b03e7dacada558f7.webp',
                    'group' => 'information_item_xs',
                ],
                21 => [
                    'path' => '2025/11/26/53c9c9a26724bf0ee019effd1e086818e21d8e31.webp',
                    'key' => 'translation|ru|0197596d-bd88-728e-b6e4-b9125c88e097',
                    'original_name' => '79d768123e231c6d3c6a90635b52788aac2e107a-_1_.webp',
                    'group' => 'information_item_xxl',
                ],
                22 => [
                    'path' => '2025/11/26/53c9c9a26724bf0ee019effd1e086818e21d8e31.webp',
                    'key' => 'translation|ru|0197596d-bd88-728e-b6e4-b9125c88e097',
                    'original_name' => '79d768123e231c6d3c6a90635b52788aac2e107a-_1_.webp',
                    'group' => 'information_item_lg',
                ],
                23 => [
                    'path' => '2025/11/26/53c9c9a26724bf0ee019effd1e086818e21d8e31.webp',
                    'key' => 'translation|ru|0197596d-bd88-728e-b6e4-b9125c88e097',
                    'original_name' => '79d768123e231c6d3c6a90635b52788aac2e107a-_1_.webp',
                    'group' => 'information_item_xs',
                ],
                24 => [
                    'path' => '2025/11/26/159c537010f17cb4e892aebe831814c6f909d6d6.webp',
                    'key' => 'translation|ru|0197596d-41f6-7221-8048-eef30069e38c',
                    'original_name' => '03eec985269c62635a03f4dd2766d10b7e0c82f4.webp',
                    'group' => 'information_item_xxl',
                ],
                25 => [
                    'path' => '2025/11/26/159c537010f17cb4e892aebe831814c6f909d6d6.webp',
                    'key' => 'translation|ru|0197596d-41f6-7221-8048-eef30069e38c',
                    'original_name' => '03eec985269c62635a03f4dd2766d10b7e0c82f4.webp',
                    'group' => 'information_item_lg',
                ],
                26 => [
                    'path' => '2025/11/26/159c537010f17cb4e892aebe831814c6f909d6d6.webp',
                    'key' => 'translation|ru|0197596d-41f6-7221-8048-eef30069e38c',
                    'original_name' => '03eec985269c62635a03f4dd2766d10b7e0c82f4.webp',
                    'group' => 'information_item_xs',
                ],
            ],
        ];
    }
};
