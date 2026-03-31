<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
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
                    'id' => '0199b94c-a58c-72e2-ad63-ad0d8612d873',
                    'active' => true,
                    'sort' => 4,
                    'page_builder_id' => 'e2e25559-2ab8-44f0-bbfa-447a74e958d4',
                    'type' => 'exchange-rate-service',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1210,
                    'title' => 'Useful services',
                    'description' => null,
                    'settings' => null,
                    'data' => [
                        'buttons' => [
                            0 => [
                                'name' => 'Calculate',
                                'link' => '/',
                            ],
                            1 => [
                                'name' => 'All courses',
                                'link' => '/',
                            ],
                        ],
                        'links' => [
                            0 => [
                                'name' => 'Find branches and ATMs',
                                'text' => 'Addresses on the map, office hours',
                                'link' => '/',
                            ],
                            1 => [
                                'name' => 'Transfer money',
                                'text' => 'Instant transfers from card to card',
                                'link' => '/',
                            ],
                            2 => [
                                'name' => 'Repay the loan',
                                'text' => 'Payment with a card of any Russian bank',
                                'link' => '/',
                            ],
                        ],
                    ],
                    'locale' => 'en',
                    'section_id' => '0199b94c-a58c-72e2-ad63-ad0d8612d873',
                ],
                1 => [
                    'id' => 1696,
                    'title' => 'Полезные сервисы',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'tab_mobile_type' => 'column',
                        'currency_rates' => [
                            1 => [
                                'title' => 'Счета физ/юрлиц',
                            ],
                            2 => [
                                'title' => 'Обменные пункты',
                            ],
                            3 => [
                                'title' => 'Карточные операции',
                            ],
                        ],
                        'info_text' => 'Курсы обмена валют могут изменяться в течение дня. При их изменении информация на сайте может обновляться с временными задержками. В праздничные и выходные дни курсы валют на сайте банка не обновляются.<br><br>
Уточнить актуальный курс и условия обмена иностранной валюты вы можете в <a href="/ofisy-i-bankomaty">любом отделении</a> ЮниКредит Банка или по телефону Информационного центра: 8 800 700 10 20 (бесплатно по России).',
                        'buttons' => [
                            0 => [
                                'name' => 'Все курсы',
                                'link' => '/kursy-valyut',
                            ],
                        ],
                        'links' => [
                            0 => [
                                'name' => 'Найти отделения и банкоматы',
                                'text' => 'Адреса на карте, режим работы офисов',
                                'link' => '/ofisy-i-bankomaty',
                            ],
                            1 => [
                                'name' => 'Перевести деньги',
                                'text' => 'Моментальные переводы с карты на карту',
                                'link' => '/servisy/perevod-s-karty-na-kartu',
                            ],
                            2 => [
                                'name' => 'Погасить кредит',
                                'text' => 'Оплата с карты любого российского банка',
                                'link' => '/zaemschikam/kak-pogashat-kredit',
                            ],
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b94c-a58c-72e2-ad63-ad0d8612d873',
                ],
            ],
        ];
    }
};
