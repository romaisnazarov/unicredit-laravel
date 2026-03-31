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
                    'id' => '0199b968-26d2-733d-9c18-b97662548f28',
                    'active' => true,
                    'sort' => 70,
                    'page_builder_id' => '8187fb21-f03d-4bf5-a1d4-0a0dda6bc26b',
                    'type' => 'table',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'html_table',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '0199b985-741a-7391-811e-32d9cd5c86cd',
                    'active' => true,
                    'sort' => 70,
                    'page_builder_id' => 'e1655577-4d59-4911-a704-48e06ff27569',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1241,
                    'title' => 'Продукты и услуги',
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
                        'html' => [
                            'tableClass' => null,
                            'showTableHeaders' => '0',
                            'source' => '<div class="table"><table width="100%" border="1">
<tbody><tr><th style="text-align: center;" valign="middle">Операции по&nbsp;счетам</th>
<th style="text-align: center;" valign="middle">Аккредитивы</th>
<th style="text-align: center;" valign="middle">Валютно-обменные операции</th>
</tr><tr><td valign="middle"><a href="/perevody/raschetno-kassovoe-obsluzhivanie-rko-dlya-fizicheskih-lits/operatsii-po-schetam?tab=a3b70926">Открытие и&nbsp;ведение счета</a></td>
<td rowspan="5" style="text-align: center;">Расчеты аккредитивами</td>
<td rowspan="5" style="text-align: center;"><a href="/perevody/raschetno-kassovoe-obsluzhivanie-rko-dlya-fizicheskih-lits/valyutno-obmennye-operatsii">Виды операций</a></td>
</tr><tr><td valign="middle"><a href="/perevody/raschetno-kassovoe-obsluzhivanie-rko-dlya-fizicheskih-lits/operatsii-po-schetam?tab=a2b308b6">Операции с&nbsp;наличными</a></td>
</tr><tr><td><a href="/perevody/raschetno-kassovoe-obsluzhivanie-rko-dlya-fizicheskih-lits/operatsii-po-schetam?tab=a9d70942">Конверсия</a></td>
</tr><tr><td><a href="/perevody/raschetno-kassovoe-obsluzhivanie-rko-dlya-fizicheskih-lits/operatsii-po-schetam?tab=ab5209a4">Переводы</a></td>
</tr><tr><td><a href="/perevody/raschetno-kassovoe-obsluzhivanie-rko-dlya-fizicheskih-lits/operatsii-po-schetam?tab=abbf09d1">Регулярные платежи</a></td>
</tr></tbody></table></div>',
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b968-26d2-733d-9c18-b97662548f28',
                ],
                1 => [
                    'id' => 1439,
                    'title' => 'Обращаем внимание',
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
                        'content' => [
                            1 => [
                                'text' => 'Подключение кредитных каникул возможно только после предоставления требуемых  документов.',
                                'type' => 'text',
                                'divider' => '0',
                                'class' => null,
                            ],
                            2 => [
                                'text' => 'Если вы не соответствуете условиям предоставления кредитных каникул, предлагаем вам воспользоваться программами <a href="/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/restrukturizatsiya-kredita">реструктуризации</a>, действующими в Банке.',
                                'type' => 'text',
                                'divider' => '0',
                                'class' => null,
                            ],
                        ],
                        'editor' => [
                            'content' => null,
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b985-741a-7391-811e-32d9cd5c86cd',
                ],
            ],
        ];
    }
};
