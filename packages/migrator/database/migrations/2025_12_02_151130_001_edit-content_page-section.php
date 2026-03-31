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
            ],
            'languages' => [
                0 => [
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
                                    'card' => [
                                        'height' => 'minH-[250px] minH-[200px]@xs',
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
                                'image_position' => 'left',
                                'image_position_mobile' => null,
                            ],
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0197c87a-507c-70ba-8cda-c4e4c63dee8b',
                ],
            ],
        ];
    }
};
