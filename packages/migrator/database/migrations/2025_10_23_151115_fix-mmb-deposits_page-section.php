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
                    'id' => '0197f963-82b0-70ca-9a36-c2d5cc99d165',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '0197f318-d7f0-71c6-b869-222f382fdb1b',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0199ffb2-bbe1-7139-93ac-8f4ea9f7b552',
                    'active' => true,
                    'sort' => 80,
                    'page_builder_id' => '0197f318-d7f0-71c6-b869-222f382fdb1b',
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
                    'id' => 1739,
                    'title' => 'Об услуге',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => 'mt-60',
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
                        'content' => '{"time":1761221324781,"blocks":[{"id":"XSwonxl_Di","type":"paragraph","data":{"text":"\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a \\u043f\\u0440\\u0438\\u043d\\u0438\\u043c\\u0430\\u0435\\u0442 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u0432&nbsp;\\u0441\\u0440\\u043e\\u0447\\u043d\\u044b\\u0435 \\u0432\\u043a\\u043b\\u0430\\u0434\\u044b (\\u0434\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u044b)."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"0fD_wtSKZU","type":"paragraph","data":{"text":"\\u0412&nbsp;\\u044d\\u0442\\u0438\\u0445 \\u0446\\u0435\\u043b\\u044f\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442 \\u043f\\u0435\\u0440\\u0435\\u0434\\u0430\\u0435\\u0442 \\u0432&nbsp;\\u0431\\u0430\\u043d\\u043a \\u0417\\u0430\\u044f\\u0432\\u043b\\u0435\\u043d\\u0438\\u0435-\\u0434\\u043e\\u0433\\u043e\\u0432\\u043e\\u0440 \\u043d\\u0430&nbsp;\\u0440\\u0430\\u0437\\u043c\\u0435\\u0449\\u0435\\u043d\\u0438\\u0435 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432 \\u0432&nbsp;\\u0434\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442 \\u0438\\u043b\\u0438&nbsp;\\u0441\\u043e\\u0437\\u0434\\u0430\\u0435\\u0442 \\u0441\\u043e\\u043e\\u0442\\u0432\\u0435\\u0442\\u0441\\u0442\\u0432\\u0443\\u044e\\u0449\\u0443\\u044e \\u0437\\u0430\\u044f\\u0432\\u043a\\u0443 \\u0432&nbsp;\\u0438\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442-\\u0431\\u0430\\u043d\\u043a\\u0435 Business.Online. \\u0414\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430, \\u043d\\u0430\\u0445\\u043e\\u0434\\u044f\\u0449\\u0438\\u0435\\u0441\\u044f \\u0432\\u043e&nbsp;\\u0432\\u043a\\u043b\\u0430\\u0434\\u0435, \\u0443\\u0447\\u0438\\u0442\\u044b\\u0432\\u0430\\u044e\\u0442\\u0441\\u044f \\u043d\\u0430&nbsp;\\u0434\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u043d\\u044b\\u0445 \\u0441\\u0447\\u0435\\u0442\\u0430\\u0445."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"h5vCWuRVBC","type":"paragraph","data":{"text":"\\u041c\\u0438\\u043d\\u0438\\u043c\\u0430\\u043b\\u044c\\u043d\\u0430\\u044f \\u0441\\u0443\\u043c\\u043c\\u0430, \\u043f\\u0440\\u0438\\u043d\\u0438\\u043c\\u0430\\u0435\\u043c\\u0430\\u044f \\u0432&nbsp;\\u0441\\u0440\\u043e\\u0447\\u043d\\u044b\\u0439 \\u0432\\u043a\\u043b\\u0430\\u0434 \\u0432&nbsp;\\u0440\\u0443\\u0431\\u043b\\u044f\\u0445&nbsp;\\u2014 500&nbsp;000&nbsp;\\u20bd. \\u041f\\u0440\\u0438\\u0432\\u043b\\u0435\\u0447\\u0435\\u043d\\u0438\\u0435 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432 \\u0432\\u043e&nbsp;\\u0432\\u043a\\u043b\\u0430\\u0434 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u043d\\u0430&nbsp;\\u0441\\u0440\\u043e\\u043a \\u043e\\u0442&nbsp;7&nbsp;\\u0434\\u043d\\u0435\\u0439 \\u0434\\u043e&nbsp;12&nbsp;\\u043c\\u0435\\u0441\\u044f\\u0446\\u0435\\u0432."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"r6PO6wpm6t","type":"paragraph","data":{"text":"\\u041d\\u0430&nbsp;\\u0441\\u0443\\u043c\\u043c\\u0443 \\u0441\\u0440\\u043e\\u0447\\u043d\\u043e\\u0433\\u043e \\u0432\\u043a\\u043b\\u0430\\u0434\\u0430 \\u0431\\u0430\\u043d\\u043a \\u043d\\u0430\\u0447\\u0438\\u0441\\u043b\\u044f\\u0435\\u0442 \\u043f\\u0440\\u043e\\u0446\\u0435\\u043d\\u0442\\u044b \\u043f\\u043e&nbsp;\\u0443\\u0441\\u0442\\u0430\\u043d\\u043e\\u0432\\u043b\\u0435\\u043d\\u043d\\u043e\\u0439 \\u043f\\u0440\\u043e\\u0446\\u0435\\u043d\\u0442\\u043d\\u043e\\u0439 \\u0441\\u0442\\u0430\\u0432\\u043a\\u0435, \\u043a\\u043e\\u0442\\u043e\\u0440\\u044b\\u0435 \\u0432\\u044b\\u043f\\u043b\\u0430\\u0447\\u0438\\u0432\\u0430\\u044e\\u0442\\u0441\\u044f \\u0432&nbsp;\\u0434\\u0435\\u043d\\u044c \\u043e\\u043a\\u043e\\u043d\\u0447\\u0430\\u043d\\u0438\\u044f \\u0441\\u0440\\u043e\\u043a\\u0430 \\u0432\\u043a\\u043b\\u0430\\u0434\\u0430. \\u041f\\u0440\\u043e\\u0446\\u0435\\u043d\\u0442\\u043d\\u0430\\u044f \\u0441\\u0442\\u0430\\u0432\\u043a\\u0430 \\u043f\\u043e&nbsp;\\u0441\\u0440\\u043e\\u0447\\u043d\\u043e\\u043c\\u0443 \\u0432\\u043a\\u043b\\u0430\\u0434\\u0443 \\u0444\\u0438\\u043a\\u0441\\u0438\\u0440\\u0443\\u0435\\u0442\\u0441\\u044f \\u043d\\u0430&nbsp;\\u0432\\u0435\\u0441\\u044c \\u0441\\u0440\\u043e\\u043a \\u0432\\u043a\\u043b\\u0430\\u0434\\u0430."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"3CdQuDsq0U","type":"paragraph","data":{"text":"\\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442 \\u043d\\u0435&nbsp;\\u043f\\u0440\\u0435\\u0434\\u0443\\u0441\\u043c\\u0430\\u0442\\u0440\\u0438\\u0432\\u0430\\u0435\\u0442 \\u0432\\u043e\\u0437\\u043c\\u043e\\u0436\\u043d\\u043e\\u0441\\u0442\\u0438 \\u0434\\u043e\\u0441\\u0440\\u043e\\u0447\\u043d\\u043e\\u0433\\u043e \\u0438\\u0437\\u044a\\u044f\\u0442\\u0438\\u044f, \\u0430\\u0432\\u0442\\u043e\\u043c\\u0430\\u0442\\u0438\\u0447\\u0435\\u0441\\u043a\\u043e\\u0433\\u043e \\u043f\\u0435\\u0440\\u0435\\u0440\\u0430\\u0437\\u043c\\u0435\\u0449\\u0435\\u043d\\u0438\\u044f, \\u0447\\u0430\\u0441\\u0442\\u0438\\u0447\\u043d\\u043e\\u0433\\u043e \\u0441\\u043d\\u044f\\u0442\\u0438\\u044f \\u0438&nbsp;\\u043f\\u043e\\u043f\\u043e\\u043b\\u043d\\u0435\\u043d\\u0438\\u044f. \\u041f\\u0440\\u0438\\u043d\\u0438\\u043c\\u0430\\u0435\\u043c\\u044b\\u0435 \\u0432&nbsp;\\u0441\\u0440\\u043e\\u0447\\u043d\\u044b\\u0439 \\u0432\\u043a\\u043b\\u0430\\u0434 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430 \\u0441\\u043f\\u0438\\u0441\\u044b\\u0432\\u0430\\u044e\\u0442\\u0441\\u044f \\u0441&nbsp;\\u0440\\u0430\\u0441\\u0447\\u0435\\u0442\\u043d\\u043e\\u0433\\u043e \\u0441\\u0447\\u0435\\u0442\\u0430 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0430 \\u0432&nbsp;\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0435. \\u0412\\u043e\\u0437\\u0432\\u0440\\u0430\\u0442 \\u0434\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430 \\u043f\\u043e&nbsp;\\u043e\\u043a\\u043e\\u043d\\u0447\\u0430\\u043d\\u0438\\u0438 \\u0435\\u0433\\u043e&nbsp;\\u0441\\u0440\\u043e\\u043a\\u0430 \\u0432&nbsp;\\u0440\\u0430\\u0437\\u043c\\u0435\\u0440\\u0435 \\u0441\\u0443\\u043c\\u043c\\u044b \\u0438&nbsp;\\u043d\\u0430\\u0447\\u0438\\u0441\\u043b\\u0435\\u043d\\u043d\\u044b\\u0445 \\u043f\\u0440\\u043e\\u0446\\u0435\\u043d\\u0442\\u043e\\u0432 \\u0432\\u043e\\u0437\\u0432\\u0440\\u0430\\u0449\\u0430\\u044e\\u0442\\u0441\\u044f \\u043d\\u0430&nbsp;\\u0441\\u0447\\u0435\\u0442 \\u0441&nbsp;\\u043a\\u043e\\u0442\\u043e\\u0440\\u043e\\u0433\\u043e \\u0431\\u044b\\u043b\\u0438 \\u0440\\u0430\\u0437\\u043c\\u0435\\u0449\\u0435\\u043d\\u044b \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"nMB4yLFhRK","type":"responsive_image","data":{"images":[{"group":"editor_section_xxl","hash":"b33a676b5765ef0fc7a0540a20553b901818f48f"},{"group":"editor_section_lg","hash":"a62789565e16907de9b31dc44cc5b7bc10913d77"},{"group":"editor_section_xs","hash":"3737119dd501aa470e9eee322e81af623a8cc33a"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0197f963-82b0-70ca-9a36-c2d5cc99d165',
                ],
                1 => [
                    'id' => 1753,
                    'title' => 'Как оформить?',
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
                        'content' => '{"time":1761221374869,"blocks":[{"id":"nMdc8QRIG8","type":"paragraph","data":{"text":"\\n    \\u0415\\u0441\\u043b\\u0438 \\u0432\\u0430\\u043c \\u0442\\u0440\\u0435\\u0431\\u0443\\u0435\\u0442\\u0441\\u044f \\u043f\\u043e\\u043c\\u043e\\u0449\\u044c \\u043f\\u043e \\u043e\\u0444\\u043e\\u0440\\u043c\\u043b\\u0435\\u043d\\u0438\\u044e, \\u043f\\u043e\\u0437\\u0432\\u043e\\u043d\\u0438\\u0442\\u0435 \\u043f\\u043e \\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d\\u0443:\\n"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"sXs371lC7N","type":"paragraph","data":{"text":"&lt;a href=\'tel:88007002572\' style=\'text-decoration: none;\'&gt;8 800 700 25 72&lt;\\/a&gt;"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199ffb2-bbe1-7139-93ac-8f4ea9f7b552',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/23/f335170834f94f13f9d5fa45f196f12b6d86d46a.webp',
                    'key' => 'translation|ru|0197f963-82b0-70ca-9a36-c2d5cc99d165',
                    'original_name' => 'details-mmb-deposits-for-business-xxl.webp',
                    'group' => 'editor_section_xxl',
                ],
                1 => [
                    'path' => '2025/10/23/cd5b8ec260e79fe511b3838cadbf1b0e16d8a668.webp',
                    'key' => 'translation|ru|0197f963-82b0-70ca-9a36-c2d5cc99d165',
                    'original_name' => 'details-mmb-deposits-for-business-lg.webp',
                    'group' => 'editor_section_lg',
                ],
                2 => [
                    'path' => '2025/10/23/ab352ce617cc139650a34c02b9f3111ef27c3018.webp',
                    'key' => 'translation|ru|0197f963-82b0-70ca-9a36-c2d5cc99d165',
                    'original_name' => 'details-mmb-deposits-for-business-xs.webp',
                    'group' => 'editor_section_xs',
                ],
            ],
        ];
    }
};
