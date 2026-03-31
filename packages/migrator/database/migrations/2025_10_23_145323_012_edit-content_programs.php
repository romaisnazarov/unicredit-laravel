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
                    'id' => '9e438727-6711-42e5-9cbe-fa891e333b88',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                ],
                1 => [
                    'id' => '9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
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
                    'title' => 'Кэшбэк на все',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'В зависимости от суммы трат за месяц:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => '<b>5%</b> при тратах более 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b>2%</b> при тратах от 50 000 ₽ до 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '<b>1%</b> на все остальные покупки',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                2 => [
                    'title' => 'АвтоКарта',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438727-6711-42e5-9cbe-fa891e333b88',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Специальные преимущества',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'пакет водителя,беспроцентный период,55 дней',
                            'type' => 'tags',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Кэшбэк:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>1%</b> все покупки',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>до&nbsp;10%</b> специальные категории',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/09/16/730cd5bf1f383e16ddc96236cae3bfe30a598440.webp',
                    'key' => 'translation|en|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/09/16/695a5b62aa9152364215ba5e1bab78624077edd2.webp',
                    'key' => 'translation|en|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/09/16/d3106b48d6a8196cff3fcc680ac42fcc8dd31257.webp',
                    'key' => 'translation|en|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
                3 => [
                    'path' => '2025/09/16/ee70303a65383040aceedb5b3582cf7fbbb8ca3e.webp',
                    'key' => 'translation|ru|9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'original_name' => 'card-feature-3-lg.webp',
                    'group' => 'news_lg',
                ],
                4 => [
                    'path' => '2025/09/16/1c6923aa2dc0b4ebc7c141a584d4e572ab578567.webp',
                    'key' => 'translation|ru|9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'original_name' => 'card-feature-3-xs.webp',
                    'group' => 'news_xs',
                ],
                5 => [
                    'path' => '2025/09/16/1a7882689754447f7effaacee25f82d554090815.webp',
                    'key' => 'translation|ru|9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'original_name' => 'card-feature-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                6 => [
                    'path' => '2025/09/16/730cd5bf1f383e16ddc96236cae3bfe30a598440.webp',
                    'key' => 'translation|ru|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                7 => [
                    'path' => '2025/09/16/695a5b62aa9152364215ba5e1bab78624077edd2.webp',
                    'key' => 'translation|ru|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                8 => [
                    'path' => '2025/09/16/d3106b48d6a8196cff3fcc680ac42fcc8dd31257.webp',
                    'key' => 'translation|ru|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
