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
                    'id' => '0199b8c3-bd6f-726e-9cfa-f417d47fa65a',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '000e556b-e449-4d6e-a59b-dbf6d1dce7f4',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0199b8bb-a0b5-721b-a7f0-654a8d68a3b3',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '000e556b-e449-4d6e-a59b-dbf6d1dce7f4',
                    'type' => 'program',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 221,
                    'title' => 'Страховой полис',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0199b8bb-a0b5-721b-a7f0-654a8d68a3b3',
                ],
                1 => [
                    'id' => 493,
                    'title' => 'Текст под карточками',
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
                        'content' => '{"time":1759741470837,"blocks":[{"id":"KcOBpgwnNt","type":"paragraph","data":{"text":"\\u0414\\u0435\\u0440\\u0436\\u0430\\u0442\\u0435\\u043b\\u0438 \\u043a\\u043e\\u0440\\u043f\\u043e\\u0440\\u043f\\u0442\\u0438\\u0432\\u043d\\u044b\\u0445 \\u043a\\u0430\\u0440\\u0442\\u0438\\u043c\\u0435\\u044e\\u0442 \\u0432\\u043e\\u0437\\u043c\\u043e\\u0436\\u043d\\u043e\\u0441\\u0442\\u044c \\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u0442\\u044c\\u0441\\u044f \\u0431\\u0435\\u0441\\u043f\\u043b\\u0430\\u0442\\u043d\\u044b\\u043c\\u0438 \\u0443\\u0441\\u043b\\u0443\\u0433\\u0430\\u043c\\u0438 \\u0441\\u043b\\u0443\\u0436\\u0431\\u044b \\u043f\\u043e\\u043c\\u043e\\u0449\\u0438 International SOS Assistance, \\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u044f\\u044e\\u0449\\u0435\\u0439 \\u0438\\u043d\\u0444\\u043e\\u0440\\u043c\\u0430\\u0446\\u0438\\u044e, \\u0441\\u0432\\u044f\\u0437\\u0430\\u043d\\u043d\\u0443\\u044e \\u0441 \\u043f\\u043e\\u0435\\u0437\\u0434\\u043a\\u0430\\u043c\\u0438 \\u043f\\u043e \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438 \\u0438 \\u0437\\u0430 \\u0440\\u0443\\u0431\\u0435\\u0436: \\u043e \\u043d\\u0435\\u043e\\u0431\\u0445\\u043e\\u0434\\u0438\\u043c\\u044b\\u0445 \\u043f\\u0440\\u0438\\u0432\\u0438\\u0432\\u043a\\u0430\\u0445, \\u043d\\u0430\\u043b\\u043e\\u0433\\u0430\\u0445, \\u0432\\u044a\\u0435\\u0437\\u0434\\u043d\\u044b\\u0445 \\u0432\\u0438\\u0437\\u0430\\u0445, \\u0442\\u0430\\u043c\\u043e\\u0436\\u0435\\u043d\\u043d\\u044b\\u0445 \\u0438 \\u043f\\u0430\\u0441\\u043f\\u043e\\u0440\\u0442\\u043d\\u044b\\u0445 \\u043f\\u0440\\u043e\\u0446\\u0435\\u0434\\u0443\\u0440\\u0430\\u0445, \\u043f\\u043e\\u0440\\u044f\\u0434\\u043a\\u0435 \\u043f\\u043e\\u043b\\u0443\\u0447\\u0435\\u043d\\u0438\\u044f \\u044e\\u0440\\u0438\\u0434\\u0438\\u0447\\u0435\\u0441\\u043a\\u043e\\u0439 \\u0438 \\u043c\\u0435\\u0434\\u0438\\u0446\\u0438\\u043d\\u0441\\u043a\\u043e\\u0439 \\u043f\\u043e\\u043c\\u043e\\u0449\\u0438."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b8c3-bd6f-726e-9cfa-f417d47fa65a',
                ],
            ],
        ];
    }
};
