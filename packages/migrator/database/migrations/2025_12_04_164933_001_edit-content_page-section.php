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
                    'id' => '01981300-8434-70e8-bdbf-d6a173fd3852',
                    'active' => true,
                    'sort' => 60,
                    'page_builder_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'type' => 'menu-and-picture',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '019812e7-2759-72a7-9803-6c2d853837e0',
                    'active' => false,
                    'sort' => 30,
                    'page_builder_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'slider',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '019812fb-7d7d-721c-9da6-e941d1366796',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'type' => 'offer-tab',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '019812fb-e84c-7028-95a4-5447b6f390e8',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '019abfc3-7eac-7201-8e01-59827d261bd6',
                    'active' => false,
                    'sort' => 20,
                    'page_builder_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => false,
                ],
                5 => [
                    'id' => '019ae999-20e9-7144-b701-b1276ee9c184',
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
                    'id' => 309,
                    'title' => 'Лучшее для вас',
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
                    'data' => [
                        'mobile_type' => 'row',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019812fb-7d7d-721c-9da6-e941d1366796',
                ],
                2 => [
                    'id' => 310,
                    'title' => 'Банковские карты',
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
                                'height' => [
                                    'value' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'hero_type' => null,
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019812fb-e84c-7028-95a4-5447b6f390e8',
                ],
                3 => [
                    'id' => 311,
                    'title' => 'О UniCredit Private Banking Russia',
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
                    'data' => [
                        'menu-and-picture' => [
                            'button_caption' => null,
                            'button_link' => null,
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '01981300-8434-70e8-bdbf-d6a173fd3852',
                ],
                4 => [
                    'id' => 1909,
                    'title' => 'Private Banking',
                    'description' => 'UniCredit Private Banking Russia 
Кто мы и какие услуги предоставляем',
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
                    'section_id' => '019ae999-20e9-7144-b701-b1276ee9c184',
                ],
                5 => [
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
            'attachments' => [
                0 => [
                    'path' => '2025/12/04/0c9fad8461813a9efb40a8a0cb930e04ab67c2de.webp',
                    'key' => 'translation|ru|01981300-8434-70e8-bdbf-d6a173fd3852',
                    'original_name' => 'private-bank-unicredit-xxl.webp',
                    'group' => 'first_section_picture_xxl',
                ],
                1 => [
                    'path' => '2025/12/04/d5cb7810cf2672fb6249ec9cec8b2e17b93d45e2.webp',
                    'key' => 'translation|ru|01981300-8434-70e8-bdbf-d6a173fd3852',
                    'original_name' => 'private-bank-unicredit-lg.webp',
                    'group' => 'first_section_picture_lg',
                ],
                2 => [
                    'path' => '2025/12/04/1866e417547d25f4f30c99427f53b1795ca8aa6b.webp',
                    'key' => 'translation|ru|01981300-8434-70e8-bdbf-d6a173fd3852',
                    'original_name' => 'private-bank-unicredit-xs.webp',
                    'group' => 'first_section_picture_xs',
                ],
            ],
        ];
    }
};
