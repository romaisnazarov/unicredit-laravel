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
                    'id' => '0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-0375-7087-be03-7b2252377ff4',
                ],
                1 => [
                    'id' => '0199be41-0381-70b9-9492-371df9a5c38a',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-0375-7087-be03-7b2252377ff4',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Торговое и экспортное финансирование',
                    'description' => 'Специалисты Банка предоставляют  высокопрофессиональные услуги и консультации  по различным видам гарантий и аккредитивов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/tranzaktsionnyy-biznes/trade-export-finance',
                        ],
                    ],
                    'offer_id' => '0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'Депозитарные услуги',
                    'description' => 'Широкий перечень услуг по хранению  и обслуживанию ценных бумаг депонентов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/tranzaktsionnyy-biznes/depozitarnye-uslugi-i-edo-dlya-finansovyh-institutov',
                        ],
                    ],
                    'offer_id' => '0199be41-0381-70b9-9492-371df9a5c38a',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/27c28dc71d5a4a2ff20c219e1560aeb939e63ee4.webp',
                    'key' => 'translation|ru|0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'original_name' => 'fi-main-page-card-1-lg.webp',
                    'group' => 'offer_xxl',
                ],
                1 => [
                    'path' => '2025/11/20/27c28dc71d5a4a2ff20c219e1560aeb939e63ee4.webp',
                    'key' => 'translation|ru|0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'original_name' => 'fi-main-page-card-1-lg.webp',
                    'group' => 'offer_lg',
                ],
                2 => [
                    'path' => '2025/11/20/b50efb33bf6528146c096699fc8218d2d5b016fe.webp',
                    'key' => 'translation|ru|0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'original_name' => 'fi-main-page-card-1-xs.webp',
                    'group' => 'offer_xs',
                ],
                3 => [
                    'path' => '2025/11/20/839bcbb35d06fff8f516318cf116a165827871f5.webp',
                    'key' => 'translation|ru|0199be41-0381-70b9-9492-371df9a5c38a',
                    'original_name' => 'fi-main-page-card-2-lg.webp',
                    'group' => 'offer_xxl',
                ],
                4 => [
                    'path' => '2025/11/20/839bcbb35d06fff8f516318cf116a165827871f5.webp',
                    'key' => 'translation|ru|0199be41-0381-70b9-9492-371df9a5c38a',
                    'original_name' => 'fi-main-page-card-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                5 => [
                    'path' => '2025/11/20/41fc34422ca492970e7fc169a1e2be746f8b4330.webp',
                    'key' => 'translation|ru|0199be41-0381-70b9-9492-371df9a5c38a',
                    'original_name' => 'fi-main-page-card-2-xs.webp',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
