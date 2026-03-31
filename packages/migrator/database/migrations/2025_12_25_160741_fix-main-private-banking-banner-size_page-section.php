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
                    'id' => '019ae999-20e9-7144-b701-b1276ee9c184',
                    'active' => true,
                    'sort' => 10,
                    'page_builder_id' => '019812cc-5a28-70cc-bda8-cc7b92862b20',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => true,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1909,
                    'title' => 'Private Banking',
                    'description' => 'UniCredit Private Banking Russia 
Кто мы и какие услуги предоставляем',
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
                            'hero_type' => 'hero_h1',
                            'size' => 'big',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019ae999-20e9-7144-b701-b1276ee9c184',
                ],
            ],
        ];
    }
};
