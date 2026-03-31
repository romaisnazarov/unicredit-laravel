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
                    'id' => '0197f85a-8d84-705e-b3fd-052e3305aef7',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '0197f554-bfea-73d2-a485-dbc82e430c3c',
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
                    'id' => 1757,
                    'title' => 'Есть вопросы?',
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
                            1 => [
                                'text' => 'Получить консультацию вы можете по телефону <a href=\'tel:88007002572\' style=\'text-decoration: none;\'>8&nbsp;800&nbsp;700&nbsp;25&nbsp;72</a>.',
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
                    'section_id' => '0197f85a-8d84-705e-b3fd-052e3305aef7',
                ],
            ],
        ];
    }
};
