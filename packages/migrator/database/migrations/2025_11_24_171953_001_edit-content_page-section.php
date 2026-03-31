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
                    'id' => '0198128a-922b-71c4-ab6b-e6200f501235',
                    'active' => true,
                    'sort' => 70,
                    'page_builder_id' => '01981531-b6b3-7274-9983-86706ec01a37',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 651,
                    'title' => 'Обращаем внимание',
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
                    'data' => [
                        'content' => [
                            2 => [
                                'text' => 'Чтобы пользоваться бизнес-картой бесплатно, нужно оформить любой <a href="/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie">пакет финансовых услуг для малого и среднего бизнеса</a> в ЮниКредит Банке.',
                                'type' => 'text',
                                'divider' => '0',
                                'class' => 'pl-40@xs',
                            ],
                        ],
                        'editor' => [
                            'content' => null,
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '0198128a-922b-71c4-ab6b-e6200f501235',
                ],
            ],
        ];
    }
};
