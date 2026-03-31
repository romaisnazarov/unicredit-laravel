<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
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
                    'id' => '0198dd18-d39a-70ad-adca-86e3bcb84269',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/finansovym-institutam/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd0f-8815-7053-9881-ad918b02d211',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                1 => [
                    'id' => '0198dd14-f4bc-7388-8984-14bda9e2f88a',
                    'active' => true,
                    'sort' => 200,
                    'url' => '/finansovym-institutam/finansovye-rynki/depozity/',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd0e-f962-73ed-a0df-4a4263aa0512',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                2 => [
                    'id' => '0198dd15-45ab-71cc-8dc6-d144449992bf',
                    'active' => true,
                    'sort' => 300,
                    'url' => '/{locale}/finansovym-institutam/finansovye-rynki/brokerskie-uslugi/',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd0e-f962-73ed-a0df-4a4263aa0512',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                3 => [
                    'id' => '0198dd14-b166-73e1-82d1-09eba6f1710f',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/{locale}/finansovym-institutam/finansovye-rynki/operatsii-na-valyutnom-i-protsentnom-rynkah/',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd0e-f962-73ed-a0df-4a4263aa0512',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                4 => [
                    'id' => '0198dd13-6e64-7121-b373-b2f3ae8951aa',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/finansovym-institutam/tranzaktsionnyy-biznes/depozitarnye-uslugi-i-edo-dlya-finansovyh-institutov?tab=ab500988',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd11-b5a1-731a-bace-0c2beab0c528',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                5 => [
                    'id' => '0198dd11-b5a1-731a-bace-0c2beab0c528',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/{locale}/finansovym-institutam/tranzaktsionnyy-biznes/depozitarnye-uslugi-i-edo-dlya-finansovyh-institutov/',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd0e-af3c-7332-ac74-656e3ee42067',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 3,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                6 => [
                    'id' => '0198dd12-2820-70ba-b8b6-009ed891531e',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/{locale}/finansovym-institutam/tranzaktsionnyy-biznes/trade-export-finance/?tab=ace3097b',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd11-4e04-718a-a672-869d8692f271',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                7 => [
                    'id' => '0198dd11-4e04-718a-a672-869d8692f271',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/{locale}/finansovym-institutam/tranzaktsionnyy-biznes/trade-export-finance/',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd0e-af3c-7332-ac74-656e3ee42067',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 2,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                8 => [
                    'id' => '0198dd12-809c-7005-a358-9d44a68facfe',
                    'active' => true,
                    'sort' => 200,
                    'url' => '/finansovym-institutam/tranzaktsionnyy-biznes/trade-export-finance?tab=a921097a',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd11-4e04-718a-a672-869d8692f271',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                9 => [
                    'id' => '0198dd13-aad6-70cf-8b1d-27ad85d15751',
                    'active' => true,
                    'sort' => 200,
                    'url' => '/finansovym-institutam/tranzaktsionnyy-biznes/depozitarnye-uslugi-i-edo-dlya-finansovyh-institutov?tab=a893090b',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd11-b5a1-731a-bace-0c2beab0c528',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                10 => [
                    'id' => '0198dd16-adea-73bf-aa33-8a3f6142198e',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/{locale}/finansovym-institutam/investbankovskie-uslugi/finansovye-rynki-i-obligatsii/',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd0f-542e-7141-b853-356bff978404',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                11 => [
                    'id' => '0198dd18-3d63-7006-8347-a8ec8d5cfa20',
                    'active' => true,
                    'sort' => 200,
                    'url' => '/{locale}/finansovym-institutam/investbankovskie-uslugi/korporativnye-finansy/',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'parent_id' => '0198dd0f-542e-7141-b853-356bff978404',
                    'icon' => null,
                    'cnt_columns' => 4,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Торговое и экспортное финансирование',
                    'locale' => 'ru',
                    'menu_id' => '0198dd11-4e04-718a-a672-869d8692f271',
                ],
                1 => [
                    'title' => 'Аккредитивы',
                    'locale' => 'ru',
                    'menu_id' => '0198dd12-2820-70ba-b8b6-009ed891531e',
                ],
                2 => [
                    'title' => 'Банковские гарантии',
                    'locale' => 'ru',
                    'menu_id' => '0198dd12-809c-7005-a358-9d44a68facfe',
                ],
                3 => [
                    'title' => 'Депозитарные услуги для финансовых институтов',
                    'locale' => 'ru',
                    'menu_id' => '0198dd11-b5a1-731a-bace-0c2beab0c528',
                ],
                4 => [
                    'title' => 'Депозитарий',
                    'locale' => 'ru',
                    'menu_id' => '0198dd13-6e64-7121-b373-b2f3ae8951aa',
                ],
                5 => [
                    'title' => 'ЭДО',
                    'locale' => 'ru',
                    'menu_id' => '0198dd13-aad6-70cf-8b1d-27ad85d15751',
                ],
                6 => [
                    'title' => 'Операции на валютном и процентном рынках',
                    'locale' => 'ru',
                    'menu_id' => '0198dd14-b166-73e1-82d1-09eba6f1710f',
                ],
                7 => [
                    'title' => 'Депозиты',
                    'locale' => 'ru',
                    'menu_id' => '0198dd14-f4bc-7388-8984-14bda9e2f88a',
                ],
                8 => [
                    'title' => 'Брокерские услуги',
                    'locale' => 'ru',
                    'menu_id' => '0198dd15-45ab-71cc-8dc6-d144449992bf',
                ],
                9 => [
                    'title' => 'Финансовые рынки и облигации',
                    'locale' => 'ru',
                    'menu_id' => '0198dd16-adea-73bf-aa33-8a3f6142198e',
                ],
                10 => [
                    'title' => 'Корпоративные финансы',
                    'locale' => 'ru',
                    'menu_id' => '0198dd18-3d63-7006-8347-a8ec8d5cfa20',
                ],
                11 => [
                    'title' => 'Интернет-банк Business.Online для банков',
                    'locale' => 'ru',
                    'menu_id' => '0198dd18-d39a-70ad-adca-86e3bcb84269',
                ],
            ],
        ];
    }
};
