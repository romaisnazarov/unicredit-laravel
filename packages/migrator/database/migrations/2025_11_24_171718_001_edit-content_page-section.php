<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder::whereIn('id', ['019ab62d-8ade-7340-bb81-784341c77724'])->delete();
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
                    'id' => '0197c78d-befa-7063-9e5c-8229b033080d',
                    'active' => true,
                    'sort' => 60,
                    'page_builder_id' => '0197c78c-6284-70bb-82f7-68ee5dcf3eca',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0197c87a-507c-70ba-8cda-c4e4c63dee8b',
                    'active' => true,
                    'sort' => 70,
                    'page_builder_id' => '0197c78c-6284-70bb-82f7-68ee5dcf3eca',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '0197c7fa-1b6d-73df-8f14-1c3e07dc6eaa',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '0197c78c-6284-70bb-82f7-68ee5dcf3eca',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '0197c9f5-fe91-72b8-938a-0d80d60e673b',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '0197c78c-6284-70bb-82f7-68ee5dcf3eca',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '019ab635-e2df-71de-a2e7-1a96187a7c3d',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '0197c78c-6284-70bb-82f7-68ee5dcf3eca',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 146,
                    'title' => 'Интернет-банк Business.Online',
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
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0197c78d-befa-7063-9e5c-8229b033080d',
                ],
                1 => [
                    'id' => 328,
                    'title' => 'Центр поддержки бизнеса',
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
                            'body' => [
                                'u-cards' => [
                                    'row' => [
                                        'rg' => [
                                            'xxl' => 'rg-40',
                                            'xs' => 'rg-15',
                                        ],
                                    ],
                                    'col' => [
                                        'xxl' => null,
                                        'xs' => null,
                                        'sm' => null,
                                        'md' => null,
                                        'lg' => null,
                                    ],
                                    'card' => [
                                        'height' => 'minH-[250px] minH-[200px]@xs',
                                        'padding' => null,
                                    ],
                                    'button' => [
                                        'margin' => null,
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => 'mb-40',
                                        'xs' => 'mb-20',
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'long_card' => [
                                'image_template' => 'composite',
                                'image_position' => 'left',
                                'image_position_mobile' => null,
                            ],
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0197c87a-507c-70ba-8cda-c4e4c63dee8b',
                ],
                2 => [
                    'id' => 332,
                    'title' => 'Карточки',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-40',
                                    'xs' => 'mt-20',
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
                                'row' => [
                                    'rg' => [
                                        'xxl' => 'rg-20',
                                        'xs' => 'rg-15',
                                    ],
                                ],
                                'col' => [
                                    'xxl' => 'col-6',
                                    'xs' => 'col-3',
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'card' => [
                                    'height' => null,
                                    'padding' => null,
                                ],
                                'button' => [
                                    'margin' => null,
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
                            'section_color' => 'white',
                            'card_template' => 'gray',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0197c7fa-1b6d-73df-8f14-1c3e07dc6eaa',
                ],
                3 => [
                    'id' => 1677,
                    'title' => 'Продукты для бизнеса',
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
                            'body' => [
                                'u-cards' => [
                                    'card' => [
                                        'height' => null,
                                    ],
                                    'col' => [
                                        'xxl' => null,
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
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => 'mb-40',
                                        'xs' => 'mb-20',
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
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0197c9f5-fe91-72b8-938a-0d80d60e673b',
                ],
                4 => [
                    'id' => 1906,
                    'title' => 'Расчетный счет',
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
                    'section_id' => '019ab635-e2df-71de-a2e7-1a96187a7c3d',
                ],
            ],
        ];
    }
};
