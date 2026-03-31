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
                    'id' => '0199b98a-64f1-7239-b37b-1d711293e29a',
                    'active' => true,
                    'sort' => 60,
                    'page_builder_id' => 'f561ba75-6ab8-460f-bb44-d2822902f3d6',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0199b98a-6510-7131-be98-958f1c8932ef',
                    'active' => true,
                    'sort' => 80,
                    'page_builder_id' => 'f561ba75-6ab8-460f-bb44-d2822902f3d6',
                    'type' => 'document-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '0199b98a-6534-71ad-b1b9-529f1686187a',
                    'active' => true,
                    'sort' => 90,
                    'page_builder_id' => 'f561ba75-6ab8-460f-bb44-d2822902f3d6',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'light',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '0199b98a-67cd-73aa-b7d4-9063dcddb819',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => 'f561ba75-6ab8-460f-bb44-d2822902f3d6',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '0199b98a-67eb-73dc-8f2c-f16041fad19c',
                    'active' => true,
                    'sort' => 70,
                    'page_builder_id' => 'f561ba75-6ab8-460f-bb44-d2822902f3d6',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'gray-bg',
                    'is_gradient' => false,
                ],
                5 => [
                    'id' => '0199b98a-684b-7165-bcb2-9a8de34cb99f',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => 'f561ba75-6ab8-460f-bb44-d2822902f3d6',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'one-tab',
                    'is_gradient' => false,
                ],
                6 => [
                    'id' => '0199b98a-68e4-72ea-a6de-aa9b1000749b',
                    'active' => false,
                    'sort' => 30,
                    'page_builder_id' => 'f561ba75-6ab8-460f-bb44-d2822902f3d6',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                7 => [
                    'id' => '019a971f-70f1-71c0-8a19-76c84a062d94',
                    'active' => true,
                    'sort' => 500,
                    'page_builder_id' => 'f561ba75-6ab8-460f-bb44-d2822902f3d6',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1319,
                    'title' => 'Вариант реструктуризации',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                    ],
                    'data' => [
                        'content' => '{"time":1748506958414,"blocks":[{"id":"k76BspCg7c","type":"paragraph","data":{"text":"\\u0414\\u043b\\u044f \\u0438\\u043f\\u043e\\u0442\\u0435\\u043a\\u0438"},"tunes":{"paragraphType":{"typeClassName":"text-hero"}}},{"id":"2mRKfyqqkV","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u0421\\u043d\\u0438\\u0436\\u0435\\u043d\\u0438\\u0435 \\u0435\\u0436\\u0435\\u043c\\u0435\\u0441\\u044f\\u0447\\u043d\\u043e\\u0433\\u043e \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0430 \\u0437\\u0430&amp;nbsp;\\u0441\\u0447\\u0435\\u0442 \\u0443\\u0432\\u0435\\u043b\\u0438\\u0447\\u0435\\u043d\\u0438\\u044f \\u0441\\u0440\\u043e\\u043a\\u0430 \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0430. \\u0421\\u0440\\u043e\\u043a \\u043c\\u043e\\u0436\\u0435\\u0442 \\u0431\\u044b\\u0442\\u044c \\u0443\\u0432\\u0435\\u043b\\u0438\\u0447\\u0435\\u043d \\u0434\\u043e&amp;nbsp;30 \\u043b\\u0435\\u0442 (\\u043e\\u0433\\u0440\\u0430\\u043d\\u0438\\u0447\\u0435\\u043d\\u0438\\u0435 \\u043f\\u043e&amp;nbsp;\\u0432\\u043e\\u0437\\u0440\\u0430\\u0441\\u0442\\u0443&amp;nbsp;\\u2014 \\u043d\\u0430&amp;nbsp;\\u043c\\u043e\\u043c\\u0435\\u043d\\u0442 \\u043f\\u043e\\u0433\\u0430\\u0448\\u0435\\u043d\\u0438\\u044f \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0430 \\u0437\\u0430\\u0435\\u043c\\u0449\\u0438\\u043a\\u0430\\u043c \\u043d\\u0435&amp;nbsp;\\u0431\\u043e\\u043b\\u0435\\u0435 65&amp;nbsp;\\u043b\\u0435\\u0442)","meta":[],"items":[]},{"content":"\\u041e\\u0442\\u0441\\u0440\\u043e\\u0447\\u043a\\u0430 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0430 \\u043f\\u043e&amp;nbsp;\\u043e\\u0441\\u043d\\u043e\\u0432\\u043d\\u043e\\u043c\\u0443 \\u0434\\u043e\\u043b\\u0433\\u0443. \\u0412\\u044b&amp;nbsp;\\u0431\\u0443\\u0434\\u0435\\u0442\\u0435 \\u043f\\u043b\\u0430\\u0442\\u0438\\u0442\\u044c \\u0442\\u043e\\u043b\\u044c\\u043a\\u043e \\u043f\\u0440\\u043e\\u0446\\u0435\\u043d\\u0442\\u044b \\u043d\\u0430&amp;nbsp;\\u0432\\u044b\\u0431\\u0440\\u0430\\u043d\\u043d\\u044b\\u0439 \\u0432\\u0430\\u043c\\u0438 \\u0441\\u0440\\u043e\\u043a \\u0434\\u043e 6 \\u043c\\u0435\\u0441\\u044f\\u0446\\u0435\\u0432","meta":[],"items":[]}]}},{"id":"xRiFhZ6aKM","type":"paragraph","data":{"text":"\\u0414\\u043b\\u044f \\u0430\\u0432\\u0442\\u043e\\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0430 \\u0438 \\u043f\\u043e\\u0442\\u0440\\u0435\\u0431\\u0438\\u0442\\u0435\\u043b\\u044c\\u0441\\u043a\\u043e\\u0433\\u043e \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0430"},"tunes":{"paragraphType":{"typeClassName":"text-hero"}}},{"id":"vWuLMhLSoY","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"C\\u043d\\u0438\\u0436\\u0435\\u043d\\u0438\\u0435 \\u0435\\u0436\\u0435\\u043c\\u0435\\u0441\\u044f\\u0447\\u043d\\u043e\\u0433\\u043e \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0430 \\u0437\\u0430 \\u0441\\u0447\\u0435\\u0442 \\u0443\\u0432\\u0435\\u043b\\u0438\\u0447\\u0435\\u043d\\u0438\\u044f \\u0441\\u0440\\u043e\\u043a\\u0430 \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0430. \\u0421\\u0440\\u043e\\u043a \\u043c\\u043e\\u0436\\u0435\\u0442 \\u0431\\u044b\\u0442\\u044c \\u0443\\u0432\\u0435\\u043b\\u0438\\u0447\\u0435\\u043d \\u0434\\u043e 7 \\u043b\\u0435\\u0442","meta":[],"items":[]},{"content":"\\u041e\\u0442\\u0441\\u0440\\u043e\\u0447\\u043a\\u0430 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0430 \\u043f\\u043e \\u043e\\u0441\\u043d\\u043e\\u0432\\u043d\\u043e\\u043c\\u0443 \\u0434\\u043e\\u043b\\u0433\\u0443. \\u0412\\u044b \\u0431\\u0443\\u0434\\u0435\\u0442\\u0435 \\u043f\\u043b\\u0430\\u0442\\u0438\\u0442\\u044c \\u0442\\u043e\\u043b\\u044c\\u043a\\u043e \\u043f\\u0440\\u043e\\u0446\\u0435\\u043d\\u0442\\u044b \\u043d\\u0430 \\u0432\\u044b\\u0431\\u0440\\u0430\\u043d\\u043d\\u044b\\u0439 \\u0432\\u0430\\u043c\\u0438 \\u2028\\u0441\\u0440\\u043e\\u043a \\u0434\\u043e 1 \\u0433\\u043e\\u0434\\u0430","meta":[],"items":[]},{"content":"\\u0414\\u043b\\u044f \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u0441 \\u0430\\u0432\\u0442\\u043e\\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u043e\\u043c \\u0441&amp;nbsp;\\u043e\\u0441\\u0442\\u0430\\u0442\\u043e\\u0447\\u043d\\u044b\\u043c \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u043e\\u043c \\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e \\u0432\\u043e\\u0437\\u043c\\u043e\\u0436\\u0435\\u043d \\u043f\\u0435\\u0440\\u0435\\u0432\\u043e\\u0434 \\u043e\\u0441\\u0442\\u0430\\u0442\\u043e\\u0447\\u043d\\u043e\\u0433\\u043e \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0430 \\u0432&amp;nbsp;\\u0444\\u043e\\u0440\\u043c\\u0430\\u0442 \\u0440\\u0430\\u0432\\u043d\\u044b\\u0445 \\u0435\\u0436\\u0435\\u043c\\u0435\\u0441\\u044f\\u0447\\u043d\\u044b\\u0445 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0435\\u0439 \\u0437\\u0430&amp;nbsp;\\u0441\\u0447\\u0435\\u0442 \\u0443\\u0432\\u0435\\u043b\\u0438\\u0447\\u0435\\u043d\\u0438\\u044f \\u0441\\u0440\\u043e\\u043a\\u0430","meta":[],"items":[]}]}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b98a-64f1-7239-b37b-1d711293e29a',
                ],
                1 => [
                    'id' => 1320,
                    'title' => 'Список документов',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0199b98a-6510-7131-be98-958f1c8932ef',
                ],
                2 => [
                    'id' => 1321,
                    'title' => 'Необходимые документы<br>для реструктуризации',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0199b98a-6534-71ad-b1b9-529f1686187a',
                ],
                3 => [
                    'id' => 1322,
                    'title' => 'В каких случаях можно<br>оформить реструктуризацию',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                    ],
                    'data' => [
                        'content' => '{"time":1748506837274,"blocks":[{"id":"04NsKsoIB3","type":"paragraph","data":{"text":"\\u0422\\u0438\\u043f \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0430"},"tunes":{"paragraphType":{"typeClassName":"text-hero"}}},{"id":"iT5NPAJ-zZ","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u041f\\u043e\\u0442\\u0440\\u0435\\u0431\\u0438\\u0442\\u0435\\u043b\\u044c\\u0441\\u043a\\u0438\\u0439 \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442","meta":[],"items":[]},{"content":"\\u0410\\u0432\\u0442\\u043e\\u043a\\u0440\\u0435\\u0434\\u0438\\u0442","meta":[],"items":[]},{"content":"\\u0418\\u043f\\u043e\\u0442\\u0435\\u043a\\u0430","meta":[],"items":[]},{"content":"\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442\\u043d\\u0430\\u044f \\u043a\\u0430\\u0440\\u0442\\u0430","meta":[],"items":[]}]}},{"id":"MmMGG0R7zF","type":"paragraph","data":{"text":"\\u041f\\u0440\\u0438\\u0447\\u0438\\u043d\\u0430"},"tunes":{"paragraphType":{"typeClassName":"text-hero"}}},{"id":"6Sn2So4Xrz","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u041f\\u043e\\u043b\\u043d\\u0430\\u044f \\u043f\\u043e\\u0442\\u0435\\u0440\\u044f \\u0434\\u043e\\u0445\\u043e\\u0434\\u0430 (\\u043f\\u043e\\u0442\\u0435\\u0440\\u044f \\u0440\\u0430\\u0431\\u043e\\u0442\\u044b)","meta":[],"items":[]},{"content":"\\u0417\\u043d\\u0430\\u0447\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0435 \\u0443\\u043c\\u0435\\u043d\\u044c\\u0448\\u0435\\u043d\\u0438\\u0435 \\u0434\\u043e\\u0445\\u043e\\u0434\\u0430 (\\u0441\\u043d\\u0438\\u0436\\u0435\\u043d\\u0438\\u0435 \\u0437\\u0430\\u0440\\u0430\\u0431\\u043e\\u0442\\u043d\\u043e\\u0439 \\u043f\\u043b\\u0430\\u0442\\u044b)","meta":[],"items":[]},{"content":"\\u0412\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u0430\\u044f \\u043d\\u0435\\u0442\\u0440\\u0443\\u0434\\u043e\\u0441\\u043f\\u043e\\u0441\\u043e\\u0431\\u043d\\u043e\\u0441\\u0442\\u044c (\\u0434\\u043b\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0431\\u043e\\u043b\\u044c\\u043d\\u0438\\u0447\\u043d\\u044b\\u0439)","meta":[],"items":[]},{"content":"\\u041f\\u0440\\u043e\\u0434\\u043e\\u043b\\u0436\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0439 \\u043e\\u0442\\u043f\\u0443\\u0441\\u043a (\\u043e\\u0442\\u043f\\u0443\\u0441\\u043a \\u043f\\u043e \\u0443\\u0445\\u043e\\u0434\\u0443 \\u0437\\u0430 \\u0440\\u0435\\u0431\\u0435\\u043d\\u043a\\u043e\\u043c)","meta":[],"items":[]}]}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b98a-67cd-73aa-b7d4-9063dcddb819',
                ],
                4 => [
                    'id' => 1323,
                    'title' => 'Как оформить<br> реструктуризацию долга',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'additional' => [
                            'card_template' => 'transparent',
                        ],
                        'classes' => [
                            'body' => [
                                'row' => [
                                    'rg' => [
                                        'xxl' => 'rg-40',
                                        'xs' => 'rg-15',
                                    ],
                                ],
                                'col' => [
                                    'xxl' => 'col-4',
                                    'xs' => 'col-3',
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'card' => [
                                    'height' => null,
                                    'padding' => null,
                                ],
                                'button' => [
                                    'margin' => null,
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
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0199b98a-67eb-73dc-8f2c-f16041fad19c',
                ],
                5 => [
                    'id' => 1324,
                    'title' => 'Как поможет<br>реструктуризация?',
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
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0199b98a-684b-7165-bcb2-9a8de34cb99f',
                ],
                6 => [
                    'id' => 1325,
                    'title' => 'Как поможет<br>реструктуризация?',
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
                    ],
                    'data' => [
                        'content' => '{"time":1751547469308,"blocks":[{"id":"H5JDdvriI1","type":"paragraph","data":{"text":"\\u0412 \\u0437\\u0430\\u0432\\u0438\\u0441\\u0438\\u043c\\u043e\\u0441\\u0442\\u0438 \\u043e\\u0442 \\u0442\\u0438\\u043f\\u0430 \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0430 \\u0440\\u0435\\u0441\\u0442\\u0440\\u0443\\u043a\\u0442\\u0443\\u0440\\u0438\\u0437\\u0430\\u0446\\u0438\\u044f \\u043f\\u043e\\u043c\\u043e\\u0436\\u0435\\u0442:"},"tunes":{"paragraphType":{"typeClassName":"text-body"}}},{"id":"2yf0sXJ2wR","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u0441\\u043d\\u0438\\u0437\\u0438\\u0442\\u044c \\u0435\\u0436\\u0435\\u043c\\u0435\\u0441\\u044f\\u0447\\u043d\\u044b\\u0439 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436 \\u0437\\u0430 \\u0441\\u0447\\u0435\\u0442 \\u0443\\u0432\\u0435\\u043b\\u0438\\u0447\\u0435\\u043d\\u0438\\u044f \\u0441\\u0440\\u043e\\u043a\\u0430 \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0430","meta":[],"items":[]},{"content":"\\u043e\\u0442\\u0441\\u0440\\u043e\\u0447\\u0438\\u0442\\u044c \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436 \\u043f\\u043e \\u043e\\u0441\\u043d\\u043e\\u0432\\u043d\\u043e\\u043c\\u0443 \\u0434\\u043e\\u043b\\u0433\\u0443","meta":[],"items":[]},{"content":"\\u043f\\u0435\\u0440\\u0435\\u0432\\u0435\\u0441\\u0442\\u0438 \\u043e\\u0441\\u0442\\u0430\\u0442\\u043e\\u0447\\u043d\\u044b\\u0439 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436 \\u043f\\u043e \\u0430\\u0432\\u0442\\u043e\\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0443 \\u0432 \\u0435\\u0436\\u0435\\u043c\\u0435\\u0441\\u044f\\u0447\\u043d\\u044b\\u0435 \\u0440\\u0430\\u0432\\u043d\\u044b\\u0435 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0438 \\u0437\\u0430 \\u0441\\u0447\\u0435\\u0442 \\u0443\\u0432\\u0435\\u043b\\u0438\\u0447\\u0435\\u043d\\u0438\\u044f \\u0441\\u0440\\u043e\\u043a\\u0430 \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u0430","meta":[],"items":[]}]}},{"id":"4Bf47uUJrC","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"95826bfb94c37cea0a411fc3a3ee7fffa53d1257"},{"group":"editor_section_lg","hash":"1163aea079db52f47537e26b4588fb11125bbe28"},{"group":"editor_section_xxl","hash":"1163aea079db52f47537e26b4588fb11125bbe28"}]}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b98a-68e4-72ea-a6de-aa9b1000749b',
                ],
                7 => [
                    'id' => 1904,
                    'title' => 'Номер телефона',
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
                            'bg_primary' => '1',
                        ],
                    ],
                    'data' => [
                        'editor' => [
                            'content' => '{"time":1763472098389,"blocks":[{"id":"DtMDN2HXUf","type":"paragraph","data":{"text":"<b>\\u0415\\u0441\\u043b\\u0438 \\u043e\\u0441\\u0442\\u0430\\u043b\\u0438\\u0441\\u044c \\u0432\\u043e\\u043f\\u0440\\u043e\\u0441\\u044b, \\u043f\\u043e\\u0436\\u0430\\u043b\\u0443\\u0439\\u0441\\u0442\\u0430, \\u043e\\u0431\\u0440\\u0430\\u0449\\u0430\\u0439\\u0442\\u0435\\u0441\\u044c \\u043f\\u043e&nbsp;\\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d\\u0443 8&nbsp;800&nbsp;700&nbsp;10&nbsp;20.<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a971f-70f1-71c0-8a19-76c84a062d94',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/18/46ed2cf1793a9f953bd98016f2895c3dac9c0d3c.webp',
                    'key' => 'translation|ru|0199b98a-68e4-72ea-a6de-aa9b1000749b',
                    'original_name' => 'details-restructuring-credit-xs.webp',
                    'group' => 'editor_section_xs',
                ],
                1 => [
                    'path' => '2025/11/18/7aa088bd41f1becc4b186f1c052fa11a3ce2e4d4.webp',
                    'key' => 'translation|ru|0199b98a-68e4-72ea-a6de-aa9b1000749b',
                    'original_name' => 'details-restructuring-credit-xxl.webp',
                    'group' => 'editor_section_xxl',
                ],
            ],
        ];
    }
};
