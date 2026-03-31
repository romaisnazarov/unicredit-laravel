<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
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
                    'id' => '0199a518-18b2-72a3-8a69-1412ae25c686',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => 'f4deaf05-a50f-4541-af32-14b7ce22d8b2',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'title_left_content_right',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '01995d3f-d53e-7039-938a-82df75f8ac44',
                    'active' => true,
                    'sort' => 80,
                    'page_builder_id' => '0197ee3e-ee1a-71e0-8840-1e2c1fd97496',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '01980dc8-fc9c-7000-939f-0333eae15990',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '01980d7e-ffc3-72ae-be30-fd0a831a1c4f',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1756,
                    'title' => 'Обращаем ваше внимание',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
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
                    'data' => [
                        'content' => [
                            1 => [
                                'text' => 'Сроки исполнения переводов за границу могут быть увеличены на стороне зарубежных банков-корреспондентов. Помимо этого существует риск возврата денежных средств иностранным банком-корреспондентом без исполнения. Также просим обратить внимание, что даже в случае возврата средств на счет отправителя комиссия АО ЮниКредит Банк будет списана в полном объеме в соответствии с Тарифами за перевод (<a href=\'/content/dam/cee2020-pws-ru/sme/files/tariff_business_part2_for_sme.pdf\' target=\'_blank\' style=\'text-decoration: none;\'>Тариф для юридических лиц и индивидуальных предпринимателей</a>), а также возможно списание комиссий иностранными банками, которые также в соответствии с Тарифами Банка (п.3 Общих положений <a href=\'/content/dam/cee2020-pws-ru/sme/files/tariff_business_part2_for_sme.pdf\' target=\'_blank\' style=\'text-decoration: none;\'>Тарифа для юридических лиц и индивидуальных предпринимателей</a>) подлежат возмещению по их фактической стоимости.',
                                'type' => 'text',
                                'divider' => '0',
                                'class' => null,
                            ],
                        ],
                        'editor' => [
                            'content' => null,
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '01995d3f-d53e-7039-938a-82df75f8ac44',
                ],
                1 => [
                    'id' => 1761,
                    'title' => 'Как это работает?',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => 'pt-80',
                                    'xs' => 'pt-40',
                                ],
                                'pb' => [
                                    'xxl' => 'pb-80',
                                    'xs' => 'pb-40',
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '1',
                        ],
                    ],
                    'data' => [
                        'editor' => [
                            'content' => '{"time":1761213830985,"blocks":[{"id":"cy8KHg0IAd","type":"paragraph","data":{"text":"\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a \\u043e\\u0442\\u043a\\u0440\\u044b\\u0432\\u0430\\u0435\\u0442 \\u0434\\u043b\\u044f \\u0432\\u0430\\u0448\\u0435\\u0439 \\u043a\\u043e\\u043c\\u043f\\u0430\\u043d\\u0438\\u0438 \\u0441\\u043f\\u0435\\u0446\\u0438\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439 \\u043a\\u0430\\u0440\\u0442\\u043e\\u0447\\u043d\\u044b\\u0439 \\u0441\\u0447\\u0435\\u0442, \\u043a&amp;nbsp;\\u043a\\u043e\\u0442\\u043e\\u0440\\u043e\\u043c\\u0443 \\u043f\\u0440\\u0438\\u043a\\u0440\\u0435\\u043f\\u043b\\u044f\\u044e\\u0442\\u0441\\u044f \\u0432\\u0441\\u0435 \\u043a\\u0430\\u0440\\u0442\\u044b, \\u0432\\u044b\\u043f\\u0443\\u0449\\u0435\\u043d\\u043d\\u044b\\u0435 \\u043d\\u0430 \\u0441\\u043e\\u0442\\u0440\\u0443\\u0434\\u043d\\u0438\\u043a\\u043e\\u0432 \\u043a\\u043e\\u043c\\u043f\\u0430\\u043d\\u0438\\u0438. \\u0414\\u043b\\u044f \\u043a\\u0430\\u0436\\u0434\\u043e\\u0439 \\u043a\\u0430\\u0440\\u0442\\u044b \\u0443\\u0441\\u0442\\u0430\\u043d\\u0430\\u0432\\u043b\\u0438\\u0432\\u0430\\u044e\\u0442\\u0441\\u044f \\u0432\\u043e\\u0437\\u043e\\u0431\\u043d\\u043e\\u0432\\u043b\\u044f\\u0435\\u043c\\u044b\\u0435 \\u043b\\u0438\\u043c\\u0438\\u0442\\u044b \\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f \\u0434\\u0435\\u043d\\u0435\\u0433 \\u0432 \\u0440\\u0430\\u0437\\u0440\\u0435\\u0437\\u0435 \\u043c\\u0435\\u0441\\u044f\\u0446\\u0430. \\u041f\\u0440\\u0438 \\u0440\\u0430\\u0441\\u0447\\u0435\\u0442\\u0435 \\u043f\\u043e&amp;nbsp;\\u043a\\u0430\\u0440\\u0442\\u0435 \\u043f\\u0440\\u043e\\u0438\\u0441\\u0445\\u043e\\u0434\\u0438\\u0442 \\u043f\\u0440\\u043e\\u0432\\u0435\\u0440\\u043a\\u0430 \\u043b\\u0438\\u043c\\u0438\\u0442\\u0430 \\u043a\\u0430\\u0440\\u0442\\u044b \\u0438 \\u043e\\u0441\\u0442\\u0430\\u0442\\u043a\\u0430 \\u043f\\u043e \\u043e\\u0431\\u0449\\u0435\\u043c\\u0443 \\u0441\\u0447\\u0435\\u0442\\u0443, \\u0430&amp;nbsp;\\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430 \\u0441\\u043f\\u0438\\u0441\\u044b\\u0432\\u0430\\u044e\\u0442\\u0441\\u044f \\u0441 \\u0435\\u0434\\u0438\\u043d\\u043e\\u0433\\u043e \\u043a\\u0430\\u0440\\u0442\\u043e\\u0447\\u043d\\u043e\\u0433\\u043e \\u0441\\u0447\\u0435\\u0442\\u0430 \\u043a\\u043e\\u043c\\u043f\\u0430\\u043d\\u0438\\u0438."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199a518-18b2-72a3-8a69-1412ae25c686',
                ],
                2 => [
                    'id' => 1410,
                    'title' => 'Валютный контроль',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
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
                    'data' => [
                        'content' => '{"time":1761213911933,"blocks":[{"id":"3eJICPgbQB","type":"paragraph","data":{"text":"\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a \\u0432\\u044b\\u043f\\u043e\\u043b\\u043d\\u044f\\u0435\\u0442 \\u0444\\u0443\\u043d\\u043a\\u0446\\u0438\\u0438 \\u0430\\u0433\\u0435\\u043d\\u0442\\u0430 \\u0432\\u0430\\u043b\\u044e\\u0442\\u043d\\u043e\\u0433\\u043e \\u043a\\u043e\\u043d\\u0442\\u0440\\u043e\\u043b\\u044f \\u0432 \\u0441\\u043e\\u043e\\u0442\\u0432\\u0435\\u0442\\u0441\\u0442\\u0432\\u0438\\u0438 \\u0441 \\u0442\\u0440\\u0435\\u0431\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f\\u043c\\u0438 \\u0432\\u0430\\u043b\\u044e\\u0442\\u043d\\u043e\\u0433\\u043e \\u0437\\u0430\\u043a\\u043e\\u043d\\u043e\\u0434\\u0430\\u0442\\u0435\\u043b\\u044c\\u0441\\u0442\\u0432\\u0430 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u043e\\u0439 \\u0424\\u0435\\u0434\\u0435\\u0440\\u0430\\u0446\\u0438\\u0438, \\u043d\\u043e\\u0440\\u043c\\u0430\\u0442\\u0438\\u0432\\u043d\\u044b\\u0445 \\u0430\\u043a\\u0442\\u043e\\u0432 \\u041f\\u0440\\u0430\\u0432\\u0438\\u0442\\u0435\\u043b\\u044c\\u0441\\u0442\\u0432\\u0430 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u043e\\u0439 \\u0424\\u0435\\u0434\\u0435\\u0440\\u0430\\u0446\\u0438\\u0438, \\u0431\\u0430\\u043d\\u043a\\u0430 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438 \\u0438 \\u0438\\u043d\\u044b\\u0445 \\u043e\\u0440\\u0433\\u0430\\u043d\\u043e\\u0432 \\u0432\\u0430\\u043b\\u044e\\u0442\\u043d\\u043e\\u0433\\u043e \\u043a\\u043e\\u043d\\u0442\\u0440\\u043e\\u043b\\u044f, \\u0430 \\u0442\\u0430\\u043a \\u0436\\u0435 \\u043f\\u0440\\u0435\\u0434\\u043b\\u0430\\u0433\\u0430\\u0435\\u0442 \\u0441\\u0432\\u043e\\u0438\\u043c \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0430\\u043c \\u0443\\u0441\\u043b\\u0443\\u0433\\u0438 \\u043f\\u043e \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u0435\\u043d\\u0438\\u044e \\u043a\\u043e\\u043d\\u0432\\u0435\\u0440\\u0441\\u0438\\u043e\\u043d\\u043d\\u044b\\u0445 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0439."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"lXKDLb10iN","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"d0116b966f8244f979e891a4d35d3bf5721c3bd0"},{"group":"editor_section_lg","hash":"96e8a8fa281a0b1ed234077c17fe2210ffe35b22"},{"group":"editor_section_xxl","hash":"1337ef93f1638d6b921c475d822e19ac932ca476"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01980dc8-fc9c-7000-939f-0333eae15990',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/23/54af6e8e5d02f92ff7735c1284c3b2064a4dda2c.png',
                    'key' => 'translation|ru|01995d3f-d53e-7039-938a-82df75f8ac44',
                    'original_name' => 'G_Info_rG_64x64.png',
                    'group' => 'first_section_picture_xxl',
                ],
                1 => [
                    'path' => '2025/10/23/569321380ce2fd824a999f56eb48e5c74328920a.webp',
                    'key' => 'translation|ru|01980dc8-fc9c-7000-939f-0333eae15990',
                    'original_name' => 'details-mmb-currency-control-xs.webp',
                    'group' => 'editor_section_xs',
                ],
                2 => [
                    'path' => '2025/10/23/790fd7a7aa8c836d2fa4bce62debe856efe3bfce.webp',
                    'key' => 'translation|ru|01980dc8-fc9c-7000-939f-0333eae15990',
                    'original_name' => 'details-mmb-currency-control-lg.webp',
                    'group' => 'editor_section_lg',
                ],
                3 => [
                    'path' => '2025/10/23/a004505b4c6fdc20fba6793fa1631133f030abfa.webp',
                    'key' => 'translation|ru|01980dc8-fc9c-7000-939f-0333eae15990',
                    'original_name' => 'details-mmb-currency-control-xxl.webp',
                    'group' => 'editor_section_xxl',
                ],
            ],
        ];
    }
};
