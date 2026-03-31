<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder::whereIn('id', ['019a6c57-7203-71ed-bdd0-28b5687aa9c0'])->delete();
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
                    'id' => '019a6d84-9f5e-73d0-8e07-c36272e9dfdb',
                    'active' => true,
                    'sort' => 361,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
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
                    'id' => 1901,
                    'title' => 'photo-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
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
                        'content' => '{"time":1762774049534,"blocks":[{"id":"FXK-gomD8t","type":"responsive_gallery","data":{"images":[{"editor_section_xs":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_lg":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_xxl":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"}},{"editor_section_xs":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_lg":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"},"editor_section_xxl":{"hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e"}}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6d84-9f5e-73d0-8e07-c36272e9dfdb',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/10/b366aaf45265e984ae708f1810de14c35f0dde49.jpg',
                    'key' => 'translation|ru|019a6d84-9f5e-73d0-8e07-c36272e9dfdb',
                    'original_name' => 'Banner.jpg',
                    'group' => 'editor_section_xxl',
                ],
            ],
        ];
    }
};
