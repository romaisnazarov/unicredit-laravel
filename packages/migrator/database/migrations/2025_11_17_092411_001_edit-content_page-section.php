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
                    'id' => '01997731-7123-72cd-aed6-a25f1e50b398',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'benefit',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '01997740-9480-7194-b7ec-2fb514df8a07',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '01997745-37ef-71f9-b48b-ec3e4bc9e91b',
                    'active' => true,
                    'sort' => 60,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '01997ac8-e04d-7246-b31b-43852a67b1eb',
                    'active' => true,
                    'sort' => 90,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'vertical',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '01997aed-2dc6-700b-865e-9c85bc55decc',
                    'active' => true,
                    'sort' => 100,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                5 => [
                    'id' => '01997ac5-5689-7199-9356-7616ee502cc4',
                    'active' => true,
                    'sort' => 80,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                6 => [
                    'id' => '019a907b-44d5-7007-9be9-0b0e05ee6b10',
                    'active' => true,
                    'sort' => 20,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'breadcrumbs',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                7 => [
                    'id' => '01997732-16d6-729a-80e4-5898c54981c6',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                8 => [
                    'id' => '01997a8e-d2c2-72f2-a52e-fbc78dded642',
                    'active' => true,
                    'sort' => 70,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1070,
                    'title' => 'Mir Supreme',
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
                            'long_card' => [
                                'image_position' => 'right',
                            ],
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '01997731-7123-72cd-aed6-a25f1e50b398',
                ],
                1 => [
                    'id' => 1071,
                    'title' => 'Преимущества карты',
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
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-6',
                                    'xs' => 'col-3',
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '01997732-16d6-729a-80e4-5898c54981c6',
                ],
                2 => [
                    'id' => 1073,
                    'title' => 'Программа лояльности «Привет!»',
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
                        'content' => '{"time":1758642295249,"blocks":[{"id":"KBtiSUe2Zu","type":"paragraph","data":{"text":"\\u041f\\u043e\\u043b\\u0443\\u0447\\u0430\\u0439\\u0442\\u0435&nbsp;\\u0434\\u043e&nbsp;30% \\u043a\\u044d\\u0448\\u0431\\u044d\\u043a\\u0430,&nbsp;\\u0431\\u043e\\u043d\\u0443\\u0441\\u044b \\u0438&nbsp;\\u043f\\u0440\\u0438\\u0437\\u044b&nbsp;\\u0437\\u0430&nbsp;\\u0435\\u0436\\u0435\\u0434\\u043d\\u0435\\u0432\\u043d\\u044b\\u0435 \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438. \\u0421\\u0440\\u0435\\u0434\\u0438 \\u043f\\u0430\\u0440\\u0442\\u043d\\u0435\\u0440\\u043e\\u0432: \\u0441\\u0443\\u043f\\u0435\\u0440\\u043c\\u0430\\u0440\\u043a\\u0435\\u0442\\u044b, \\u043c\\u0430\\u0433\\u0430\\u0437\\u0438\\u043d\\u044b \\u0442\\u043e\\u0432\\u0430\\u0440\\u043e\\u0432 \\u0434\\u043b\\u044f \\u0434\\u0435\\u0442\\u0435\\u0439, \\u0433\\u043e\\u0441\\u0443\\u0434\\u0430\\u0440\\u0441\\u0442\\u0432\\u0435\\u043d\\u043d\\u044b\\u0435 \\u0438&nbsp;\\u0442\\u0440\\u0430\\u043d\\u0441\\u043f\\u043e\\u0440\\u0442\\u043d\\u044b\\u0435 \\u043a\\u043e\\u043c\\u043f\\u0430\\u043d\\u0438\\u0438, \\u0440\\u0435\\u0441\\u0442\\u043e\\u0440\\u0430\\u043d\\u044b \\u0438&nbsp;\\u043a\\u0430\\u0444\\u0435, \\u0442\\u0443\\u0440\\u043e\\u043f\\u0435\\u0440\\u0430\\u0442\\u043e\\u0440\\u044b. \\u0421\\u043f\\u0438\\u0441\\u043e\\u043a&nbsp;<a href=\\"https:\\/\\/privetmir.ru\\/promo\\/\\" target=\\"_blank\\">\\u0430\\u043a\\u0446\\u0438\\u0439<\\/a>&nbsp;\\u043e\\u0431\\u043d\\u043e\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u043a\\u0430\\u0436\\u0434\\u044b\\u0439 \\u043c\\u0435\\u0441\\u044f\\u0446&nbsp;\\u2014 \\u0432\\u044b&nbsp;\\u043e\\u0431\\u044f\\u0437\\u0430\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e \\u043d\\u0430\\u0439\\u0434\\u0435\\u0442\\u0435 \\u0447\\u0442\\u043e-\\u0442\\u043e \\u0434\\u043b\\u044f \\u0441\\u0435\\u0431\\u044f!"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"J9OoEqmzvY","type":"paragraph","data":{"text":"\\u0411\\u043e\\u043d\\u0443\\u0441\\u044b \\u043f\\u043e&nbsp;\\u043f\\u0440\\u043e\\u0433\\u0440\\u0430\\u043c\\u043c\\u0435 \\u00ab\\u041f\\u0440\\u0438\\u0432\\u0435\\u0442!\\u00bb \\u0441\\u0443\\u043c\\u043c\\u0438\\u0440\\u0443\\u044e\\u0442\\u0441\\u044f&nbsp;\\u0441&nbsp;\\u043a\\u044d\\u0448\\u0431\\u044d\\u043a\\u043e\\u043c \\u043e\\u0442&nbsp;\\u0411\\u0430\\u043d\\u043a\\u0430 \\u0438&nbsp;\\u0430\\u043a\\u0446\\u0438\\u044f\\u043c\\u0438 \\u043c\\u0430\\u0433\\u0430\\u0437\\u0438\\u043d\\u043e\\u0432&nbsp;\\u2014 \\u0432\\u044b&nbsp;\\u043f\\u043e\\u043b\\u0443\\u0447\\u0438\\u0442\\u0435 \\u043c\\u0430\\u043a\\u0441\\u0438\\u043c\\u0430\\u043b\\u044c\\u043d\\u0443\\u044e \\u0432\\u044b\\u0433\\u043e\\u0434\\u0443!"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01997740-9480-7194-b7ec-2fb514df8a07',
                ],
                3 => [
                    'id' => 1075,
                    'title' => 'Увеличивайте выгоду с премиальной картой Mir Supreme',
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
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-4',
                                    'xs' => 'col-3',
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                        ],
                    ],
                    'data' => [
                        'content' => '{"time":1758642851936,"blocks":[{"id":"bJ_t6hHWlU","type":"paragraph","data":{"text":"\\u041e\\u043f\\u043b\\u0430\\u0447\\u0438\\u0432\\u0430\\u0439\\u0442\\u0435 \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u0432 \\u0438\\u0437\\u0431\\u0440\\u0430\\u043d\\u043d\\u044b\\u0445 \\u043a\\u0430\\u0442\\u0435\\u0433\\u043e\\u0440\\u0438\\u044f\\u0445 \\u0438 \\u043f\\u043e\\u043b\\u0443\\u0447\\u0430\\u0439\\u0442\\u0435 \\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0439 \\u043f\\u043e\\u0432\\u044b\\u0448\\u0435\\u043d\\u043d\\u044b\\u0439 \\u043a\\u044d\\u0448\\u0431\\u044d\\u043a \\u0432 \\u043e\\u0434\\u043d\\u043e\\u0439 \\u0438\\u0437 \\u0432\\u044b\\u0431\\u0440\\u0430\\u043d\\u043d\\u044b\\u0445 \\u043e\\u043f\\u0446\\u0438\\u0439"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '01997745-37ef-71f9-b48b-ec3e4bc9e91b',
                ],
                4 => [
                    'id' => 1077,
                    'title' => 'Нужно больше информации?',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '01997ac8-e04d-7246-b31b-43852a67b1eb',
                ],
                5 => [
                    'id' => 1078,
                    'title' => 'Дополнительные преимущества',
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
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-6',
                                    'xs' => 'col-3',
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '01997a8e-d2c2-72f2-a52e-fbc78dded642',
                ],
                6 => [
                    'id' => 1090,
                    'title' => 'Текст в конце',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => 'pt-20',
                                    'xs' => 'pt-15',
                                ],
                                'pb' => [
                                    'xxl' => 'pb-20',
                                    'xs' => 'pb-15',
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '1',
                        ],
                    ],
                    'data' => [
                        'content' => '{"time":1758899956668,"blocks":[{"id":"hpspjTFfuX","type":"paragraph","data":{"text":"1.&nbsp;\\u0414\\u043b\\u044f \\u0443\\u0441\\u0442\\u0440\\u043e\\u0439\\u0441\\u0442\\u0432 \\u043d\\u0430 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u0439 \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u0435 Android (\\u043e\\u0442 \\u0432\\u0435\\u0440\\u0441\\u0438\\u0438 7.0 \\u0441 \\u043f\\u043e\\u0434\\u0434\\u0435\\u0440\\u0436\\u043a\\u043e\\u0439 NFC). \\u0412\\u043b\\u0430\\u0434\\u0435\\u043b\\u044c\\u0446\\u044b \\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d\\u043e\\u0432 \\u0441 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u0439 \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u043e\\u0439 iOS \\u0441\\u0435\\u0439\\u0447\\u0430\\u0441 \\u043c\\u043e\\u0433\\u0443\\u0442 \\u0442\\u043e\\u043b\\u044c\\u043a\\u043e \\u043e\\u043f\\u043b\\u0430\\u0447\\u0438\\u0432\\u0430\\u0442\\u044c \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u043e\\u043d\\u043b\\u0430\\u0439\\u043d \\u0438 \\u043f\\u043e\\u043f\\u043e\\u043b\\u043d\\u044f\\u0442\\u044c \\u043a\\u0430\\u0440\\u0442\\u0443 \\u0432 \\u043f\\u0440\\u0438\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0438."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"-YqKu_VIOf","type":"paragraph","data":{"text":"2.&nbsp;\\u0414\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430 \\u043f\\u0435\\u0440\\u0435\\u0447\\u0438\\u0441\\u043b\\u044f\\u044e\\u0442\\u0441\\u044f \\u0432 \\u0432\\u044b\\u0431\\u0440\\u0430\\u043d\\u043d\\u044b\\u0439 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u043c \\u0431\\u043b\\u0430\\u0433\\u043e\\u0442\\u0432\\u043e\\u0440\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0444\\u043e\\u043d\\u0434. \\u0412\\u044b\\u0431\\u043e\\u0440 \\u0444\\u043e\\u043d\\u0434\\u0430 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0432 \\u0440\\u0430\\u0437\\u0434\\u0435\\u043b\\u0435 \\u00ab\\u0412\\u0430\\u0448\\u0438 \\u0431\\u043e\\u043d\\u0443\\u0441\\u044b\\u00bb \\u0432 Enter.UniCredit \\/ Mobile.UniCredit. \\u0412\\u044b\\u0431\\u0440\\u0430\\u043d\\u043d\\u044b\\u0439 \\u0444\\u043e\\u043d\\u0434 \\u043c\\u043e\\u0436\\u0435\\u0442 \\u0431\\u044b\\u0442\\u044c \\u0438\\u0437\\u043c\\u0435\\u043d\\u0435\\u043d \\u043e\\u0434\\u0438\\u043d \\u0440\\u0430\\u0437 \\u0432 \\u043c\\u0435\\u0441\\u044f\\u0446. \\u041c\\u0430\\u043a\\u0441\\u0438\\u043c\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0440\\u0430\\u0437\\u043c\\u0435\\u0440 \\u043f\\u0435\\u0440\\u0435\\u0447\\u0438\\u0441\\u043b\\u0435\\u043d\\u0438\\u044f \\u0432 \\u043c\\u0435\\u0441\\u044f\\u0446 30 000 \\u20bd."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"d9b1qLq058","type":"paragraph","data":{"text":"3.\\n\\n\\u0412\\u043e\\u0437\\u0432\\u0440\\u0430\\u0442 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432. \\u0411\\u0430\\u043d\\u043a \\u0432\\u044b\\u043f\\u043b\\u0430\\u0447\\u0438\\u0432\\u0430\\u0435\\u0442 \\u0432\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u0435 \\u0435\\u0436\\u0435\\u043c\\u0435\\u0441\\u044f\\u0447\\u043d\\u043e, \\u0432&nbsp;\\u0442\\u0435\\u0447\\u0435\\u043d\\u0438\\u0435 \\u043a\\u0430\\u043b\\u0435\\u043d\\u0434\\u0430\\u0440\\u043d\\u043e\\u0433\\u043e \\u043c\\u0435\\u0441\\u044f\\u0446\\u0430, \\u0441\\u043b\\u0435\\u0434\\u0443\\u044e\\u0449\\u0435\\u0433\\u043e \\u0437\\u0430&nbsp;\\u043e\\u0442\\u0447\\u0435\\u0442\\u043d\\u044b\\u043c. \\u0412\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u0435 \\u0432\\u044b\\u043f\\u043b\\u0430\\u0447\\u0438\\u0432\\u0430\\u0435\\u0442\\u0441\\u044f \\u0437\\u0430&nbsp;\\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0438 \\u0432&nbsp;\\u0442\\u043e\\u0440\\u0433\\u043e\\u0432\\u043e-\\u0441\\u0435\\u0440\\u0432\\u0438\\u0441\\u043d\\u044b\\u0445 \\u043f\\u0440\\u0435\\u0434\\u043f\\u0440\\u0438\\u044f\\u0442\\u0438\\u044f\\u0445 \\u043a\\u0430\\u0442\\u0435\\u0433\\u043e\\u0440\\u0438\\u0438 \\u00ab\\u043c\\u0435\\u0441\\u0442\\u0430 \\u043e\\u0431\\u0449\\u0435\\u0441\\u0442\\u0432\\u0435\\u043d\\u043d\\u043e\\u0433\\u043e \\u043f\\u0438\\u0442\\u0430\\u043d\\u0438\\u044f\\/\\u0440\\u0435\\u0441\\u0442\\u043e\\u0440\\u0430\\u043d\\u044b\\/\\u0431\\u0430\\u0440\\u044b\\u00bb, \\u043f\\u0440\\u0438 \\u044d\\u0442\\u043e\\u043c \\u043a\\u0430\\u0442\\u0435\\u0433\\u043e\\u0440\\u0438\\u044f \\u0442\\u043e\\u0440\\u0433\\u043e\\u0432\\u043e-\\u0441\\u0435\\u0440\\u0432\\u0438\\u0441\\u043d\\u043e\\u0433\\u043e \\u043f\\u0440\\u0435\\u0434\\u043f\\u0440\\u0438\\u044f\\u0442\\u0438\\u044f \\u043f\\u0440\\u0438\\u0441\\u0432\\u0430\\u0438\\u0432\\u0430\\u0435\\u0442\\u0441\\u044f \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u043d\\u043e\\u0439 \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u043e\\u0439. \\u0412\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u0435 \\u043d\\u0435&nbsp;\\u0432\\u044b\\u043f\\u043b\\u0430\\u0447\\u0438\\u0432\\u0430\\u0435\\u0442\\u0441\\u044f, \\u0435\\u0441\\u043b\\u0438 \\u0432&nbsp;\\u043c\\u0435\\u0441\\u044f\\u0446, \\u0432&nbsp;\\u043a\\u043e\\u0442\\u043e\\u0440\\u044b\\u0439 \\u0441\\u043e\\u0432\\u0435\\u0440\\u0448\\u0430\\u043b\\u0438\\u0441\\u044c \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438, \\u043a\\u0430\\u0440\\u0442\\u0430 \\u0431\\u044b\\u043b\\u0430 \\u0437\\u0430\\u043a\\u0440\\u044b\\u0442\\u0430. \\u041f\\u0440\\u0438\\u0432\\u0438\\u043b\\u0435\\u0433\\u0438\\u044f&nbsp;10% \\u043a\\u044d\\u0448\\u0431\\u044d\\u043a \\u0432&nbsp;\\u0440\\u0435\\u0441\\u0442\\u043e\\u0440\\u0430\\u043d\\u0430\\u0445 \\u0440\\u0430\\u0441\\u043f\\u0440\\u043e\\u0441\\u0442\\u0440\\u0430\\u043d\\u044f\\u0435\\u0442\\u0441\\u044f \\u0442\\u043e\\u043b\\u044c\\u043a\\u043e \\u043d\\u0430&nbsp;\\u043a\\u0430\\u0440\\u0442\\u044b Mir Supreme \\u0432&nbsp;\\u0440\\u0443\\u0431\\u043b\\u044f\\u0445 \\u0420\\u0424. \\u041f\\u043e\\u0434\\u0440\\u043e\\u0431\\u043d\\u044b\\u0435 \\u0443\\u0441\\u043b\\u043e\\u0432\\u0438\\u044f \\u043c\\u043e\\u0436\\u043d\\u043e \\u0443\\u0437\\u043d\\u0430\\u0442\\u044c \\u0432&nbsp;<a href=\\"\\/storage\\/2025\\/08\\/29\\/6e3f9b5626882f1b979029a2a8732642a97677f6.pdf\\">\\u041f\\u0440\\u0430\\u0432\\u0438\\u043b\\u0430\\u0445 \\u043e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u044f \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u0438\\u0445 \\u043a\\u0430\\u0440\\u0442 \\u0410\\u041e&nbsp;\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a \\u0441&nbsp;\\u0432\\u043e\\u0437\\u043c\\u043e\\u0436\\u043d\\u043e\\u0441\\u0442\\u044c\\u044e \\u0432\\u044b\\u043f\\u043b\\u0430\\u0442\\u044b \\u0432\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u044f \\u0437\\u0430&nbsp;\\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u043d\\u0438\\u0435 \\u043a\\u0430\\u0440\\u0442\\u044b<\\/a>.&nbsp;&nbsp;"},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"GqJL2FKxWf","type":"paragraph","data":{"text":"\\u0412\\u044b\\u0431\\u043e\\u0440 \\u043e\\u043f\\u0446\\u0438\\u0438 \\u043f\\u0440\\u043e\\u0433\\u0440\\u0430\\u043c\\u043c\\u044b \\u043b\\u043e\\u044f\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u0438 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0432 \\u0440\\u0430\\u0437\\u0434\\u0435\\u043b\\u0435 \\u00ab\\u0412\\u0430\\u0448\\u0438 \\u0431\\u043e\\u043d\\u0443\\u0441\\u044b\\u00bb \\u0432 Enter.UniCredit \\/ Mobile.UniCredit, \\u0432\\u044b\\u0431\\u0440\\u0430\\u043d\\u043d\\u0430\\u044f \\u043e\\u043f\\u0446\\u0438\\u044f \\u043c\\u043e\\u0436\\u0435\\u0442 \\u0431\\u044b\\u0442\\u044c \\u0438\\u0437\\u043c\\u0435\\u043d\\u0435\\u043d\\u0430 \\u043e\\u0434\\u0438\\u043d \\u0440\\u0430\\u0437 \\u0432 \\u043c\\u0435\\u0441\\u044f\\u0446. \\u041f\\u043e \\u0432\\u044b\\u0431\\u043e\\u0440\\u0443 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0430 \\u043b\\u044e\\u0431\\u043e\\u0435 \\u0438\\u0437 \\u0432\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u0439 \\u043d\\u0430\\u0447\\u0438\\u0441\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0431\\u0430\\u043b\\u043b\\u0430\\u043c\\u0438 \\u0411\\u0430\\u043d\\u043a\\u0430, \\u043a\\u043e\\u0442\\u043e\\u0440\\u044b\\u0435 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442 \\u043e\\u0431\\u043c\\u0435\\u043d\\u0438\\u0432\\u0430\\u0435\\u0442 \\u043d\\u0430 \\u0440\\u0443\\u0431\\u043b\\u0438 (1 \\u0431\\u0430\\u043b\\u043b = 1 \\u20bd), \\u0438\\u043b\\u0438 \\u043f\\u043e\\u043b\\u0443\\u0447\\u0430\\u0435\\u0442\\/\\u043f\\u0435\\u0440\\u0435\\u0447\\u0438\\u0441\\u043b\\u044f\\u0435\\u0442 \\u0431\\u043e\\u043d\\u0443\\u0441\\u0430\\u043c\\u0438\\/\\u043c\\u0438\\u043b\\u044f\\u043c\\u0438 \\u043d\\u0430 \\u043a\\u0430\\u0440\\u0442\\u0443 \\u043f\\u0430\\u0440\\u0442\\u043d\\u0435\\u0440\\u0430. \\u041f\\u0440\\u0438 \\u0437\\u0430\\u0447\\u0438\\u0441\\u043b\\u0435\\u043d\\u0438\\u0438 \\u043d\\u0430 \\u043a\\u0430\\u0440\\u0442\\u0443 \\u043f\\u0430\\u0440\\u0442\\u043d\\u0435\\u0440\\u0430 \\u0431\\u0430\\u043b\\u043b\\u044b \\u043a\\u043e\\u043d\\u0432\\u0435\\u0440\\u0442\\u0438\\u0440\\u0443\\u044e\\u0442\\u0441\\u044f \\u043d\\u0430 \\u0443\\u0441\\u043b\\u043e\\u0432\\u0438\\u044f\\u0445 \\u044d\\u0442\\u043e\\u0433\\u043e \\u043f\\u0430\\u0440\\u0442\\u043d\\u0435\\u0440\\u0430."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"SI-HaIRT0f","type":"paragraph","data":{"text":"\\u041e\\u043f\\u0446\\u0438\\u044f \\u00ab\\u0411\\u043b\\u0430\\u0433\\u043e\\u0442\\u0432\\u043e\\u0440\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u044c\\u00bb: \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430 \\u043f\\u0435\\u0440\\u0435\\u0447\\u0438\\u0441\\u043b\\u044f\\u044e\\u0442\\u0441\\u044f \\u0432 \\u0432\\u044b\\u0431\\u0440\\u0430\\u043d\\u043d\\u044b\\u0439 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u043c \\u0431\\u043b\\u0430\\u0433\\u043e\\u0442\\u0432\\u043e\\u0440\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0444\\u043e\\u043d\\u0434. \\u0412\\u044b\\u0431\\u043e\\u0440 \\u0444\\u043e\\u043d\\u0434\\u0430 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0432 \\u0440\\u0430\\u0437\\u0434\\u0435\\u043b\\u0435 \\u00ab\\u0412\\u0430\\u0448\\u0438 \\u0431\\u043e\\u043d\\u0443\\u0441\\u044b\\u00bb \\u0432 Enter.UniCredit \\/ Mobile.UniCredit. \\u0412\\u044b\\u0431\\u0440\\u0430\\u043d\\u043d\\u044b\\u0439 \\u0444\\u043e\\u043d\\u0434 \\u043c\\u043e\\u0436\\u0435\\u0442 \\u0431\\u044b\\u0442\\u044c \\u0438\\u0437\\u043c\\u0435\\u043d\\u0435\\u043d \\u043e\\u0434\\u0438\\u043d \\u0440\\u0430\\u0437 \\u0432 \\u043c\\u0435\\u0441\\u044f\\u0446. \\u041c\\u0430\\u043a\\u0441\\u0438\\u043c\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0440\\u0430\\u0437\\u043c\\u0435\\u0440 \\u043f\\u0435\\u0440\\u0435\\u0447\\u0438\\u0441\\u043b\\u0435\\u043d\\u043d\\u043e\\u0433\\u043e \\u0432 \\u0444\\u043e\\u043d\\u0434 \\u0432\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u044f \\u0432 \\u043c\\u0435\\u0441\\u044f\\u0446 \\u2014 30 000 \\u20bd.\\n\\n"},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"k9cDZTA_qR","type":"paragraph","data":{"text":"\\u041e\\u043f\\u0446\\u0438\\u044f \\u00ab\\u0420\\u0435\\u0441\\u0442\\u043e\\u0440\\u0430\\u043d\\u044b\\u00bb: \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430 \\u043f\\u0435\\u0440\\u0435\\u0447\\u0438\\u0441\\u043b\\u044f\\u044e\\u0442\\u0441\\u044f \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0443 \\u0432\\u044b\\u0431\\u0440\\u0430\\u043d\\u043d\\u044b\\u043c \\u0438\\u043c \\u0441\\u043f\\u043e\\u0441\\u043e\\u0431\\u043e\\u043c: \\u0440\\u0443\\u0431\\u043b\\u044f\\u043c\\u0438, \\u0431\\u0430\\u043b\\u043b\\u0430\\u043c\\u0438 \\u0426\\u0423\\u041c\\u0430, \\u043c\\u0438\\u043b\\u044f\\u043c\\u0438 \\u043f\\u0440\\u043e\\u0433\\u0440\\u0430\\u043c\\u043c\\u044b \\u00ab\\u0410\\u044d\\u0440\\u043e\\u0444\\u043b\\u043e\\u0442 \\u0411\\u043e\\u043d\\u0443\\u0441\\u00bb. \\u0412\\u044b\\u0431\\u043e\\u0440 \\u0441\\u043f\\u043e\\u0441\\u043e\\u0431\\u0430 \\u043f\\u043e\\u043b\\u0443\\u0447\\u0435\\u043d\\u0438\\u044f \\u0432\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u044f \\u043f\\u043e \\u043e\\u043f\\u0446\\u0438\\u0438 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0432 \\u0440\\u0430\\u0437\\u0434\\u0435\\u043b\\u0435 \\u00ab\\u0412\\u0430\\u0448\\u0438 \\u0431\\u043e\\u043d\\u0443\\u0441\\u044b\\u00bb \\u0432 Enter.UniCredit \\/ Mobile.UniCredit, \\u043c\\u043e\\u0436\\u0435\\u0442 \\u0431\\u044b\\u0442\\u044c \\u0438\\u0437\\u043c\\u0435\\u043d\\u0435\\u043d \\u043e\\u0434\\u0438\\u043d \\u0440\\u0430\\u0437 \\u0432 \\u043c\\u0435\\u0441\\u044f\\u0446. \\u041c\\u0430\\u043a\\u0441\\u0438\\u043c\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0440\\u0430\\u0437\\u043c\\u0435\\u0440 \\u0432\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u044f \\u0432 \\u043c\\u0435\\u0441\\u044f\\u0446 \\u2014 30 000 \\u20bd."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"FJmaDQ2plX","type":"paragraph","data":{"text":"\\u041e\\u043f\\u0446\\u0438\\u044f \\u00ab\\u041c\\u0438\\u043b\\u0438\\u00bb:&nbsp;\\u043c\\u0438\\u043b\\u0438 \\u043f\\u0435\\u0440\\u0435\\u0447\\u0438\\u0441\\u043b\\u044f\\u044e\\u0442\\u0441\\u044f \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0443 \\u0437\\u0430&nbsp;\\u043b\\u044e\\u0431\\u044b\\u0435 \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u043f\\u043e&nbsp;\\u043a\\u0430\\u0440\\u0442\\u0435, \\u0430&nbsp;\\u0442\\u0430\\u043a\\u0436\\u0435 \\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0435 \\u043c\\u0438\\u043b\\u0438 \\u0437\\u0430&nbsp;\\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u043d\\u0430&nbsp;<a href=\\"https:\\/\\/travel.unicredit.ru\\/\\" target=\\"_blank\\">travel.unicredit.ru<\\/a>. \\u0412\\u044b\\u0431\\u043e\\u0440 \\u0441\\u043f\\u043e\\u0441\\u043e\\u0431\\u0430 \\u043f\\u043e\\u043b\\u0443\\u0447\\u0435\\u043d\\u0438\\u044f \\u0432\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u044f \\u043f\\u043e&nbsp;\\u043e\\u043f\\u0446\\u0438\\u0438 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0432&nbsp;\\u0440\\u0430\\u0437\\u0434\\u0435\\u043b\\u0435 \\u00ab\\u0412\\u0430\\u0448\\u0438 \\u0431\\u043e\\u043d\\u0443\\u0441\\u044b\\u00bb \\u0432&nbsp;Enter.UniCredit \\/ Mobile.UniCredit, \\u043c\\u043e\\u0436\\u0435\\u0442 \\u0431\\u044b\\u0442\\u044c \\u0438\\u0437\\u043c\\u0435\\u043d\\u0435\\u043d \\u043e\\u0434\\u0438\\u043d \\u0440\\u0430\\u0437 \\u0432&nbsp;\\u043c\\u0435\\u0441\\u044f\\u0446. \\u041c\\u0430\\u043a\\u0441\\u0438\\u043c\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0440\\u0430\\u0437\\u043c\\u0435\\u0440 \\u0432\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u044f \\u0432&nbsp;\\u043c\\u0435\\u0441\\u044f\\u0446&nbsp;\\u2014 30&nbsp;000 \\u043c\\u0438\\u043b\\u044c \\u0437\\u0430&nbsp;\\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u043f\\u043e&nbsp;\\u043a\\u0430\\u0440\\u0442\\u0435 \\u0438&nbsp;\\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0435 \\u043c\\u0438\\u043b\\u0438 \\u0432&nbsp;\\u0440\\u0430\\u0437\\u043c\\u0435\\u0440\\u0435 30&nbsp;000 \\u043c\\u0438\\u043b\\u044c \\u0437\\u0430&nbsp;\\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u043d\\u0430&nbsp;<a href=\\"https:\\/\\/travel.unicredit.ru\\/\\" target=\\"_blank\\">travel.unicredit.ru<\\/a>.&nbsp;&nbsp;"},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"D-OBiWLd6R","type":"paragraph","data":{"text":"\\u0411\\u0430\\u043d\\u043a \\u0432\\u043f\\u0440\\u0430\\u0432\\u0435 \\u0441\\u0430\\u043c\\u043e\\u0441\\u0442\\u043e\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e \\u043e\\u043f\\u0440\\u0435\\u0434\\u0435\\u043b\\u044f\\u0442\\u044c \\u043f\\u0435\\u0440\\u0435\\u0447\\u0435\\u043d\\u044c \\u0440\\u0430\\u0441\\u0445\\u043e\\u0434\\u043d\\u044b\\u0445 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0439, \\u043f\\u043e \\u043a\\u043e\\u0442\\u043e\\u0440\\u044b\\u043c \\u0432\\u043e\\u0437\\u043d\\u0430\\u0433\\u0440\\u0430\\u0436\\u0434\\u0435\\u043d\\u0438\\u0435 \\u043d\\u0435 \\u043d\\u0430\\u0447\\u0438\\u0441\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"z1lgmAiqZI","type":"paragraph","data":{"text":"4.&nbsp;\\n\\n\\u0417\\u0430&nbsp;\\u0431\\u0440\\u043e\\u043d\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u0438\\u0435 \\u043e\\u0442\\u0435\\u043b\\u0435\\u0439, \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u0430\\u0432\\u0438\\u0430 \\u0438&nbsp;\\u0436\\/\\u0434 \\u0431\\u0438\\u043b\\u0435\\u0442\\u043e\\u0432 \\u043d\\u0430&nbsp;\\u0441\\u0430\\u0439\\u0442\\u0435&nbsp;<a href=\\"https:\\/\\/travel.unicredit.ru\\/\\" target=\\"_blank\\">travel.unicredit.ru<\\/a>.&nbsp;&nbsp;"},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"DTirjIDfKL","type":"paragraph","data":{"text":"5.&nbsp;\\u0414\\u043b\\u044f \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u0435\\u043d\\u0438\\u044f \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u043d\\u0430 \\u0441\\u0443\\u043c\\u043c\\u0443 \\u0441\\u0432\\u044b\\u0448\\u0435 1 000 \\u20bd \\u043c\\u043e\\u0436\\u0435\\u0442 \\u043f\\u043e\\u0442\\u0440\\u0435\\u0431\\u043e\\u0432\\u0430\\u0442\\u044c\\u0441\\u044f \\u0432\\u0432\\u0435\\u0441\\u0442\\u0438 \\u041f\\u0418\\u041d-\\u043a\\u043e\\u0434 \\u0438\\u043b\\u0438 \\u043f\\u043e\\u0434\\u043f\\u0438\\u0441\\u0430\\u0442\\u044c \\u0447\\u0435\\u043a (\\u0441\\u043b\\u0438\\u043f)."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"3UdHDTPQHD","type":"paragraph","data":{"text":"6.&nbsp;\\u041f\\u0440\\u0438 \\u0441\\u043e\\u0432\\u0435\\u0440\\u0448\\u0435\\u043d\\u0438\\u0438 \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u0432 \\u0438\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442-\\u043c\\u0430\\u0433\\u0430\\u0437\\u0438\\u043d\\u0435 \\u0432\\u044b \\u0431\\u0443\\u0434\\u0435\\u0442\\u0435 \\u0430\\u0432\\u0442\\u043e\\u043c\\u0430\\u0442\\u0438\\u0447\\u0435\\u0441\\u043a\\u0438 \\u043f\\u0435\\u0440\\u0435\\u043d\\u0430\\u043f\\u0440\\u0430\\u0432\\u043b\\u0435\\u043d\\u044b \\u043d\\u0430 \\u0441\\u043f\\u0435\\u0446\\u0438\\u0430\\u043b\\u044c\\u043d\\u0443\\u044e \\u0441\\u0442\\u0440\\u0430\\u043d\\u0438\\u0446\\u0443 \\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430. \\u041e\\u0434\\u043d\\u043e\\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u043e \\u043d\\u0430 \\u043d\\u043e\\u043c\\u0435\\u0440 \\u0432\\u0430\\u0448\\u0435\\u0433\\u043e \\u043c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u043e\\u0433\\u043e \\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d\\u0430, \\u043f\\u043e\\u0434\\u043a\\u043b\\u044e\\u0447\\u0435\\u043d\\u043d\\u043e\\u0433\\u043e \\u043a \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u0435 SMS.Uni\\u0421redit, \\u0421\\u041c\\u0421-\\u0441\\u043e\\u043e\\u0431\\u0449\\u0435\\u043d\\u0438\\u0435\\u043c \\u0431\\u0443\\u0434\\u0435\\u0442 \\u043d\\u0430\\u043f\\u0440\\u0430\\u0432\\u043b\\u0435\\u043d \\u043e\\u0434\\u043d\\u043e\\u0440\\u0430\\u0437\\u043e\\u0432\\u044b\\u0439 \\u043f\\u0430\\u0440\\u043e\\u043b\\u044c, \\u043a\\u043e\\u0442\\u043e\\u0440\\u044b\\u0439 \\u043d\\u0435\\u043e\\u0431\\u0445\\u043e\\u0434\\u0438\\u043c\\u043e \\u0432\\u0432\\u0435\\u0441\\u0442\\u0438 \\u0432 \\u0441\\u043f\\u0435\\u0446\\u0438\\u0430\\u043b\\u044c\\u043d\\u043e\\u0435 \\u043f\\u043e\\u043b\\u0435 \\u043d\\u0430 \\u043e\\u0442\\u043a\\u0440\\u044b\\u0432\\u0448\\u0435\\u0439\\u0441\\u044f \\u0441\\u0442\\u0440\\u0430\\u043d\\u0438\\u0446\\u0435. \\u0415\\u0441\\u043b\\u0438 \\u043f\\u0430\\u0440\\u043e\\u043b\\u044c \\u0432\\u0432\\u0435\\u0434\\u0435\\u043d \\u043a\\u043e\\u0440\\u0440\\u0435\\u043a\\u0442\\u043d\\u043e, \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u044f \\u043f\\u043e \\u043a\\u0430\\u0440\\u0442\\u0435 \\u0431\\u0443\\u0434\\u0435\\u0442 \\u043e\\u0434\\u043e\\u0431\\u0440\\u0435\\u043d\\u0430."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"Uz6iitlPcN","type":"paragraph","data":{"text":"7. \\u0423\\u0441\\u043b\\u0443\\u0433\\u0443 \\u043f\\u043e&nbsp;\\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u0438\\u044e \\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u044f\\u0435\\u0442 \\u0421\\u0410\\u041e \\u00ab\\u0420\\u0415\\u0421\\u041e-\\u0413\\u0430\\u0440\\u0430\\u043d\\u0442\\u0438\\u044f\\u00bb (\\u041b\\u0438\\u0446\\u0435\\u043d\\u0437\\u0438\\u044f C\\u041b \\u2116&nbsp;1209 \\u043e\\u0442&nbsp;22.02.2022&nbsp;\\u0433. \\u0432\\u044b\\u0434\\u0430\\u043d\\u0430 \\u0411\\u0430\\u043d\\u043a\\u043e\\u043c \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438).&nbsp;<a href=\\"https:\\/\\/reso.ru\\/partners\\/unicredit\\/\\" target=\\"_blank\\">reso.ru<\\/a>"},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}},{"id":"lhZjz6bAxI","type":"paragraph","data":{"text":"\\u0423\\u0441\\u043b\\u0443\\u0433\\u0430 \\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f \\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0434\\u043b\\u044f \\u0434\\u0435\\u0440\\u0436\\u0430\\u0442\\u0435\\u043b\\u0435\\u0439 \\u043a\\u0430\\u0440\\u0442 \\u0432&nbsp;\\u0432\\u043e\\u0437\\u0440\\u0430\\u0441\\u0442\\u0435 \\u0434\\u043e&nbsp;75&nbsp;\\u043b\\u0435\\u0442 (\\u0432\\u043a\\u043b\\u044e\\u0447\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e)."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01997aed-2dc6-700b-865e-9c85bc55decc',
                ],
                7 => [
                    'id' => 1755,
                    'title' => 'Сотрудничество с Музеем',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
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
                        'content' => '{"time":1761132224652,"blocks":[{"id":"4vH37OnVsr","type":"header","data":{"text":"\\u0421\\u043e\\u0442\\u0440\\u0443\\u0434\\u043d\\u0438\\u0447\\u0435\\u0441\\u0442\\u0432\\u043e \\u0441 \\u041c\\u0443\\u0437\\u0435\\u0435\\u043c","level":2},"tunes":{"anchorTune":{"id":null}}},{"id":"mpPzD8coQO","type":"responsive_image","data":{"images":[{"group":"editor_section_lg","hash":"4a7d6bfb21418870ab2aa7c0847f3aefe6418721"},{"group":"editor_section_xxl","hash":"4a7d6bfb21418870ab2aa7c0847f3aefe6418721"},{"group":"editor_section_xs","hash":"4a52d6f062f3d2ab84864af262b2e101da7bb1bb"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}},{"id":"gZWhuDqJ5n","type":"paragraph","data":{"text":"\\u0412\\u043e\\u0437\\u043c\\u043e\\u0436\\u043d\\u043e\\u0441\\u0442\\u0438 \\u043f\\u0440\\u043e\\u0433\\u0440\\u0430\\u043c\\u043c\\u044b \\u043b\\u043e\\u044f\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u0438&nbsp;<b>\\u00ab\\u0414\\u0440\\u0443\\u0437\\u044c\\u044f \\u041f\\u0443\\u0448\\u043a\\u0438\\u043d\\u0441\\u043a\\u043e\\u0433\\u043e\\u00bb<\\/b>. \\u0422\\u0430\\u043a, \\u0432\\u043b\\u0430\\u0434\\u0435\\u043b\\u0435\\u0446 \\u043a\\u0430\\u0440\\u0442\\u044b \\u0438&nbsp;\\u0435\\u0433\\u043e \\u0441\\u043f\\u0443\\u0442\\u043d\\u0438\\u043a\\/\\u0441\\u043f\\u0443\\u0442\\u043d\\u0438\\u0446\\u0430 \\u043c\\u043e\\u0433\\u0443\\u0442 \\u043f\\u043e\\u0441\\u0435\\u0449\\u0430\\u0442\\u044c \\u0431\\u0435\\u0437 \\u0431\\u0438\\u043b\\u0435\\u0442\\u0430 \\u0438&nbsp;\\u0431\\u0435\\u0437 \\u043e\\u0447\\u0435\\u0440\\u0435\\u0434\\u0438 \\u0432\\u0441\\u0435 \\u0432\\u044b\\u0441\\u0442\\u0430\\u0432\\u043a\\u0438 \\u0438&nbsp;\\u043f\\u043e\\u0441\\u0442\\u043e\\u044f\\u043d\\u043d\\u0443\\u044e \\u044d\\u043a\\u0441\\u043f\\u043e\\u0437\\u0438\\u0446\\u0438\\u044e \\u043c\\u0443\\u0437\\u0435\\u044f&nbsp;<b>\\u0413\\u041c\\u0418\\u0418 \\u0438\\u043c. \\u0410.\\u0421. \\u041f\\u0443\\u0448\\u043a\\u0438\\u043d\\u0430<\\/b>&nbsp;\\u0432&nbsp;\\u041c\\u043e\\u0441\\u043a\\u0432\\u0435, \\u0430&nbsp;\\u0442\\u0430\\u043a\\u0436\\u0435 \\u043c\\u0435\\u0440\\u043e\\u043f\\u0440\\u0438\\u044f\\u0442\\u0438\\u044f \\u0432&nbsp;\\u0440\\u0430\\u043c\\u043a\\u0430\\u0445 \\u043f\\u0440\\u043e\\u0433\\u0440\\u0430\\u043c\\u043c\\u044b \\u00ab\\u041f\\u044f\\u0442\\u043d\\u0438\\u0446\\u044b \\u0432&nbsp;\\u041f\\u0443\\u0448\\u043a\\u0438\\u043d\\u0441\\u043a\\u043e\\u043c\\u00bb. \\u041a\\u0440\\u043e\\u043c\\u0435 \\u0442\\u043e\\u0433\\u043e, \\u0432\\u043b\\u0430\\u0434\\u0435\\u043b\\u044c\\u0446\\u0430\\u043c \\u043a\\u0430\\u0440\\u0442\\u044b \\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0440\\u0435\\u0434\\u043a\\u0430\\u044f \\u0432\\u043e\\u0437\\u043c\\u043e\\u0436\\u043d\\u043e\\u0441\\u0442\\u044c \\u043e\\u0441\\u043c\\u0430\\u0442\\u0440\\u0438\\u0432\\u0430\\u0442\\u044c \\u0432\\u044b\\u0441\\u0442\\u0430\\u0432\\u043a\\u0438 \\u0434\\u043e&nbsp;\\u043e\\u0442\\u043a\\u0440\\u044b\\u0442\\u0438\\u044f \\u043c\\u0443\\u0437\\u0435\\u044f \\u0434\\u043b\\u044f \\u043f\\u0443\\u0431\\u043b\\u0438\\u043a\\u0438*."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"CxipJ9yQWQ","type":"paragraph","data":{"text":"* \\u041f\\u043e\\u0441\\u0435\\u0449\\u0435\\u043d\\u0438\\u0435 \\u0432\\u044b\\u0441\\u0442\\u0430\\u0432\\u043e\\u043a \\u0434\\u043e&nbsp;\\u043e\\u0442\\u043a\\u0440\\u044b\\u0442\\u0438\\u044f \\u043c\\u0443\\u0437\\u0435\\u044f \\u0434\\u043b\\u044f \\u043f\\u0443\\u0431\\u043b\\u0438\\u043a\\u0438&nbsp;\\u2014 \\u043e\\u0434\\u0438\\u043d \\u0440\\u0430\\u0437 \\u0432&nbsp;\\u043c\\u0435\\u0441\\u044f\\u0446 \\u043f\\u043e&nbsp;\\u0432\\u0442\\u043e\\u0440\\u043d\\u0438\\u043a\\u0430\\u043c \\u0441&nbsp;10:00 \\u0434\\u043e&nbsp;11:00; \\u0434\\u0430\\u0442\\u044b \\u043e\\u0431\\u044a\\u044f\\u0432\\u043b\\u044f\\u044e\\u0442\\u0441\\u044f \\u043d\\u0430&nbsp;\\u0441\\u0430\\u0439\\u0442\\u0435 \\u0438&nbsp;\\u0432&nbsp;\\u0438\\u043d\\u0444\\u043e\\u0440\\u043c\\u0430\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u043c \\u0431\\u044e\\u043b\\u043b\\u0435\\u0442\\u0435\\u043d\\u0435."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01997ac5-5689-7199-9356-7616ee502cc4',
                ],
                8 => [
                    'id' => 1920,
                    'title' => 'Хлебные крошки',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a907b-44d5-7007-9be9-0b0e05ee6b10',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/28/14ae6c0ba38d48ad0fce62fc88f167054a835f21.jpg',
                    'key' => 'translation|ru|01997ac5-5689-7199-9356-7616ee502cc4',
                    'original_name' => 'photo_2025-09-29_17-30-53.jpg',
                    'group' => 'editor_section_xs',
                ],
                1 => [
                    'path' => '2025/10/28/0f540bc600206510de80f884e0d6aef951a9643e.jpg',
                    'key' => 'translation|ru|01997ac5-5689-7199-9356-7616ee502cc4',
                    'original_name' => 'photo_2025-09-29_17-30-57.jpg',
                    'group' => 'editor_section_xs',
                ],
            ],
        ];
    }
};
