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
                    'id' => '019994e5-8f27-707b-8223-fcc5d9d5e0c0',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-10-23T07:35:36.000000Z',
                    'updated_at' => '2025-10-23T11:47:44.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-3',
                ],
                1 => [
                    'id' => '01999564-99d3-709b-8a7a-69396613b466',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-10-23T07:35:36.000000Z',
                    'updated_at' => '2025-10-23T11:48:45.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-2',
                ],
                2 => [
                    'id' => '01999571-a4cb-7172-8b7d-c67ad729e549',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-10-23T07:35:36.000000Z',
                    'updated_at' => '2025-10-23T11:51:22.000000Z',
                    'slug' => 'izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-2',
                ],
                3 => [
                    'id' => '01999591-4030-73fd-bde1-c8a35349f91b',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-10-23T07:35:36.000000Z',
                    'updated_at' => '2025-10-23T11:53:17.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-1',
                ],
                4 => [
                    'id' => '01994d9c-503c-70a1-9d0e-a7eb24180082',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T04:41:53.000000Z',
                    'updated_at' => '2025-10-23T10:36:35.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka',
                ],
                5 => [
                    'id' => '0199519e-f8a5-7208-9281-10d22e1d29a6',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T23:23:16.000000Z',
                    'updated_at' => '2025-10-23T11:03:44.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-1',
                ],
                6 => [
                    'id' => '01995265-6c78-72b4-9949-8ca5bc19f46f',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:00:02.000000Z',
                    'updated_at' => '2025-10-23T11:45:57.000000Z',
                    'slug' => 'izmeneniya-v-tarifah-dlya-fizicheskih-lits-i-stoimosti-arendy-individual-nyh-bankovskih-seyfov',
                ],
                7 => [
                    'id' => '01995257-c961-724e-a664-daf107db5a3b',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T23:45:08.000000Z',
                    'updated_at' => '2025-10-23T11:42:20.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya',
                ],
                8 => [
                    'id' => '0199525b-d035-73bc-be08-13b73f7b9765',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:49:32.000000Z',
                    'updated_at' => '2025-10-23T11:43:50.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-pravila-otkrytiya-i-vedeniya-tekuschego-scheta-nakopitel-nyy',
                ],
                9 => [
                    'id' => '019951a0-67ab-73f3-adcb-28059f29f04d',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T23:24:50.000000Z',
                    'updated_at' => '2025-10-23T11:17:06.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-pravila-obsluzhivaniya-bankovskih-kart',
                ],
                10 => [
                    'id' => '019951b7-5f0e-7187-bfbb-383c998b7810',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T20:49:55.000000Z',
                    'updated_at' => '2025-10-23T11:28:31.000000Z',
                    'slug' => 'moe-obraschenie-k-klientam-andrea-orchel-predsedatel-pravleniya-unicredit-s-p-a',
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Мое обращение к клиентам – Андреа Орчел, Председатель Правления UniCredit S.p.A.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-04-16T13:00:00+03:00',
                    'news_id' => '019951b7-5f0e-7187-bfbb-383c998b7810',
                    'content' => [
                        'time' => 1761218907406,
                        'blocks' => [
                            0 => [
                                'id' => '4ges2cIeAQ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => '8sKS1ff_fK',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Я&nbsp;невероятно горжусь тем, что меня назначили на&nbsp;пост Председателя Правления Группы UniCredit и&nbsp;считаю своей личной обязанностью в&nbsp;полной мере выполнить именно ту&nbsp;роль партнера, которую вы&nbsp;ожидаете от&nbsp;своего банка.',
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
                            2 => [
                                'id' => 'thtm04t4XD',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Я&nbsp;работаю в&nbsp;банковской сфере с&nbsp;25&nbsp;лет и&nbsp;за&nbsp;это время увидел многие аспекты деятельности этой отрасли, как лично, так и&nbsp;глазами многих руководителей.',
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
                            3 => [
                                'id' => '91dM3iIX1t',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Я&nbsp;принял этот пост потому, что уверен: банки играют важнейшую роль в&nbsp;любом обществе. Я&nbsp;убежден в&nbsp;том, что мы&nbsp;как организация и&nbsp;лично должны не&nbsp;просто предоставлять вам финансовые продукты исключительного качества или «повышать уровень наших услуг». Мы&nbsp;существуем для того, чтобы вы&nbsp;могли достигать новых вершин, процветать и&nbsp;жить так, как вам&nbsp;бы хотелось. И&nbsp;я&nbsp;намереваюсь вложить всю свою энергию в&nbsp;то, чтобы сделать это реальностью.',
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
                            4 => [
                                'id' => 'XixLykvMie',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Мне&nbsp;бы хотелось, чтобы мы&nbsp;больше сотрудничали, и&nbsp;чтобы мы&nbsp;больше значили для вас, наших клиентов. Я&nbsp;хочу укрепить наше партнерство, основанное на&nbsp;доверии, прозрачности и&nbsp;взаимном уважении. Мне хотелось&nbsp;бы, чтобы мы&nbsp;были вашим приоритетным финансовым партнером.',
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
                                'id' => 'xRmw9goy91',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Мои обязательства по&nbsp;упрощению деятельности, по&nbsp;внедрению новых технологий и&nbsp;ускорению темпов цифровизации, а&nbsp;также по&nbsp;расширению полномочий наших специалистов по&nbsp;работе с&nbsp;клиентами для лучшего удовлетворения ваших потребностей&nbsp;— все это направлено на&nbsp;то, чтобы клиент всегда был в&nbsp;центре всего, что мы&nbsp;делаем.',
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
                            6 => [
                                'id' => 'ERpWAylsZq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Прошу вас отнестись к&nbsp;процессу изменений с&nbsp;пониманием и&nbsp;терпением. Не&nbsp;все будет просто, и&nbsp;некоторые изменения потребуют времени, но&nbsp;вы&nbsp;можете быть уверены в&nbsp;том, что я&nbsp;твердо намерен сделать все, что в&nbsp;моих силах, чтобы необходимая трансформация была реализована в&nbsp;максимально короткие сроки.',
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
                            7 => [
                                'id' => 'LktwZNmeW2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для того, чтобы выполнить все эти обязательства, очень важно знать, что мы&nbsp;делаем хорошо, но&nbsp;еще важнее понимать, что мы&nbsp;можем делать еще лучше, чтобы соответствовать всем вашим ожиданиям. Мы&nbsp;не&nbsp;можем изменить&nbsp;то, о&nbsp;чем не&nbsp;знаем, поэтому просим вас делиться с&nbsp;нами обратной связью, ведь ваше мнение невероятно важно для нас.',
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
                            8 => [
                                'id' => '2zB1Q_eUxx',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Благодарю вас за&nbsp;доверие и&nbsp;терпение, проявленное вами по&nbsp;отношению к&nbsp;нам в&nbsp;последние несколько лет. Я&nbsp;приложу все усилия, чтобы вы&nbsp;никогда не&nbsp;пожалели о&nbsp;вашей преданности, и&nbsp;чтобы вы&nbsp;были вознаграждены за&nbsp;то, что всегда оставались с&nbsp;нами.',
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
                                'id' => 'hVrWplLc5p',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Андреа',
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
                            10 => [
                                'id' => 'Dra9NEvT2r',
                                'type' => 'responsive_image',
                                'data' => [
                                    'images' => [
                                        0 => [
                                            'group' => 'editor_section_xs',
                                            'hash' => 'a65e97c30c47d4daf434e9ace5d4ce553826d934',
                                        ],
                                        1 => [
                                            'group' => 'editor_section_lg',
                                            'hash' => 'a65e97c30c47d4daf434e9ace5d4ce553826d934',
                                        ],
                                        2 => [
                                            'group' => 'editor_section_xxl',
                                            'hash' => 'a65e97c30c47d4daf434e9ace5d4ce553826d934',
                                        ],
                                    ],
                                    'width' => '30%',
                                    'height' => '',
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => 'Tma59WSIgb',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<i>Андреа Орчел</i>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            12 => [
                                'id' => '6ppEHeah8a',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<i>Председатель Правления</i>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            13 => [
                                'id' => 'GQnkm1DP1p',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<i>UniCredit S.p.A.&nbsp;&nbsp;</i>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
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
                1 => [
                    'title' => 'Изменения в тарифах для физических лиц и стоимости аренды индивидуальных банковских сейфов',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-12-31T08:45:00+03:00',
                    'news_id' => '01995265-6c78-72b4-9949-8ca5bc19f46f',
                    'content' => [
                        'time' => 1761219954664,
                        'blocks' => [
                            0 => [
                                'id' => 'K3E6j-C3ll',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'C 10.01.2020 г. ЮниКредит Банк меняет размер комиссии для физических лиц по ряду операций, а также стоимость аренды индивидуальных банковских сейфов.',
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
                                'id' => 'ssbv-XAh_S',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Ключевые изменения:',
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
                            2 => [
                                'id' => 'ZKd_88zAyW',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'уменьшена комиссия за перевод денежных средств на счет в другом банке через интернет-банк и отменена зависимость комиссии от наличия у клиента дебетовых карт, не являющихся премиальными;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'увеличена комиссия за перевод денежных средств на счет в другом банке, оформленный в дополнительном офисе Банка;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'отменена комиссия за смену ПИН-кода по картам в банкоматах Банка;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'увеличена комиссия за получение по кредитной карте наличных денежных средств в банкоматах других банков;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        4 => [
                                            'content' => 'отменена комиссия за блокирование карты в случае ее утраты/ кражи;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        5 => [
                                            'content' => 'изменены комиссии за выдачу письменных справок и выписок по запросу клиента;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        6 => [
                                            'content' => 'изменены тарифы за аренду банковских сейфов для подразделений Москвы, Санкт-Петербурга и других городов присутствия банка, а также отменены скидки к данным тарифам для владельцев премиальных банковских карт.',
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
                            3 => [
                                'id' => 'hNvrRhQRYY',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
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
                            4 => [
                                'id' => 'll-cVBoeSH',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Изменения внесены в&nbsp;<a href="/content/dam/cee2020-pws-ru/Personal/ucb_fiz_comission_rates.pdf">«Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»</a>&nbsp;и&nbsp;<a href="/content/dam/cee2020-pws-ru/Personal/tariff_fiz_individual_bank_safebox.pdf">«Тариф комиссионного вознаграждения за предоставление в аренду индивидуальных банковских сейфов»</a>.',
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
                2 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-02-14T09:00:00+03:00',
                    'news_id' => '0199519e-f8a5-7208-9281-10d22e1d29a6',
                    'content' => [
                        'time' => 1761217422754,
                        'blocks' => [
                            0 => [
                                'id' => 'fC8xjDhrg3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => 'BtVREDy7uQ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 марта 2025 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка».',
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
                            2 => [
                                'id' => 'De6RBKfTlf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Новая редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_01032025.pdf">Тарифа</a>.',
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
                3 => [
                    'title' => 'ЮниКредит Банк вносит изменения в правила обслуживания банковских карт',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-02-14T09:00:00+03:00',
                    'news_id' => '019951a0-67ab-73f3-adcb-28059f29f04d',
                    'content' => [
                        'time' => 1761218173257,
                        'blocks' => [
                            0 => [
                                'id' => '6ms3nwlNRW',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => 'PZRRF1raiw',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 марта 2025 г. ЮниКредит Банк вносит изменения в следующие правила:',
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
                            2 => [
                                'id' => 'TvGQAevJWm',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => '«Правила обслуживания банковских карт АО ЮниКредит Банка с возможностью выплаты вознаграждения за использование карты», новая редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Pravila_Cash_Back_01032025.pdf">Правил</a>;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => '«Правила программы лояльности Банка "Без границ"», новая редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Pravila_Bez_granic_01032025.pdf">Правил</a>. ',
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
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                4 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-07-01T13:00:00+03:00',
                    'news_id' => '019994e5-8f27-707b-8223-fcc5d9d5e0c0',
                    'content' => [
                        'time' => 1761220062715,
                        'blocks' => [
                            0 => [
                                'id' => 'kTtASzrj3a',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => 'HFC8s5wAE3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 августа 2024 г. ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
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
                            2 => [
                                'id' => 'UrOa4dgfuR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/UKBO_01082024.pdf">Редакция с изменениями</a>.',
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
                5 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-08-02T11:30:00+03:00',
                    'news_id' => '01999564-99d3-709b-8a7a-69396613b466',
                    'content' => [
                        'time' => 1761220123609,
                        'blocks' => [
                            0 => [
                                'id' => '5Hj5gksNx_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => 'amVSIz-cUf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 сентября 2024 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение&nbsp;поручений&nbsp;физических лиц – клиентов Банка» и&nbsp;признает утратившим силу «Тарифа за исполнение поручений, переданных по системе “Enter.UniCredit” c использованием раздела «Оплата услуг».',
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
                            2 => [
                                'id' => 'U02rNMfFiA',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/tarif_01092024.pdf">Редакция&nbsp;Тарифа&nbsp;с изменениями</a>',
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
                6 => [
                    'title' => 'Изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-03-09T09:00:00+03:00',
                    'news_id' => '01999571-a4cb-7172-8b7d-c67ad729e549',
                    'content' => [
                        'time' => 1761220280938,
                        'blocks' => [
                            0 => [
                                'id' => 'qGEBa_EEXd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => 'dYi4eDHfZl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 9 марта 2024 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка».',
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
                            2 => [
                                'id' => 'FxXWp6GFNn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Новая редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2024/ucb_fiz_comission_rates_09032024.pdf">Тарифа</a>',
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
                7 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T15:00:00+03:00',
                    'news_id' => '01999591-4030-73fd-bde1-c8a35349f91b',
                    'content' => [
                        'time' => 1761220395293,
                        'blocks' => [
                            0 => [
                                'id' => 'GQutREsHhf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => 'zkosjdCT2v',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 24 сентября&nbsp; 2024 г. ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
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
                            2 => [
                                'id' => 'LXqkyNiiUB',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/YKBO.pdf">Новая редакция Условий</a>.',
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
                8 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-03-10T10:00:00+03:00',
                    'news_id' => '01994d9c-503c-70a1-9d0e-a7eb24180082',
                    'content' => [
                        'time' => 1761215793633,
                        'blocks' => [
                            0 => [
                                'id' => 'yhyaRH69kf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => 'dzRSuGGvaw',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С  10 марта 2025 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка». ',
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
                            2 => [
                                'id' => 'QXyvMJXzyf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_01042025.pdf">Тарифа с изменениями</a>.',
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
                9 => [
                    'title' => 'ЮниКредит Банк вносит изменения в Тариф комиссионного вознаграждения',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-02-26T10:00:00+03:00',
                    'news_id' => '01995257-c961-724e-a664-daf107db5a3b',
                    'content' => [
                        'time' => 1761219738812,
                        'blocks' => [
                            0 => [
                                'id' => 'Wv6QRxszw2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => 'BN7GjnR-Db',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 18 марта 2025 г. ЮниКредит Банк вводит в действие «Тариф комиссионного вознаграждения за дополнительные услуги по кредитам, предоставленным Банком физическим лицам под залог недвижимого имущества», Тариф размещен по&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_dop-uslugi_ipoteka_18032025.pdf">ссылке</a>. В связи с этим вносятся изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка», новая редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_18032025.pdf">Тарифа</a>.',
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
                10 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Правила открытия и ведения текущего счета “Накопительный”»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-01-28T09:00:00+03:00',
                    'news_id' => '0199525b-d035-73bc-be08-13b73f7b9765',
                    'content' => [
                        'time' => 1761219827857,
                        'blocks' => [
                            0 => [
                                'id' => 'I-ex4TgJEh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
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
                                'id' => 'iE4el3ehyh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 марта 2025 г. ЮниКредит Банк вносит изменения в «Правила открытия и ведения текущего счета “Накопительный”».',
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
                            2 => [
                                'id' => 'LWr7ZRyAEn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2025/Pravila_nakopitelny_fz_01032025.pdf">Новая версия Правил</a>.',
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
        ];
    }
};
