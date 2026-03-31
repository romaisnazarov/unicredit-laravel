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
                    'id' => '0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'active' => true,
                    'sort' => 490,
                    'program_category_id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                ],
                1 => [
                    'id' => '9e438727-6711-42e5-9cbe-fa891e333b88',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Auto card',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438727-6711-42e5-9cbe-fa891e333b88',
                    'locale' => 'en',
                    'buttons' => [
                        1 => [
                            'name' => 'Read more',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1,990 ₽ per year',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Special advantages',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'driver\'s package,interest-free period,55 days',
                            'type' => 'tags',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Cashback:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>1%</b> all purchases',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>up to 10%</b> special categories',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                1 => [
                    'title' => 'Air',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'locale' => 'en',
                    'buttons' => [
                        1 => [
                            'name' => 'More detailed',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1,990 ₽ per year',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Get miles for purchases on travel.unicredit.ru',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b> 30% </b> for & nbsp;bags & nbsp;In & nbsp; Duty Free stores',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '<b>7% </b> for&nbsp;hotels',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b> 2% </b> for air and air tickets',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>3% </b> for & nbsp;rental car',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        7 => [
                            'text' => '<b>3% </b> for&nbsp;tickets for&nbsp;bus',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        8 => [
                            'text' => 'Additional',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        9 => [
                            'text' => '<b> 1.5%</b> on & nbsp;local packages',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                2 => [
                    'title' => 'AIR',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Получайте мили за покупки на travel.unicredit.ru',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>30%</b> за&nbsp;покупки&nbsp;в&nbsp;магазинах Duty Free',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>7%</b> за&nbsp;отели',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>2%</b> за&nbsp;авиа и&nbsp;ж/д билеты',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => '<b>3%</b> за&nbsp;аренду автомобиля',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => '<b>3%</b> за&nbsp;билеты на&nbsp;автобус',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        8 => [
                            'text' => 'Дополнительно',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        9 => [
                            'text' => '<b>1,5%</b> на&nbsp;остальные покупки',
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
                3 => [
                    'title' => 'АвтоКарта',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438727-6711-42e5-9cbe-fa891e333b88',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Специальные преимущества',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'пакет водителя,беспроцентный период,55 дней',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Кэшбэк:',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>1%</b> все покупки',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => '<b>до&nbsp;10%</b> специальные категории',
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
                    'path' => '2025/11/21/45f7906dfe8abe0af5e0774fac2e013e6a72d11e.webp',
                    'key' => 'translation|en|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/e2f9c6e70bc362a2ba09464ff6a1f70f53580221.webp',
                    'key' => 'translation|en|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/11/21/6fede4a0c1a18537415173e44ea7fe1404153d28.webp',
                    'key' => 'translation|en|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
                3 => [
                    'path' => '2025/11/21/e3e9610dc931914ab3a1a3c41507ed2feb4bbd9d.webp',
                    'key' => 'translation|en|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/11/21/60e99085b8855b47b06df5ebad1273866a6a06e2.webp',
                    'key' => 'translation|en|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-lg.webp',
                    'group' => 'news_lg',
                ],
                5 => [
                    'path' => '2025/11/21/c965b98e418155d755b4b0e6f025e8f5701b6d70.webp',
                    'key' => 'translation|en|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-xs.webp',
                    'group' => 'news_xs',
                ],
                6 => [
                    'path' => '2025/11/21/e3e9610dc931914ab3a1a3c41507ed2feb4bbd9d.webp',
                    'key' => 'translation|ru|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                7 => [
                    'path' => '2025/11/21/60e99085b8855b47b06df5ebad1273866a6a06e2.webp',
                    'key' => 'translation|ru|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-lg.webp',
                    'group' => 'news_lg',
                ],
                8 => [
                    'path' => '2025/11/21/c965b98e418155d755b4b0e6f025e8f5701b6d70.webp',
                    'key' => 'translation|ru|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-xs.webp',
                    'group' => 'news_xs',
                ],
                9 => [
                    'path' => '2025/11/21/45f7906dfe8abe0af5e0774fac2e013e6a72d11e.webp',
                    'key' => 'translation|ru|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                10 => [
                    'path' => '2025/11/21/e2f9c6e70bc362a2ba09464ff6a1f70f53580221.webp',
                    'key' => 'translation|ru|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                11 => [
                    'path' => '2025/11/21/6fede4a0c1a18537415173e44ea7fe1404153d28.webp',
                    'key' => 'translation|ru|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
