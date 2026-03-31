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
                    'id' => '01961ea2-3a1a-7112-a0ef-3046c9403d12',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '01961e9c-a840-72d0-a028-ef0ed25278b1',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '9e2184f8-e98d-4e19-a56b-67841c4a1da3',
                    'active' => true,
                    'sort' => 6,
                    'page_builder_id' => '9e1f2fb7-8a62-470e-b64e-f5f4e2126047',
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
                    'id' => 1198,
                    'title' => 'Добро пожаловать<br> в&nbsp;ЮниКредит Банк',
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
                        'content' => '{"time":1761736796167,"blocks":[{"id":"uadaAiq-Jx","type":"paragraph","data":{"text":"\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a \\u044f\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u0438\\u043c \\u0431\\u0430\\u043d\\u043a\\u043e\\u043c \\u0438 \\u0432\\u0445\\u043e\\u0434\\u0438\\u0442 \\u0432 \\u0413\\u0440\\u0443\\u043f\\u043f\\u0443 UniCredit, \\u0443\\u0441\\u043f\\u0435\\u0448\\u043d\\u044b\\u0439 \\u043f\\u0430\\u043d\\u044a\\u0435\\u0432\\u0440\\u043e\\u043f\\u0435\\u0439\\u0441\\u043a\\u0438\\u0439 \\u043a\\u043e\\u043c\\u043c\\u0435\\u0440\\u0447\\u0435\\u0441\\u043a\\u0438\\u0439 \\u0431\\u0430\\u043d\\u043a. "},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"7yUnmEThtw","type":"paragraph","data":{"text":"\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a \\u0440\\u0430\\u0431\\u043e\\u0442\\u0430\\u0435\\u0442 \\u0432 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438 \\u0441&amp;nbsp;1989&amp;nbsp;\\u0433\\u043e\\u0434\\u0430. \\u0411\\u0430\\u043d\\u043a \\u0437\\u0430\\u043d\\u0438\\u043c\\u0430\\u0435\\u0442 \\u0441\\u0438\\u043b\\u044c\\u043d\\u044b\\u0435 \\u043f\\u043e\\u0437\\u0438\\u0446\\u0438\\u0438 \\u043d\\u0430 \\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u043e\\u043c \\u0440\\u044b\\u043d\\u043a\\u0435 \\u043a\\u043e\\u0440\\u043f\\u043e\\u0440\\u0430\\u0442\\u0438\\u0432\\u043d\\u044b\\u0445 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u0438\\u0445 \\u0443\\u0441\\u043b\\u0443\\u0433, \\u043e\\u0434\\u043d\\u043e\\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u043e \\u0432\\u0445\\u043e\\u0434\\u044f \\u0432 \\u0447\\u0438\\u0441\\u043b\\u043e \\u0432\\u0435\\u0434\\u0443\\u0449\\u0438\\u0445 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432 \\u043d\\u0430 \\u0440\\u044b\\u043d\\u043a\\u0435 \\u0444\\u0438\\u043d\\u0430\\u043d\\u0441\\u043e\\u0432\\u044b\\u0445 \\u0443\\u0441\\u043b\\u0443\\u0433 \\u0434\\u043b\\u044f&amp;nbsp;\\u0447\\u0430\\u0441\\u0442\\u043d\\u044b\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432. \\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a \\u0438\\u043c\\u0435\\u0435\\u0442 \\u0413\\u0435\\u043d\\u0435\\u0440\\u0430\\u043b\\u044c\\u043d\\u0443\\u044e \\u043b\\u0438\\u0446\\u0435\\u043d\\u0437\\u0438\\u044e \\u2116 1 \\u0431\\u0430\\u043d\\u043a\\u0430 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01961ea2-3a1a-7112-a0ef-3046c9403d12',
                ],
                1 => [
                    'id' => 271,
                    'title' => 'Группа UniCredit — панъевропейский коммерческий банк с&nbsp;обширным присутствием в Италии, Германии, Центральной и Восточной Европе',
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
                    'section_id' => '9e2184f8-e98d-4e19-a56b-67841c4a1da3',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/28/f3b40de96e0a49973ff6775c0812d3cb6e57307a.webp',
                    'key' => 'translation|ru|9e2184f8-e98d-4e19-a56b-67841c4a1da3',
                    'original_name' => 'bank-building-tower-xxl.webp',
                    'group' => 'first_section_picture_xxl',
                ],
                1 => [
                    'path' => '2025/10/28/4fee995e51681ef6a7ff55112ef63917c982d01a.webp',
                    'key' => 'translation|ru|9e2184f8-e98d-4e19-a56b-67841c4a1da3',
                    'original_name' => 'bank-building-tower-lg.webp',
                    'group' => 'first_section_picture_lg',
                ],
                2 => [
                    'path' => '2025/10/28/7c7111fd2513b7d16e1692868e2f04a109bd3f45.webp',
                    'key' => 'translation|ru|9e2184f8-e98d-4e19-a56b-67841c4a1da3',
                    'original_name' => 'bank-building-tower-xs.webp',
                    'group' => 'first_section_picture_xs',
                ],
            ],
        ];
    }
};
