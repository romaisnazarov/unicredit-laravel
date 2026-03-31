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
                    'id' => '0198173f-020d-727e-a999-e77c672809e3',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '01981722-538a-735d-80de-f1b85256ee2c',
                    'type' => 'benefit',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'img-red-underline',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '01981723-a34c-7331-adb4-8235819efeae',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '01981722-538a-735d-80de-f1b85256ee2c',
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
                    'id' => 617,
                    'title' => 'Карточки',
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
                            'card_type' => 'column',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '01981723-a34c-7331-adb4-8235819efeae',
                ],
                1 => [
                    'id' => 618,
                    'title' => 'Цель UniCredit Private Banking Russia — обеспечение стабильности и безопасности клиентских активов, их сохранение и приумножение в долгосрочной перспективе.',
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
                            'long_card' => [
                                'image_position' => 'right',
                            ],
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0198173f-020d-727e-a999-e77c672809e3',
                ],
            ],
        ];
    }
};
