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
                    'path' => '2025/12/03/3c5f7a1cf85b5f0706aab1e02bfbdf2f36acb517.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => 'ded59d999d2a6868a10a16d53eefa39fbe0b95b2.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/12/03/3ac4d7d15148d91050498576979da59b84140681.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => '9e6a58cdc068f652ecf831bc6f084e9fc8b8c44d.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/12/03/925fc8cd671ef1b7650d0177b659faf8aa8bc15d.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => '591704b48e4ad31c00fe3cdf271abddaed4f0c25.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
