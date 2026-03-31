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
                    'id' => '01999edd-fcaf-73ba-8ffd-2a9d313b7fa2',
                    'active' => true,
                    'type' => 'button',
                    'sort' => 2,
                    'information_id' => '01995706-8e2f-7092-922e-d994395e989e',
                    'information_tab_id' => '0199570c-a0da-7173-84ab-1a4eccdb7ed4',
                    'template' => null,
                ],
                1 => [
                    'id' => '0199b977-2fab-7306-89ea-2e3a6b9f1476',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 4,
                    'information_id' => '0199b977-2bf2-736a-b9ae-248521c20f77',
                    'information_tab_id' => '0196c2b6-aeea-725b-97f9-97116be08da2',
                    'template' => null,
                ],
                2 => [
                    'id' => '01995786-fd36-72f9-95d2-c1b6bf29a5fb',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 0,
                    'information_id' => '01995706-8e2f-7092-922e-d994395e989e',
                    'information_tab_id' => '01995709-46c1-72da-8d10-0d05bf3f9d99',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'buttons' => [
                            1 => [
                                'name' => 'Подать обращение | Банк России (cbr.ru)',
                                'link' => 'https://www.cbr.ru/Reception/Message/Register',
                                'class' => 'mx-auto',
                                'type' => 'a',
                                'target_blank' => '1',
                            ],
                        ],
                    ],
                    'information_item_id' => '01999edd-fcaf-73ba-8ffd-2a9d313b7fa2',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'title' => 'ЮниКредит Банк придает большое значение безопасности ваших операций в системе Enter.UniCredit, ведь речь идет о защите ваших денежных средств.',
                        'description' => null,
                        'content' => '{"time":1766408478984,"blocks":[{"id":"iF9EK7Ea_q","type":"paragraph","data":{"text":"\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a \\u043f\\u0440\\u0438\\u0434\\u0430\\u0435\\u0442 \\u0431\\u043e\\u043b\\u044c\\u0448\\u043e\\u0435 \\u0437\\u043d\\u0430\\u0447\\u0435\\u043d\\u0438\\u0435 \\u0431\\u0435\\u0437\\u043e\\u043f\\u0430\\u0441\\u043d\\u043e\\u0441\\u0442\\u0438 \\u0432\\u0430\\u0448\\u0438\\u0445 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0439 \\u0432&nbsp;\\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u0435&nbsp;<a href=\\"https:\\/\\/enter.unicredit.ru\\" target=\\"_blank\\">Enter.UniCredit<\\/a>, \\u0432\\u0435\\u0434\\u044c \\u0440\\u0435\\u0447\\u044c \\u0438\\u0434\\u0435\\u0442 \\u043e&nbsp;\\u0437\\u0430\\u0449\\u0438\\u0442\\u0435 \\u0432\\u0430\\u0448\\u0438\\u0445 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"gdvzX6CEA7","type":"paragraph","data":{"text":"\\u0412&nbsp;Enter.UniCredit \\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u0443\\u044e\\u0442\\u0441\\u044f \\u0441\\u043e\\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u044b\\u0435 \\u043c\\u0435\\u0442\\u043e\\u0434\\u044b \\u0434\\u043b\\u044f \\u0437\\u0430\\u0449\\u0438\\u0442\\u044b \\u0438\\u043d\\u0444\\u043e\\u0440\\u043c\\u0430\\u0446\\u0438\\u0438 \\u043f\\u0440\\u0438 \\u0440\\u0430\\u0431\\u043e\\u0442\\u0435 \\u0432 \\u0418\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442\\u0435:"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"qnKbU9wm3J","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u043f\\u0435\\u0440\\u0435\\u0434\\u0430\\u0447\\u0430 \\u0438\\u043d\\u0444\\u043e\\u0440\\u043c\\u0430\\u0446\\u0438\\u0438 \\u043f\\u043e&nbsp;\\u0441\\u043f\\u0435\\u0446\\u0438\\u0430\\u043b\\u044c\\u043d\\u043e\\u043c\\u0443 \\u0437\\u0430\\u0449\\u0438\\u0449\\u0435\\u043d\\u043d\\u043e\\u043c\\u0443 SSL-\\u043a\\u0430\\u043d\\u0430\\u043b\\u0443,","meta":[],"items":[]},{"content":"\\u0430\\u0432\\u0442\\u043e\\u043c\\u0430\\u0442\\u0438\\u0447\\u0435\\u0441\\u043a\\u043e\\u0435 \\u043e\\u0442\\u043a\\u043b\\u044e\\u0447\\u0435\\u043d\\u0438\\u0435, \\u0435\\u0441\\u043b\\u0438 \\u0432\\u044b&nbsp;\\u043e\\u0441\\u0442\\u0430\\u0432\\u0430\\u043b\\u0438\\u0441\\u044c \\u043d\\u0435\\u0430\\u043a\\u0442\\u0438\\u0432\\u043d\\u044b \\u0432&nbsp;Enter.UniCredit \\u0431\\u043e\\u043b\\u0435\\u0435 10&nbsp;\\u043c\\u0438\\u043d\\u0443\\u0442.","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}},{"id":"X6AqRNdpDn","type":"paragraph","data":{"text":"\\u041e\\u0431\\u0435\\u0441\\u043f\\u0435\\u0447\\u0438\\u0442\\u044c \\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u0443\\u044e \\u0431\\u0435\\u0437\\u043e\\u043f\\u0430\\u0441\\u043d\\u043e\\u0441\\u0442\\u044c \\u0432\\u0430\\u0448\\u0438\\u043c \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u044f\\u043c \\u0432&nbsp;Enter.UniCredit \\u0432\\u044b&nbsp;\\u043c\\u043e\\u0436\\u0435\\u0442\\u0435,\\u0441\\u043b\\u0435\\u0434\\u0443\\u044f \\u043f\\u0440\\u043e\\u0441\\u0442\\u044b\\u043c \\u043f\\u0440\\u0430\\u0432\\u0438\\u043b\\u0430\\u043c."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '01995786-fd36-72f9-95d2-c1b6bf29a5fb',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-40',
                                    'xs' => 'mt-20',
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'content' => null,
                ],
                2 => [
                    'data' => [
                        'title' => 'Как оформить рефинансирование кредита?',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '0199b977-2fab-7306-89ea-2e3a6b9f1476',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'time' => 1766451196287,
                        'blocks' => [
                            0 => [
                                'id' => 'WrngYTjzCp',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Позвоните по&nbsp;телефону <b>8&nbsp;800&nbsp;700&nbsp;10&nbsp;20</b> и&nbsp;мы&nbsp;вас проконсультируем, все расскажем и&nbsp;поможем!',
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
                                'id' => 'UqQMxqKQCk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Или приходите к&nbsp;нам <a href="/ofisy-i-bankomaty">в&nbsp;любое удобное отделение банка</a>.',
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
                ],
                3 => [
                    'data' => [
                        'title' => 'How to refinance a loan?',
                        'text' => '<p class="text-body mx-20">data not provided</p>',
                        'is_top_line' => '0',
                        'is_raw_text' => '1',
                    ],
                    'information_item_id' => '0199b977-2fab-7306-89ea-2e3a6b9f1476',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
            ],
        ];
    }
};
