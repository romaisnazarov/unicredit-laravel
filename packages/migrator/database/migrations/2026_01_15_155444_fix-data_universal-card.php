<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\UniversalCardMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\UniversalCardMigration::class)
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
                    'id' => '0197f456-aff2-731a-999d-8038b7e410c7',
                    'active' => true,
                    'sort' => 40,
                    'icon' => 'svg-update',
                    'universal_card_section_category_id' => '0197f447-4626-73fc-826c-cbc558c268eb',
                ],
                1 => [
                    'id' => '0197f448-7db7-72c6-943e-47298589f9d4',
                    'active' => true,
                    'sort' => 10,
                    'icon' => 'svg-accounts-rubles',
                    'universal_card_section_category_id' => '0197f447-4626-73fc-826c-cbc558c268eb',
                ],
                2 => [
                    'id' => '019a067a-1194-73ad-b4d8-98408a469a89',
                    'active' => true,
                    'sort' => 10,
                    'icon' => 'helm',
                    'universal_card_section_category_id' => '019a0679-d867-72fc-803a-5cb4c77b5eec',
                ],
                3 => [
                    'id' => '0199b96f-cc84-7305-a00f-7d4062f0a469',
                    'active' => true,
                    'sort' => 1,
                    'icon' => 'svg-umbrella',
                    'universal_card_section_category_id' => '0199b96f-cc7c-708c-b0ee-ec1505e4ca56',
                ],
                4 => [
                    'id' => '0199b96f-cca8-7057-8c04-566bd6c43d63',
                    'active' => true,
                    'sort' => 0,
                    'icon' => 'svg-wheel',
                    'universal_card_section_category_id' => '0199b96f-cc7c-708c-b0ee-ec1505e4ca56',
                ],
                5 => [
                    'id' => '0199b96f-cc96-73aa-a7dd-31365e6d20c8',
                    'active' => true,
                    'sort' => 2,
                    'icon' => 'svg-company',
                    'universal_card_section_category_id' => '0199b96f-cc7c-708c-b0ee-ec1505e4ca56',
                ],
                6 => [
                    'id' => '019a0682-a635-7003-b890-b67bb9fa2537',
                    'active' => true,
                    'sort' => 20,
                    'icon' => 'svg-mortgages',
                    'universal_card_section_category_id' => '019a0679-d867-72fc-803a-5cb4c77b5eec',
                ],
                7 => [
                    'id' => '0197f467-d94b-707f-9434-6fd71409e7ae',
                    'active' => true,
                    'sort' => 70,
                    'icon' => 'svg-promo',
                    'universal_card_section_category_id' => '0197f447-4626-73fc-826c-cbc558c268eb',
                ],
                8 => [
                    'id' => '0197c812-5105-7316-a636-1e7a8ebdc3e1',
                    'active' => true,
                    'sort' => 10,
                    'icon' => 'svg-transactions',
                    'universal_card_section_category_id' => '0197c800-ab55-721a-9b4c-7199936bd13b',
                ],
                9 => [
                    'id' => '0197c801-9d59-7391-8631-530a34ac1ddc',
                    'active' => true,
                    'sort' => 20,
                    'icon' => 'svg-accounts-rubles',
                    'universal_card_section_category_id' => '0197c800-ab55-721a-9b4c-7199936bd13b',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 97,
                    'title' => 'Личное страхование',
                    'description' => null,
                    'description_list' => [
                        1 => [
                            'text' => 'жизни и нетрудоспособности',
                        ],
                        2 => [
                            'text' => 'оформляется на весь срок кредитования',
                        ],
                        3 => [
                            'text' => 'по желанию возможно включение страховой премии в тело кредита',
                        ],
                        4 => [
                            'text' => 'оформляется по желанию клиента',
                        ],
                    ],
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cc84-7305-a00f-7d4062f0a469',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 152,
                    'title' => 'Personal insurance',
                    'description' => null,
                    'description_list' => [
                        1 => [
                            'text' => 'life and disability',
                        ],
                        2 => [
                            'text' => 'it is issued for the entire loan term',
                        ],
                        3 => [
                            'text' => 'if desired, it is possible to include the insurance premium in the body of the loan.',
                        ],
                        4 => [
                            'text' => 'issued at the request of the client',
                        ],
                    ],
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cc84-7305-a00f-7d4062f0a469',
                    'locale' => 'en',
                    'post_description' => null,
                ],
                2 => [
                    'id' => 154,
                    'title' => 'Insurance companies',
                    'description' => '<a href="#">Insurance companies that meet the Bank\'s requirements</a>',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cc96-73aa-a7dd-31365e6d20c8',
                    'locale' => 'en',
                    'post_description' => null,
                ],
                3 => [
                    'id' => 137,
                    'title' => 'Обновление данных',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'link' => '/malomy-biznesy/raschetnyy-schet/obnovlenie-dannyh',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0197f456-aff2-731a-999d-8038b7e410c7',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                4 => [
                    'id' => 328,
                    'title' => 'Тарифы',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'link' => '/documents/tariff_business_part2_for_sme.pdf',
                            'target_blank' => '1',
                        ],
                    ],
                    'universal_card_id' => '0197f467-d94b-707f-9434-6fd71409e7ae',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                5 => [
                    'id' => 462,
                    'title' => 'КАСКО',
                    'description' => null,
                    'description_list' => [
                        1 => [
                            'text' => 'по рискам угона и полной гибели',
                        ],
                        2 => [
                            'text' => 'оформляется на первый год с последующей пролонгацией в течение всего срока кредитования',
                        ],
                        3 => [
                            'text' => 'по желанию возможно включение страховой премии в тело кредита',
                        ],
                        4 => [
                            'text' => 'оформляется по желанию клиента',
                        ],
                    ],
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cca8-7057-8c04-566bd6c43d63',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                6 => [
                    'id' => 463,
                    'title' => 'CASCO',
                    'description' => null,
                    'description_list' => [
                        1 => [
                            'text' => 'on the risks of theft and total death',
                        ],
                        2 => [
                            'text' => 'It is issued for the first year with subsequent prolongation during the entire loan period.',
                        ],
                        3 => [
                            'text' => 'if desired, it is possible to include the insurance premium in the body of the loan.',
                        ],
                        4 => [
                            'text' => 'issued at the request of the client',
                        ],
                    ],
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cca8-7057-8c04-566bd6c43d63',
                    'locale' => 'en',
                    'post_description' => null,
                ],
                7 => [
                    'id' => 612,
                    'title' => 'Автокредит',
                    'description' => '<p class="text-body">В&nbsp;соответствии с&nbsp;Кредитным договором, <b>заемщики автокредитов</b> обязаны предоставить в&nbsp;Банк копии страхового полиса и&nbsp;документов, подтверждающих оплату полиса КАСКО на&nbsp;второй и&nbsp;последующие годы.</p>
<p>&nbsp;</p>
<p class="text-body">Информацию возможно предоставить следующими способами:</p>
<ul class="list">
<li>для заемщиков автокредитов&nbsp;— по&nbsp;электронной почте&nbsp;<a adhocenable="false" href="mailto:KASKO@unicredit.ru">KASKO@unicredit.ru</a> (не&nbsp;более 10&nbsp;МБ)</li>
<li>в&nbsp;<a adhocenable="false" href="https://app.unicredit.ru/" target="_blank" rel="noopener noreferrer">Mobile.UniCredit</a> (разделе «Переписка с&nbsp;банком»)</li>
<li>в&nbsp;любом <a adhocenable="false" href="/ofisy-i-bankomaty">отделении Банка</a></li>
</ul>',
                    'description_list' => [
                        1 => [
                            'text' => 'для заемщиков автокредитов — по электронной почте KASKO@unicredit.ru (не более 10 МБ)',
                        ],
                    ],
                    'buttons' => null,
                    'universal_card_id' => '019a067a-1194-73ad-b4d8-98408a469a89',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                8 => [
                    'id' => 153,
                    'title' => 'Страховые компании',
                    'description' => '<a href="/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/insurance">Страховые компании, соответствующие требованиям Банка</a>',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cc96-73aa-a7dd-31365e6d20c8',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                9 => [
                    'id' => 102,
                    'title' => 'Счета 44-ФЗ, 223-ФЗ',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'узнать большe',
                            'link' => '/malomy-biznesy/raschetnyy-schet/spetsial-nye-bankovskie-scheta-dlya-biznesa',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0197c801-9d59-7391-8631-530a34ac1ddc',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                10 => [
                    'id' => 101,
                    'title' => 'Переводы в рублях и валюте',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'узнать большe',
                            'link' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0197c812-5105-7316-a636-1e7a8ebdc3e1',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                11 => [
                    'id' => 332,
                    'title' => 'Расчетный счет',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'link' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0197f448-7db7-72c6-943e-47298589f9d4',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                12 => [
                    'id' => 658,
                    'title' => 'Ипотека',
                    'description' => '<p class="text-body">В&nbsp;соответствии с&nbsp;Кредитным договором, <b>заемщики кредитов под залог недвижимости</b> обязаны предоставлять в&nbsp;Банк ежегодно полис страхования по ипотеке и документы, подтверждающие оплату страховых премий.</p>
<p class="text-body">&nbsp;</p>
<p class="text-body">Информацию возможно предоставить следующими способами:</p>
<ul class="list">
<li>для заемщиков кредитов по&nbsp;залог недвижимости&nbsp;— по&nbsp;электронной почте <a adhocenable="false" href="mailto:DKIS@unicredit.ru">DKIS@unicredit.ru</a> (не&nbsp;более 10&nbsp;МБ)</li>
<li>в&nbsp;<a adhocenable="false" href="https://app.unicredit.ru/" target="_blank" rel="noopener noreferrer">Mobile.UniCredit</a> (разделе «Переписка с&nbsp;банком»)</li>
<li>в&nbsp;любом <a adhocenable="false" href="/ofisy-i-bankomaty">отделении Банка</a></li>
</ul>',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a0682-a635-7003-b890-b67bb9fa2537',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
