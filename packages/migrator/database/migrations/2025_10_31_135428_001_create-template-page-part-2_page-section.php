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
                    'id' => '019a3559-7511-73b6-9c1d-2b26c06af33b',
                    'active' => true,
                    'sort' => 24,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '019a38c8-31b4-726f-9793-26b85018fd66',
                    'active' => true,
                    'sort' => 29,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'container_with_simple_bullets',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '019a3952-d856-705c-ae1d-045ae8b74ac5',
                    'active' => true,
                    'sort' => 32,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '019a3014-4d8a-70ad-9579-555fa5e68b57',
                    'active' => true,
                    'sort' => 9,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '019a3018-4e9a-70d0-baf5-43034a131ddc',
                    'active' => true,
                    'sort' => 10,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                5 => [
                    'id' => '019a3954-d477-7202-aea3-718b268c3dab',
                    'active' => true,
                    'sort' => 33,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'big-cards',
                    'is_gradient' => false,
                ],
                6 => [
                    'id' => '019a396f-6a3f-725a-a70c-f1baffcdc3af',
                    'active' => true,
                    'sort' => 34,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                7 => [
                    'id' => '019a3948-2f39-71be-a97d-d2a8c8b9b630',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                8 => [
                    'id' => '019a3948-a12c-7297-b2a4-38752f3208c0',
                    'active' => true,
                    'sort' => 31,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                9 => [
                    'id' => '019a355c-6288-7132-8a1d-8a5256d71bca',
                    'active' => true,
                    'sort' => 25,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
                10 => [
                    'id' => '019a38c1-3271-7283-baaf-4b77e9bb4752',
                    'active' => true,
                    'sort' => 27,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'app',
                    'is_gradient' => false,
                ],
                11 => [
                    'id' => '019a38c7-7971-73d9-a647-c9422f2cce9e',
                    'active' => true,
                    'sort' => 28,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                12 => [
                    'id' => '019a39d3-3fe6-728f-8cfa-63ee62ddfb1b',
                    'active' => true,
                    'sort' => 39,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                13 => [
                    'id' => '019a38bf-c31e-72be-98d3-6cb5f37674ba',
                    'active' => true,
                    'sort' => 26,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                14 => [
                    'id' => '019a39a0-48bf-7305-bdba-ef1e0e4bc7bf',
                    'active' => true,
                    'sort' => 37,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                15 => [
                    'id' => '019a39e2-f8a1-7066-bf78-b093cb649255',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'program',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                16 => [
                    'id' => '019a396f-d6f3-7070-bfb0-5b26876b850c',
                    'active' => true,
                    'sort' => 35,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'big-cards',
                    'is_gradient' => false,
                ],
                17 => [
                    'id' => '019a399e-46fc-739b-ba9c-18a37697a612',
                    'active' => true,
                    'sort' => 36,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                18 => [
                    'id' => '019a39a1-8a95-702f-a4c8-46df62307518',
                    'active' => true,
                    'sort' => 38,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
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
                    'id' => 1807,
                    'title' => 'Product',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a39a0-48bf-7305-bdba-ef1e0e4bc7bf',
                ],
                1 => [
                    'id' => 1808,
                    'title' => 'Product',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a39a1-8a95-702f-a4c8-46df62307518',
                ],
                2 => [
                    'id' => 1809,
                    'title' => 'photo',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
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
                    'section_id' => '019a39d3-3fe6-728f-8cfa-63ee62ddfb1b',
                ],
                3 => [
                    'id' => 1810,
                    'title' => 'photo',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a39e2-f8a1-7066-bf78-b093cb649255',
                ],
                4 => [
                    'id' => 1778,
                    'title' => 'BANNER H1',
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
                            'hero_type' => 'h1',
                            'size' => 'default',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3014-4d8a-70ad-9579-555fa5e68b57',
                ],
                5 => [
                    'id' => 1779,
                    'title' => 'Banner H2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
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
                    'section_id' => '019a3018-4e9a-70d0-baf5-43034a131ddc',
                ],
                6 => [
                    'id' => 1795,
                    'title' => 'banner Horizontal/App',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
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
                    'section_id' => '019a38bf-c31e-72be-98d3-6cb5f37674ba',
                ],
                7 => [
                    'id' => 1800,
                    'title' => 'banner vertical/product - 2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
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
                    'section_id' => '019a3948-2f39-71be-a97d-d2a8c8b9b630',
                ],
                8 => [
                    'id' => 1804,
                    'title' => 'banner vertical/app + map',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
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
                    'section_id' => '019a396f-6a3f-725a-a70c-f1baffcdc3af',
                ],
                9 => [
                    'id' => 1793,
                    'title' => 'banner square + SERVICES-4',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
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
                    'section_id' => '019a3559-7511-73b6-9c1d-2b26c06af33b',
                ],
                10 => [
                    'id' => 1796,
                    'title' => 'banner Horizontal/App',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a38c1-3271-7283-baaf-4b77e9bb4752',
                ],
                11 => [
                    'id' => 1801,
                    'title' => 'banner vertical/product - 2',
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
                        'count_columns' => '2',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a3948-a12c-7297-b2a4-38752f3208c0',
                ],
                12 => [
                    'id' => 1797,
                    'title' => 'banner Horizontal/Product',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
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
                    'section_id' => '019a38c7-7971-73d9-a647-c9422f2cce9e',
                ],
                13 => [
                    'id' => 1798,
                    'title' => 'banner Horizontal/Product',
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
                            'card_banner_long' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a38c8-31b4-726f-9793-26b85018fd66',
                ],
                14 => [
                    'id' => 1806,
                    'title' => 'Card listing',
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
                    'section_id' => '019a399e-46fc-739b-ba9c-18a37697a612',
                ],
                15 => [
                    'id' => 1802,
                    'title' => 'banner vertical/product + map',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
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
                    'section_id' => '019a3952-d856-705c-ae1d-045ae8b74ac5',
                ],
                16 => [
                    'id' => 1794,
                    'title' => 'banner square + SERVICES-4',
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
                            'body' => [
                                'u-cards' => [
                                    'card' => [
                                        'height' => null,
                                    ],
                                    'col' => [
                                        'xxl' => 'col-12',
                                        'xs' => 'col-3',
                                        'sm' => 'col-12',
                                        'md' => 'col-12',
                                        'lg' => 'col-12',
                                    ],
                                    'row' => [
                                        'rg' => [
                                            'xxl' => null,
                                            'sm' => null,
                                            'xs' => null,
                                        ],
                                    ],
                                    'card_padding' => [
                                        'p' => [
                                            'xxl' => 'p-20',
                                            'xs' => 'p-15',
                                        ],
                                    ],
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
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'long_card' => [
                                'image_template' => 'composite',
                                'with_title_text' => '0',
                                'image_position' => 'right',
                                'image_position_mobile' => null,
                            ],
                            'card_type' => 'services',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a355c-6288-7132-8a1d-8a5256d71bca',
                ],
                17 => [
                    'id' => 1803,
                    'title' => 'banner vertical/product + map',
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
                                    'xs' => 'pb-15',
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a3954-d477-7202-aea3-718b268c3dab',
                ],
                18 => [
                    'id' => 1805,
                    'title' => 'banner vertical/app + map',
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
                        'count_columns' => '2',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a396f-d6f3-7070-bfb0-5b26876b850c',
                ],
            ],
        ];
    }
};
