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
                    'id' => '0198dcb0-4181-7168-af85-34d1d6220555',
                    'active' => true,
                    'sort' => 999,
                    'page_builder_id' => '0198dcaf-9231-7382-9f67-fee84ef25503',
                    'type' => 'footer:base',
                    'is_header' => false,
                    'search_index' => false,
                    'through' => true,
                    'template' => null,
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'active' => true,
                    'sort' => 999,
                    'page_builder_id' => '638053bb-25f1-40b0-ba62-d0da5308e7d6',
                    'type' => 'footer:base',
                    'is_header' => false,
                    'search_index' => false,
                    'through' => true,
                    'template' => null,
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 532,
                    'title' => 'footer:base',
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
                    'section_id' => '0198dcb0-4181-7168-af85-34d1d6220555',
                ],
                1 => [
                    'id' => 1557,
                    'title' => 'footer:base',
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
                    'section_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                ],
            ],
        ];
    }
};
