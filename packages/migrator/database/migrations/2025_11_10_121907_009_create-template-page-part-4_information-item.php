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
                    'id' => '019a6c99-e870-71b3-8dbf-76d0abf3d5d2',
                    'active' => true,
                    'type' => 'universal_card',
                    'sort' => 50,
                    'information_id' => '019a6c99-aa00-70b0-adb9-c7c48bae9585',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => 'base',
                ],
                1 => [
                    'id' => '019a6c76-a3bb-72be-ad36-6aa6ad3ecd83',
                    'active' => true,
                    'type' => 'icon_title_text',
                    'sort' => 2,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
                2 => [
                    'id' => '019a6c77-7ec2-71d3-9b59-e4f966878177',
                    'active' => true,
                    'type' => 'icon_title_text',
                    'sort' => 3,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
                3 => [
                    'id' => '019a6c6e-cd84-73c0-a817-6c44463ef83b',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 0,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
                4 => [
                    'id' => '019a6c81-aa26-72b1-8a39-1d8ad141ebe5',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
                5 => [
                    'id' => '019a6c84-7247-7067-820a-be040c0dde9c',
                    'active' => true,
                    'type' => 'document',
                    'sort' => 50,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => 'document_base',
                ],
                6 => [
                    'id' => '019a6c8f-46c5-7165-a795-b44d638d42d0',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 50,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
                7 => [
                    'id' => '019a6c90-546e-729a-9ab7-774600544862',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 50,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
                8 => [
                    'id' => '019a6c90-caf9-70d7-a8d7-ad5e6762d002',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 50,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
                9 => [
                    'id' => '019a6c92-2af6-7253-a2b1-a770851a560a',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 50,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => null,
                    'information_item_id' => '019a6c84-7247-7067-820a-be040c0dde9c',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'title' => 'Accordion',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '019a6c92-2af6-7253-a2b1-a770851a560a',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                2 => [
                    'data' => [
                        'title' => 'Accordion',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '019a6c8f-46c5-7165-a795-b44d638d42d0',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'time' => 1762757967305,
                        'blocks' => [
                            0 => [
                                'id' => 'JdXvEq5gAG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Content',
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
                        'title' => 'Accordion',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '019a6c8f-46c5-7165-a795-b44d638d42d0',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                4 => [
                    'data' => [
                        'textTitle' => 'Title',
                        'icon' => 'svg-one',
                        'content' => '{"time":1762756333765,"blocks":[{"id":"lyssGsVtOi","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Text</span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a6c76-a3bb-72be-ad36-6aa6ad3ecd83',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                5 => [
                    'data' => [
                        'textTitle' => 'Title',
                        'icon' => 'svg-one',
                        'content' => null,
                    ],
                    'information_item_id' => '019a6c76-a3bb-72be-ad36-6aa6ad3ecd83',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                6 => [
                    'data' => [
                        'textTitle' => 'Title',
                        'icon' => 'svg-two',
                        'content' => '{"time":1762756385520,"blocks":[{"id":"1RTTQNfCmI","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Text</span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a6c77-7ec2-71d3-9b59-e4f966878177',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                7 => [
                    'data' => [
                        'textTitle' => 'Title',
                        'icon' => 'svg-two',
                        'content' => null,
                    ],
                    'information_item_id' => '019a6c77-7ec2-71d3-9b59-e4f966878177',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                8 => [
                    'data' => [
                        'title' => 'Accordion',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '019a6c90-546e-729a-9ab7-774600544862',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'time' => 1762758004987,
                        'blocks' => [
                            0 => [
                                'id' => 'IgovabuuOD',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<span style="white-space-collapse: preserve;">Lorem ipsum dolor sit amet, consectetur adipisci elit, sed eiusmod tempor incidunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrum exercitationem ullam.</span>',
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
                9 => [
                    'data' => [
                        'title' => 'Accordion',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '019a6c90-546e-729a-9ab7-774600544862',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                10 => [
                    'data' => [
                        'title' => 'Accordion',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '019a6c92-2af6-7253-a2b1-a770851a560a',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'time' => 1762758195387,
                        'blocks' => [
                            0 => [
                                'id' => 'LSm0NBL_lT',
                                'type' => 'custom_table',
                                'data' => [
                                    'rows' => [
                                        0 => [
                                            0 => [
                                                'content' => '<span style="white-space-collapse: preserve;"><b>Заголовок</b></span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => 'rgb(234, 251, 254)',
                                                'isHeader' => false,
                                            ],
                                            1 => [
                                                'content' => '<span style="white-space-collapse: preserve;"><b>Заголовок</b></span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => 'rgb(234, 251, 254)',
                                                'isHeader' => false,
                                            ],
                                        ],
                                        1 => [
                                            0 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                            1 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                        ],
                                        2 => [
                                            0 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                            1 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                        ],
                                        3 => [
                                            0 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                            1 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                        ],
                                        4 => [
                                            0 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                            1 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                        ],
                                        5 => [
                                            0 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                            1 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                        ],
                                        6 => [
                                            0 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                            1 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                        ],
                                        7 => [
                                            0 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
                                            ],
                                            1 => [
                                                'content' => '<span style="white-space-collapse: preserve;">Текст</span>',
                                                'colspan' => 1,
                                                'rowspan' => 1,
                                                'display' => true,
                                                'bgColor' => '',
                                                'isHeader' => false,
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
                ],
                11 => [
                    'data' => [
                        'title' => 'Title',
                        'description' => null,
                        'content' => '{"time":1762756961171,"blocks":[{"id":"htt2GbYS5k","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Title<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"orAO42UZhi","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Text<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"WzKjOPdzIh","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Title<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"D3SJD18lT4","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Text<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"VYc_wITdRf","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}},{"id":"ND38hH5hm_","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Title<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"oOK-q46kFR","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Text<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"kiyweDJTRU","type":"responsive_gallery","data":{"images":[{"editor_section_xs":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_lg":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_xxl":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"}},{"editor_section_xs":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_lg":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_xxl":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"}}]},"tunes":{"anchorTune":{"id":null}}},{"id":"62fv4nJ_fd","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Title<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"rWlc6c_aHx","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">(\\u043d\\u0438\\u0436\\u0435 \\u0434\\u043e\\u043b\\u0436\\u043d\\u043e \\u0431\\u044b\\u0442\\u044c \\u0432\\u0438\\u0434\\u0435\\u043e)<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"BdCiSxd-Pm","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a6c6e-cd84-73c0-a817-6c44463ef83b',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => 'pb-40',
                                    'xs' => 'pb-20',
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'content' => null,
                ],
                12 => [
                    'data' => [
                        'title' => 'Таблица',
                        'description' => null,
                        'content' => '{"time":1762757167129,"blocks":[{"id":"oI44lYOQhE","type":"custom_table","data":{"rows":[[{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>\\u0417\\u0430\\u0433\\u043e\\u043b\\u043e\\u0432\\u043e\\u043a<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(234, 251, 254)","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>\\u0417\\u0430\\u0433\\u043e\\u043b\\u043e\\u0432\\u043e\\u043a<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(234, 251, 254)","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}]],"colgroup":[{"span":1,"width":""},{"span":1,"width":""}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a6c81-aa26-72b1-8a39-1d8ad141ebe5',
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
                                    'xxl' => 'pb-40',
                                    'xs' => 'pb-20',
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'content' => null,
                ],
                13 => [
                    'data' => [
                        'title' => 'Accordion',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '019a6c90-caf9-70d7-a8d7-ad5e6762d002',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'time' => 1762758050636,
                        'blocks' => [
                            0 => [
                                'id' => 'YgIlz0twDK',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<span style="white-space-collapse: preserve;">Text</span>',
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
                                'id' => 'oV6zXGqDuL',
                                'type' => 'responsive_image',
                                'data' => [
                                    'images' => [
                                        0 => [
                                            'group' => 'editor_section_xs',
                                            'hash' => 'fcac79bce855215eb2ca390e176f2d7f16e0121e',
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
                            2 => [
                                'id' => '88mF-fLMkb',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<span style="white-space-collapse: preserve;">Text</span>',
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
                14 => [
                    'data' => [
                        'title' => 'Accordion',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '019a6c90-caf9-70d7-a8d7-ad5e6762d002',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                15 => [
                    'data' => [
                        'title' => null,
                        'description' => null,
                    ],
                    'information_item_id' => '019a6c99-e870-71b3-8dbf-76d0abf3d5d2',
                    'locale' => 'ru',
                    'settings' => [
                        'additional' => [
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                            'bg_primary' => '0',
                        ],
                        'classes' => [
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-6',
                                    'xs' => null,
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
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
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
                        'is_hidden' => '0',
                    ],
                    'content' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/10/d6d69d57e93a8d02c8b23b6c1fed5817ff98be01.jpg',
                    'key' => 'translation|ru|019a6c6e-cd84-73c0-a817-6c44463ef83b',
                    'original_name' => 'Banner.jpg',
                    'group' => 'editor_section_xs',
                ],
                1 => [
                    'path' => '2025/11/10/d6d69d57e93a8d02c8b23b6c1fed5817ff98be01.jpg',
                    'key' => 'translation|ru|019a6c90-caf9-70d7-a8d7-ad5e6762d002',
                    'original_name' => 'Banner.jpg',
                    'group' => 'editor_section_xs',
                ],
            ],
        ];
    }
};
