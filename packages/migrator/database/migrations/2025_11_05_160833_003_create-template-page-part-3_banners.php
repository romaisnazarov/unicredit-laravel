<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\BannersMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\BannersMigration::class)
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
            'version' => '0.0.2',
            'items' => [
                0 => [
                    'id' => '019a346a-d401-73c4-bd15-65510838f5ee',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '019a52a2-947a-711a-978a-2cbdc3ee3543',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                2 => [
                    'id' => '019a52a3-5927-7393-af59-8babc34431eb',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                3 => [
                    'id' => '019a52b7-129e-7016-b82d-43acc220d693',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                4 => [
                    'id' => '019a538b-63dc-72aa-9c33-e922491aa556',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                5 => [
                    'id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                6 => [
                    'id' => '019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                7 => [
                    'id' => '019a53a1-4fe3-70f7-85f1-be75a77dd071',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'button_caption' => 'Primary CTA',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a346a-d401-73c4-bd15-65510838f5ee',
                    'locale' => 'ru',
                    'description_position_top' => true,
                    'button_target_blank' => false,
                    'admin_title' => 'Программа для шаблона страницы 2',
                ],
                1 => [
                    'title' => 'Title',
                    'description' => 'Lorem ipsum consectetur adipiscing elit. Suspendisse interdum.',
                    'button_caption' => 'Text button',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a52a2-947a-711a-978a-2cbdc3ee3543',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Lorem баннер для шаблона станниц',
                ],
                2 => [
                    'title' => 'Title',
                    'description' => 'Lorem ipsum consectetur adipiscing elit. Suspendisse interdum.',
                    'button_caption' => 'Text button',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a52a3-5927-7393-af59-8babc34431eb',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Lorem баннер для шаблона страниц 2',
                ],
                3 => [
                    'title' => 'Title',
                    'description' => 'Lorem ipsum consectetur adipiscing elit. Suspendisse interdum.',
                    'button_caption' => 'Primary CTA',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a52b7-129e-7016-b82d-43acc220d693',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Lorem баннер для шаблона страниц c кнопкой',
                ],
                4 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'button_caption' => 'text button',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a538b-63dc-72aa-9c33-e922491aa556',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Пустой баннер 3',
                ],
                5 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'button_caption' => 'Primary CTA',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'locale' => 'ru',
                    'description_position_top' => true,
                    'button_target_blank' => false,
                    'admin_title' => 'Пустой баннер 1',
                ],
                6 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'button_caption' => 'Primary CTA',
                    'button_link' => '#',
                    'bullets' => [
                        0 => [
                            'title' => 'Benefit 1',
                            'description' => 'Text',
                            'button_caption' => '',
                            'button_link' => '',
                        ],
                        1 => [
                            'title' => 'Benefit 2',
                            'description' => 'Text',
                            'button_caption' => '',
                            'button_link' => '',
                        ],
                        2 => [
                            'title' => 'Benefit 3',
                            'description' => 'Text',
                            'button_caption' => '',
                            'button_link' => '',
                        ],
                    ],
                    'banner_id' => '019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Пустой баннер 2',
                    'data' => [
                        'description_bullets' => [
                            1 => [
                                'text' => 'Bullet',
                            ],
                            2 => [
                                'text' => 'Bullet',
                            ],
                            3 => [
                                'text' => 'Bullet',
                            ],
                        ],
                    ],
                ],
                7 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'button_caption' => 'text button',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '019a53a1-4fe3-70f7-85f1-be75a77dd071',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                    'admin_title' => 'Пустой баннер 4',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a346a-d401-73c4-bd15-65510838f5ee',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a346a-d401-73c4-bd15-65510838f5ee',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a346a-d401-73c4-bd15-65510838f5ee',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/11/05/257309ab71601b304c90569f3cc7f7a5393ee964.jpg',
                    'key' => 'translation|ru|019a52a2-947a-711a-978a-2cbdc3ee3543',
                    'original_name' => 'Card.jpg',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/11/05/257309ab71601b304c90569f3cc7f7a5393ee964.jpg',
                    'key' => 'translation|ru|019a52a3-5927-7393-af59-8babc34431eb',
                    'original_name' => 'Card.jpg',
                    'group' => 'banner_xxl',
                ],
                5 => [
                    'path' => '2025/11/05/257309ab71601b304c90569f3cc7f7a5393ee964.jpg',
                    'key' => 'translation|ru|019a52b7-129e-7016-b82d-43acc220d693',
                    'original_name' => 'Card.jpg',
                    'group' => 'banner_xxl',
                ],
                6 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a538b-63dc-72aa-9c33-e922491aa556',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xxl',
                ],
                7 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xxl',
                ],
                8 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_lg',
                ],
                9 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a346a-4b2e-72b1-93c6-5dad05c578a6',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xs',
                ],
                10 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xxl',
                ],
                11 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_lg',
                ],
                12 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a38cd-ac64-72c5-be89-5b3856d80ac9',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xs',
                ],
                13 => [
                    'path' => '2025/10/31/49c39a5f286a00972a9319d085820bfea7b33357.jpg',
                    'key' => 'translation|ru|019a53a1-4fe3-70f7-85f1-be75a77dd071',
                    'original_name' => 'test.jpg',
                    'group' => 'banner_xxl',
                ],
            ],
        ];
    }
};
