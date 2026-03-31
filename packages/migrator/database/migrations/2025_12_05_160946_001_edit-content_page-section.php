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
                    'id' => '0199b99f-fa76-73d4-946a-075c34bacf29',
                    'active' => true,
                    'sort' => 500,
                    'page_builder_id' => '494f1cb2-692a-4d12-84de-aae8d9bdc00a',
                    'type' => 'list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0199b99f-fad3-731d-8194-02450144c02c',
                    'active' => true,
                    'sort' => 100,
                    'page_builder_id' => '494f1cb2-692a-4d12-84de-aae8d9bdc00a',
                    'type' => 'document-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1313,
                    'title' => 'Список',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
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
                        'list' => [
                            1 => [
                                'text' => 'Для устройств на операционной системе Android (от версии 7.0 с поддержкой NFC). Владельцы телефонов с операционной системой iOS сейчас могут только оплачивать покупки онлайн и пополнять карту в приложении',
                            ],
                            2 => [
                                'text' => 'Расплатиться с помощью Mir Pay можно там, где принимают к оплате карты «Мир», если терминал настроен на бесконтактную оплату этой платежной системы.',
                            ],
                            3 => [
                                'text' => 'Мобильное приложение Мобайл.ЮниКредит.',
                            ],
                            4 => [
                                'text' => 'Сервис СМС-информирования СМС.ЮниКредит.',
                            ],
                            5 => [
                                'text' => 'По зарплатным картам размер комиссии регламентируется условиями договоров с компаниями - работодателями',
                            ],
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b99f-fa76-73d4-946a-075c34bacf29',
                ],
                1 => [
                    'id' => 1359,
                    'title' => 'Документы',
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
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '0199b99f-fad3-731d-8194-02450144c02c',
                ],
            ],
        ];
    }
};
