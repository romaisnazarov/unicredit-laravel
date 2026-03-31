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
                    'id' => '01981d2e-de9d-70f8-bdfc-3a3b0ec4775a',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '01981d24-1a90-71f9-989d-dc6558d8bdb1',
                    'type' => 'program-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'program_base',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 637,
                    'title' => 'Банковские карты',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => 'mt-40',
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
                        'limit' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01981d2e-de9d-70f8-bdfc-3a3b0ec4775a',
                ],
            ],
        ];
    }
};
