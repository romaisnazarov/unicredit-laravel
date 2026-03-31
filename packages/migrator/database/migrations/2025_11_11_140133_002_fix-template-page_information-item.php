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
                    'id' => '019a6c6e-cd84-73c0-a817-6c44463ef83b',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 0,
                    'information_id' => '019a6c6d-d8fb-73df-ad09-0590f65acaf7',
                    'information_tab_id' => '019a6c6e-6a7b-71ff-b7b0-2558d1681398',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Title',
                        'description' => null,
                        'content' => '{"time":1762858400469,"blocks":[{"id":"htt2GbYS5k","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Title<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"orAO42UZhi","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Text<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"WzKjOPdzIh","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Title<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"D3SJD18lT4","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Text<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"VYc_wITdRf","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}},{"id":"ND38hH5hm_","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Title<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"oOK-q46kFR","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Text<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"kiyweDJTRU","type":"responsive_gallery","data":{"images":[{"editor_section_xs":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_lg":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_xxl":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"}},{"editor_section_xs":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_lg":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_xxl":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"}}]},"tunes":{"anchorTune":{"id":null}}},{"id":"62fv4nJ_fd","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Title<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"rWlc6c_aHx","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Text<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"Uvy470zHjD","type":"video_poster","data":{"poster_hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e","video_hash":"1725e50d6fac94131dcd814d0e17dc1b53b6849f"},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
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
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/11/10bea5266e68320f540c7b0b11c737921062bef7.jpg',
                    'key' => 'translation|ru|019a6c6e-cd84-73c0-a817-6c44463ef83b',
                    'original_name' => 'Banner.jpg',
                    'group' => 'editor_section_xxl',
                ],
                1 => [
                    'path' => '2025/11/11/e09f9a9678c0fa37d557f3df089778908c1024a7.mp4',
                    'key' => 'translation|ru|019a6c6e-cd84-73c0-a817-6c44463ef83b',
                    'original_name' => 'loyalty-program.mp4',
                    'group' => '',
                ],
                2 => [
                    'path' => '2025/11/11/10bea5266e68320f540c7b0b11c737921062bef7.jpg',
                    'key' => 'translation|ru|019a6c6e-cd84-73c0-a817-6c44463ef83b',
                    'original_name' => 'Banner.jpg',
                    'group' => '',
                ],
            ],
        ];
    }
};
