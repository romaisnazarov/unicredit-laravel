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
                    'id' => '019a5e63-146d-720e-aef8-0bda0a4029ed',
                    'active' => true,
                    'sort' => 10,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e62-8684-7390-9906-ec6282ca7cc6',
                ],
                1 => [
                    'id' => '019a5e62-b621-714a-9d7b-c6f48d6167c1',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e62-8684-7390-9906-ec6282ca7cc6',
                ],
                2 => [
                    'id' => '019a5e62-f92f-7009-b3ac-0fcf8dfdd519',
                    'active' => true,
                    'sort' => 30,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e62-8684-7390-9906-ec6282ca7cc6',
                ],
                3 => [
                    'id' => '019a5e63-bdda-7168-b269-42db36200a5d',
                    'active' => false,
                    'sort' => 10,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e63-8b24-700f-a6ed-055708ca96e6',
                ],
                4 => [
                    'id' => '019a5e63-aae5-70a7-bc54-2e252900cb81',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e63-8b24-700f-a6ed-055708ca96e6',
                ],
                5 => [
                    'id' => '019a5e63-ccb4-73eb-a1a5-2ece41d22bbb',
                    'active' => false,
                    'sort' => 30,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e63-8b24-700f-a6ed-055708ca96e6',
                ],
                6 => [
                    'id' => '019a5e63-f079-71d5-bc45-9431331d8fae',
                    'active' => false,
                    'sort' => 40,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e63-8b24-700f-a6ed-055708ca96e6',
                ],
                7 => [
                    'id' => '019a5e68-4252-72b6-8c5d-c73d4caeb809',
                    'active' => true,
                    'sort' => 10,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e67-e513-71b3-a93c-28e4821b2619',
                ],
                8 => [
                    'id' => '019a5e68-19ad-72cd-83a8-847e558f56c6',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e67-e513-71b3-a93c-28e4821b2619',
                ],
                9 => [
                    'id' => '019a5e68-2eaa-7331-ab92-5e558469d45c',
                    'active' => true,
                    'sort' => 30,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e67-e513-71b3-a93c-28e4821b2619',
                ],
                10 => [
                    'id' => '019a5e68-6be8-7220-928c-301005f18280',
                    'active' => true,
                    'sort' => 40,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e67-e513-71b3-a93c-28e4821b2619',
                ],
                11 => [
                    'id' => '019a5e6f-9696-7254-8d9d-ab07ee771d3b',
                    'active' => true,
                    'sort' => 10,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e6f-4c15-71b8-8f8b-0c06704101d1',
                ],
                12 => [
                    'id' => '019a5e6f-8127-73da-b7c4-e38bb7c62ee2',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '019a5e6f-4c15-71b8-8f8b-0c06704101d1',
                ],
                13 => [
                    'id' => '019a6c48-f381-7013-b4a6-eca0d1abc8fe',
                    'active' => true,
                    'sort' => 10,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a6c47-7558-73de-93f1-1bda6db18c07',
                ],
                14 => [
                    'id' => '019a6c48-c34b-724e-baa8-c7ab84538ae5',
                    'active' => true,
                    'sort' => 20,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a6c47-7558-73de-93f1-1bda6db18c07',
                ],
                15 => [
                    'id' => '019a6c49-294b-73d7-b9ae-fae4c168c90d',
                    'active' => true,
                    'sort' => 30,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a6c47-7558-73de-93f1-1bda6db18c07',
                ],
                16 => [
                    'id' => '019a6c49-58da-724b-beef-615f062da390',
                    'active' => true,
                    'sort' => 40,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a6c47-7558-73de-93f1-1bda6db18c07',
                ],
                17 => [
                    'id' => '019a6c49-a07a-73f6-9134-de31624d5355',
                    'active' => true,
                    'sort' => 50,
                    'icon' => 'loans',
                    'universal_card_section_category_id' => '019a6c47-7558-73de-93f1-1bda6db18c07',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 677,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e62-b621-714a-9d7b-c6f48d6167c1',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 678,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e62-f92f-7009-b3ac-0fcf8dfdd519',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                2 => [
                    'id' => 679,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e63-146d-720e-aef8-0bda0a4029ed',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                3 => [
                    'id' => 680,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e63-aae5-70a7-bc54-2e252900cb81',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                4 => [
                    'id' => 681,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e63-bdda-7168-b269-42db36200a5d',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                5 => [
                    'id' => 682,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e63-ccb4-73eb-a1a5-2ece41d22bbb',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                6 => [
                    'id' => 683,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e63-f079-71d5-bc45-9431331d8fae',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                7 => [
                    'id' => 684,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e68-19ad-72cd-83a8-847e558f56c6',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                8 => [
                    'id' => 685,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e68-2eaa-7331-ab92-5e558469d45c',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                9 => [
                    'id' => 686,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e68-4252-72b6-8c5d-c73d4caeb809',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                10 => [
                    'id' => 687,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e68-6be8-7220-928c-301005f18280',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                11 => [
                    'id' => 688,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e6f-8127-73da-b7c4-e38bb7c62ee2',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                12 => [
                    'id' => 689,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a5e6f-9696-7254-8d9d-ab07ee771d3b',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                13 => [
                    'id' => 690,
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
                    'universal_card_id' => '019a6c48-c34b-724e-baa8-c7ab84538ae5',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                14 => [
                    'id' => 691,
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
                    'universal_card_id' => '019a6c48-f381-7013-b4a6-eca0d1abc8fe',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                15 => [
                    'id' => 692,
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
                    'universal_card_id' => '019a6c49-294b-73d7-b9ae-fae4c168c90d',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                16 => [
                    'id' => 693,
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
                    'universal_card_id' => '019a6c49-58da-724b-beef-615f062da390',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                17 => [
                    'id' => 694,
                    'title' => 'TITLE',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'text button',
                            'link' => '#',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '019a6c49-a07a-73f6-9134-de31624d5355',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
