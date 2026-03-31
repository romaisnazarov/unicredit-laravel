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
                    'id' => '019812e7-2759-72a7-9803-6c2d853837e0',
                    'active' => false,
                    'sort' => 20,
                    'page_builder_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'slider',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '019abfc3-7eac-7201-8e01-59827d261bd6',
                    'active' => true,
                    'sort' => 10,
                    'page_builder_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 308,
                    'title' => 'Баннеры на главной',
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
                            'size' => 'default',
                        ],
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019812e7-2759-72a7-9803-6c2d853837e0',
                ],
                1 => [
                    'id' => 1907,
                    'title' => 'Наполняю мир искусством',
                    'description' => null,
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
                            'hero_type' => null,
                            'size' => 'default',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019abfc3-7eac-7201-8e01-59827d261bd6',
                ],
            ],
        ];
    }
};
