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
                    'id' => '019a39ad-e6e7-72e6-a45e-ed79ccc22ca5',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                1 => [
                    'id' => '019a39e1-cf99-724e-bd19-f58f89ee390a',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Title',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '019a39ad-e6e7-72e6-a45e-ed79ccc22ca5',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Text button',
                            'url' => '#',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '<b>1</b>  text benefit',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'tag,tag',
                            'type' => 'tags',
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
                            'text' => '<b>2</b>  text benefit',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        8 => [
                            'text' => 'text benefit',
                            'type' => 'list_item',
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
                    'program_id' => '019a39e1-cf99-724e-bd19-f58f89ee390a',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Text button',
                            'url' => '#',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '<b>1</b> text benefit',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'tag,tag',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>2</b> text benefit',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Subtitle',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => 'text benefit',
                            'type' => 'list_item',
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
            'attachments' => [
                0 => [
                    'path' => '2025/10/29/c15b2bd72963e318db87c8d8bbc14c8cebe955e8.webp',
                    'key' => 'translation|ru|019a39ad-e6e7-72e6-a45e-ed79ccc22ca5',
                    'original_name' => 'card-feature-credit-cards-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/10/29/6ef1f13e2cb1a93d1f3d6e1e07c968fd6f0cf477.webp',
                    'key' => 'translation|ru|019a39ad-e6e7-72e6-a45e-ed79ccc22ca5',
                    'original_name' => 'card-feature-credit-cards-1-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/10/29/73222f4bfce9f7ac438bba90650826a008ff4674.webp',
                    'key' => 'translation|ru|019a39ad-e6e7-72e6-a45e-ed79ccc22ca5',
                    'original_name' => 'card-feature-credit-cards-1-xs.webp',
                    'group' => 'news_xs',
                ],
                3 => [
                    'path' => '2025/10/31/8ef61c4be8f5d739d79769de840136e245d4e0aa.jpg',
                    'key' => 'translation|ru|019a39e1-cf99-724e-bd19-f58f89ee390a',
                    'original_name' => 'img-container.jpg',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/10/31/8ef61c4be8f5d739d79769de840136e245d4e0aa.jpg',
                    'key' => 'translation|ru|019a39e1-cf99-724e-bd19-f58f89ee390a',
                    'original_name' => 'img-container.jpg',
                    'group' => 'news_lg',
                ],
                5 => [
                    'path' => '2025/10/31/8ef61c4be8f5d739d79769de840136e245d4e0aa.jpg',
                    'key' => 'translation|ru|019a39e1-cf99-724e-bd19-f58f89ee390a',
                    'original_name' => 'img-container.jpg',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
