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
                    'id' => '019a34c3-6546-70af-b4f4-afd78dcb0c8a',
                    'active' => true,
                    'sort' => 10,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a34c0-98c2-735e-a5c7-905f62c29524',
                ],
                1 => [
                    'id' => '019a34c3-e2df-7243-b40c-a34daf6b7383',
                    'active' => true,
                    'sort' => 20,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a34c0-98c2-735e-a5c7-905f62c29524',
                ],
                2 => [
                    'id' => '019a34e9-f857-7299-97c5-f4442380f5c8',
                    'active' => true,
                    'sort' => 30,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a34e9-2314-72bc-b507-3cf3157451b3',
                ],
                3 => [
                    'id' => '019a3551-61a5-705e-b958-9647796268a1',
                    'active' => true,
                    'sort' => 10,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a34e9-2314-72bc-b507-3cf3157451b3',
                ],
                4 => [
                    'id' => '019a34e9-afa0-7366-bc90-f20135bbc182',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a34e9-2314-72bc-b507-3cf3157451b3',
                ],
                5 => [
                    'id' => '019a355d-8133-723b-87e5-df8201db4974',
                    'active' => true,
                    'sort' => 10,
                    'icon' => 'arrow-right',
                    'universal_card_section_category_id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                ],
                6 => [
                    'id' => '019a355d-b472-70a5-b958-27066ff9bf34',
                    'active' => true,
                    'sort' => 20,
                    'icon' => 'arrow-right',
                    'universal_card_section_category_id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                ],
                7 => [
                    'id' => '019a355d-de09-73b7-acfa-36baaf0c1325',
                    'active' => true,
                    'sort' => 30,
                    'icon' => 'arrow-right',
                    'universal_card_section_category_id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                ],
                8 => [
                    'id' => '019a355e-538a-716d-b29e-dd1ad39b5499',
                    'active' => true,
                    'sort' => 40,
                    'icon' => 'arrow-right',
                    'universal_card_section_category_id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 661,
                    'title' => 'TITLTE',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a34c3-6546-70af-b4f4-afd78dcb0c8a',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 662,
                    'title' => 'TITLE',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => null,
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a34c3-e2df-7243-b40c-a34daf6b7383',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                2 => [
                    'id' => 663,
                    'title' => 'TITLE',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => null,
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a34e9-afa0-7366-bc90-f20135bbc182',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                3 => [
                    'id' => 664,
                    'title' => 'TITLE',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a34e9-f857-7299-97c5-f4442380f5c8',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                4 => [
                    'id' => 666,
                    'title' => 'TITLE',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a3551-61a5-705e-b958-9647796268a1',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                5 => [
                    'id' => 667,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a355d-8133-723b-87e5-df8201db4974',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                6 => [
                    'id' => 668,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a355d-b472-70a5-b958-27066ff9bf34',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                7 => [
                    'id' => 669,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a355d-de09-73b7-acfa-36baaf0c1325',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                8 => [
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
                    'universal_card_id' => '019a355e-538a-716d-b29e-dd1ad39b5499',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
