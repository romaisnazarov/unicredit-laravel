<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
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
                    'id' => '0199b94c-a2a8-7382-91e2-a010c722b101',
                    'active' => false,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199b94c-a29b-736e-bfa6-5aa8429661dc',
                ],
                1 => [
                    'id' => '0199b94c-a2c2-7016-b576-9a39274d24c0',
                    'active' => false,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0199b94c-a29b-736e-bfa6-5aa8429661dc',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Current Click account',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Open an account',
                            'url' => '/',
                        ],
                        2 => [
                            'name' => 'To learn more',
                            'url' => '/en/vklady-i-investitsii/tekuschiy-schet-klik/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2a8-7382-91e2-a010c722b101',
                    'locale' => 'en',
                ],
                1 => [
                    'title' => 'The PRIME contribution',
                    'description' => 'Place new funds and earn more',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => 'en/vklady-i-investitsii/vklad-prime/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2c2-7016-b576-9a39274d24c0',
                    'locale' => 'en',
                ],
                2 => [
                    'title' => 'Доверительное управление. Стратегии получения дохода в рублях',
                    'description' => 'описание',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/doveritel-noe-upravlenie-strategiya-likvidnye-investitsii-yunikredit-bank/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2c2-7016-b576-9a39274d24c0',
                    'locale' => 'ru',
                ],
                3 => [
                    'title' => 'Программы инвестиционного страхования жизни',
                    'description' => null,
                    'buttons' => [
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/vklady-i-investitsii/investitsionnoe-strahovanie/strahovanie-zhizni-s-doveritelnym-upravleniem-investor-41/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2a8-7382-91e2-a010c722b101',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/8adcfec025016a9b54af866b84fb78baa0fda2f3.png',
                    'key' => 'translation|en|0199b94c-a2a8-7382-91e2-a010c722b101',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                1 => [
                    'path' => '2025/11/21/ede19c1e7edd5549e278f063c59fb2479eb37132.png',
                    'key' => 'translation|en|0199b94c-a2a8-7382-91e2-a010c722b101',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                2 => [
                    'path' => '2025/11/21/248586fd1115c6b0f29a7d5f4f48db4066af5e18.webp',
                    'key' => 'translation|ru|0199b94c-a2a8-7382-91e2-a010c722b101',
                    'original_name' => '2.webp',
                    'group' => 'offer_lg',
                ],
            ],
        ];
    }
};
