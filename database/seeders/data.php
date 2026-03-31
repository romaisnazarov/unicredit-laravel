<?php

declare(strict_types=1);
return [
    'site_types' => [
        'personal' => [
            'm' => [
                'id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                'code' => 'personal',
                'sort' => 100,
                'active' => true,
            ],
            't' => [
                [
                    'title' => 'Частным клиентам',
                    'locale' => 'ru',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256'
                ],
                [
                    'title' => 'Personal clients',
                    'locale' => 'en',
                    'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256'
                ]
            ]
        ],
        'business' => [
            'm' => [
                'id' => '9dd6f962-2206-47ad-82d5-ccc99597744d',
                'code' => 'business',
                'sort' => 200,
                'active' => true,
            ],
            't' => [
                [
                    'title' => 'Малому бизнесу',
                    'locale' => 'ru',
                    'site_section_type_id' => '9dd6f962-2206-47ad-82d5-ccc99597744d'
                ],
                [
                    'title' => 'For small businesses',
                    'locale' => 'en',
                    'site_section_type_id' => '9dd6f962-2206-47ad-82d5-ccc99597744d'
                ]
            ]
        ],
        'corporate' => [
            'm' => [
                'id' => '87b78660-d8af-42c1-8d19-8834c0987a8b',
                'code' => 'corporate',
                'sort' => 200,
                'active' => true,
            ],
            't' => [
                [
                    'title' => 'Корпоративным клиентам',
                    'locale' => 'ru',
                    'site_section_type_id' => '87b78660-d8af-42c1-8d19-8834c0987a8b'
                ],
                [
                    'title' => 'For corporate clients',
                    'locale' => 'en',
                    'site_section_type_id' => '87b78660-d8af-42c1-8d19-8834c0987a8b'
                ]
            ]
        ],
        'private' => [
            'm' => [
                'id' => '885c8c1f-6970-4d87-96d1-4cb053091829',
                'code' => 'private',
                'sort' => 200,
                'active' => true,
            ],
            't' => [
                [
                    'title' => 'Private banking',
                    'locale' => 'ru',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829'
                ],
                [
                    'title' => 'Private banking',
                    'locale' => 'en',
                    'site_section_type_id' => '885c8c1f-6970-4d87-96d1-4cb053091829'
                ]
            ]
        ]
    ],
    'pages' => [
        'items' => [
            [
                'id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c',
                'active' => true,
                'sort' => 500,
                'url_pattern' => '#',//will replace /
                'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                'search_index' => true,
                'children' => [
                    [
                        'id' => '35253bcc-a22e-49dc-b51f-b09539a5a53d',
                        'active' => true,
                        'sort' => 500,
                        'url_pattern' => 'press-center',
                        'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                        'search_index' => true,
                        'children' => [
                            [
                                'id' => '8ca38757-6a84-4923-8bb2-4851fe35b326',
                                'active' => true,
                                'sort' => 500,
                                'url_pattern' => '{press-center-code}',
                                'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                                'search_index' => true,
                                'children' => [

                                ]
                            ]
                        ]
                    ],
                    [
                        'id' => 'cfb89489-c51d-4555-aa45-8fa5248c42ab',
                        'active' => true,
                        'sort' => 500,
                        'url_pattern' => 'about',
                        'site_section_type_id' => 'bf291314-09d9-47ac-aa68-a203759f6256',
                        'search_index' => true,
                        'children' => [

                        ]
                    ]
                ]
            ]
        ],
        'translations' => [
            [
                'title' => 'Главная страница',
                'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c',
                'locale' => 'ru',
            ],
            [
                'title' => 'Main page',
                'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c',
                'locale' => 'en',
            ],

            [
                'title' => 'Пресс центр',
                'page_builder_id' => '35253bcc-a22e-49dc-b51f-b09539a5a53d',
                'locale' => 'ru',
            ],
            [
                'title' => 'Press center',
                'page_builder_id' => '35253bcc-a22e-49dc-b51f-b09539a5a53d',
                'locale' => 'en',
            ],

            [
                'title' => 'Пресс центр: {title}',
                'page_builder_id' => '8ca38757-6a84-4923-8bb2-4851fe35b326',
                'locale' => 'ru',
            ],
            [
                'title' => 'Press center: {title}',
                'page_builder_id' => '8ca38757-6a84-4923-8bb2-4851fe35b326',
                'locale' => 'en',
            ],

            [
                'title' => 'О компании',
                'page_builder_id' => 'cfb89489-c51d-4555-aa45-8fa5248c42ab',
                'locale' => 'ru',
            ],
            [
                'title' => 'About',
                'page_builder_id' => 'cfb89489-c51d-4555-aa45-8fa5248c42ab',
                'locale' => 'en',
            ],
        ]
    ],
    'sections' => [
        'items' => [
            [
                'id' => '9df9925c-8df1-4574-9f9f-c061b6ce5766',
                'sort' => -999,
                'type' => 'header:base',
                'active' => true,
                'is_header' => true,
                'search_index' => false,
                'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c',
            ],
            1 =>
                [
                    'id' => '9df99264-952f-45a3-97e7-43c13178e16f',
                    'sort' => 999,
                    'type' => 'footer:base',
                    'active' => true,
                    'is_header' => false,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c'
                ],
            2 =>
                [
                    'id' => '9df9926c-e29a-497a-a1ce-bd6a7e9af174',
                    'sort' => 0,
                    'type' => 'banner-list',
                    'active' => true,
                    'is_header' => null,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c'
                ],
            3 =>
                [
                    'id' => '9df99274-9e19-40bf-af04-a2d2c6626aed',
                    'sort' => 1,
                    'type' => 'offer-tab',
                    'active' => true,
                    'is_header' => null,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c'
                ],
            4 =>
                [
                    'id' => '9df99530-cc5c-4699-9bfd-b6f3ad3647c2',
                    'sort' => 2,
                    'type' => 'news-list',
                    'active' => true,
                    'is_header' => null,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c'
                ],
            5 =>
                [
                    'id' => '9df99699-0edc-42d0-818c-91641b49131e',
                    'sort' => 3,
                    'type' => 'banner-tabs',
                    'active' => true,
                    'is_header' => null,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c'
                ],
            6 =>
                [
                    'id' => '9df9984e-a2de-46c8-8f1e-4a1686f1b8ce',
                    'sort' => 4,
                    'type' => 'exchange-rate-service',
                    'active' => true,
                    'is_header' => null,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c'
                ],
            7 =>
                [
                    'id' => '9df99a2f-0d81-48af-9553-e38e8357d181',
                    'sort' => 5,
                    'type' => 'calculate',
                    'active' => true,
                    'is_header' => null,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c',
                ],
            8 =>
                [
                    'id' => '9df99c2b-a693-427c-b336-539fc87eb883',
                    'sort' => 500,
                    'type' => 'about',
                    'active' => true,
                    'is_header' => null,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c',
                ],
            9 =>
                [
                    'id' => '9df99d71-03ae-4128-83e2-4373f76474dd',
                    'sort' => 500,
                    'type' => 'search',
                    'active' => true,
                    'is_header' => null,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c',
                ],
            10 =>
                [
                    'id' => '9df99f32-c81e-4043-bd0f-2726dc60422e',
                    'sort' => 500,
                    'type' => 'image-fullscreen',
                    'active' => true,
                    'is_header' => null,
                    'search_index' => false,
                    'page_builder_id' => 'dc950d4b-a485-4f00-a3b7-a7bb11b3660c',
                ]
        ],
        'translations' => [
            [
                'title' => 'header:base',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'ru',
                'section_id' => '9df9925c-8df1-4574-9f9f-c061b6ce5766',
            ],
            [
                'title' => 'header:base',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'en',
                'section_id' => '9df9925c-8df1-4574-9f9f-c061b6ce5766',
            ],

            [
                'title' => 'Баннеры на главной',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'ru',
                'section_id' => '9df9926c-e29a-497a-a1ce-bd6a7e9af174',
            ],
            [
                'title' => 'Main page banners',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'en',
                'section_id' => '9df9926c-e29a-497a-a1ce-bd6a7e9af174',
            ],

            [
                'title' => 'Лучшее для вас',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'ru',
                'section_id' => '9df99274-9e19-40bf-af04-a2d2c6626aed',
            ],
            [
                'title' => 'Better for you',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'en',
                'section_id' => '9df99274-9e19-40bf-af04-a2d2c6626aed',
            ],

            [
                'title' => 'footer:base',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'ru',
                'section_id' => '9df99264-952f-45a3-97e7-43c13178e16f',
            ],
            [
                'title' => 'footer:base',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'en',
                'section_id' => '9df99264-952f-45a3-97e7-43c13178e16f',
            ],

            [
                'title' => 'Пресс-центр',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'ru',
                'section_id' => '9df99530-cc5c-4699-9bfd-b6f3ad3647c2',
            ],
            [
                'title' => 'Press center',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'en',
                'section_id' => '9df99530-cc5c-4699-9bfd-b6f3ad3647c2',
            ],

            [
                'title' => 'Баннеры с табами',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'ru',
                'section_id' => '9df99699-0edc-42d0-818c-91641b49131e',
            ],
            [
                'title' => 'Banners with tabs',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'en',
                'section_id' => '9df99699-0edc-42d0-818c-91641b49131e',
            ],

            [
                'title' => 'Полезные сервисы',
                'description' => null,
                'settings' => null,
                'data' => json_encode([
                    'buttons' => [
                        [
                            'name' => 'Все курсы',
                            'link' => '/'
                        ],
                        [
                            'name' => 'Рассчитать обмен',
                            'link' => '/'
                        ]
                    ],
                    'links' => [
                        [
                            'name' => 'Найти отделения и банкоматы',
                            'text' => 'Адреса на карте, режим работы офисов ',
                            'link' => '/'
                        ],
                        [
                            'name' => 'Перевести деньги',
                            'text' => 'Моментальные переводы с карты на карту',
                            'link' => '/'
                        ],
                        [
                            'name' => 'Погасить кредит',
                            'text' => 'Оплата с карты любого российского банка',
                            'link' => '/'
                        ]
                    ]
                ]),
                'locale' => 'ru',
                'section_id' => '9df9984e-a2de-46c8-8f1e-4a1686f1b8ce',
            ],
            [
                'title' => 'Useful services',
                'description' => null,
                'settings' => null,
                'data' => json_encode([
                    'buttons' => [
                        [
                            'name' => 'All courses',
                            'link' => '/'
                        ],
                        [
                            'name' => 'Calculate the exchange',
                            'link' => '/'
                        ]
                    ],
                    'links' => [
                        [
                            'name' => 'Find branches and ATMs',
                            'text' => 'Addresses on the map, office hours',
                            'link' => '/'
                        ],
                        [
                            'name' => 'Transfer money',
                            'text' => 'Instant transfers from card to card',
                            'link' => '/'
                        ],
                        [
                            'name' => 'Repay the loan',
                            'text' => 'Payment with a card of any Russian bank',
                            'link' => '/'
                        ]
                    ]
                ]),
                'locale' => 'en',
                'section_id' => '9df9984e-a2de-46c8-8f1e-4a1686f1b8ce',
            ],

            [
                'title' => 'Рассчитайте выгоду',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'ru',
                'section_id' => '9df99a2f-0d81-48af-9553-e38e8357d181',
            ],
            [
                'title' => 'Calculate the benefit',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'en',
                'section_id' => '9df99a2f-0d81-48af-9553-e38e8357d181',
            ],

            [
                'title' => 'UniCredit — панъевропейский коммерческий банк с обширным присутствием в Италии, Германии, Центральной и Восточной Европе.',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'ru',
                'section_id' => '9df99c2b-a693-427c-b336-539fc87eb883',
            ],
            [
                'title' => 'UniCredit is a pan—European commercial bank with extensive presence in Italy, Germany, Central and Eastern Europe.',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'en',
                'section_id' => '9df99c2b-a693-427c-b336-539fc87eb883',
            ],

            [
                'title' => 'Не нашли нужную информацию?',
                'description' => 'Попробуйте найти по поиску
или свяжитесь с нами напрямую',
                'settings' => null,
                'data' => json_encode([
                    'button' => [
                        [
                            'name' => 'Связаться с нами',
                            'link' => '/'
                        ]
                    ],
                    'chips' => [
                        [
                            'q' => 'Как войти в личный кабинет?',
                            'text' => 'Как войти в личный кабинет?'
                        ],
                        [
                            'q' => 'Как открыть счёт?',
                            'text' => 'Как открыть счёт?'
                        ],
                        [
                            'q' => 'Как скачать приложение?',
                            'text' => 'Как скачать приложение?'
                        ],
                        [
                            'q' => 'Какой процент по вкладам?',
                            'text' => 'Какой процент по вкладам?'
                        ],
                        [
                            'q' => 'переводы',
                            'text' => 'переводы'
                        ],
                        [
                            'q' => 'Как подать жалобу?',
                            'text' => 'Как подать жалобу?'
                        ],
                        [
                            'q' => 'погашение кредита',
                            'text' => 'погашение кредита'
                        ],
                        [
                            'q' => 'конвертер валют',
                            'text' => 'конвертер валют'
                        ]
                    ]
                ]),
                'locale' => 'ru',
                'section_id' => '9df99d71-03ae-4128-83e2-4373f76474dd',
            ],
            [
                'title' => 'Didn\'t find the necessary information?',
                'description' => 'Try to find it by searching
or contact us directly.',
                'settings' => null,
                'data' => json_encode([
                    'button' => [
                        [
                            'name' => 'Contact us',
                            'link' => '/'
                        ]
                    ],
                    'chips' => [
                        [
                            'q' => 'How do I log in to my personal account?',
                            'text' => 'How do I log in to my personal account?'
                        ],
                        [
                            'q' => 'How do I open an account?',
                            'text' => 'How do I open an account?'
                        ],
                        [
                            'q' => 'How do I download the app?',
                            'text' => 'How do I download the app?'
                        ],
                        [
                            'q' => 'What is the percentage of deposits?',
                            'text' => 'What is the percentage of deposits?'
                        ],
                        [
                            'q' => 'transactions',
                            'text' => 'transactions'
                        ],
                        [
                            'q' => 'How do I file a complaint?',
                            'text' => 'How do I file a complaint?'
                        ],
                        [
                            'q' => 'repayment of the loan',
                            'text' => 'repayment of the loan'
                        ],
                        [
                            'q' => 'currency converter',
                            'text' => 'currency converter'
                        ]
                    ]
                ]),
                'locale' => 'en',
                'section_id' => '9df99d71-03ae-4128-83e2-4373f76474dd',
            ],

            [
                'title' => 'Mobile.UniCredit всегда рядом',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'ru',
                'section_id' => '9df99f32-c81e-4043-bd0f-2726dc60422e',
            ],
            [
                'title' => 'Mobile.UniCredit is always nearby',
                'description' => null,
                'settings' => null,
                'data' => null,
                'locale' => 'en',
                'section_id' => '9df99f32-c81e-4043-bd0f-2726dc60422e',
            ]
        ]
    ]
];
