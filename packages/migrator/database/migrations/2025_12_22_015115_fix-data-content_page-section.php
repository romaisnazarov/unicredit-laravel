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
                    'id' => '0198173f-020d-727e-a999-e77c672809e3',
                    'active' => false,
                    'sort' => 30,
                    'page_builder_id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'type' => 'benefit',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'benefits_base',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0199861a-26d8-73ce-8061-8328f90b4307',
                    'active' => true,
                    'sort' => 70,
                    'page_builder_id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '01998619-5b52-731c-9aa3-baeda0677efc',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '01981723-a34c-7331-adb4-8235819efeae',
                    'active' => true,
                    'sort' => 60,
                    'page_builder_id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '019b4313-a494-7186-ac48-a2992efefa79',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'type' => 'menu-and-picture',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 618,
                    'title' => 'Цель UniCredit Private Banking Russia — обеспечение стабильности и безопасности клиентских активов, их сохранение и приумножение в долгосрочной перспективе.',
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
                    'section_id' => '0198173f-020d-727e-a999-e77c672809e3',
                ],
                1 => [
                    'id' => 736,
                    'title' => 'Описание',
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
                        'content' => '{"time":1758891363350,"blocks":[{"id":"tagnzmLbbQ","type":"paragraph","data":{"text":"\\u041e\\u0442\\u043f\\u0440\\u0430\\u0432\\u043d\\u043e\\u0439 \\u0442\\u043e\\u0447\\u043a\\u043e\\u0439 \\u043a\\u0430\\u0447\\u0435\\u0441\\u0442\\u0432\\u0430 \\u043d\\u0430\\u0448\\u0438\\u0445 \\u0443\\u0441\\u043b\\u0443\\u0433 \\u0432&nbsp;\\u0441\\u0444\\u0435\\u0440\\u0435 \\u0447\\u0430\\u0441\\u0442\\u043d\\u043e\\u0433\\u043e \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u043e\\u0433\\u043e \\u043e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u044f \\u044f\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0437\\u043d\\u0430\\u043d\\u0438\\u044f \\u0438&nbsp;\\u0431\\u043e\\u0433\\u0430\\u0442\\u044b\\u0439 \\u043e\\u043f\\u044b\\u0442 \\u043a\\u0440\\u0443\\u043f\\u043d\\u0435\\u0439\\u0448\\u0435\\u0439 \\u0441\\u0435\\u0442\\u0438 \\u0432&nbsp;\\u0415\\u0432\\u0440\\u043e\\u043f\\u0435*."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"XwyHjdSuta","type":"paragraph","data":{"text":"\\u041f\\u0440\\u043e\\u0437\\u0440\\u0430\\u0447\\u043d\\u043e\\u0441\\u0442\\u044c&nbsp;\\u2014 \\u043d\\u0430\\u0448 \\u043e\\u0441\\u043d\\u043e\\u0432\\u043e\\u043f\\u043e\\u043b\\u0430\\u0433\\u0430\\u044e\\u0449\\u0438\\u0439 \\u043f\\u0440\\u0438\\u043d\\u0446\\u0438\\u043f: \\u0442\\u043e\\u043b\\u044c\\u043a\\u043e \\u043f\\u0440\\u043e\\u0437\\u0440\\u0430\\u0447\\u043d\\u044b\\u0435 \\u0441\\u043f\\u043e\\u0441\\u043e\\u0431\\u044b \\u043a\\u0430\\u043f\\u0438\\u0442\\u0430\\u043b\\u043e\\u0432\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0439 \\u0438&nbsp;\\u043f\\u043e\\u043d\\u044f\\u0442\\u043d\\u044b\\u0435 \\u0438\\u043d\\u0432\\u0435\\u0441\\u0442\\u0438\\u0446\\u0438\\u043e\\u043d\\u043d\\u044b\\u0435 \\u043f\\u0440\\u043e\\u0434\\u0443\\u043a\\u0442\\u044b \\u0437\\u0430\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u044e\\u0442 \\u0434\\u043e\\u0432\\u0435\\u0440\\u0438\\u044f \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"zr6f00Zr4N","type":"paragraph","data":{"text":"\\u041c\\u044b \\u0441\\u0442\\u043e\\u0440\\u043e\\u043d\\u043d\\u0438\\u043a\\u0438 \\u0434\\u043e\\u043b\\u0433\\u043e\\u0441\\u0440\\u043e\\u0447\\u043d\\u043e\\u0433\\u043e \\u043f\\u043e\\u0434\\u0445\\u043e\\u0434\\u0430 \\u043a \\u0438\\u043d\\u0432\\u0435\\u0441\\u0442\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u0438\\u044e, \\u0441\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u0435\\u043d\\u0438\\u044f \\u0434\\u0438\\u0432\\u0435\\u0440\\u0441\\u0438\\u0444\\u0438\\u0446\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u043d\\u043e\\u0433\\u043e \\u043f\\u043e\\u0440\\u0442\\u0444\\u0435\\u043b\\u044f \\u0441 \\u0443\\u0447\\u0435\\u0442\\u043e\\u043c \\u0441\\u043e\\u043e\\u0442\\u043d\\u043e\\u0448\\u0435\\u043d\\u0438\\u044f \\u043f\\u043e\\u0442\\u0435\\u043d\\u0446\\u0438\\u0430\\u043b\\u044c\\u043d\\u043e\\u0433\\u043e \\u0434\\u043e\\u0445\\u043e\\u0434\\u0430 \\u0438 \\u0440\\u0438\\u0441\\u043a\\u0430."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"Hf0dGLn3aB","type":"paragraph","data":{"text":"\\u0412&nbsp;\\u043d\\u0430\\u0448\\u0438\\u0445 \\u043e\\u0444\\u0438\\u0441\\u0430\\u0445 \\u0440\\u0430\\u0431\\u043e\\u0442\\u0430\\u044e\\u0442 \\u043e\\u043f\\u044b\\u0442\\u043d\\u044b\\u0435 \\u0441\\u043f\\u0435\\u0446\\u0438\\u0430\\u043b\\u0438\\u0441\\u0442\\u044b \\u043f\\u043e&nbsp;\\u0447\\u0430\\u0441\\u0442\\u043d\\u043e\\u043c\\u0443 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u043e\\u043c\\u0443 \\u043e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u044e \\u0438&nbsp;\\u0441\\u0435\\u0440\\u0442\\u0438\\u0444\\u0438\\u0446\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u043d\\u044b\\u0435 \\u044d\\u043a\\u0441\\u043f\\u0435\\u0440\\u0442\\u044b. \\u042d\\u0442\\u043e \\u043f\\u043e\\u0437\\u0432\\u043e\\u043b\\u044f\\u0435\\u0442 \\u043d\\u0430\\u043c \\u0441\\u043e\\u0441\\u0440\\u0435\\u0434\\u043e\\u0442\\u043e\\u0447\\u0438\\u0442\\u044c\\u0441\\u044f \\u043d\\u0430&nbsp;\\u0442\\u043e\\u043c, \\u0447\\u0442\\u043e \\u0432\\u043e\\u043b\\u043d\\u0443\\u0435\\u0442 \\u043d\\u0430\\u0448\\u0438\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u0431\\u043e\\u043b\\u044c\\u0448\\u0435 \\u0432\\u0441\\u0435\\u0433\\u043e: \\u0431\\u043b\\u0430\\u0433\\u043e\\u0441\\u043e\\u0441\\u0442\\u043e\\u044f\\u043d\\u0438\\u0435 \\u0438&nbsp;\\u0434\\u043e\\u0432\\u0435\\u0440\\u0438\\u0435."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"IKqsnR7MU0","type":"paragraph","data":{"text":"* \\u0418\\u0441\\u0442\\u043e\\u0447\\u043d\\u0438\\u043a: \\u0438\\u0441\\u0441\\u043b\\u0435\\u0434\\u043e\\u0432\\u0430\\u043d\\u0438\\u0435 McKinsey, \\u0432\\u043d\\u0443\\u0442\\u0440\\u0435\\u043d\\u043d\\u0438\\u0435 \\u0438\\u0441\\u0441\\u043b\\u0435\\u0434\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f&nbsp; \\u2013 &nbsp;\\u0441\\u0440\\u0430\\u0432\\u043d\\u0435\\u043d\\u0438\\u0435 \\u0441 \\u0443\\u043d\\u0438\\u0432\\u0435\\u0440\\u0441\\u0430\\u043b\\u044c\\u043d\\u044b\\u043c\\u0438 \\u043a\\u043e\\u043c\\u043c\\u0435\\u0440\\u0447\\u0435\\u0441\\u043a\\u0438\\u043c\\u0438 \\u0431\\u0430\\u043d\\u043a\\u0430\\u043c\\u0438 \\u0441 \\u0443\\u0441\\u043b\\u0443\\u0433\\u0430\\u043c\\u0438 Private Banking \\u043a\\u0430\\u043a \\u043c\\u0438\\u043d\\u0438\\u043c\\u0443\\u043c \\u0432 3-\\u0445 \\u0441\\u0442\\u0440\\u0430\\u043d\\u0430\\u0445 \\u0426\\u0435\\u043d\\u0442\\u0440\\u0430\\u043b\\u044c\\u043d\\u043e\\u0439 \\u0438 \\u0412\\u043e\\u0441\\u0442\\u043e\\u0447\\u043d\\u043e\\u0439 \\u0415\\u0432\\u0440\\u043e\\u043f\\u044b"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01998619-5b52-731c-9aa3-baeda0677efc',
                ],
                2 => [
                    'id' => 783,
                    'title' => 'Награды в области Private Banking',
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
                        'content' => '{"time":1758891825280,"blocks":[{"id":"YNNucynBtx","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u041b\\u0443\\u0447\\u0448\\u0438\\u0439 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0441\\u043a\\u0438\\u0439 \\u0441\\u0435\\u0440\\u0432\\u0438\\u0441 Private Banking \\u0432 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438 \\u043f\\u043e \\u0434\\u0430\\u043d\\u043d\\u044b\\u043c \\u0438\\u0441\\u0441\\u043b\\u0435\\u0434\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f Frank RG \\u00abPrivate Banking \\u0432 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438\\u00bb 2018, 2019 \\u0438 2020","meta":[],"items":[]},{"content":"\\u0412\\u0445\\u043e\\u0434\\u0438\\u0442 \\u0432 TOP-5 \\u043b\\u0443\\u0447\\u0448\\u0438\\u0445 \\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u0438\\u0445 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432 \\u0434\\u043b\\u044f \\u0441\\u043e\\u0441\\u0442\\u043e\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u043f\\u043e \\u0432\\u0435\\u0440\\u0441\\u0438\\u0438 \\u0436\\u0443\\u0440\\u043d\\u0430\\u043b\\u0430 Forbes Russia \\u0432 2019 \\u0433\\u043e\\u0434\\u0443, \\u0438 TOP-10 \\u043b\\u0443\\u0447\\u0448\\u0438\\u0445 \\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u0438\\u0445 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432 \\u0434\\u043b\\u044f \\u0441\\u043e\\u0441\\u0442\\u043e\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u043f\\u043e \\u0432\\u0435\\u0440\\u0441\\u0438\\u0438 \\u0436\\u0443\\u0440\\u043d\\u0430\\u043b\\u0430 Forbes Russia \\u0432 2020 \\u0438 2021 \\u0433.","meta":[],"items":[]},{"content":"\\u041b\\u0443\\u0447\\u0448\\u0438\\u0439 \\u0438\\u043d\\u043e\\u0441\\u0442\\u0440\\u0430\\u043d\\u043d\\u044b\\u0439 \\u0431\\u0430\\u043d\\u043a \\u0432 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438 \\u0432 \\u0441\\u0444\\u0435\\u0440\\u0435 Private Banking \\u043f\\u043e \\u0432\\u0435\\u0440\\u0441\\u0438\\u0438 \\u0436\\u0443\\u0440\\u043d\\u0430\\u043b\\u0430 SPEAR\\u2019S 2017","meta":[],"items":[]},{"content":"\\u0412\\u044b\\u0441\\u043e\\u043a\\u0430\\u044f \\u043e\\u0446\\u0435\\u043d\\u043a\\u0430 \\u0434\\u0435\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u0438 \\u0432 \\u0441\\u0444\\u0435\\u0440\\u0435 Private Banking \\u043e\\u0442 \\u0441\\u043f\\u0435\\u0446\\u0438\\u0430\\u043b\\u0438\\u0437\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u043d\\u044b\\u0445 \\u0438\\u0437\\u0434\\u0430\\u043d\\u0438\\u0439 Professional Wealth Management (PWM) \\u0438 The Banker \\u0432 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438 2018, 2019","meta":[],"items":[]},{"content":"\\u041d\\u0430\\u0433\\u0440\\u0430\\u0434\\u0430 Best CEE Private Banking Award \\u043f\\u043e \\u0434\\u0430\\u043d\\u043d\\u044b\\u043c Global Finance 2018, 2019, 2020","meta":[],"items":[]}]}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199861a-26d8-73ce-8061-8328f90b4307',
                ],
                3 => [
                    'id' => 617,
                    'title' => 'Карточки',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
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
                            'card_type' => 'column',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '01981723-a34c-7331-adb4-8235819efeae',
                ],
                4 => [
                    'id' => 1911,
                    'title' => 'Цель UniCredit Private Banking Russia — обеспечение стабильности и безопасности клиентских активов, их сохранение и приумножение в долгосрочной перспективе.',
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
                            'menu' => [
                                'xxl' => null,
                                'sm' => null,
                                'xs' => null,
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'menu-and-picture' => [
                            'button_caption' => null,
                            'button_link' => null,
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019b4313-a494-7186-ac48-a2992efefa79',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/22/e3701fe712371eaf494197e89aad1afe3b99fa09.webp',
                    'key' => 'translation|ru|019b4313-a494-7186-ac48-a2992efefa79',
                    'original_name' => 'bank-building-xxl.webp',
                    'group' => 'first_section_picture_xxl',
                ],
                1 => [
                    'path' => '2025/12/22/399b3023380dc6f7c1ad4c8e0e1cb8f339949d68.webp',
                    'key' => 'translation|ru|019b4313-a494-7186-ac48-a2992efefa79',
                    'original_name' => 'bank-building-lg.webp',
                    'group' => 'first_section_picture_lg',
                ],
                2 => [
                    'path' => '2025/12/22/4cca75fa0b694ba7547f171342bdaeb7f91b4453.webp',
                    'key' => 'translation|ru|019b4313-a494-7186-ac48-a2992efefa79',
                    'original_name' => 'bank-building-xs.webp',
                    'group' => 'first_section_picture_xs',
                ],
            ],
        ];
    }
};
