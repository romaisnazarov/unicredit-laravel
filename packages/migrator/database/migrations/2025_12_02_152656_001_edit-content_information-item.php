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
                    'id' => '01989992-e9ca-71c5-b736-2154a6dc65f1',
                    'active' => true,
                    'type' => 'universal_card',
                    'sort' => 2,
                    'information_id' => '01989991-0d0f-72ac-a7d6-e2728b764a27',
                    'information_tab_id' => '01989992-0715-713c-a063-452062ce1a3a',
                    'template' => 'base',
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Условия',
                        'description' => null,
                    ],
                    'information_item_id' => '01989992-e9ca-71c5-b736-2154a6dc65f1',
                    'locale' => 'ru',
                    'settings' => [
                        'additional' => [
                            'card_type' => 'column',
                            'section_color' => 'white',
                            'card_template' => 'transparent',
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
                                        'xxl' => 'p-0',
                                        'xs' => 'p-0',
                                    ],
                                ],
                            ],
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => 'mt-20',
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
                        'is_hidden' => '1',
                    ],
                    'content' => null,
                ],
            ],
        ];
    }
};
