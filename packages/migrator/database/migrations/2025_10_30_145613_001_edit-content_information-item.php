<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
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
                    'id' => '019a0672-4629-71fc-ba03-4907c52541fe',
                    'active' => true,
                    'type' => 'universal_card',
                    'sort' => 2,
                    'information_id' => '0199b97c-81ba-729b-ad6a-8d1a125e0766',
                    'information_tab_id' => '01989938-f9d9-73b2-8298-23619c632430',
                    'template' => 'base',
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => null,
                        'description' => null,
                    ],
                    'information_item_id' => '019a0672-4629-71fc-ba03-4907c52541fe',
                    'locale' => 'ru',
                    'settings' => [
                        'additional' => [
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                            'bg_primary' => '0',
                        ],
                        'classes' => [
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
                                    'xxl' => 'pb-40',
                                    'xs' => 'pb-20',
                                ],
                            ],
                        ],
                        'is_hidden' => '0',
                    ],
                    'content' => null,
                ],
            ],
        ];
    }
};
