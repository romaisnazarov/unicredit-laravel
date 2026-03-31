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
                    'id' => '019a2f9a-008e-707f-90f3-0c3a3cde9bcc',
                    'active' => true,
                    'sort' => 1,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '019a2f72-3af4-71bc-b1f8-16e0bbf1545e',
                    'active' => true,
                    'sort' => 2,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'breadcrumbs',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '019a3012-0382-7113-8487-b6e29d8b8195',
                    'active' => true,
                    'sort' => 8,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '019a344e-b59c-72f4-bb03-f786af3046b9',
                    'active' => true,
                    'sort' => 16,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'light',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '019a2f9d-3484-73ed-922a-d4ea4da56de1',
                    'active' => true,
                    'sort' => 3,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                5 => [
                    'id' => '019a2ffc-de27-7362-8a1e-25eaf3f4c76e',
                    'active' => true,
                    'sort' => 7,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'slider',
                    'is_gradient' => false,
                ],
                6 => [
                    'id' => '019a34e6-c9ad-71b0-a416-7c5ae6c43f0f',
                    'active' => true,
                    'sort' => 22,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                7 => [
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
                8 => [
                    'id' => '019a345f-6a24-70e1-a473-bd89da2267ba',
                    'active' => true,
                    'sort' => 18,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                9 => [
                    'id' => '019a3462-634b-7276-82c4-72c430921ec8',
                    'active' => true,
                    'sort' => 19,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                10 => [
                    'id' => '019a3019-68f9-70f1-8142-ed42cf55402a',
                    'active' => true,
                    'sort' => 11,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'slider',
                    'is_gradient' => false,
                ],
                11 => [
                    'id' => '019a3418-738d-71f8-8b6b-d899507b5b13',
                    'active' => true,
                    'sort' => 12,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                12 => [
                    'id' => '019a2ff9-952b-73c8-b18a-015e6d93ddca',
                    'active' => true,
                    'sort' => 6,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                13 => [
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
                14 => [
                    'id' => '019a34ba-95f5-73cf-8042-febece2edfda',
                    'active' => true,
                    'sort' => 20,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                15 => [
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
                16 => [
                    'id' => '019a345e-a945-722f-a6ee-e3887399d9a4',
                    'active' => true,
                    'sort' => 17,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                17 => [
                    'id' => '019a34e8-8cc1-73d0-b002-a6a1b5896061',
                    'active' => true,
                    'sort' => 23,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
                18 => [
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
                19 => [
                    'id' => '019a355c-6288-7132-8a1d-8a5256d71bca',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
                20 => [
                    'id' => '019a2f9d-e697-7384-82d4-1aa1b791e94d',
                    'active' => true,
                    'sort' => 4,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                21 => [
                    'id' => '019a3419-5f53-726e-a977-7642f3c6b4a5',
                    'active' => true,
                    'sort' => 13,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                22 => [
                    'id' => '019a3420-bb5d-7004-ba6b-02599fdf7c3a',
                    'active' => true,
                    'sort' => 14,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'vertical',
                    'is_gradient' => false,
                ],
                23 => [
                    'id' => '019a3446-0b72-72e2-a04f-4e5def16f32a',
                    'active' => true,
                    'sort' => 15,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                24 => [
                    'id' => '019a34bc-1dd3-7165-b1fb-45d2dc630ed1',
                    'active' => true,
                    'sort' => 21,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1769,
                    'title' => 'Хлебные крошки',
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
                    'section_id' => '019a2f72-3af4-71bc-b1f8-16e0bbf1545e',
                ],
                1 => [
                    'id' => 1770,
                    'title' => 'Breadcrumb',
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
                    'section_id' => '019a2f9a-008e-707f-90f3-0c3a3cde9bcc',
                ],
                2 => [
                    'id' => 1771,
                    'title' => 'Visual',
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
                    'section_id' => '019a2f9d-3484-73ed-922a-d4ea4da56de1',
                ],
                3 => [
                    'id' => 1783,
                    'title' => 'STANDARD TABS',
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
                    'section_id' => '019a3420-bb5d-7004-ba6b-02599fdf7c3a',
                ],
                4 => [
                    'id' => 1773,
                    'title' => 'Hero H1',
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
                            'hero_type' => 'hero_h1',
                            'size' => 'big',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a2fac-e2db-71f2-a405-e934344b5815',
                ],
                5 => [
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
                6 => [
                    'id' => 1784,
                    'title' => 'VERTICAL TABS',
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
                    'section_id' => '019a3446-0b72-72e2-a04f-4e5def16f32a',
                ],
                7 => [
                    'id' => 1789,
                    'title' => 'banner square + Feature Highlight-2',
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
                    'section_id' => '019a34ba-95f5-73cf-8042-febece2edfda',
                ],
                8 => [
                    'id' => 1772,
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
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a2f9d-e697-7384-82d4-1aa1b791e94d',
                ],
                9 => [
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
                10 => [
                    'id' => 1786,
                    'title' => 'Banner',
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
                    'section_id' => '019a345e-a945-722f-a6ee-e3887399d9a4',
                ],
                11 => [
                    'id' => 1791,
                    'title' => 'banner square + Feature Highlight-3',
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
                    'section_id' => '019a34e6-c9ad-71b0-a416-7c5ae6c43f0f',
                ],
                12 => [
                    'id' => 1776,
                    'title' => 'HERO H2',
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
                            'size' => 'big',
                        ],
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a2ffc-de27-7362-8a1e-25eaf3f4c76e',
                ],
                13 => [
                    'id' => 1787,
                    'title' => 'banner square-2',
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
                    'section_id' => '019a345f-6a24-70e1-a473-bd89da2267ba',
                ],
                14 => [
                    'id' => 1780,
                    'title' => 'BANNER H2',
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
                            'size' => 'default',
                        ],
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a3019-68f9-70f1-8142-ed42cf55402a',
                ],
                15 => [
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
                16 => [
                    'id' => 1774,
                    'title' => 'HERO H2',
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
                    'section_id' => '019a2ff9-952b-73c8-b18a-015e6d93ddca',
                ],
                17 => [
                    'id' => 1781,
                    'title' => 'Tab',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-80',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3418-738d-71f8-8b6b-d899507b5b13',
                ],
                18 => [
                    'id' => 1785,
                    'title' => 'VERTICAL TABS',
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
                    'section_id' => '019a344e-b59c-72f4-bb03-f786af3046b9',
                ],
                19 => [
                    'id' => 1777,
                    'title' => 'Banner H1',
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
                    'section_id' => '019a3012-0382-7113-8487-b6e29d8b8195',
                ],
                20 => [
                    'id' => 1782,
                    'title' => 'STANDARD TABS',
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
                    'section_id' => '019a3419-5f53-726e-a977-7642f3c6b4a5',
                ],
                21 => [
                    'id' => 1788,
                    'title' => 'banner square-2',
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
                        'count_columns' => '2',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a3462-634b-7276-82c4-72c430921ec8',
                ],
                22 => [
                    'id' => 1790,
                    'title' => 'banner square + Feature Highlight-2',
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
                                        'height' => 'minH-[286px]',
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
                                            'xxl' => 'rg-20',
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
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a34bc-1dd3-7165-b1fb-45d2dc630ed1',
                ],
                23 => [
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
                24 => [
                    'id' => 1792,
                    'title' => 'banner square + Feature Highlight-3',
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
                            'body' => [
                                'u-cards' => [
                                    'card' => [
                                        'height' => 'minH-[180px] minH-[150px]@xs',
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
                                            'xxl' => 'rg-20',
                                            'sm' => 'rg-15',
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
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a34e8-8cc1-73d0-b002-a6a1b5896061',
                ],
            ],
        ];
    }
};
