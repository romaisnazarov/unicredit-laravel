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
                    'id' => '9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => '115 days',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'locale' => 'en',
                    'buttons' => [
                        1 => [
                            'name' => 'More detailed',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '990 ₽ per year',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Basic conditions',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'withdrawal without commission,interest-free period,free replenishment',
                            'type' => 'tags',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                1 => [
                    'title' => '115 дней',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => '990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Основные условия',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'снятие без комиссии,беспроцентный период,бесплатное пополнение',
                            'type' => 'tags',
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
                    'path' => '2025/11/26/2ed9a692650b549d1b28a813e90b9e9b43ecdcb4.webp',
                    'key' => 'translation|en|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/11/26/9dc83fe3ec99e35f632c89318efe266a4a6d87ba.webp',
                    'key' => 'translation|en|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/11/26/d93cf3c08da3dc8c7b27c897ddafacea622b0f25.webp',
                    'key' => 'translation|en|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-xs.webp',
                    'group' => 'news_xs',
                ],
                3 => [
                    'path' => '2025/11/26/2ed9a692650b549d1b28a813e90b9e9b43ecdcb4.webp',
                    'key' => 'translation|ru|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/11/26/9dc83fe3ec99e35f632c89318efe266a4a6d87ba.webp',
                    'key' => 'translation|ru|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-lg.webp',
                    'group' => 'news_lg',
                ],
                5 => [
                    'path' => '2025/11/26/d93cf3c08da3dc8c7b27c897ddafacea622b0f25.webp',
                    'key' => 'translation|ru|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
