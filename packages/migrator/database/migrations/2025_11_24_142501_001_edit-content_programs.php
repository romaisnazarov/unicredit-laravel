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
                    'id' => '0199b98b-c3be-72c0-89d1-efffff90b431',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'АвтоКарта',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c3be-72c0-89d1-efffff90b431',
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
                1 => [
                    'title' => 'Auto card',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c3be-72c0-89d1-efffff90b431',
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
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/21/45f7906dfe8abe0af5e0774fac2e013e6a72d11e.webp',
                    'key' => 'translation|ru|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/11/21/e2f9c6e70bc362a2ba09464ff6a1f70f53580221.webp',
                    'key' => 'translation|ru|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/11/21/6fede4a0c1a18537415173e44ea7fe1404153d28.webp',
                    'key' => 'translation|ru|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
                3 => [
                    'path' => '2025/11/21/45f7906dfe8abe0af5e0774fac2e013e6a72d11e.webp',
                    'key' => 'translation|en|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/11/21/e2f9c6e70bc362a2ba09464ff6a1f70f53580221.webp',
                    'key' => 'translation|en|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                5 => [
                    'path' => '2025/11/21/6fede4a0c1a18537415173e44ea7fe1404153d28.webp',
                    'key' => 'translation|en|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
