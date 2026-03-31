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
                    'id' => '01989992-e9ca-71c5-b736-2154a6dc65f1',
                    'active' => true,
                    'type' => 'universal_card',
                    'sort' => 2,
                    'information_id' => '01989991-0d0f-72ac-a7d6-e2728b764a27',
                    'information_tab_id' => '01989992-0715-713c-a063-452062ce1a3a',
                    'template' => 'base',
                ],
                1 => [
                    'id' => '0198999a-88b5-702f-b150-580dcb6ce6df',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 3,
                    'information_id' => '01989991-0d0f-72ac-a7d6-e2728b764a27',
                    'information_tab_id' => '01989992-0715-713c-a063-452062ce1a3a',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Условия',
                        'description' => null,
                    ],
                    'information_item_id' => '01989992-e9ca-71c5-b736-2154a6dc65f1',
                    'locale' => 'ru',
                    'settings' => [
                        'additional' => [
                            'card_type' => 'column',
                            'section_color' => 'white',
                            'card_template' => 'transparent',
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
                                        'xxl' => 'p-0',
                                        'xs' => 'p-0',
                                    ],
                                ],
                            ],
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => 'mt-20',
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => 'pb-60',
                                    'xs' => 'pb-40',
                                ],
                            ],
                        ],
                        'is_hidden' => '1',
                    ],
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'title' => 'Лимиты СБП для платежей ЮЛ и ИП в пользу физлиц',
                        'description' => null,
                        'content' => '{"time":1754924270673,"blocks":[{"id":"dWWz9Y3NJ1","type":"header","data":{"text":"\\u041b\\u0438\\u043c\\u0438\\u0442\\u044b \\u0421\\u0411\\u041f&nbsp;\\u0434\\u043b\\u044f&nbsp;\\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0435\\u0439 \\u042e\\u041b&nbsp;\\u0438&nbsp;\\u0418\\u041f&nbsp;\\u0432&nbsp;\\u043f\\u043e\\u043b\\u044c\\u0437\\u0443 \\u0444\\u0438\\u0437\\u043b\\u0438\\u0446","level":3}},{"id":"PGmbq1a8py","type":"paragraph","data":{"text":"\\u041b\\u0438\\u043c\\u0438\\u0442\\u044b \\u0434\\u043b\\u044f&amp;nbsp;\\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0435\\u0439 \\u044e\\u0440\\u0438\\u0434\\u0438\\u0447\\u0435\\u0441\\u043a\\u0438\\u0445 \\u043b\\u0438\\u0446&amp;nbsp;\\u0438&amp;nbsp;\\u0438\\u043d\\u0434\\u0438\\u0432\\u0438\\u0434\\u0443\\u0430\\u043b\\u044c\\u043d\\u044b\\u0445 \\u043f\\u0440\\u0435\\u0434\\u043f\\u0440\\u0438\\u043d\\u0438\\u043c\\u0430\\u0442\\u0435\\u043b\\u0435\\u0439 (\\u0440\\u0435\\u0437\\u0438\\u0434\\u0435\\u043d\\u0442\\u043e\\u0432&amp;nbsp;\\u0420\\u0424) \\u0432&amp;nbsp;\\u043f\\u043e\\u043b\\u044c\\u0437\\u0443 \\u0444\\u0438\\u0437\\u0438\\u0447\\u0435\\u0441\\u043a\\u0438\\u0445 \\u043b\\u0438\\u0446&amp;nbsp;\\u0441&amp;nbsp;\\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u043d\\u0438\\u0435\\u043c \\u0421\\u0438\\u0441\\u0442\\u0435\\u043c\\u044b \\u0431\\u044b\\u0441\\u0442\\u0440\\u044b\\u0445 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0435\\u0439. \\u0414\\u043b\\u044f&amp;nbsp;\\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0435\\u0439 \\u0432&amp;nbsp;\\u043f\\u043e\\u043b\\u044c\\u0437\\u0443 \\u0444\\u0438\\u0437\\u0438\\u0447\\u0435\\u0441\\u043a\\u0438\\u0445 \\u043b\\u0438\\u0446&amp;nbsp;\\u2014 \\u0440\\u0435\\u0437\\u0438\\u0434\\u0435\\u043d\\u0442\\u043e\\u0432&amp;nbsp;\\u0420\\u0424&amp;nbsp;\\u0443\\u0441\\u0442\\u0430\\u043d\\u043e\\u0432\\u043b\\u0435\\u043d\\u044b \\u043b\\u0438\\u043c\\u0438\\u0442\\u044b \\u043d\\u0430&amp;nbsp;\\u0441\\u0443\\u043c\\u043c\\u044b \\u043f\\u0435\\u0440\\u0435\\u0432\\u043e\\u0434\\u043e\\u0432:"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0198999a-88b5-702f-b150-580dcb6ce6df',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => 'mt-0',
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
