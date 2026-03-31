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
                    'id' => '0199be46-9c62-72a4-8047-8e2660c54f08',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '678d993d-47c6-42fa-9155-83d387dceef8',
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
                    'id' => 1747,
                    'title' => 'Депозиты',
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
                        'content' => '{"time":1763720314072,"blocks":[{"id":"ErPGzpri-b","type":"paragraph","data":{"text":"\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a \\u043f\\u0440\\u0438\\u043d\\u0438\\u043c\\u0430\\u0435\\u0442 \\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u043e \\u0441\\u0432\\u043e\\u0431\\u043e\\u0434\\u043d\\u044b\\u0435 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430 \\u0441\\u0432\\u043e\\u0438\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 (\\u043d\\u0435\\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u043d\\u044b\\u0445 \\u043e\\u0440\\u0433\\u0430\\u043d\\u0438\\u0437\\u0430\\u0446\\u0438\\u0439) \\u0432&amp;nbsp;\\u0441\\u0440\\u043e\\u0447\\u043d\\u044b\\u0435 \\u0432\\u043a\\u043b\\u0430\\u0434\\u044b. \\u0412 \\u044d\\u0442\\u0438\\u0445 \\u0446\\u0435\\u043b\\u044f\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442 \\u0438 \\u0431\\u0430\\u043d\\u043a \\u043f\\u0440\\u0435\\u0434\\u0432\\u0430\\u0440\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e \\u0437\\u0430\\u043a\\u043b\\u044e\\u0447\\u0430\\u044e\\u0442 \\u00ab\\u0414\\u043e\\u0433\\u043e\\u0432\\u043e\\u0440 \\u043e\\u0431 \\u043e\\u0431\\u0449\\u0438\\u0445 \\u0443\\u0441\\u043b\\u043e\\u0432\\u0438\\u044f\\u0445 \\u043f\\u0440\\u0438\\u0451\\u043c\\u0430 \\u0432&amp;nbsp;\\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u0438\\u0439 \\u0432\\u043a\\u043b\\u0430\\u0434 (\\u0434\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442) \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432 \\u044e\\u0440\\u0438\\u0434\\u0438\\u0447\\u0435\\u0441\\u043a\\u0438\\u0445 \\u043b\\u0438\\u0446 \\u0432 \\u0410\\u041e \\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u00bb."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"_EmMn2o_QQ","type":"paragraph","data":{"text":"\\u041f\\u043e\\u0434\\u0440\\u043e\\u0431\\u043d\\u0430\\u044f \\u0438\\u043d\\u0444\\u043e\\u0440\\u043c\\u0430\\u0446\\u0438\\u044f \\u043d\\u0430\\u0445\\u043e\\u0434\\u0438\\u0442\\u0441\\u044f \\u0432&nbsp;\\u0440\\u0430\\u0437\\u0434\\u0435\\u043b\\u0435&nbsp;<a href=\\"\\/finansovym-institutam\\/finansovye-rynki\\/depozity\\">\\u00ab\\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u044b\\u00bb<\\/a>&nbsp;\\u0434\\u043b\\u044f&nbsp;\\u043a\\u043e\\u0440\\u043f\\u043e\\u0440\\u0430\\u0442\\u0438\\u0432\\u043d\\u044b\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"VsnuMsDXyJ","type":"responsive_image","data":{"images":[{"group":"editor_section_xxl","hash":"66a6a6ec691f15c4322babcf7b16e5b2f18d8966"},{"group":"editor_section_lg","hash":"435a00a620a17ddfecc0cedcdb1dc03dbe06ae47"},{"group":"editor_section_xs","hash":"384841c3c70f8392123058321acb37ad1f446ddc"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199be46-9c62-72a4-8047-8e2660c54f08',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/e511d1338fce3229fa602012d36c37b23a25589d.webp',
                    'key' => 'translation|ru|0199be46-9c62-72a4-8047-8e2660c54f08',
                    'original_name' => 'details-fi-deposits-xxl.webp',
                    'group' => 'editor_section_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/f23caf10b09c0c12fcb694110bfa71f64d8eb7b4.webp',
                    'key' => 'translation|ru|0199be46-9c62-72a4-8047-8e2660c54f08',
                    'original_name' => 'details-fi-deposits-lg.webp',
                    'group' => 'editor_section_lg',
                ],
                2 => [
                    'path' => '2025/11/20/c0a6e0a86bcd71a45bf5c112cb0fc912a60a466e.webp',
                    'key' => 'translation|ru|0199be46-9c62-72a4-8047-8e2660c54f08',
                    'original_name' => 'details-fi-deposits-xs.webp',
                    'group' => 'editor_section_xs',
                ],
            ],
        ];
    }
};
