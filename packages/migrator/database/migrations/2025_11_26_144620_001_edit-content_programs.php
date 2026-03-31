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
                    'path' => '2025/11/26/6682219d515f1068ea9e7f736dd67e6a0f7b9f10.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => '240ba281e21f45ca94589b9efc73e35a82cc13fa.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/11/26/5f3a7e4d1596ccdc4bc6733a1c14b9b9ebc1b560.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => '54b65536fc2b9b2242dc0de03aa616d9b15d5c20.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/11/26/c2b3c69ed6809e081c70324871be6a1f262a683d.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => '98a1f7fdb830bb79e78cc576ceafe68c0482cbf8.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
