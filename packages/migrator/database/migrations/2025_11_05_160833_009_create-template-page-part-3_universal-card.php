<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\UniversalCardMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\UniversalCardMigration::class)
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
                    'id' => '019a5357-c2d2-7208-999f-149503986197',
                    'active' => true,
                    'sort' => 10,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a5354-e62f-7236-9432-c42b916d579b',
                ],
                1 => [
                    'id' => '019a5359-a6a0-7098-8773-ca80667c5f69',
                    'active' => true,
                    'sort' => 20,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a5354-e62f-7236-9432-c42b916d579b',
                ],
                2 => [
                    'id' => '019a5362-c270-7297-ba95-fa87c717cf15',
                    'active' => true,
                    'sort' => 0,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a5354-e62f-7236-9432-c42b916d579b',
                ],
                3 => [
                    'id' => '019a536f-c111-730b-9c39-11fcbc003de6',
                    'active' => true,
                    'sort' => 10,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a5368-7720-72b0-9b4f-250a5a902b4d',
                ],
                4 => [
                    'id' => '019a536f-6187-71ab-9202-b69df158ffda',
                    'active' => true,
                    'sort' => 20,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a5368-7720-72b0-9b4f-250a5a902b4d',
                ],
                5 => [
                    'id' => '019a536b-1a76-7083-9386-78cd87395629',
                    'active' => true,
                    'sort' => 30,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a5368-7720-72b0-9b4f-250a5a902b4d',
                ],
                6 => [
                    'id' => '019a536d-0d81-7197-a5b6-99c5b6dd3012',
                    'active' => true,
                    'sort' => 40,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a5368-7720-72b0-9b4f-250a5a902b4d',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 670,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a5357-c2d2-7208-999f-149503986197',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 671,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a5359-a6a0-7098-8773-ca80667c5f69',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                2 => [
                    'id' => 672,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a5362-c270-7297-ba95-fa87c717cf15',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                3 => [
                    'id' => 673,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a536b-1a76-7083-9386-78cd87395629',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                4 => [
                    'id' => 674,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a536d-0d81-7197-a5b6-99c5b6dd3012',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                5 => [
                    'id' => 675,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a536f-6187-71ab-9202-b69df158ffda',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                6 => [
                    'id' => 676,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a536f-c111-730b-9c39-11fcbc003de6',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
