<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsMigration::class)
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
                    'id' => '9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'active' => true,
                    'sort' => 100,
                    'created_at' => '2025-11-10T15:19:42.000000Z',
                    'updated_at' => '2025-11-11T10:08:18.000000Z',
                    'slug' => 'strahovanie-luchshee-detyam',
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Insurance «The best for children!»',
                    'short_description' => 'The insurance program will provide financial support in the event of unforeseen situations during children\'s sports...',
                    'description' => null,
                    'date' => '2024-09-08T21:00:00+03:00',
                    'news_id' => '9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'content' => null,
                    'locale' => 'en',
                ],
                1 => [
                    'title' => 'Страхование «Лучшее — детям!»',
                    'short_description' => 'Программа страхования обеспечит финансовую поддержку при наступлении непредвиденных ситуаций во время занятий спортом детей…',
                    'description' => null,
                    'date' => '2024-09-08T21:00:00+03:00',
                    'news_id' => '9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'content' => [
                        'time' => 1762855696981,
                        'blocks' => [
                            0 => [
                                'id' => 'EoMZPpUKAD',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Ипотека остаётся простым способом решения жилищного вопроса и сейчас самое время им воспользоваться. За последние три года ставки по кредитам на покупку квартир снизились до исторического минимума, а недвижимость в крупных городах России подешевела.  Как не упустить удачный момент, рассказываем в нашей инструкции.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'qIolG6PXOK',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Ипотека только на&nbsp;первый взгляд кажется сложным делом. Если&nbsp;разложить весь процесс на&nbsp;этапы&nbsp;— от&nbsp;оценки своей финансовой состоятельности до&nbsp;налогового вычета из&nbsp;бюджета, — все&nbsp;становится понятным.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => 'primary-k7',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'xOjlTSbR5a',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'uAzmsN_4y2',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;1. Проведите финансовую подготовку',
                                    'level' => 3,
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => '-li5_ugeE7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Львиную долю средств на&nbsp;покупку квартиры в&nbsp;новостройке вы&nbsp;получите в&nbsp;кредит от&nbsp;банка. Но&nbsp;некоторые сопутствующие расходы вам&nbsp;придётся оплатить самостоятельно. Их&nbsp;нужно запланировать заранее.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'lugPffm8hK',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Накопите на&nbsp;первоначальный взнос. Его&nbsp;требуют почти все&nbsp;банки. Минимальная необходимая сумма может быть разной. Например, стартовый взнос в&nbsp;Кубань Кредит банке начинается от&nbsp;10%;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Выделите деньги на&nbsp;ремонт вашей будущей квартиры. Можно сэкономить, если&nbsp;в&nbsp;стоимость квартиры застройщик заранее включит отделку. Значит ипотека покроет&nbsp;её.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Заложите средства на&nbsp;расходы, связанные с&nbsp;покупкой квартиры в&nbsp;ипотеку. Например, на&nbsp;страховку. При&nbsp;покупке квартиры на&nbsp;первичном рынке может пригодиться страхование жизни, а&nbsp;после&nbsp;оформления квартиры в&nbsp;собственность понадобится страхование имущества. Комбинированный договор страхования обычно не&nbsp;превышает 1% от&nbsp;суммы, которую предстоит выплатить.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'IKfBtzQnFn',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => '5qSMhLY444',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;2. Оцените параметры ипотеки',
                                    'level' => 3,
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => 'rdYOmmsVeN',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Оценить, во&nbsp;сколько обойдётся покупка квартиры, и&nbsp;вычислить идеальные для&nbsp;вас&nbsp;параметры ипотеки (это&nbsp;соотношение размера платежа и&nbsp;сроков выплаты) можно в&nbsp;ипотечном калькуляторе. Он&nbsp;поможет вам&nbsp;сориентироваться, но&nbsp;помните, что&nbsp;банки при&nbsp;расчётах руководствуются двумя дополнительными факторами:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => '6AIJlyHUzX',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Ежемесячный доход заёмщика. Платёж будет составлять 45–60% от&nbsp;этой суммы. Даже&nbsp;если&nbsp;клиент утверждает, что&nbsp;готов годами жить на&nbsp;20% от&nbsp;зарплаты, а&nbsp;80% отдавать в&nbsp;счёт погашения кредита, банк вряд&nbsp;ли&nbsp;на&nbsp;это&nbsp;согласится. Высок риск, что&nbsp;при&nbsp;такой модели любая крупная покупка сразу&nbsp;же&nbsp;нарушит график платежей.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Возраст заёмщика. Банки стремятся распланировать график выплат так, чтобы&nbsp;последний платёж был&nbsp;внесён до&nbsp;того, как&nbsp;заёмщику исполнится 65&nbsp;лет.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'HJvgEvcVlg',
                                'type' => 'responsive_image',
                                'data' => [
                                    'images' => [
                                        0 => [
                                            'group' => 'editor_section_xxl',
                                            'hash' => '024e7ff976fc7edb5a2fcd4a28ad90058b370bed',
                                        ],
                                        1 => [
                                            'group' => 'editor_section_lg',
                                            'hash' => 'c9ff287ce3ea54986b370f0ac925fd855d872dc0',
                                        ],
                                        2 => [
                                            'group' => 'editor_section_xs',
                                            'hash' => '23d8d44cae2d1936667f54e4227b6b10f3feada5',
                                        ],
                                    ],
                                    'width' => '',
                                    'height' => '',
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => 'DUCOIuMISk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Объёмы ипотечного кредитования в России',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => 'primary-k7',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            12 => [
                                'id' => 'iaal-HbdBX',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            13 => [
                                'id' => 'lQSshMGTGX',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;3. Выберите способ покупки квартиры',
                                    'level' => 3,
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            14 => [
                                'id' => 'IkFFur0cRj',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Существует два&nbsp;способа приобретения квартиры в&nbsp;новостройках в&nbsp;ипотеку у&nbsp;застройщика:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            15 => [
                                'id' => 'VciIXYlngy',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Существует два&nbsp;способа приобретения квартиры в&nbsp;новостройках в&nbsp;ипотеку у&nbsp;застройщика:',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Договор купли-продажи (ДКП). Он&nbsp;заключается, если&nbsp;квартира уже&nbsp;готова.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            16 => [
                                'id' => 'Uj-JMuObMv',
                                'type' => 'quote',
                                'data' => [
                                    'text' => 'Поиски жилья и&nbsp;переговоры о&nbsp;его&nbsp;покупке иногда могут затянуться. Если&nbsp;есть&nbsp;возможность, лучше заранее получить одобрение заявки на&nbsp;ипотеку. Некоторые банки выдают его&nbsp;на&nbsp;достаточно длительный срок. Например, в&nbsp;Райффайзен банке решение о&nbsp;выдаче ипотеки остаётся актуальным 3&nbsp;месяца.',
                                    'caption' => '',
                                    'alignment' => 'left',
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            17 => [
                                'id' => 'Yqiwjrvzli',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            18 => [
                                'id' => 'bqtBzGS5fA',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;4. Выбор банка-партнёра и&nbsp;оформление ипотеки',
                                    'level' => 3,
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            19 => [
                                'id' => 'Agy6bnB87S',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Составьте список банков и&nbsp;тщательно изучите их&nbsp;условия выдачи ипотеки. На&nbsp;что&nbsp;стоит обратить внимание?',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            20 => [
                                'id' => 'I4hDfAMJW2',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Ставки по&nbsp;ипотеке, которые предлагают банки, и&nbsp;полную стоимость выдаваемых кредитов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Способы погашения кредита. У&nbsp;Кубань Кредит банка, к&nbsp;примеру, есть&nbsp;собственная крупная сеть банкоматов, а&nbsp;также&nbsp;банкоматы партнёров, через&nbsp;которые можно вносить платежи',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Предусматривает&nbsp;ли&nbsp;банк возможность частичного досрочного погашения кредита.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'Как&nbsp;банк подходит к&nbsp;оценке кредитоспособности заёмщика. В&nbsp;Райффайзен банке можно привлекать в&nbsp;качестве созаёмщиков, например, близких родственников, которые не&nbsp;будут значиться собственниками жилья. Банк учитывает даже&nbsp;доходы гражданских супругов и&nbsp;разрешает использовать для&nbsp;первоначального взноса материнский капитал. Все&nbsp;это&nbsp;помогает увеличить размер кредита.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            21 => [
                                'id' => 'UzJ-GrM9IW',
                                'type' => 'custom_table',
                                'data' => [
                                    'rows' => [
                                        0 => [
                                            0 => [
                                                'content' => '<b>Вес слитка</b>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => 'rgb(234, 251, 254)',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            1 => [
                                                'content' => '<b>5</b>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => 'rgb(234, 251, 254)',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            2 => [
                                                'content' => '<b>10</b>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => 'rgb(234, 251, 254)',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            3 => [
                                                'content' => '<b>20</b>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => 'rgb(234, 251, 254)',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            4 => [
                                                'content' => '<b>50</b>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => 'rgb(234, 251, 254)',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            5 => [
                                                'content' => '<b>100</b>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => 'rgb(234, 251, 254)',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                        ],
                                        1 => [
                                            0 => [
                                                'content' => 'Продажа',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            1 => [
                                                'content' => '32 500',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            2 => [
                                                'content' => '64 450',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            3 => [
                                                'content' => ' 	128 645',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            4 => [
                                                'content' => ' 	318 630',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                            5 => [
                                                'content' => ' 	634 285',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                                'textAlign' => 'left',
                                            ],
                                        ],
                                    ],
                                    'colgroup' => [
                                        0 => [
                                            'span' => 1,
                                            'width' => '',
                                        ],
                                        1 => [
                                            'span' => 1,
                                            'width' => '',
                                        ],
                                        2 => [
                                            'span' => 1,
                                            'width' => '',
                                        ],
                                        3 => [
                                            'span' => 1,
                                            'width' => '',
                                        ],
                                        4 => [
                                            'span' => 1,
                                            'width' => '',
                                        ],
                                        5 => [
                                            'span' => 1,
                                            'width' => '',
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            22 => [
                                'id' => 'tiks9ThtBl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'После&nbsp;того&nbsp;как&nbsp;банк-партнёр выбран, необходимо собрать документы для&nbsp;заявки на&nbsp;ипотеку. Базовый набор:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            23 => [
                                'id' => 'MqHBLNTSFh',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Полностью заполненная анкета банка;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Паспорт и&nbsp;СНИЛС;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Справка 2-НДФЛ или&nbsp;справка по&nbsp;форме банка;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'Свидетельство о&nbsp;заключении или&nbsp;расторжении брака;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        4 => [
                                            'content' => 'Трудовая книжка.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            24 => [
                                'id' => 'J1W7ojM312',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            25 => [
                                'id' => 'eEtT_EHprX',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;5. Оформление кредитного договора',
                                    'level' => 3,
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            26 => [
                                'id' => 'OFzYLc78T3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Кредитный договор подписывается после&nbsp;одобрения выбранного клиентом объекта. Можно заранее запросить шаблон, чтобы&nbsp;ознакомиться с&nbsp;условиями и&nbsp;прояснить непонятные вопросы. В&nbsp;чем&nbsp;нужно разобраться заранее?',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            27 => [
                                'id' => 'XrxEZ0473g',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'В&nbsp;финансовых параметрах: размере платежа, кредитной ставке и&nbsp;условиях её&nbsp;изменения. Просмотреть график платежей (это&nbsp;таблица, в&nbsp;которой указано, в&nbsp;какой день месяца и&nbsp;какую сумму необходимо вносить).',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'В&nbsp;условиях по&nbsp;досрочному (как&nbsp;полному, так&nbsp;и&nbsp;частичному) погашению. Они&nbsp;должны быть прописаны в&nbsp;кредитном договоре.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Если&nbsp;вас&nbsp;все&nbsp;устраивает, договор подписывается, и&nbsp;вы&nbsp;можете переходить к&nbsp;следующему этапу.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            28 => [
                                'id' => 'T0mRfncUYb',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            29 => [
                                'id' => 'WyT2fF0vI4',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Шаг&nbsp;№&nbsp;6. Приёмка квартиры',
                                    'level' => 3,
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            30 => [
                                'id' => 'i9W7I4_ge5',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Чаще всего банк сам&nbsp;перечисляет средства на&nbsp;счёт продавца после&nbsp;того, как&nbsp;он&nbsp;направит в&nbsp;банк необходимые документы, и&nbsp;сделка с&nbsp;ним&nbsp;будет завершена. Но&nbsp;договором могут быть предусмотрены другие варианты передачи денег, при&nbsp;которых вам&nbsp;потребуется самостоятельно посетить банк со&nbsp;всеми документами. После&nbsp;этого&nbsp;останется провести ещё&nbsp;одну процедуру&nbsp;— подписать акт&nbsp;приёма-передачи и&nbsp;получить ключи (если&nbsp;новостройка уже&nbsp;построена).',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            31 => [
                                'id' => 'CfBMOTM5Zd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'При&nbsp;сдаче дома покупателю необходимо полностью проверить квартиру и&nbsp;убедиться, что&nbsp;она&nbsp;соответствует тем&nbsp;параметрам, которые изначально были указаны в&nbsp;договоре. Обычно менеджер, который ведёт приёмку, выдаёт покупателю дефектный акт, в&nbsp;который тот&nbsp;может внести все&nbsp;недочёты. После&nbsp;того как&nbsp;недочёты будут исправлены, скорее всего менеджер пригласит вас&nbsp;на&nbsp;повторную приёмку.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/10/ce04e4f07b1528ca68f9123334bb5ae58a52b81b.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-details-banner-xxl.webp',
                    'group' => 'news_detail_xxl',
                ],
                1 => [
                    'path' => '2025/11/10/58375363247baaa9d7a66158c087848dbb8fef63.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-details-banner-lg.webp',
                    'group' => 'news_detail_lg',
                ],
                2 => [
                    'path' => '2025/11/10/32bd6ae43ee6f677df8606db5827bf7b458a3a4b.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-details-banner-xs.webp',
                    'group' => 'news_detail_xs',
                ],
                3 => [
                    'path' => '2025/11/10/bed50a843d788e906f413d7fe8575b1447242878.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-insurance-xxl.webp',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/11/10/53a616ee7e49b744fd7f323f82320dfac9c3e348.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-insurance-lg.webp',
                    'group' => 'news_lg',
                ],
            ],
        ];
    }
};
