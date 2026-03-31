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
                    'id' => '019a3426-3c54-7323-95d8-041515d6954f',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                    'information_tab_id' => '019a3423-0452-7199-9f0f-bff6ad387929',
                    'template' => null,
                ],
                1 => [
                    'id' => '019a3426-d4a1-703a-87d8-7e33ceb381b2',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                    'information_tab_id' => '019a3424-5f1c-701e-9657-89bc1c3c732f',
                    'template' => null,
                ],
                2 => [
                    'id' => '019a3427-1f0e-72f9-8cca-e4275989fde0',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                    'information_tab_id' => '019a3424-8a0c-7385-a27f-1c9986e262fd',
                    'template' => null,
                ],
                3 => [
                    'id' => '019a3454-a3fb-730b-9234-07b435d71670',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '019a3452-26a4-72a5-a896-b6e1f94f0af1',
                    'information_tab_id' => '019a3423-0452-7199-9f0f-bff6ad387929',
                    'template' => null,
                ],
                4 => [
                    'id' => '019a3455-6425-719c-826a-b5250852344c',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '019a3452-26a4-72a5-a896-b6e1f94f0af1',
                    'information_tab_id' => '019a3424-5f1c-701e-9657-89bc1c3c732f',
                    'template' => null,
                ],
                5 => [
                    'id' => '019a3455-c4e5-7309-b517-6ae589b82b29',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '019a3452-26a4-72a5-a896-b6e1f94f0af1',
                    'information_tab_id' => '019a3454-33bc-7329-994c-8e5bedf3807b',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Пример контента',
                        'description' => null,
                        'content' => '{"time":1761811522327,"blocks":[{"id":"HWsRwBTnZ2","type":"paragraph","data":{"text":"\\u041b\\u044e\\u0431\\u043e\\u0439 \\u043a\\u043e\\u043d\\u0442\\u0435\\u043d\\u0442"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a3426-3c54-7323-95d8-041515d6954f',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'title' => 'Пример контента',
                        'description' => null,
                        'content' => '{"time":1761811562437,"blocks":[{"id":"u3pJ2AIfyz","type":"paragraph","data":{"text":"\\u041b\\u044e\\u0431\\u043e\\u0439 \\u043a\\u043e\\u043d\\u0442\\u0435\\u043d\\u0442"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a3426-d4a1-703a-87d8-7e33ceb381b2',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
                2 => [
                    'data' => [
                        'title' => 'Пример контента',
                        'description' => null,
                        'content' => '{"time":1761812840916,"blocks":[{"id":"1aUFUoIGHW","type":"paragraph","data":{"text":"\\u041b\\u044e\\u0431\\u043e\\u0439 \\u043a\\u043e\\u043d\\u0442\\u0435\\u043d\\u0442"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a3427-1f0e-72f9-8cca-e4275989fde0',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
                3 => [
                    'data' => [
                        'title' => 'Пример контента',
                        'description' => null,
                        'content' => '{"time":1761814589919,"blocks":[{"id":"9avpiEAkkP","type":"paragraph","data":{"text":"\\u041b\\u044e\\u0431\\u043e\\u0439 \\u043a\\u043e\\u043d\\u0442\\u0435\\u043d\\u0442"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a3454-a3fb-730b-9234-07b435d71670',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
                4 => [
                    'data' => [
                        'title' => 'Пример контента',
                        'description' => null,
                        'content' => '{"time":1761814614326,"blocks":[{"id":"h2atDPlT3j","type":"paragraph","data":{"text":"\\u041b\\u044e\\u0431\\u043e\\u0439 \\u043a\\u043e\\u043d\\u0442\\u0435\\u043d\\u0442"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a3455-6425-719c-826a-b5250852344c',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
                5 => [
                    'data' => [
                        'title' => 'Пример контента',
                        'description' => null,
                        'content' => '{"time":1761814773043,"blocks":[{"id":"Li6psA9GGc","type":"paragraph","data":{"text":"\\u041b\\u044e\\u0431\\u043e\\u0439 \\u043a\\u043e\\u043d\\u0442\\u0435\\u043d\\u0442"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '019a3455-c4e5-7309-b517-6ae589b82b29',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
            ],
        ];
    }
};
