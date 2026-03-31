<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsMigration::class)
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
                    'id' => '9e6e1e53-fba2-4325-9049-af9d5bb6c33b',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-11-18T10:43:26.000000Z',
                    'updated_at' => '2025-11-18T14:56:37.000000Z',
                    'slug' => 'grafik-raboty-filialov-dopolnitel-nyh-ofisov-i-informatsionnogo-tsentra-yunikredit-banka-s-28-dekabrya-2024-g-po-8-yanvarya-2025-g',
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'График работы филиалов, дополнительных офисов  и&nbsp;Информационного центра ЮниКредит Банка с 28 декабря 2024 г.  по 8 января 2025 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-03-03T00:00:00+03:00',
                    'news_id' => '9e6e1e53-fba2-4325-9049-af9d5bb6c33b',
                    'content' => [
                        'time' => 1759324831581,
                        'blocks' => [
                            0 => [
                                'id' => 'R28iJYh28i',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В связи с новогодними праздниками график работы дополнительных офисов, филиалов и Информационного центра ЮниКредит Банка будет изменен.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-subtitle',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'lk2EU4crju',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => '28&nbsp;декабря 2024&nbsp;года филиалы и&nbsp;дополнительные офисы осуществляют обслуживание до&nbsp;16:00 (проведение кассовых операций до&nbsp;14:00).',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => '29, 30&nbsp;и&nbsp;31&nbsp;декабря 2024&nbsp;года, а&nbsp;также с&nbsp;1&nbsp;по&nbsp;8&nbsp;января 2025&nbsp;года филиалы и&nbsp;дополнительные офисы не&nbsp;работают.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Списание платежей по&nbsp;кредитам розничных клиентов и&nbsp;клиентов малого и&nbsp;среднего бизнеса будет осуществляться в&nbsp;соответствии с&nbsp;графиком, с&nbsp;которым вы&nbsp;можете ознакомиться по&nbsp;ссылке.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'С&nbsp;29&nbsp;декабря 2024&nbsp;года по&nbsp;8&nbsp;января 2025&nbsp;года в&nbsp;мобильном приложении Mobile.UniCredit и&nbsp;интернет-банке Enter.UniCredit в&nbsp;разделе «Ваши бонусы» будет недоступна конвертация бонусных баллов. Если&nbsp;вы&nbsp;планировали провести конвертацию накопленных баллов, просим осуществить её&nbsp;заранее. С&nbsp;9&nbsp;января 2025&nbsp;года опция снова будет доступна.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'BmQgkaUwbV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Обслуживание по&nbsp;горячей линии предприятий малого и&nbsp;среднего бизнеса, а&nbsp;также обслуживание RCI leasing по&nbsp;телефонам Информационного центра банка не&nbsp;осуществляется с&nbsp;29&nbsp;декабря 2024&nbsp;года по&nbsp;8&nbsp;января 2025&nbsp;года. При&nbsp;этом обслуживание физических лиц, держателей пластиковых карт и&nbsp;клиентов UniCredit Prime Club по&nbsp;телефонам Информационного центра банка и&nbsp;в&nbsp;чате мобильного приложения Mobile.UniCredit ведётся круглосуточно, без&nbsp;выходных.&nbsp;&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
            ],
        ];
    }
};
