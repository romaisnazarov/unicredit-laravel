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
                    'id' => '01985a60-5487-714a-8739-a71f9eafd64f',
                    'active' => false,
                    'sort' => 40,
                    'page_builder_id' => '01985640-a407-7297-9e74-20c5ea3f24d2',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'tabs-title',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '019ae3f9-d6dc-72bb-a88a-dba1b1e928d8',
                    'active' => true,
                    'sort' => 500,
                    'page_builder_id' => '01985640-a407-7297-9e74-20c5ea3f24d2',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'tabs-title',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1908,
                    'title' => 'Дистанционное обслуживание',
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
                                    'xxl' => 'pb-80',
                                    'xs' => 'pb-40',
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
                    'section_id' => '019ae3f9-d6dc-72bb-a88a-dba1b1e928d8',
                ],
                1 => [
                    'id' => 658,
                    'title' => 'Дистанционное обслуживание',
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
                                    'xxl' => 'pb-80',
                                    'xs' => 'pb-40',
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
                    'section_id' => '01985a60-5487-714a-8739-a71f9eafd64f',
                ],
            ],
        ];
    }
};
