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
                    'id' => '01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'active' => true,
                    'sort' => 10,
                    'program_category_id' => '01981d29-fc5a-73ff-a220-7f3b9643f124',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Mir Supreme',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'ПОДРОБНЕЕ',
                            'url' => '/private-banking/karty/bankovskie-karty/mir-supreme-debetovaya-karta-dlya-privilegirovannyh-klientov',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        2 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Специальные преимущества',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'КОНСЬЕРЖ-КЛУБ,СТРАХОВАНИЕ,БЛАГОТВОРИТЕЛЬНОСТЬ',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'Кэшбэк:',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => '<b>до&nbsp;30%</b> за&nbsp;ежедневные покупки',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => '<b>до&nbsp;10%</b> в&nbsp;любых ресторанах, барах и&nbsp;кафе',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        9 => [
                            'text' => null,
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        10 => [
                            'text' => 'Особые условия посещения одного из крупнейших мировых музеев — ГМИИ им. А.С. Пушкина в Москве',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        11 => [
                            'text' => 'Индивидуальный подход, высокий уровень компетентности и оперативность при решении финансовых вопросов',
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
            'attachments' => [
                0 => [
                    'path' => '2025/12/04/0bc1ad0cfb65f141f160588f0a547d02b6ebce51.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => 'ded59d999d2a6868a10a16d53eefa39fbe0b95b2.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/12/04/15e249ab789d771064d50e57b8b569884ace94d2.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => '591704b48e4ad31c00fe3cdf271abddaed4f0c25.webp',
                    'group' => 'news_xs',
                ],
                2 => [
                    'path' => '2025/12/04/3e22e216c25bc323c64d11a85667efbe4e72faec.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => '0f8dd713814a286cd27d62a4b9a4fee911a8964f (1) (3) (2) (1) (1) (1).webp',
                    'group' => 'news_lg',
                ],
            ],
        ];
    }
};
