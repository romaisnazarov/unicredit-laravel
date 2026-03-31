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
                    'id' => '019a1616-ae97-73be-92bc-ea35e45f308b',
                    'active' => true,
                    'sort' => -999,
                    'page_builder_id' => '019a1610-e28e-725a-9bec-15a47c99a086',
                    'type' => 'header:base',
                    'is_header' => true,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '019a1629-2397-7166-b12c-46bd96015744',
                    'active' => true,
                    'sort' => 888,
                    'page_builder_id' => '019a1610-e28e-725a-9bec-15a47c99a086',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'fullscreen_app',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '019a1644-c517-7021-a80c-ba60102da9f8',
                    'active' => true,
                    'sort' => 500,
                    'page_builder_id' => '019a1610-e28e-725a-9bec-15a47c99a086',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'vertical',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '019a1c84-4305-729c-b1ab-a1cf80ba1271',
                    'active' => true,
                    'sort' => 100,
                    'page_builder_id' => '019a1610-e28e-725a-9bec-15a47c99a086',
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
                    'id' => 1777,
                    'title' => 'header:base',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a1616-ae97-73be-92bc-ea35e45f308b',
                ],
                1 => [
                    'id' => 1778,
                    'title' => 'Mobile',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a1629-2397-7166-b12c-46bd96015744',
                ],
                2 => [
                    'id' => 1779,
                    'title' => 'Отделения и банкоматы',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a1644-c517-7021-a80c-ba60102da9f8',
                ],
                3 => [
                    'id' => 1780,
                    'title' => 'Точки обслуживания клиентов',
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
                            'hero_type' => null,
                            'size' => 'default',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a1c84-4305-729c-b1ab-a1cf80ba1271',
                ],
            ],
        ];
    }
};
