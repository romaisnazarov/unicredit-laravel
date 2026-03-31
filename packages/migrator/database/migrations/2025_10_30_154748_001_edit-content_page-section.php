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
                    'id' => '0199c2e4-532b-72d1-a13f-bd2ecca01b4c',
                    'active' => true,
                    'sort' => 2,
                    'page_builder_id' => 'e5db5398-830c-40e6-920d-5841cabdfe3b',
                    'type' => 'menu-and-picture',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1240,
                    'title' => 'АО ЮниКредит Банк как эмитент эмиссионных ценных бумаг осуществляет раскрытие информации в соответствии с законодательством',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => 'mt-60',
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
                            'menu' => [
                                'xxl' => null,
                                'sm' => 'mt-60@sm',
                                'xs' => null,
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'menu-and-picture' => [
                            'button_caption' => null,
                            'button_link' => null,
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199c2e4-532b-72d1-a13f-bd2ecca01b4c',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/28/673383676ef71e3571e60e1507d976a13f7111db.webp',
                    'key' => 'translation|ru|0199c2e4-532b-72d1-a13f-bd2ecca01b4c',
                    'original_name' => 'bank-building-xxl.webp',
                    'group' => 'first_section_picture_xxl',
                ],
                1 => [
                    'path' => '2025/10/28/eaf903ebd528d12391ea43bda9da10a34713b113.webp',
                    'key' => 'translation|ru|0199c2e4-532b-72d1-a13f-bd2ecca01b4c',
                    'original_name' => 'bank-building-lg.webp',
                    'group' => 'first_section_picture_lg',
                ],
                2 => [
                    'path' => '2025/10/28/d1af96eb129c1ccfba8325a74e42ce8a290ae4f9.webp',
                    'key' => 'translation|ru|0199c2e4-532b-72d1-a13f-bd2ecca01b4c',
                    'original_name' => 'bank-building-xs.webp',
                    'group' => 'first_section_picture_xs',
                ],
            ],
        ];
    }
};
