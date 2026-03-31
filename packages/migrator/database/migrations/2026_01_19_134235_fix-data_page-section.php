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
                    'id' => '01981722-c12d-7114-910a-064e0b53cb39',
                    'active' => true,
                    'sort' => 10,
                    'page_builder_id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => true,
                ],
                1 => [
                    'id' => '01981862-5e66-71d8-b80d-e64e9e3a83b8',
                    'active' => true,
                    'sort' => 10,
                    'page_builder_id' => '01981861-e632-725a-96de-c65a21e7aec1',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => true,
                ],
                2 => [
                    'id' => '01988a91-e627-723a-9b4a-b29e290a7ff3',
                    'active' => true,
                    'sort' => 60,
                    'page_builder_id' => '01980d7e-ffc3-72ae-be30-fd0a831a1c4f',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'title_left_description',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '01980e5c-253a-7104-82ef-420272720573',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '01980e46-9cad-711f-bffb-36b83b4b324f',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'gray-bg',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '01997713-8b74-7223-a690-69cd616f4172',
                    'active' => true,
                    'sort' => 10,
                    'page_builder_id' => '01997672-ccb7-708f-bced-9ed198bb3165',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => true,
                ],
                5 => [
                    'id' => '0198c242-5245-716d-85a9-89f5908b1f84',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '0198c1d1-98cc-730e-a542-ab9602435f1b',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                6 => [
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
            ],
            'languages' => [
                0 => [
                    'id' => 615,
                    'title' => 'Кто мы и какие услуги предоставляем',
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
                            'hero_type' => 'h1',
                            'size' => 'default',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '01981722-c12d-7114-910a-064e0b53cb39',
                ],
                1 => [
                    'id' => 1068,
                    'title' => 'Наполняю мир искусством',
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
                            'hero_type' => null,
                            'size' => 'default',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '01997713-8b74-7223-a690-69cd616f4172',
                ],
                2 => [
                    'id' => 1737,
                    'title' => 'Банк-клиент Business.Online',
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
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"time":1768807517153,"blocks":[{"id":"xm9OxaIWRM","type":"paragraph","data":{"text":"\\u041a\\u043e\\u043d\\u0432\\u0435\\u0440\\u0441\\u0438\\u043e\\u043d\\u043d\\u044b\\u0435 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0438 \\u0432&nbsp;\\u0430\\u0432\\u0442\\u043e\\u043c\\u0430\\u0442\\u0438\\u0437\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u043d\\u043e\\u043c \\u0440\\u0435\\u0436\\u0438\\u043c\\u0435 \\u0447\\u0435\\u0440\\u0435\\u0437&nbsp;\\u0411\\u0430\\u043d\\u043a \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442&nbsp;<a href=\\"https:\\/\\/gws.unicredit.ru\\" target=\\"_blank\\">Business.Online<\\/a>&nbsp;\\u044d\\u0442\\u043e&nbsp;\\u0443\\u0434\\u043e\\u0431\\u043d\\u043e \\u0438&nbsp;\\u0432\\u044b\\u0433\\u043e\\u0434\\u043d\\u043e:"},"tunes":{"paragraphType":{"typeClassName":"text-hero"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null},"marginTune":null}},{"id":"ZFpAkfv1qb","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u043c\\u0433\\u043d\\u043e\\u0432\\u0435\\u043d\\u043d\\u043e\\u0435 \\u043f\\u0440\\u043e\\u0432\\u0435\\u0434\\u0435\\u043d\\u0438\\u0435 \\u0440\\u0430\\u0441\\u0447\\u0435\\u0442\\u043e\\u0432 \\u043f\\u043e&nbsp;\\u043a\\u043e\\u043d\\u0432\\u0435\\u0440\\u0441\\u0438\\u044f\\u043c","meta":[],"items":[]},{"content":"\\u0447\\u0430\\u0441\\u044b \\u0440\\u0430\\u0431\\u043e\\u0442\\u044b&nbsp;\\u2014 \\u0441&nbsp;10:15&nbsp;\\u0434\\u043e&nbsp;17:00&nbsp;\\u043c\\u0441\\u043a&nbsp;(\\u043f\\u043d-\\u0447\\u0442), \\u0441&nbsp;10:15&nbsp;\\u0434\\u043e&nbsp;16:00&nbsp;\\u043c\\u0441\\u043a&nbsp;(\\u043f\\u0442, \\u043f\\u0440\\u0435\\u0434\\u043f\\u0440\\u0430\\u0437\\u0434\\u043d\\u0438\\u0447\\u043d\\u044b\\u0435 \\u0434\\u043d\\u0438)","meta":[],"items":[]},{"content":"\\u0432\\u0430\\u043b\\u044e\\u0442\\u043d\\u044b\\u0435 \\u043f\\u0430\\u0440\\u044b: USD\\/RUB, EUR\\/RUB, EUR\\/USD, CNY\\/RUB","meta":[],"items":[]},{"content":"\\u043e\\u0442\\u0441\\u0443\\u0442\\u0441\\u0442\\u0432\\u0438\\u0435 \\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0445 \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u0439 \\u0437\\u0430&nbsp;\\u0441\\u043e\\u0432\\u0435\\u0440\\u0448\\u0435\\u043d\\u0438\\u0435 \\u043a\\u043e\\u043d\\u0432\\u0435\\u0440\\u0441\\u0438\\u043e\\u043d\\u043d\\u044b\\u0445 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0439","meta":[],"items":[]},{"content":"\\u043e\\u0442\\u0441\\u0443\\u0442\\u0441\\u0442\\u0432\\u0438\\u0435 \\u043d\\u0435\\u043e\\u0431\\u0445\\u043e\\u0434\\u0438\\u043c\\u043e\\u0441\\u0442\\u0438 \\u043d\\u0430\\u043f\\u0440\\u0430\\u0432\\u043b\\u044f\\u0442\\u044c \\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0435 \\u0434\\u043e\\u043a\\u0443\\u043c\\u0435\\u043d\\u0442\\u044b \\u0434\\u043b\\u044f&nbsp;\\u043f\\u043e\\u0434\\u0442\\u0432\\u0435\\u0440\\u0436\\u0434\\u0435\\u043d\\u0438\\u044f \\u0441\\u0434\\u0435\\u043b\\u043e\\u043a","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01980e5c-253a-7104-82ef-420272720573',
                ],
                3 => [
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
                        'content' => '{"time":1768800201058,"blocks":[{"id":"hpspjTFfuX","type":"paragraph","data":{"text":"1.&nbsp;\\u0414\\u043b\\u044f \\u0443\\u0441\\u0442\\u0440\\u043e\\u0439\\u0441\\u0442\\u0432 \\u043d\\u0430 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u0439 \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u0435 Android (\\u043e\\u0442 \\u0432\\u0435\\u0440\\u0441\\u0438\\u0438 7.0 \\u0441 \\u043f\\u043e\\u0434\\u0434\\u0435\\u0440\\u0436\\u043a\\u043e\\u0439 NFC). \\u0412\\u043b\\u0430\\u0434\\u0435\\u043b\\u044c\\u0446\\u044b \\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d\\u043e\\u0432 \\u0441 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u0439 \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u043e\\u0439 iOS \\u0441\\u0435\\u0439\\u0447\\u0430\\u0441 \\u043c\\u043e\\u0433\\u0443\\u0442 \\u0442\\u043e\\u043b\\u044c\\u043a\\u043e \\u043e\\u043f\\u043b\\u0430\\u0447\\u0438\\u0432\\u0430\\u0442\\u044c \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438 \\u043e\\u043d\\u043b\\u0430\\u0439\\u043d \\u0438 \\u043f\\u043e\\u043f\\u043e\\u043b\\u043d\\u044f\\u0442\\u044c \\u043a\\u0430\\u0440\\u0442\\u0443 \\u0432 \\u043f\\u0440\\u0438\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0438."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null},"marginTune":{"value":0,"mode":"both"}}},{"id":"Uz6iitlPcN","type":"paragraph","data":{"text":"2. \\u0423\\u0441\\u043b\\u0443\\u0433\\u0443 \\u043f\\u043e&nbsp;\\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u0438\\u044e \\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u044f\\u0435\\u0442 \\u0421\\u0410\\u041e \\u00ab\\u0420\\u0415\\u0421\\u041e-\\u0413\\u0430\\u0440\\u0430\\u043d\\u0442\\u0438\\u044f\\u00bb (\\u041b\\u0438\\u0446\\u0435\\u043d\\u0437\\u0438\\u044f C\\u041b \\u2116&nbsp;1209 \\u043e\\u0442&nbsp;22.02.2022&nbsp;\\u0433. \\u0432\\u044b\\u0434\\u0430\\u043d\\u0430 \\u0411\\u0430\\u043d\\u043a\\u043e\\u043c \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438).&nbsp;<a href=\\"https:\\/\\/reso.ru\\/partners\\/unicredit\\/\\" target=\\"_blank\\">reso.ru<\\/a>"},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null},"marginTune":{"value":0,"mode":"both"}}},{"id":"lhZjz6bAxI","type":"paragraph","data":{"text":"\\u0423\\u0441\\u043b\\u0443\\u0433\\u0430 \\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f \\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0434\\u043b\\u044f \\u0434\\u0435\\u0440\\u0436\\u0430\\u0442\\u0435\\u043b\\u0435\\u0439 \\u043a\\u0430\\u0440\\u0442 \\u0432&nbsp;\\u0432\\u043e\\u0437\\u0440\\u0430\\u0441\\u0442\\u0435 \\u0434\\u043e&nbsp;75&nbsp;\\u043b\\u0435\\u0442 (\\u0432\\u043a\\u043b\\u044e\\u0447\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e)."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null},"marginTune":{"value":0,"mode":"both"}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01997aed-2dc6-700b-865e-9c85bc55decc',
                ],
                4 => [
                    'id' => 735,
                    'title' => 'Группа ЮниКредит имеет большой',
                    'description' => null,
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
                    'data' => [
                        'content' => '{"time":1760824710511,"blocks":[{"id":"JpxjRKL0-b","type":"paragraph","data":{"text":"\\u0413\\u0440\\u0443\\u043f\\u043f\\u0430 \\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0438\\u043c\\u0435\\u0435\\u0442 \\u0431\\u043e\\u043b\\u044c\\u0448\\u043e\\u0439 \\u043e\\u043f\\u044b\\u0442 \\u0440\\u0430\\u0431\\u043e\\u0442\\u044b \\u0432 \\u0426\\u0435\\u043d\\u0442\\u0440\\u0430\\u043b\\u044c\\u043d\\u043e\\u0439 \\u0438 \\u0412\\u043e\\u0441\\u0442\\u043e\\u0447\\u043d\\u043e\\u0439 \\u0415\\u0432\\u0440\\u043e\\u043f\\u0435. \\u0428\\u0438\\u0440\\u043e\\u043a\\u0430\\u044f \\u043a\\u043e\\u0440\\u0440\\u0435\\u0441\\u043f\\u043e\\u043d\\u0434\\u0435\\u043d\\u0442\\u0441\\u043a\\u0430\\u044f \\u0441\\u0435\\u0442\\u044c, \\u0430 \\u0442\\u0430\\u043a\\u0436\\u0435 \\u043f\\u0440\\u0435\\u0434\\u0441\\u0442\\u0430\\u0432\\u043b\\u0435\\u043d\\u043d\\u043e\\u0441\\u0442\\u044c \\u0413\\u0440\\u0443\\u043f\\u043f\\u044b \\u0432 \\u0440\\u0435\\u0433\\u0438\\u043e\\u043d\\u0435, \\u043f\\u043e\\u0437\\u0432\\u043e\\u043b\\u044f\\u0435\\u0442 \\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0443 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0442\\u0438\\u0432\\u043d\\u043e \\u0438 \\u0441 \\u043d\\u0430\\u0438\\u043c\\u0435\\u043d\\u044c\\u0448\\u0438\\u043c\\u0438 \\u0437\\u0430\\u0442\\u0440\\u0430\\u0442\\u0430\\u043c\\u0438 \\u043f\\u0440\\u0438\\u0432\\u043b\\u0435\\u043a\\u0430\\u0442\\u044c \\u0431\\u0430\\u043d\\u043a\\u0438-\\u043f\\u0430\\u0440\\u0442\\u043d\\u0451\\u0440\\u044b \\u043a\\u0430\\u043a \\u0432\\u043d\\u0443\\u0442\\u0440\\u0438, \\u0442\\u0430\\u043a \\u0438 \\u0437\\u0430 \\u043f\\u0440\\u0435\\u0434\\u0435\\u043b\\u0430\\u043c\\u0438 \\u0413\\u0440\\u0443\\u043f\\u043f\\u044b \\u043f\\u0440\\u0438 \\u0440\\u0435\\u0430\\u043b\\u0438\\u0437\\u0430\\u0446\\u0438\\u0438 \\u043c\\u0435\\u0436\\u0434\\u0443\\u043d\\u0430\\u0440\\u043e\\u0434\\u043d\\u044b\\u0445 \\u0441\\u0434\\u0435\\u043b\\u043e\\u043a."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0198c242-5245-716d-85a9-89f5908b1f84',
                ],
                5 => [
                    'id' => 628,
                    'title' => 'Награды',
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
                            'hero_type' => 'h1',
                            'size' => 'default',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '01981862-5e66-71d8-b80d-e64e9e3a83b8',
                ],
                6 => [
                    'id' => 690,
                    'title' => 'Контакты',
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
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"time":1768807313529,"blocks":[{"id":"iLxN-cbSZJ","type":"paragraph","data":{"text":"По&nbsp;вопросам валютного \\nконтроля вы&nbsp;можете обратиться в&nbsp;Отдел телефонного обслуживания \\nюридических лиц&nbsp;или&nbsp;к&nbsp;вашему валютному контролеру."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null},"marginTune":{"enabled":true,"value":0,"mode":"both"}}},{"id":"ZeeK8ElU2F","type":"paragraph","data":{"text":"Узнать своего валютного контролера вы можете в отделе телефонного обслуживания юридических лиц:"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null},"marginTune":{"enabled":true,"value":15,"mode":"top"}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '01988a91-e627-723a-9b4a-b29e290a7ff3',
                ],
            ],
        ];
    }
};
