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
                    'id' => '0199c2ff-f81d-70fd-bf94-c1d66c4b2a97',
                    'active' => true,
                    'sort' => 10,
                    'page_builder_id' => 'd434a191-999e-4a68-896c-d94e5c9d3fb9',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0199c2ff-f871-72f2-9e53-be87a8e81c2b',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => 'd434a191-999e-4a68-896c-d94e5c9d3fb9',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'vertical',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '019b33d2-ae2f-700c-a23d-1ada09f4ac0d',
                    'active' => true,
                    'sort' => 20,
                    'page_builder_id' => 'd434a191-999e-4a68-896c-d94e5c9d3fb9',
                    'type' => 'breadcrumbs',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '0199c2ff-f7e4-71ea-a5eb-d46e4c1aa736',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => 'd434a191-999e-4a68-896c-d94e5c9d3fb9',
                    'type' => 'document-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1300,
                    'title' => 'Документы',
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
                                    'xxl' => 'pb-80',
                                    'xs' => 'pb-60',
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0199c2ff-f7e4-71ea-a5eb-d46e4c1aa736',
                ],
                1 => [
                    'id' => 1307,
                    'title' => 'Баннер',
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
                    'section_id' => '0199c2ff-f81d-70fd-bf94-c1d66c4b2a97',
                ],
                2 => [
                    'id' => 1308,
                    'title' => 'FATCA / CRS',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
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
                    'section_id' => '0199c2ff-f871-72f2-9e53-be87a8e81c2b',
                ],
                3 => [
                    'id' => 1910,
                    'title' => 'Крошки',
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
                    'section_id' => '019b33d2-ae2f-700c-a23d-1ada09f4ac0d',
                ],
            ],
        ];
    }
};
