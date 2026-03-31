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
                    'id' => '0199c35c-a3bf-7186-8d23-fdd316010351',
                    'active' => false,
                    'sort' => 40,
                    'page_builder_id' => 'caac7b5e-88ef-4bc0-b816-abfd0828b62f',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0199c35c-a503-7314-8a34-baa6b09064fe',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => 'caac7b5e-88ef-4bc0-b816-abfd0828b62f',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1378,
                    'title' => 'Список баннеров',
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
                    'section_id' => '0199c35c-a503-7314-8a34-baa6b09064fe',
                ],
                1 => [
                    'id' => 1682,
                    'title' => 'Блок карточек',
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
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-6',
                                    'xs' => 'col-3',
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => 'rg-70',
                                        'sm' => null,
                                        'xs' => 'rg-40',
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
                            'card_template' => 'with_image',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199c35c-a3bf-7186-8d23-fdd316010351',
                ],
            ],
        ];
    }
};
