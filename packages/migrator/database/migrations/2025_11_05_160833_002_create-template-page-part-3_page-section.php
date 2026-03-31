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
                    'id' => '019a39e2-f8a1-7066-bf78-b093cb649255',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'program',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '019a5275-56cf-700a-9f31-82ad66472506',
                    'active' => true,
                    'sort' => 41,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '019a2fac-e2db-71f2-a405-e934344b5815',
                    'active' => true,
                    'sort' => 5,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '019a5275-e28b-70d2-82c0-5dfe819bfffa',
                    'active' => true,
                    'sort' => 42,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '019a5276-5c52-7009-bfce-7279d23d5f62',
                    'active' => true,
                    'sort' => 43,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                5 => [
                    'id' => '019a5282-ac12-708a-be7d-64c0604f8dd4',
                    'active' => true,
                    'sort' => 44,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'icon',
                    'is_gradient' => false,
                ],
                6 => [
                    'id' => '019a52b3-0b11-7199-8254-50bec2625151',
                    'active' => true,
                    'sort' => 49,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                7 => [
                    'id' => '019a52cd-f5ad-7056-b8e3-cd0e837fb7ee',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                8 => [
                    'id' => '019a5291-398c-707c-afa6-fb132da9ca8a',
                    'active' => true,
                    'sort' => 45,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                9 => [
                    'id' => '019a52ab-9eaa-730c-ad72-7019aeb8cf65',
                    'active' => true,
                    'sort' => 48,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                10 => [
                    'id' => '019a5292-c58b-7347-b9de-6c9d21bfdcc7',
                    'active' => true,
                    'sort' => 46,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                11 => [
                    'id' => '019a52ab-0e5f-70c7-b42b-a9a6cdbe95fb',
                    'active' => true,
                    'sort' => 47,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                12 => [
                    'id' => '019a52e7-e240-7294-9823-51ec7aac2fc7',
                    'active' => true,
                    'sort' => 51,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'one-tab',
                    'is_gradient' => false,
                ],
                13 => [
                    'id' => '019a533f-2d05-71b5-8c82-368c296c04bc',
                    'active' => true,
                    'sort' => 52,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                14 => [
                    'id' => '019a533f-aff0-703b-99f5-e3b114008c2f',
                    'active' => true,
                    'sort' => 53,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                15 => [
                    'id' => '019a5340-28c7-72a4-9151-b83f9e0c41f4',
                    'active' => true,
                    'sort' => 54,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                16 => [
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
                17 => [
                    'id' => '019a534a-8bdf-7259-b3c9-88d602450674',
                    'active' => true,
                    'sort' => 55,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                18 => [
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
                19 => [
                    'id' => '019a5366-95a0-710a-ab06-6dc2fa52b52b',
                    'active' => true,
                    'sort' => 58,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                20 => [
                    'id' => '019a5375-1709-7294-b730-bec90bc63c35',
                    'active' => true,
                    'sort' => 59,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                21 => [
                    'id' => '019a5375-d644-7216-a96e-badaf5bc2931',
                    'active' => true,
                    'sort' => 60,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                22 => [
                    'id' => '019a5376-ddbe-71f8-bdea-1fdac9cee40e',
                    'active' => true,
                    'sort' => 61,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'simple-card-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'about_bank_ratings',
                    'is_gradient' => false,
                ],
                23 => [
                    'id' => '019a5364-4011-73d2-a5e8-a68150f8edd0',
                    'active' => true,
                    'sort' => 57,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                24 => [
                    'id' => '019a5385-5630-72ed-a586-0d8b4a2b14f8',
                    'active' => true,
                    'sort' => 62,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                25 => [
                    'id' => '019a5387-580d-737c-8f1a-13e43bbe9ae8',
                    'active' => true,
                    'sort' => 63,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                26 => [
                    'id' => '019a5398-6225-7362-89d9-244ea1862153',
                    'active' => true,
                    'sort' => 64,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                27 => [
                    'id' => '9e4fe283-7a9b-47a5-b1b1-1017eb4636dd',
                    'active' => true,
                    'sort' => 3,
                    'page_builder_id' => '9e4fdaf8-0807-475a-a5fd-49b4dd1348d4',
                    'type' => 'program-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'program_horizontal',
                    'is_gradient' => false,
                ],
                28 => [
                    'id' => '019a539d-e7a5-7018-bbed-01265f16f2a7',
                    'active' => true,
                    'sort' => 65,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                29 => [
                    'id' => '01995ee6-fd7f-70ce-bfd8-91758d227376',
                    'active' => true,
                    'sort' => 888,
                    'page_builder_id' => '9e65d288-51ca-4e0e-ae19-0e02a8503944',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => true,
                    'template' => 'fullscreen_app',
                    'is_gradient' => false,
                ],
                30 => [
                    'id' => '019a53a9-59a0-71a0-bd73-c7658534e666',
                    'active' => true,
                    'sort' => 66,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                31 => [
                    'id' => '019a53f6-5ba0-7121-8826-a9d6ccdf2dcb',
                    'active' => true,
                    'sort' => 67,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'program-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'program_horizontal',
                    'is_gradient' => false,
                ],
                32 => [
                    'id' => '019a534f-c50e-7073-bd23-c4a07f65d23b',
                    'active' => true,
                    'sort' => 56,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1773,
                    'title' => 'Hero H1',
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
                            'hero_type' => 'hero_h1',
                            'size' => 'big',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a2fac-e2db-71f2-a405-e934344b5815',
                ],
                1 => [
                    'id' => 1818,
                    'title' => 'Horizontal 2/8',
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
                    'section_id' => '019a52cd-f5ad-7056-b8e3-cd0e837fb7ee',
                ],
                2 => [
                    'id' => 1823,
                    'title' => 'FUTURE HIGLIGHT-2',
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
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-6',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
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
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5340-28c7-72a4-9151-b83f9e0c41f4',
                ],
                3 => [
                    'id' => 1809,
                    'title' => 'Wide card',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-80',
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
                    'section_id' => '019a5275-56cf-700a-9f31-82ad66472506',
                ],
                4 => [
                    'id' => 1824,
                    'title' => 'FUTURE HIGLIGHT-3',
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
                    'section_id' => '019a534a-8bdf-7259-b3c9-88d602450674',
                ],
                5 => [
                    'id' => 1810,
                    'title' => 'Plain',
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
                    'section_id' => '019a5275-e28b-70d2-82c0-5dfe819bfffa',
                ],
                6 => [
                    'id' => 1033,
                    'title' => 'Mobile.UniCredit всегда рядом',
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
                    'section_id' => '01995ee6-fd7f-70ce-bfd8-91758d227376',
                ],
                7 => [
                    'id' => 1813,
                    'title' => 'visual - 2',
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
                    'section_id' => '019a5291-398c-707c-afa6-fb132da9ca8a',
                ],
                8 => [
                    'id' => 1830,
                    'title' => 'Rating card-2',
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
                        'simple-card-list' => [
                            'texts' => [
                                1 => [
                                    'title' => 'АКРА',
                                    'text' => 'Прогноз: стабильный',
                                    'sub_text' => 'AAA(RU)',
                                ],
                                2 => [
                                    'title' => 'RAEX',
                                    'text' => 'Прогноз: стабильный',
                                    'sub_text' => 'ruAAA',
                                ],
                            ],
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5376-ddbe-71f8-bdea-1fdac9cee40e',
                ],
                9 => [
                    'id' => 1835,
                    'title' => 'Tariff card - 3',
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
                    'section_id' => '019a53a9-59a0-71a0-bd73-c7658534e666',
                ],
                10 => [
                    'id' => 1814,
                    'title' => 'visual - 2',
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
                    'section_id' => '019a5292-c58b-7347-b9de-6c9d21bfdcc7',
                ],
                11 => [
                    'id' => 1826,
                    'title' => 'FUTURE HIGLIGHT-4',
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
                    'section_id' => '019a5364-4011-73d2-a5e8-a68150f8edd0',
                ],
                12 => [
                    'id' => 1831,
                    'title' => 'news card - 3',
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
                    'section_id' => '019a5385-5630-72ed-a586-0d8b4a2b14f8',
                ],
                13 => [
                    'id' => 1836,
                    'title' => 'Tariff card - 3',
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
                        'columnCount' => '3',
                    ],
                    'data' => [
                        'limit' => '3',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a53f6-5ba0-7121-8826-a9d6ccdf2dcb',
                ],
                14 => [
                    'id' => 1815,
                    'title' => 'Product card',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-80',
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
                    'section_id' => '019a52ab-0e5f-70c7-b42b-a9a6cdbe95fb',
                ],
                15 => [
                    'id' => 1827,
                    'title' => 'FUTURE HIGLIGHT-4',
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
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-3',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => 'col-6',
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
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5366-95a0-710a-ab06-6dc2fa52b52b',
                ],
                16 => [
                    'id' => 1832,
                    'title' => 'news card - 3',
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
                        'count_columns' => '3',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5387-580d-737c-8f1a-13e43bbe9ae8',
                ],
                17 => [
                    'id' => 32,
                    'title' => 'Особенности программы',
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
                        'height' => null,
                        'columnCount' => '3',
                    ],
                    'data' => [
                        'limit' => '2',
                    ],
                    'locale' => 'ru',
                    'section_id' => '9e4fe283-7a9b-47a5-b1b1-1017eb4636dd',
                ],
                18 => [
                    'id' => 1816,
                    'title' => 'vertical - 3',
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
                    'section_id' => '019a52ab-9eaa-730c-ad72-7019aeb8cf65',
                ],
                19 => [
                    'id' => 1828,
                    'title' => 'Card',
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
                    'section_id' => '019a5375-1709-7294-b730-bec90bc63c35',
                ],
                20 => [
                    'id' => 1833,
                    'title' => 'news card - 4',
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
                    'section_id' => '019a5398-6225-7362-89d9-244ea1862153',
                ],
                21 => [
                    'id' => 1817,
                    'title' => 'vertical - 3',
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
                        'count_columns' => '3',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a52b3-0b11-7199-8254-50bec2625151',
                ],
                22 => [
                    'id' => 1820,
                    'title' => 'Horizontal 2/8',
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
                    'section_id' => '019a52e7-e240-7294-9823-51ec7aac2fc7',
                ],
                23 => [
                    'id' => 1829,
                    'title' => 'Rating card-2',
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
                    'section_id' => '019a5375-d644-7216-a96e-badaf5bc2931',
                ],
                24 => [
                    'id' => 1834,
                    'title' => 'news card - 4 (1)',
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
                    'section_id' => '019a539d-e7a5-7018-bbed-01265f16f2a7',
                ],
                25 => [
                    'id' => 1821,
                    'title' => 'Feature Highlight',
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
                    'section_id' => '019a533f-2d05-71b5-8c82-368c296c04bc',
                ],
                26 => [
                    'id' => 1774,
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
                27 => [
                    'id' => 1778,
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
                28 => [
                    'id' => 1797,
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
                29 => [
                    'id' => 1811,
                    'title' => 'Title',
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
                        'editor' => [
                            'content' => '{"time":1762320182006,"blocks":[{"id":"7IcJVV4eyp","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur rhoncus nulla vitae est facilisis, nec dignissim ex lacinia. Nullam ante nibh, iaculis at lorem et, molestie lobortis.<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5276-5c52-7009-bfce-7279d23d5f62',
                ],
                30 => [
                    'id' => 1812,
                    'title' => 'Title',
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
                        'editor' => [
                            'content' => '{"time":1762320944199,"blocks":[{"id":"nmM1-tW1vd","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u041c\\u043e\\u043d\\u0435\\u0442\\u044b \\u0438\\u0437&nbsp;\\u043a\\u043e\\u043b\\u043b\\u0435\\u043a\\u0446\\u0438\\u0438 \\u0413\\u041c\\u0418\\u0418&nbsp;\\u0438\\u043c. \\u0410.\\u0421.&nbsp;\\u041f\\u0443\\u0448\\u043a\\u0438\\u043d\\u0430.<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"TEvYjJprHe","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u0410\\u0432\\u0442\\u043e\\u0440\\u044b \\u0444\\u043e\\u0442\\u043e\\u0433\\u0440\\u0430\\u0444\\u0438\\u0439: \\u041c.\\u042e.&nbsp;\\u0410\\u043b\\u0435\\u043a\\u0441\\u0435\\u0435\\u0432, \\u0410.\\u0410.&nbsp;\\u0411\\u0440\\u043e\\u043d\\u043d\\u0438\\u043a\\u043e\\u0432 (2017).<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"-sFejli8i4","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u0410\\u0432\\u0442\\u043e\\u0440\\u044b \\u0442\\u0435\\u043a\\u0441\\u0442\\u043e\\u0432: \\u0423.\\u041c.&nbsp;\\u0412\\u043e\\u043b\\u043a\\u043e\\u0432\\u0430, \\u0421.\\u0410.&nbsp;\\u041a\\u043e\\u0432\\u0430\\u043b\\u0435\\u043d\\u043a\\u043e, \\u042e.\\u0415.&nbsp;\\u041a\\u0440\\u0430\\u0441\\u043d\\u043e\\u0431\\u0430\\u0435\\u0432\\u0430, \\u041d.\\u041c.&nbsp;\\u0421\\u043c\\u0438\\u0440\\u043d\\u043e\\u0432\\u0430.<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5282-ac12-708a-be7d-64c0604f8dd4',
                ],
                31 => [
                    'id' => 1822,
                    'title' => 'FUTURE HIGLIGHT-2',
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
                    'section_id' => '019a533f-aff0-703b-99f5-e3b114008c2f',
                ],
                32 => [
                    'id' => 1825,
                    'title' => 'FUTURE HIGLIGHT-3',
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
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-4',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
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
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a534f-c50e-7073-bd23-c4a07f65d23b',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/05/65cded6965c1523aa037beb0373701d25bf88f7c.png',
                    'key' => 'translation|ru|019a5282-ac12-708a-be7d-64c0604f8dd4',
                    'original_name' => 'Group.png',
                    'group' => 'first_section_picture_xxl',
                ],
            ],
        ];
    }
};
