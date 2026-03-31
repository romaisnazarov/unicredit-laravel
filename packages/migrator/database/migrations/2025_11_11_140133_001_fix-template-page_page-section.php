<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder::whereIn('id', ['019a5e96-7a81-73e0-af7f-6995b7014cb1'])->delete();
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
                    'id' => '019a728d-8663-72ec-95f8-4a0a77b23d34',
                    'active' => true,
                    'sort' => 268,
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
                    'id' => 1902,
                    'title' => 'media-player (one video)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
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
                        'content' => '{"time":1762858565291,"blocks":[{"id":"OKSakQwsrK","type":"video_poster","data":{"poster_hash":"fcac79bce855215eb2ca390e176f2d7f16e0121e","video_hash":"1725e50d6fac94131dcd814d0e17dc1b53b6849f"},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a728d-8663-72ec-95f8-4a0a77b23d34',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/11/e09f9a9678c0fa37d557f3df089778908c1024a7.mp4',
                    'key' => 'translation|ru|019a728d-8663-72ec-95f8-4a0a77b23d34',
                    'original_name' => 'loyalty-program.mp4',
                    'group' => '',
                ],
                1 => [
                    'path' => '2025/11/11/10bea5266e68320f540c7b0b11c737921062bef7.jpg',
                    'key' => 'translation|ru|019a728d-8663-72ec-95f8-4a0a77b23d34',
                    'original_name' => 'Banner.jpg',
                    'group' => '',
                ],
            ],
        ];
    }
};
