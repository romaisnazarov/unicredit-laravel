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
                    'id' => '0199be41-03dc-737b-9d04-71a5b3b6db5e',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-03b2-70ec-9ed1-92301cf40a9b',
                ],
                1 => [
                    'id' => '0199be41-03be-7168-8f28-d525b76beb87',
                    'active' => true,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0199be41-03b2-70ec-9ed1-92301cf40a9b',
                ],
                2 => [
                    'id' => '0199be41-03cd-72fa-8920-784e5c48e62f',
                    'active' => true,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '0199be41-03b2-70ec-9ed1-92301cf40a9b',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Операции на валютном и процентном рынках',
                    'description' => 'Широкий спектр продуктов для работы на денежном, валютном и процентном рынках',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/finansovye-rynki/operatsii-na-valyutnom-i-protsentnom-rynkah',
                        ],
                    ],
                    'offer_id' => '0199be41-03dc-737b-9d04-71a5b3b6db5e',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'Депозиты',
                    'description' => 'Гибкий график размещения и&nbsp;возврата депозитов в&nbsp;рублях и&nbsp;иностранной валюте для корпоративных клиентов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/finansovye-rynki/depozity',
                        ],
                    ],
                    'offer_id' => '0199be41-03be-7168-8f28-d525b76beb87',
                    'locale' => 'ru',
                ],
                2 => [
                    'title' => 'Брокерские услуги',
                    'description' => 'АО ЮниКредит Банк предлагает брокерское обслуживание с ценными бумагами',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/finansovye-rynki/brokerskie-uslugi',
                        ],
                    ],
                    'offer_id' => '0199be41-03cd-72fa-8920-784e5c48e62f',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/20/30a5a1d948cb013dd9cafa41c037680ba07923b3.webp',
                    'key' => 'translation|ru|0199be41-03dc-737b-9d04-71a5b3b6db5e',
                    'original_name' => 'fi-main-page-card-3-lg.webp',
                    'group' => 'offer_lg',
                ],
                1 => [
                    'path' => '2025/11/20/7171be46862bace0416a6418ffef23496aa575df.webp',
                    'key' => 'translation|ru|0199be41-03dc-737b-9d04-71a5b3b6db5e',
                    'original_name' => 'fi-main-page-card-3-xs.webp',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
