<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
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
                    'id' => '019a5404-9a7d-729b-9bc9-6149674ecd7b',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '019a53f8-2f32-72a2-b73f-083c165048aa',
                ],
                1 => [
                    'id' => '019a5409-d6b3-72a7-93ce-68e3e4ddf5bb',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '019a53f8-2f32-72a2-b73f-083c165048aa',
                ],
                2 => [
                    'id' => '019a5400-c044-7359-9473-c08f1f97e6ff',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '019a53f8-2f32-72a2-b73f-083c165048aa',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Title',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '019a5404-9a7d-729b-9bc9-6149674ecd7b',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Text',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Text',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Text',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                1 => [
                    'title' => 'Title',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '019a5409-d6b3-72a7-93ce-68e3e4ddf5bb',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Text',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Text',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Text',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                2 => [
                    'title' => 'Title',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '019a5400-c044-7359-9473-c08f1f97e6ff',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Text',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Text',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Text',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
            ],
        ];
    }
};
