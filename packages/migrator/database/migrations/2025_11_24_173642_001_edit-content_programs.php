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
                    'id' => '01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                ],
                1 => [
                    'id' => '01980a4d-ea16-7183-8681-227e485d2d7f',
                    'active' => false,
                    'sort' => 200,
                    'program_category_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                ],
                2 => [
                    'id' => '01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'active' => true,
                    'sort' => 300,
                    'program_category_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                ],
                3 => [
                    'id' => '01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Переводы в рублях и валюте',
                    'description' => null,
                    'short_description' => 'Безналичные платежи в пользу ваших контрагентов (юридических и&nbsp;физических лиц)',
                    'program_id' => '01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                1 => [
                    'title' => 'Расчетный счет',
                    'description' => null,
                    'short_description' => 'Для компаний с годовой выручкой до&nbsp;90 млн рублей',
                    'program_id' => '01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/otkrytie-scheta',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                2 => [
                    'title' => 'Тариф PRO Бизнес',
                    'description' => null,
                    'short_description' => 'Тариф, подходящий вашему бизнесу',
                    'program_id' => '01980a4d-ea16-7183-8681-227e485d2d7f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/pro-biznes',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                3 => [
                    'title' => 'Счета 44-ФЗ, 223-ФЗ',
                    'description' => null,
                    'short_description' => 'Специальный счет участника закупок, соответствующий 44-ФЗ и 223-ФЗ',
                    'program_id' => '01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/malomy-biznesy/raschetnyy-schet/spetsial-nye-bankovskie-scheta-dlya-biznesa',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/b53f4f24ad4d6e0f986eb4ca7eefc93dc057b2e6.webp',
                    'key' => 'translation|ru|01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'original_name' => 'card-feature-rko-4-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/7fa90da9c561cec6dff6aa5628d9ea3fcfad72b5.webp',
                    'key' => 'translation|ru|01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'original_name' => 'card-feature-rko-4-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/11/21/f312122b97d01d55aabdcc23ea269490623657d5.webp',
                    'key' => 'translation|ru|01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'original_name' => 'card-feature-rko-4-xs.webp',
                    'group' => 'news_xs',
                ],
                3 => [
                    'path' => '2025/11/21/837540439422fea9c4c3641c14cc27ed5c7abe0e.webp',
                    'key' => 'translation|ru|01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'original_name' => 'card-feature-rko-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/11/21/a211dbeedcf0030e93377abc7fe81fb0358614c4.webp',
                    'key' => 'translation|ru|01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'original_name' => 'card-feature-rko-1-lg.webp',
                    'group' => 'news_lg',
                ],
                5 => [
                    'path' => '2025/11/21/895ea5c65ee3502748afe679f643c1f537cb9179.webp',
                    'key' => 'translation|ru|01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'original_name' => 'card-feature-rko-1-xs.webp',
                    'group' => 'news_xs',
                ],
                6 => [
                    'path' => '2025/11/21/e0327e5632afbc67f695c20a60111378221cc125.webp',
                    'key' => 'translation|ru|01980a4d-ea16-7183-8681-227e485d2d7f',
                    'original_name' => 'card-feature-rko-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                7 => [
                    'path' => '2025/11/21/5958daaa9b96854a9d88ebacf3aefa304cf6947f.webp',
                    'key' => 'translation|ru|01980a4d-ea16-7183-8681-227e485d2d7f',
                    'original_name' => 'card-feature-rko-2-lg.webp',
                    'group' => 'news_lg',
                ],
                8 => [
                    'path' => '2025/11/21/7c449c70da4ad100c4a413773961d8d6a4e0ebe8.webp',
                    'key' => 'translation|ru|01980a4d-ea16-7183-8681-227e485d2d7f',
                    'original_name' => 'card-feature-rko-2-xs.webp',
                    'group' => 'news_xs',
                ],
                9 => [
                    'path' => '2025/11/21/92c9b93af9b595b92152e39ad1e75389d41df524.webp',
                    'key' => 'translation|ru|01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'original_name' => 'card-feature-rko-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                10 => [
                    'path' => '2025/11/21/4d90735af5d2849db99dbfbc05f1e210214acccc.webp',
                    'key' => 'translation|ru|01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'original_name' => 'card-feature-rko-3-lg.webp',
                    'group' => 'news_lg',
                ],
                11 => [
                    'path' => '2025/11/21/ac79e0a90838ce426981bebe7a629e06cfad8f93.webp',
                    'key' => 'translation|ru|01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'original_name' => 'card-feature-rko-3-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
