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
                    'id' => '0199b99a-b9ba-7182-b6e7-bf465c5c5a0d',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
                1 => [
                    'id' => '0199b99a-b9db-70c7-909b-147990b61d33',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Recommendations for the safe use of bank cards',
                    'description' => 'Questions related to the use of bank cards and how to act in case of a fraudulent event',
                    'button_caption' => 'View recommendations',
                    'button_link' => '#',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b99a-b9ba-7182-b6e7-bf465c5c5a0d',
                    'locale' => 'en',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                1 => [
                    'title' => 'Рекомендации по&nbsp;безопасному использованию банковских карт',
                    'description' => 'Вопросы, связанные с&nbsp;использованием банковских карт и&nbsp;как&nbsp;действовать в&nbsp;случае наступления мошеннического события',
                    'button_caption' => 'Посмотреть рекомендации',
                    'button_link' => '/bezopasnost',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b99a-b9ba-7182-b6e7-bf465c5c5a0d',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
                2 => [
                    'title' => 'Программа лояльности «Привет!»',
                    'description' => 'Специальные предложения по развитию и досугу ребенка, скидки и кэшбэк до 30% на детские товары<br><br>
Правила программы лояльности для Держателей карт «Мир»',
                    'button_caption' => 'Посмотреть предложения',
                    'button_link' => 'http://vamprivet.ru/promo/?payment_type=mir',
                    'bullets' => [
                    ],
                    'banner_id' => '0199b99a-b9db-70c7-909b-147990b61d33',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => true,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/28/ffe82a6d980fd38353604cf56f46194ff1f057e1.webp',
                    'key' => 'translation|en|0199b99a-b9ba-7182-b6e7-bf465c5c5a0d',
                    'original_name' => 'banner.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/10/28/ed4f4f1101cfae21fc091b7eb4b3b22cce1cf4fc.webp',
                    'key' => 'translation|en|0199b99a-b9ba-7182-b6e7-bf465c5c5a0d',
                    'original_name' => 'banner-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/10/28/7e9d54ca6a0c199af50a8ab0a7f61b0d6fd02144.webp',
                    'key' => 'translation|en|0199b99a-b9ba-7182-b6e7-bf465c5c5a0d',
                    'original_name' => 'banner-xs.webp',
                    'group' => 'banner_xs',
                ],
                3 => [
                    'path' => '2025/10/28/22a11f89e7f60828f746a4ec3c3923d7199193f9.webp',
                    'key' => 'translation|ru|0199b99a-b9ba-7182-b6e7-bf465c5c5a0d',
                    'original_name' => 'card-banner-debit-card-1-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                4 => [
                    'path' => '2025/10/28/05200b2a5df61301d22d47f5cc9de4cb5f0dcdec.webp',
                    'key' => 'translation|ru|0199b99a-b9ba-7182-b6e7-bf465c5c5a0d',
                    'original_name' => 'card-banner-debit-card-1-lg.webp',
                    'group' => 'banner_lg',
                ],
                5 => [
                    'path' => '2025/10/28/618bd85e1c34c3941d7fb26adc4a74f66d8bd1a3.webp',
                    'key' => 'translation|ru|0199b99a-b9ba-7182-b6e7-bf465c5c5a0d',
                    'original_name' => 'card-banner-debit-card-1-xs.webp',
                    'group' => 'banner_xs',
                ],
                6 => [
                    'path' => '2025/10/28/b5b726fd724e32c472994a69dd280ea0b55fe423.webp',
                    'key' => 'translation|ru|0199b99a-b9db-70c7-909b-147990b61d33',
                    'original_name' => 'card-banner-debit-card-2-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                7 => [
                    'path' => '2025/10/28/d9ce232f86b08bbeefbeeb7b22db8f04c38e6bed.webp',
                    'key' => 'translation|ru|0199b99a-b9db-70c7-909b-147990b61d33',
                    'original_name' => 'card-banner-debit-card-2-lg.webp',
                    'group' => 'banner_lg',
                ],
                8 => [
                    'path' => '2025/10/28/c2f2e60f35dc042d286d9f550e476ba136e5a5d0.webp',
                    'key' => 'translation|ru|0199b99a-b9db-70c7-909b-147990b61d33',
                    'original_name' => 'card-banner-debit-card-2-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
