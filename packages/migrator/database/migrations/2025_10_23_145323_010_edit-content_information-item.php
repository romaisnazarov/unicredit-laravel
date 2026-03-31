<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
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
                    'id' => '9e35cba6-45ad-43b0-9548-b8d1a0a0e974',
                    'active' => true,
                    'type' => 'button',
                    'sort' => 2,
                    'information_id' => '9e334ab0-28f6-4faf-8044-ec8280172073',
                    'information_tab_id' => '9e3348d6-06d9-4ec2-bf21-e0860b038189',
                    'template' => null,
                ],
                1 => [
                    'id' => '019614d9-c5ca-701e-9f0c-0708ede9ee00',
                    'active' => true,
                    'type' => 'text_list',
                    'sort' => 0,
                    'information_id' => '019614b4-33ba-70db-a793-0c68ab1c8825',
                    'information_tab_id' => '019614b6-3466-7025-b8b6-3162fbd99e61',
                    'template' => 'bank_branch',
                ],
                2 => [
                    'id' => '019615e4-ec17-7376-8aca-7292ed24da69',
                    'active' => true,
                    'type' => 'html_table',
                    'sort' => 0,
                    'information_id' => '019614b4-33ba-70db-a793-0c68ab1c8825',
                    'information_tab_id' => '019614b6-67aa-71cb-9301-9a1ffb35d700',
                    'template' => null,
                ],
                3 => [
                    'id' => '01961f35-c85f-72d6-9ff9-18c9725d328e',
                    'active' => true,
                    'type' => 'html_table',
                    'sort' => 50,
                    'information_id' => '01961ad9-1eee-7146-803b-67096c810f33',
                    'information_tab_id' => '01961ad7-c686-73e0-9e72-59419f8b1209',
                    'template' => null,
                ],
                4 => [
                    'id' => '01961f54-4afd-7307-90f4-f8e27e2cc66f',
                    'active' => true,
                    'type' => 'html_table',
                    'sort' => 50,
                    'information_id' => '01961ad9-1eee-7146-803b-67096c810f33',
                    'information_tab_id' => '01961ad8-c3e4-738c-97e2-8169195c77e9',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'buttons' => [
                            1 => [
                                'name' => 'Submit a request to open a deposit',
                                'link' => '/',
                            ],
                        ],
                    ],
                    'information_item_id' => '9e35cba6-45ad-43b0-9548-b8d1a0a0e974',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'table' => '<table class="table__table minW-[791px]@xs">
<tbody>
<tr>
<td>Full name
</td>
<td align="center">Joint-Stock Company UniCredit Bank
</td>
</tr>
<tr>
<td>Abbreviated name
</td>
<td align="center">JSC&nbsp;UniCredit Bank*
</td>
</tr>
<tr>
<td>Legal form
</td>
<td align="center">Joint-Stock Company
</td>
</tr>
<tr>
<td>Registration number
</td>
<td align="center">1
</td>
</tr>
<tr>
<td>Date of registration by the Bank of Russia
</td>
<td align="center">11/15/1991
</td>
</tr>
<tr>
<td>Main state<br> registration number
</td>
<td align="center">1027739082106 (08/19/2002]
</td>
</tr>
<tr>
<td>BIC
</td>
<td align="center">044525545
</td>
</tr>
<tr>
<td>Address
</td>
<td align="center">119034, Moscow, Prechistenskaya embankment, 9
</td>
</tr>
<tr>
<td>Phone
</td>
<td align="center"><a href="tel:88007001020">8&nbsp;800&nbsp;700&nbsp;10&nbsp;20</a>
</td>
</tr>
<tr>
<td>Authorized capital
</td>
<td align="center">40&nbsp;438&nbsp;324,420.00&nbsp;rubles, (date of change in the amount of authorized capital: 16.11.2012]
</td>
</tr>
<tr>
<td>License (date of issue/last replacement]
</td>
<td align="center">General license No.&nbsp;1&nbsp;for banking operations (22.12.2014) License No. 1 for deposits and placement of precious metals (22.12.2014)**
</td>
</tr>
<tr>
<td>Participation in the deposit insurance system
</td>
<td align="center"><a href="https://www.unicreditbank.ru/ru/personal/investing/term-deposit/deposits-insurance.html" target="_blank">Yes</a>
</td>
</tr>
<tr>
<td>Audit organization
</td>
<td align="center">JSC "Kept" Address: 125040, Moscow, Business Center «Alcon III», Leningradsky Prospekt 34A
</td>
</tr>
<tr>
<td>Territorial Office of the Bank of Russia
</td>
<td align="center">Main Office of the Central Bank of the Russian Federation for the Central Federal District, Moscow Contacts: <a href="https://www.cbr.ru/cfo/contacts" rel="nofollow" target="_blank">www.cbr.ru/cfo/contacts
</a></td>
</tr>
<tr>
<td>Supervisory Division of the Bank of Russia
</td>
<td align="center">Department for Supervision of Systemically Important Credit Institutions
</td>
</tr>
</tbody>
</table>
<style>
.table__table {
                                                                min-width: 791px;
                                                                border-collapse: collapse;
}
.table__table th:first-child,
.table__table td:first-child {
                                                                width: 372px;
                                                                height: 72px;
}
.table__table th:nth-child(2],
.table__table td:nth-child(2) {
                                                                min-width: 828px;
                                                                height: 72px;
                                                                text-align: center;
}
.table__table th {
padding: 24px 15px;
}
</style>',
                        'disclaimer' => [
                            1 => [
                                'num' => '1.',
                                'text' => 'The name "UniCredit Bank" in the texts of the site means Joint Stock Company "UniCredit Bank"',
                            ],
                            2 => [
                                'num' => '2.',
                                'text' => 'Information on other licenses of the Bank is available in the section <a href="https://www.unicreditbank.ru/ru/about/issuer-information/issuer-reports.html" target="_blank" class="primary-t2">«Statutory and internal documents»</a>',
                            ],
                        ],
                    ],
                    'information_item_id' => '019615e4-ec17-7376-8aca-7292ed24da69',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                2 => [
                    'data' => [
                        'title' => 'Saint Petersburg',
                        'text' => [
                            1 => [
                                'text' => 'Full name: Branch of Joint-Stock Company UniCredit Bank in St. Petersburg',
                            ],
                            2 => [
                                'text' => 'Abbreviated name: St. Petersburg Branch of JSC UniCredit Bank<br>Address: 191025, Russia, St. Petersburg, emb. Fontanka River, 48/2',
                            ],
                            3 => [
                                'text' => 'INN: 7710030411',
                            ],
                            4 => [
                                'text' => 'KPP: 784043001',
                            ],
                            5 => [
                                'text' => 'OGRN: 1027739082106',
                            ],
                            6 => [
                                'text' => 'OKPO: 33182175',
                            ],
                            7 => [
                                'text' => 'BIC: 044030858',
                            ],
                            8 => [
                                'text' => 'Correspondent account 30101810800000000858 North-West GU of the Bank of Russia, Saint Petersburg<br>Date of entry into the book of information in the state registration book of credit organizations: 20.12.1992',
                            ],
                            9 => [
                                'text' => '<a href="https://www.unicreditbank.ru/ru/about/overview/props/spb-121.html" target="_blank">Implementation of the Resolution of the Government of St. Petersburg dated 13.03.2020 N 121 "On measures to counteract the spread of the new coronavirus infection (COVID-19) in St. Petersburg" in terms of compliance with the standards for safe operations</a>',
                                'classes' => [
                                    0 => 'mt-20',
                                ],
                            ],
                        ],
                        'classes' => null,
                        'list' => '0',
                        'list_tag' => 'ul',
                        'line' => '0',
                    ],
                    'information_item_id' => '019614d9-c5ca-701e-9f0c-0708ede9ee00',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                3 => [
                    'data' => [
                        'table' => null,
                    ],
                    'information_item_id' => '01961f35-c85f-72d6-9ff9-18c9725d328e',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                4 => [
                    'data' => [
                        'table' => null,
                    ],
                    'information_item_id' => '01961f54-4afd-7307-90f4-f8e27e2cc66f',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                5 => [
                    'data' => [
                        'table' => '<table width="100%" border="1" class="white">
<tbody><tr><th width="2%"><p><strong>№ П/П</strong></p>
</th>
<th width="49%"><p><strong>Информация, подлежащая обязательному раскрытию</strong></p>
</th>
<th width="49%"><p><strong>Содержание информации, подлежащей обязательному раскрытию</strong></p>
</th>
</tr><tr><td rowspan="2" style="vertical-align: top;text-align: center;"><p>1</p>
</td>
<td style="vertical-align: top;" rowspan="2"><p>Полное и&nbsp;сокращенное фирменное наименование профессионального участника рынка ценных бумаг, в&nbsp;том числе на&nbsp;иностранном языке (при наличии двух последних)</p>
</td>
<td style="vertical-align: top;"><p><strong>Полное фирменное наименование на&nbsp;русском языке:</strong></p>
<p>Акционерное общество «ЮниКредит Банк»</p>
<p>&nbsp;</p>
<p><strong>Сокращенное фирменное наименование на&nbsp;русском языке:</strong></p>
<p>АО&nbsp;ЮниКредит Банк</p>
<p>&nbsp;</p>
<p><strong>Полное фирменное наименование на&nbsp;английском языке:</strong></p>
<p>Joint Stock Company UniCredit Bank</p>
<p>&nbsp;</p>
<p><strong>Сокращенное фирменное наименование на&nbsp;английском языке:</strong></p>
<p>AO&nbsp;UniCredit Bank</p>
</td>
</tr><tr><td style="vertical-align: top;"><p><em>Предшествующее фирменное наименование (20.12.2007&nbsp;— 22.12.2014&nbsp;гг.)</em></p>
<p>&nbsp;</p>
<p><strong>Полное фирменное наименование на&nbsp;русском языке:</strong></p>
<p>Закрытое акционерное общество «ЮниКредит Банк»</p>
<p>&nbsp;</p>
<p><strong>Сокращенное фирменное наименование на&nbsp;русском языке:</strong></p>
<p>ЗАО ЮниКредит Банк</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p><strong>Полное фирменное наименование на&nbsp;английском языке:</strong></p>
<p>Closed Joint Stock Company UniCredit Bank</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p><strong>Сокращенное фирменное наименование на&nbsp;английском языке:</strong></p>
<p>ZAO UniCredit Bank</p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>2</p>
</td>
<td style="vertical-align: top;"><p>Идентификационный номер налогоплательщика</p>
</td>
<td style="vertical-align: top;"><p>7710030411</p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>3</p>
</td>
<td style="vertical-align: top;"><p>Адрес профессионального участника рынка ценных бумаг, указанный в&nbsp;ЕГРЮЛ</p>
</td>
<td style="vertical-align: top;"><p>Российская Федерация, 119034&nbsp;г. Москва, Пречистенская<em> </em>набережная, 9</p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>4</p>
</td>
<td style="vertical-align: top;"><p>Номер телефона, факса (при наличии последнего) профессионального участника рынка ценных бумаг</p>
</td>
<td style="vertical-align: top;"><p>Единая справочная служба по&nbsp;банковскому обслуживанию: (495) 258-72-00<br>
Факс: (495) 956-15-24</p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>5</p>
</td>
<td style="vertical-align: top;"><p>Адрес электронной почты профессионального участника рынка ценных бумаг</p>
</td>
<td style="vertical-align: top;"><p><a href="mailto:unicredit@unicredit.ru">unicredit@unicredit.ru</a></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>7</p>
</td>
<td style="vertical-align: top;"><p>Фамилия, имя, отчество (при наличии последнего) лица, временно исполняющего функции единоличного исполнительного органа профессионального участника рынка ценных бумаг (далее&nbsp;— ВРИО). Информация подлежит раскрытию в&nbsp;случае если ВРИО избран (назначен) на&nbsp;должность на&nbsp;срок, превышающий два месяца</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>8</p>
</td>
<td style="vertical-align: top;"><p>Электронные копии всех лицензий на&nbsp;осуществление профессиональной деятельности на&nbsp;рынке ценных бумаг, созданные посредством сканирования</p>
</td>
<td style="vertical-align: top;"><ul>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/issuer-info/statutory-documents/ucb_broker.pdf" target="_blank" rel="noopener noreferrer">Лицензия профессионального участника рынка ценных бумаг на&nbsp;осуществление брокерской деятельности №&nbsp;045-06561-100000 (дата выдачи 25.04.2003&nbsp;г.)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/issuer-info/statutory-documents/ucb_dealer.pdf" target="_blank" rel="noopener noreferrer">Лицензия профессионального участника рынка ценных бумаг на&nbsp;осуществление дилерской деятельности №&nbsp;045-06562-010000 (дата выдачи 25.04.2003&nbsp;г.)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/issuer-info/statutory-documents/ucb_deposit.pdf" target="_blank" rel="noopener noreferrer">Лицензия профессионального участника рынка ценных бумаг на&nbsp;осуществление депозитарной деятельности №&nbsp;045-06564-000100 (дата выдачи 25.04.2003&nbsp;г.)</a></li>
</ul>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>9</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;приостановлении действия лицензий, которыми обладает профессиональный участник рынка ценных бумаг, с&nbsp;указанием даты и&nbsp;причины приостановления</p>
<p>&nbsp;</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>10</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;возобновлении действия лицензий, которыми обладает профессиональный участник рынка ценных бумаг, с&nbsp;указанием даты возобновления действия лицензий</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>11</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;принятии профессиональным участником рынка ценных бумаг решения о&nbsp;направлении в&nbsp;Банк России заявления об&nbsp;аннулировании лицензии на&nbsp;осуществление профессиональной деятельности на&nbsp;рынке ценных бумаг</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>12</p>
</td>
<td style="vertical-align: top;"><p>Информация об&nbsp;аннулировании лицензии в&nbsp;связи с&nbsp;нарушением профессиональным участником рынка ценных бумаг законодательства Российской Федерации или в&nbsp;связи с&nbsp;принятием Банком России решения об&nbsp;аннулировании лицензии на&nbsp;основании заявления профессионального участника рынка ценных бумаг. Информация раскрывается, в&nbsp;случае если у&nbsp;профессионального участника рынка ценных бумаг имеются иные действующие лицензии на&nbsp;осуществление профессиональной деятельности на&nbsp;рынке ценных бумаг</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>13</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;членстве в&nbsp;саморегулируемых организациях профессиональных участников рынка ценных бумаг (далее&nbsp;— СРО), в&nbsp;случае исключения из&nbsp;СРО профессиональный участник рынка ценных бумаг раскрывает информацию об&nbsp;этом с&nbsp;указанием даты и&nbsp;причины исключения</p>
</td>
<td style="vertical-align: top;"><p>Саморегулируемая организация «Национальная ассоциация участников фондового рынка» (СРО НАУФОР) по&nbsp;следующим видам деятельности:</p>
<ul>
<li>брокерская деятельность;</li>
<li>дилерская деятельность;</li>
<li>депозитарная деятельность;</li>
<li>инвестиционное консультирование.</li>
</ul>
<p>&nbsp;</p>
<p>Дата раскрытия информации: 04.09.2023</p>
<p>Период актуальности: до момента фактического изменения данных</p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>14</p>
<p>&nbsp;</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;стандартах СРО, которыми руководствуется профессиональный участник рынка ценных бумаг при осуществлении своей деятельности</p>
</td>
<td style="vertical-align: top;"><ul>
<li><a href="https://naufor.ru/tree.asp?n=16042" target="_blank" rel="noopener noreferrer">Базовые и внутренние стандарты</a></li>
</ul>
<p>Дата раскрытия информации: 04.09.2023</p>
<p>Период актуальности: до момента фактического изменения данных</p>
</td>
</tr><tr><td><p style="text-align: left;">22</p>
</td>
<td><p>Перечень филиалов, представительств и иных обособленных подразделений, осуществляющих профессиональную деятельность на рынке ценных бумаг (при наличии), с указанием полного (при наличии – сокращенного) наименования, адреса, номера телефона, факса (при наличии последнего)</p>
</td>
<td><p><span class="grey">Отсутствуют филиалы и&nbsp;представительства, осуществляющие профессиональную деятельность на&nbsp;рынке ценных бумаг</span></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>23</p>
</td>
<td style="vertical-align: top;"><p>Образец договора (образцы договоров), предлагаемый (предлагаемые) профессиональным участником рынка ценных бумаг своим клиентам при предоставлении им&nbsp;услуг (при наличии) (далее&nbsp;— образец договора)</p>
</td>
<td style="vertical-align: top;"><ul>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Informatsionnaya_declaratsiya_032024.pdf" target="_blank" rel="noopener noreferrer">Информационная декларация для получателей финансовых услуг (действует с 22.03.2024, размещена на сайте 07.03.2024)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Informatsionnaya_declaratsiya.pdf" target="_blank" rel="noopener noreferrer">Информационная декларация для получателей финансовых услуг (действует с 09.03.2020 по 21.02.2020)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Brokerskiy_dogovor_UL.pdf" target="_blank" rel="noopener noreferrer">Договор о брокерском обслуживании на рынке ценных бумаг — для юридических лиц (действует с 22.03.2024, размещен на сайте 07.03.2024)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/brokerskiy_dogovor_UL_rez.doc" target="_blank" rel="noopener noreferrer">Договор о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— для юридических лиц (действует с 17.10.2023 по 21.03.2024)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Prilozhenie_5_k_Dogovoru_o_brokerskom_obsluzhivanii.pdf" target="_blank" rel="noopener noreferrer">Приложение 5&nbsp;к Договору о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— Декларации о&nbsp;рисках (действует с&nbsp;16.12.2019, размещен на&nbsp;сайте 29.11.2019, для новых получателей финансовых услуг действует с&nbsp;01.12.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Usloviya_broker_uslug.pdf" target="_blank" rel="noopener noreferrer">Условия предоставления брокерских услуг АО ЮниКредит Банком — для физических лиц (действует с 22.03.2024, размещен на сайте 07.03.2024)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Usloviya__2023.pdf" target="_blank" rel="noopener noreferrer">Условия предоставления брокерских услуг АО ЮниКредит Банком — для физических лиц (действует с 17.10.2023 по 21.03.2024)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Prilozhenie_3_k_Usloviiam_predostavleniiu_brokerskikh_uslug.pdf" target="_blank" rel="noopener noreferrer">Приложение 3&nbsp;к Условиям предоставления брокерских услуг&nbsp;— Декларации о&nbsp;рисках (действует с&nbsp;09.03.2020, размещено на&nbsp;сайте 21.02.2020, для новых получателей финансовых услуг действуют с&nbsp;даты размещения)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Brokersiy_dogovor_nerez_2023.pdf" target="_blank" rel="noopener noreferrer">Договор о брокерском обслуживании на рынке ценных бумаг — для юридических лиц нерезидентов (действует с 17.10.2023 по 21.03.2024, размещен на сайте 02.10.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Prilozhenie_5_k_Dogovoru_o_brokerskom_obsluzhivanii_nerezidenty.pdf" target="_blank" rel="noopener noreferrer">Приложение 5&nbsp;к Договору о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг для нерезидентов&nbsp;— Декларации о&nbsp;рисках (действует с&nbsp;16.12.2019, размещен на&nbsp;сайте 29.11.2019, для новых получателей финансовых услуг действует с&nbsp;01.12.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pravila_predostavleniia_depozitarnykh_uslug_do_300619.pdf" target="_blank" rel="noopener noreferrer">Правила предоставления депозитарных услуг физическим лицам (период действия с&nbsp;10.07.2018 по&nbsp;30.06.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pravila_predostavleniia_depozitarnykh_uslug.pdf" target="_blank" rel="noopener noreferrer">Правила предоставления депозитарных услуг физическим лицам (действуют с&nbsp;01.07.2019 по&nbsp;29.12.2019, размещены 20.06.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pravila_predostavleniia_depozitarnykh_uslug_s_301219.pdf" target="_blank" rel="noopener noreferrer">Правила предоставления депозитарных услуг физическим лицам (период действия с&nbsp;30.12.2019 по&nbsp;14.06.2022, размещены 06.12.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pravila_predostavleniia_depozitarnykh_uslug_s_150622.pdf" target="_blank" rel="noopener noreferrer">Правила предоставления депозитарных услуг физическим лицам (действуют до 14.01.2024, размещены на&nbsp;сайте 01.06.2022)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pravila_predostavleniia_depozitarnykh_uslug_012024.pdf" target="_blank" rel="noopener noreferrer">Правила предоставления депозитарных услуг физическим лицам (действуют с&nbsp;15.01.2024, размещены на&nbsp;сайте 12.12.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/1_%d0%94%d0%b5%d0%bf%d0%be%d0%b7%d0%b8%d1%82%d0%b0%d1%80%d0%bd%d1%8b%d0%b9%20%d0%b4%d0%be%d0%b3%d0%be%d0%b2%d0%be%d1%80%20-%20%d0%b4%d0%bb%d1%8f%20%d1%8e%d1%80%d0%b8%d0%b4%d0%b8%d1%87%d0%b5%d1%81%d0%ba%d0%b8%d1%85%20%d0%bb%d0%b8%d1%86%20-%20%d1%80%d0%b5%d0%b7%d0%b8%d0%b4%d0%b5%d0%bd%d1%82%d0%be%d0%b2.pdf" target="_blank" rel="noopener noreferrer">Депозитарный договор - для юридических лиц - резидентов (действует с 25.08.2023, Дата раскрытия: 22.08.2023, Период актуальности: до момента внесения изменений)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/2_%d0%94%d0%b5%d0%bf%d0%be%d0%b7%d0%b8%d1%82%d0%b0%d1%80%d0%bd%d1%8b%d0%b9%20%d0%b4%d0%be%d0%b3%d0%be%d0%b2%d0%be%d1%80%20-%20%d0%b4%d0%bb%d1%8f%20%d1%8e%d1%80%d0%b8%d0%b4%d0%b8%d1%87%d0%b5%d1%81%d0%ba%d0%b8%d1%85%20%d0%bb%d0%b8%d1%86%20-%20%d0%bd%d0%b5%d1%80%d0%b5%d0%b7%d0%b8%d0%b4%d0%b5%d0%bd%d1%82%d0%be%d0%b2.pdf" target="_blank" rel="noopener noreferrer">Депозитарный договор - для юридических лиц - нерезидентов (действует с 25.08.2023, Дата раскрытия: 22.08.2023, Период актуальности: до момента внесения изменений)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/3_%d0%94%d0%b5%d0%bf%d0%be%d0%b7%d0%b8%d1%82%d0%b0%d1%80%d0%bd%d1%8b%d0%b9%20%d0%b4%d0%be%d0%b3%d0%be%d0%b2%d0%be%d1%80%20-%20%d0%b4%d0%bb%d1%8f%20%d1%8e%d1%80%d0%b8%d0%b4%d0%b8%d1%87%d0%b5%d1%81%d0%ba%d0%b8%d1%85%20%d0%bb%d0%b8%d1%86%20-%20%d1%80%d0%b5%d0%b7%d0%b8%d0%b4%d0%b5%d0%bd%d1%82%d0%be%d0%b2%20%d0%9d%d0%94.pdf" target="_blank" rel="noopener noreferrer">Депозитарный договор - для юридических лиц - резидентов НД (действует с 25.08.2023, Дата раскрытия: 22.08.2023, Период актуальности: до момента внесения изменений)</a></li>
</ul>
<p>&nbsp;</p>
<p><strong>Архивные документы</strong></p>
<ul>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/brokerskiy_dogovor_UL_nerez.doc">Договор о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— для юридических лиц нерезидентов (действует с&nbsp;25.01.2023 &nbsp;по 16.10.23, размещен на&nbsp;сайте 10.01.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/brokerkie_uslugi_usloviya_FL.doc">Условия предоставления брокерских услуг АО&nbsp;ЮниКредит Банком&nbsp;— для физических лиц (действует с&nbsp;25.01.2023 по 16.10.23, размещен на&nbsp;сайте 10.01.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Brokersiy_dogovor_rez_2023.pdf">Договор о брокерском обслуживании на рынке ценных бумаг — для юридических лиц (действует с 17.10.2023, размещен на сайте 02.10.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Informatsionnaya_declaratsiya_do_08032020.pdf" target="_blank" rel="noopener noreferrer">Информационная декларация (действует с&nbsp;01.12.2019 по 08.03.2020, размещена на&nbsp;сайте 29.11.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/agreement_brokerage_services_1_UL_s09042021.pdf" target="_blank" rel="noopener noreferrer">Договор о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— для юридических лиц (действует с&nbsp;19.04.2021 по&nbsp;24.01.2023, размещен на&nbsp;сайте 09.04.2021, для новых получателей финансовых услуг действует с&nbsp;даты размещения)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/agreement_brokerage_services_1_UL.pdf" target="_blank" rel="noopener noreferrer">Договор о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— для юридических лиц (действует с&nbsp;09.03.2020 по 18.04.2021, размещен на&nbsp;сайте 21.02.2020, для новых получателей финансовых услуг действует с&nbsp;даты размещения)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/agreement_brokerage_services_1_UL_do_08032020.pdf" target="_blank" rel="noopener noreferrer">Договор о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— для юридических лиц (действует с&nbsp;16.12.2016 по 08.03.2020, размещен на&nbsp;сайте 08.12.2016)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Prilozhenie_5_Declaratcii_o_riskakh_yurlitsa.pdf" target="_blank" rel="noopener noreferrer">Приложение 5&nbsp;к Договору о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— Декларации о&nbsp;рисках (действует с&nbsp;09.01.2019 до&nbsp;15.12.2019, размещен на&nbsp;сайте 25.12.2018)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/conditions_brokerage_services_5_FZ_s03032022.pdf" target="_blank" rel="noopener noreferrer">Условия предоставления брокерских услуг АО&nbsp;ЮниКредит Банком&nbsp;— для физических лиц (действуют с&nbsp;03.03.2022 по&nbsp;24.01.2023, размещены на&nbsp;сайте 15.02.2022). Приложение 3&nbsp;размещено отдельным документом</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/conditions_brokerage_services_5_FZ_s19042021.pdf">Условия предоставления брокерских услуг АО&nbsp;ЮниКредит Банком&nbsp;— для физических лиц (действуют с&nbsp;19.04.2021 по&nbsp;02.03.2022, размещены на&nbsp;сайте 09.04.2022)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/conditions_brokerage_services_5_FZ.pdf" target="_blank" rel="noopener noreferrer">Условия предоставления брокерских услуг АО&nbsp;ЮниКредит Банком&nbsp;— для физических лиц (действуют с&nbsp;09.03.2020 по 18.04.2021, размещены на&nbsp;сайте 21.02.2020, для новых получателей финансовых услуг действуют с&nbsp;даты размещения). Приложение 3&nbsp;размещено отдельным документом</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/conditions_brokerage_services_5_FZ_do_08032020.pdf" target="_blank" rel="noopener noreferrer">Условия предоставления брокерских услуг АО&nbsp;ЮниКредит Банком&nbsp;— для физических лиц (действуют с&nbsp;15.04.2019 по 08.03.2020, размещены на&nbsp;сайте 26.03.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/agreement_brokerage_services_2_FZ.pdf" target="_blank" rel="noopener noreferrer">Условия предоставления брокерских услуг АО&nbsp;ЮниКредит Банком&nbsp;— для физических лиц (действует с&nbsp;11.12.2017 до&nbsp;09.01.2019, размещен на&nbsp;сайте 24.11.2017)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/agreement_brokerage_services_2_FZ_2019.pdf" target="_blank" rel="noopener noreferrer">Условия предоставления брокерских услуг АО&nbsp;ЮниКредит Банком&nbsp;— для физических лиц (действуют с&nbsp;10.01.2019 до&nbsp;14.04.2019, размещены на&nbsp;сайте 27.12.2018)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Prilozhenie_3_k_Usloviiam_predostavleniiu_brokerskikh_uslug_do_08032020.pdf" target="_blank" rel="noopener noreferrer">Приложение 3&nbsp;к Условиям предоставления брокерских услуг&nbsp;— Декларации о&nbsp;рисках (действует с&nbsp;16.12.2019 по 08.03.2020, размещен на&nbsp;сайте 29.11.2019, для новых получателей финансовых услуг действует с&nbsp;01.12.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Prilozhenie_3_Declaratcii_o_riskakh_fizlitsa.pdf" target="_blank" rel="noopener noreferrer">Приложение 3&nbsp;к Условиям предоставления брокерских услуг&nbsp;— Декларации о&nbsp;рисках (действует с&nbsp;09.01.2019 до&nbsp;15.12.2019 , размещен на&nbsp;сайте 25.12.2018)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/agreement_brokerage_services_3_nonRez_s19042021.pdf" target="_blank" rel="noopener noreferrer">Договор о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— для нерезидентов (действует с&nbsp;19.04.2021 по&nbsp;24.01.2023, размещен на&nbsp;сайте 09.04.2021, для новых получателей финансовых услуг действует с&nbsp;даты размещения)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/agreement_brokerage_services_3_nonRez.pdf" target="_blank" rel="noopener noreferrer">Договор о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— для нерезидентов (действует с&nbsp;09.03.2020 по 18.04.2021, размещен на&nbsp;сайте 21.02.2020, для новых получателей финансовых услуг действуют с&nbsp;даты размещения)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/agreement_brokerage_services_3_nonRez_do_08032020.pdf" target="_blank" rel="noopener noreferrer">Договор о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг&nbsp;— для нерезидентов (действует с&nbsp;16.12.2016 по 08.03.2020, размещен на&nbsp;сайте 08.12.2016)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Prilozhenie_5__Declaratcii_o_riskakh_nerezident.pdf" target="_blank" rel="noopener noreferrer">Приложение 5&nbsp;к Договору о&nbsp;брокерском обслуживании на&nbsp;рынке ценных бумаг для нерезидентов&nbsp;— Декларации о&nbsp;рисках (действует с&nbsp;09.01.2019 до&nbsp;15.12.2019, размещен на&nbsp;сайте 25.12.2018)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/conditions_brokerage_services_4_FZ.pdf" target="_blank" rel="noopener noreferrer">Условия предоставления брокерских услуг АО&nbsp;ЮниКредит Банком&nbsp;— для физических лиц (период действия с&nbsp;16.12.2016 по&nbsp;10.12.2017, размещен на&nbsp;сайте 08.12.2016)</a></li>
</ul>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>24</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;технических сбоях в&nbsp;автоматизированных системах профессионального участника рынка ценных бумаг, которые повлекли прекращение (ограничение) работоспособности таких систем, что привело к&nbsp;отсутствию возможности осуществления деятельности профессионального участника рынка ценных бумаг в&nbsp;отношении всех клиентов профессионального участника рынка ценных бумаг на&nbsp;протяжении одного часа подряд, с&nbsp;указанием даты, времени и&nbsp;причин прекращения, а&nbsp;для профессиональных участников рынка ценных бумаг, оказывающих услуги по&nbsp;хранению сертификатов ценных бумаг&nbsp;и (или) учету и&nbsp;переходу прав на&nbsp;ценные бумаги или осуществляющих профессиональную деятельность по&nbsp;ведению реестра владельцев ценных бумаг,&nbsp;— одного календарного дня, с&nbsp;указанием даты, времени и&nbsp;причин прекращения осуществления деятельности профессионального участника рынка ценных бумаг</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>25</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;возобновлении работоспособности автоматизированных систем профессионального участника рынка ценных бумаг после сбоев, которые повлекли прекращение (ограничение) работоспособности таких систем, что привело к&nbsp;отсутствию возможности осуществления деятельности профессионального участника рынка ценных бумаг в&nbsp;отношении всех клиентов профессионального участника рынка ценных бумаг на&nbsp;протяжении одного часа подряд, с&nbsp;указанием даты, времени и&nbsp;причин прекращения, а&nbsp;для профессиональных участников рынка ценных бумаг, оказывающих услуги по&nbsp;хранению сертификатов ценных бумаг&nbsp;и (или) учету и&nbsp;переходу прав на&nbsp;ценные бумаги или осуществляющих профессиональную деятельность по&nbsp;ведению реестра владельцев ценных бумаг,&nbsp;— одного календарного дня, с&nbsp;указанием даты, времени и&nbsp;причин прекращения осуществления деятельности профессионального участника рынка ценных бумаг</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>26</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;существенных судебных спорах профессионального участника рынка ценных бумаг, а&nbsp;также его дочерних и&nbsp;зависимых обществ, решения по&nbsp;которым могут существенным образом повлиять на&nbsp;финансовое положение или хозяйственную деятельность профессионального участника рынка ценных бумаг (в&nbsp;целях настоящего Указания, если исковые требования выражены в&nbsp;денежном эквиваленте, судебный спор является существенным, когда исковые требования превышают 10&nbsp;процентов от&nbsp;валюты баланса профессионального участника рынка ценных бумаг)</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><th><p>27</p>
</th>
<th colspan="2"><p><strong>Профессиональный участник рынка ценных бумаг, осуществляющий брокерскую деятельность (далее&nbsp;— брокер), дополнительно раскрывает</strong></p>
</th>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>27.3</p>
</td>
<td style="vertical-align: top;"><p>Перечень клиринговых организаций, с&nbsp;которыми брокер заключил договоры об&nbsp;оказании ему клиринговых услуг (при наличии), с&nbsp;указанием их&nbsp;полного фирменного наименования</p>
</td>
<td style="vertical-align: top;"><p>Банк «Национальный Клиринговый Центр» (Акционерное общество)</p>
<p>Euroclear Bank S.A./N.V., Brussels, Belgium</p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>27.4</p>
</td>
<td style="vertical-align: top;"><p>Перечень организаторов торговли, в&nbsp;том числе иностранных, где брокер является участником торгов, с&nbsp;указанием полного фирменного наименования организатора торговли</p>
</td>
<td style="vertical-align: top;"><p>Публичное акционерное общество «Московская Биржа ММВБ-РТС»</p>
<p>&nbsp;</p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>27.5</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;приостановлении допуска брокера к&nbsp;организованным торгам</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>27.6</p>
</td>
<td style="vertical-align: top;"><p>Информация о&nbsp;приостановлении допуска брокера к&nbsp;клиринговому обслуживанию</p>
</td>
<td style="vertical-align: top;"><p><span class="grey">Отсутствует</span></p>
</td>
</tr><tr><td style="vertical-align: top;"><p>27.7</p>
</td>
<td style="vertical-align: top;"><p>Документ, содержащий порядок принятия решения о&nbsp;признании лица квалифицированным инвестором (при наличии)</p>
</td>
<td style="vertical-align: top;"><ul>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Reglament_2024.rar" target="_blank" rel="noopener noreferrer">Регламент признания клиентов АО&nbsp;ЮниКредит Банка квалифицированными инвесторами и&nbsp;приложения к&nbsp;нему (действует с&nbsp;15.02.2024, размещен на&nbsp;сайте 15.02.2024)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Uvedomlenie_o_prave_na_isklyuchenie_iz_reestra_kval_investorov.pdf" target="_blank" rel="noopener noreferrer">Уведомление о&nbsp;праве квалифицированного инвестора подать заявление в&nbsp;АО&nbsp;ЮниКредит Банк об&nbsp;исключении из&nbsp;Реестра&nbsp;— Приложение №&nbsp;11&nbsp;к Регламенту признания клиентов АО&nbsp;ЮниКредит Банка квалифицированными инвесторами</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/issuer-info/statutory-documents/rules_clients_qualified_investors_1223.rar" target="_blank" rel="noopener noreferrer">Регламент признания клиентов АО ЮниКредит Банка квалифицированными инвесторами и приложения к нему (действителен с 07.12.2023 по 15.02.2024)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/issuer-info/statutory-documents/Prilozhenie11.pdf" target="_blank" rel="noopener noreferrer">Уведомление о праве квалифицированного инвестора подать заявление в АО ЮниКредит Банк об исключении из Реестра - Приложение № 11 к Регламенту признания клиентов АО ЮниКредит Банка квалифицированными инвесторами</a></li>
<li><a target="_blank" href="/content/dam/cee2020-pws-ru/issuer-reports/issuer-info/statutory-documents/rules_clients_qualified_investors_0222.rar" rel="noopener noreferrer">Регламент признания клиентов АО&nbsp;ЮниКредит Банка квалифицированными инвесторами и&nbsp;приложения к&nbsp;нему (действителен с 15.02.2022 по 07.12.2023)</a><br>
</li>
<li><a target="_blank" href="/content/dam/cee2020-pws-ru/issuer-reports/issuer-info/statutory-documents/rules_clients_qualified_investors.zip" rel="noopener noreferrer">Регламент признания клиентов АО&nbsp;ЮниКредит Банка квалифицированными инвесторами и&nbsp;приложения к&nbsp;нему (действителен с&nbsp;01.10.2021 по&nbsp;14.02.2022)</a></li>
</ul>
</td>
</tr><tr><td>&nbsp;</td>
<td><p>Внутренний документ, устанавливающий Политику совершения торговых операций за&nbsp;счет клиентов, содержащий правила и&nbsp;порядок исполнения Поручений Клиентов на&nbsp;лучших условиях</p>
<p>&nbsp;</p>
</td>
<td><ul>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/ucb_poryadok_obespecheniya_vyp_poruch_na_luchshikh_usloviyah_08112021.pdf" target="_blank" rel="noopener noreferrer">Порядок обеспечения выполнения поручений Клиентов на&nbsp;лучших условиях&nbsp;(действует с 08.11.2021, размещен на сайте 25.10.2021)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/ucb_poryadok_obespecheniya_vyp_poruch_na_luchshikh_usloviyah.pdf" target="_blank" rel="noopener noreferrer">Порядок обеспечения выполнения поручений Клиентов на лучших условиях (действителен с 04.09.2018 по 07.11.2021)</a></li>
</ul>
<p>&nbsp;</p>
</td>
</tr><tr><th><p>29</p>
</th>
<th colspan="2"><p><strong>Профессиональный участник рынка ценных бумаг, осуществляющий депозитарную деятельность (далее&nbsp;— депозитарий), дополнительно раскрывает</strong></p>
</th>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>29.1</p>
</td>
<td style="vertical-align: top;"><p>Условия осуществления депозитарной деятельности&nbsp;и&nbsp;Информационная декларация для получателей финансовых услуг (депонентов)</p>
</td>
<td style="vertical-align: top;"><ul>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_info_declaration.pdf" target="_blank" rel="noopener noreferrer">Информационная декларация для получателей финансовых услуг (депонентов) (действовала с 01.09.2022 по 25.09.2023 включительно, размещена на сайте 31.08.2022)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/Info_declaration_deponents.pdf" target="_blank" rel="noopener noreferrer">Информационная декларация для получателей финансовых услуг (депонентов) (действует с 26.09.2023, размещена на сайте 03.10.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_101123.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО ЮниКредит Банк (действуют с 10.11.2023, размещены на сайте 07.11.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_101123.pdf" target="_blank" rel="noopener noreferrer">Приложение к Условиям осуществления депозитарной деятельности (действуют с 10.11.2023, размещены на сайте 07.11.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_070123.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО&nbsp;ЮниКредит Банк (действуют до 10.11.2023, размещены на&nbsp;сайте 28.12.2022)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_070123.pdf" target="_blank" rel="noopener noreferrer">Приложение к&nbsp;Условиям осуществления депозитарной деятельности (действуют до 10.11.2023, размещены на&nbsp;сайте 28.12.2022)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_090120.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО&nbsp;ЮниКредит Банк (действуют до 07.01.2023, размещены на&nbsp;сайте 30.12.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_090120.pdf" target="_blank" rel="noopener noreferrer">Приложение к&nbsp;Условиям осуществления депозитарной деятельности (действуют до 07.01.2023, размещены на&nbsp;сайте 30.12.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_010719.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО ЮниКредит Банк (действуют с 01.07.2019, размещены на сайте 21.06.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_010719.pdf" target="_blank" rel="noopener noreferrer">Приложение к Условиям осуществления депозитарной деятельности (действуют с 01.07.2019, размещены на сайте 21.06.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_260319.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО&nbsp;ЮниКредит Банк (действуют с&nbsp;08.04.2019, размещены на&nbsp;сайте 26.03.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_260319.pdf" target="_blank" rel="noopener noreferrer">Приложение к&nbsp;Условиям осуществления депозитарной деятельности (действуют с&nbsp;08.04.2019, размещены на&nbsp;сайте 26.03.2019)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_270918.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО&nbsp;ЮниКредит Банк (действуют с&nbsp;09.10.2018, размещены на&nbsp;сайте 27.09.2018)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_270918.pdf" target="_blank" rel="noopener noreferrer">Приложение к&nbsp;Условиям осуществления депозитарной деятельности (действуют с&nbsp;09.10.2018, размещено на&nbsp;сайте 27.09.2018)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_180917.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО&nbsp;ЮниКредит Банк (действуют с&nbsp;18.09.2017, размещено на&nbsp;сайте 05.09.2017)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_180917.pdf" target="_blank" rel="noopener noreferrer">Приложение к&nbsp;Условиям осуществления депозитарной деятельности (действуют с&nbsp;18.09.2017, размещено на&nbsp;сайте 05.09.2017)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_120916.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО&nbsp;ЮниКредит Банк (действуют с&nbsp;12.09.2016, размещено на&nbsp;сайте 31.08.2016)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add.pdf" target="_blank" rel="noopener noreferrer">Приложение к&nbsp;Условиям осуществления депозитарной деятельности (действуют с&nbsp;12.09.2016, размещено на&nbsp;сайте 31.08.2016)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_170616.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО&nbsp;ЮниКредит Банк (действуют с&nbsp;17.06.2016, размещено на&nbsp;сайте 26.05.2016)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_170616.pdf" target="_blank" rel="noopener noreferrer">Приложение к&nbsp;Условиям осуществления депозитарной деятельности (действуют с&nbsp;17.06.2016, размещено на&nbsp;сайте 26.05.2016)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_110714.pdf" target="_blank" rel="noopener noreferrer">Условия осуществления депозитарной деятельности (клиентский регламент) АО&nbsp;ЮниКредит Банк (действуют с&nbsp;11.07.2014, размещено на&nbsp;сайте 27.06.2014)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_110714.pdf" target="_blank" rel="noopener noreferrer">Приложение к&nbsp;Условиям осуществления депозитарной деятельности (действуют с&nbsp;11.07.2014, размещено на&nbsp;сайте 27.06.2014)</a></li>
</ul>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>29.2, 29.3<br>
</p>
</td>
<td style="vertical-align: top;"><p>Формы документов, представляемые депонентами в&nbsp;депозитарий и&nbsp;представляемые депозитарием депонентам</p>
</td>
<td style="vertical-align: top;"><p>Дата раскрытия: 07.11.2023</p>
<p>Период актуальности: с&nbsp;10.11.2023 до момента внесения изменений (по 23.03.2025)<br>
</p>
<ul>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/ucb_depo_act_conditions_add_090120.pdf" target="_blank" rel="noopener noreferrer">Формы документов, представляемые депонентами в&nbsp;депозитарий и&nbsp;представляемые депозитарием депонентам</a>&nbsp;(Приложение к&nbsp;Условиям осуществления депозитарной деятельности)</li>
</ul>
<p>Формы документов, действовавшие ранее, размещены в&nbsp;пункте 29.1&nbsp;в хронологическом порядке снизу вверх под названием «Приложение к&nbsp;Условиям осуществления депозитарной деятельности» с&nbsp;указанием даты раскрытия и&nbsp;периода актуальности.</p>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>29.4</p>
</td>
<td style="vertical-align: top;"><p>Перечень регистраторов и&nbsp;депозитариев, в&nbsp;том числе иностранных, в&nbsp;которых депозитарию открыты лицевые счета (счета депо) номинального держателя с&nbsp;указанием полного фирменного наименования регистратора или депозитария</p>
</td>
<td style="vertical-align: top;"><p>Дата раскрытия: 04.03.2022</p>
<p>Период актуальности: с&nbsp;04.03.2022 до&nbsp;момента внесения изменений (до 26.07.2024).</p>
<ul>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/registr_and_custody_list.pdf" target="_blank" rel="noopener noreferrer">Перечень регистраторов и&nbsp;депозитариев, в&nbsp;том числе иностранных, в&nbsp;которых депозитарию открыты лицевые счета (счета депо) номинального держателя</a> &nbsp;</li>
</ul>
<p>&nbsp;</p>
<p>Архив изменений:</p>
<ul>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/4_registr_and_custody_list_02.02.2021_04.03.2022.pdf" target="_blank" rel="noopener noreferrer">Перечень регистраторов и&nbsp;депозитариев, в&nbsp;том числе иностранных, в&nbsp;которых депозитарию открыты лицевые счета (счета депо) номинального держателя (с&nbsp;02.02.2021 до&nbsp;04.03.2022&nbsp;включительно)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/3_registr_and_custody_list_04.09.2020_02.02.2021.pdf" target="_blank" rel="noopener noreferrer">Перечень регистраторов и&nbsp;депозитариев, в&nbsp;том числе иностранных, в&nbsp;которых депозитарию открыты лицевые счета (счета депо) номинального держателя (с&nbsp;04.09.2020 до&nbsp;02.02.2021&nbsp;включительно)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/2_registr_and_custody_list_30.10.2019_04.09.2020.pdf" target="_blank" rel="noopener noreferrer">Перечень регистраторов и&nbsp;депозитариев, в&nbsp;том числе иностранных, в&nbsp;которых депозитарию открыты лицевые счета (счета депо) номинального держателя (с&nbsp;30.10.2019 до&nbsp;04.09.2020&nbsp;включительно)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/corporate/files/custody/1_registr_and_custody_list_11.02.2019_30.10.2019.pdf" target="_blank" rel="noopener noreferrer">Перечень регистраторов и&nbsp;депозитариев, в&nbsp;том числе иностранных, в&nbsp;которых депозитарию открыты лицевые счета (счета депо) номинального держателя (с&nbsp;11.02.2019 до&nbsp;30.10.2019&nbsp;включительно)</a></li>
</ul>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>29.5</p>
</td>
<td style="vertical-align: top;"><p>Процедура принудительного перевода учета прав на&nbsp;ценные бумаги в&nbsp;соответствии с&nbsp;Федеральным законом от&nbsp;14.07.2022 №&nbsp;319-ФЗ «О&nbsp;внесении изменений в&nbsp;отдельные законодательные акты Российской Федерации»&nbsp;и&nbsp;Федеральным законом от&nbsp;07.10.2022&nbsp;г. №&nbsp;381-ФЗ «О&nbsp;внесении в&nbsp;отдельные законодательные акты Российской Федерации»</p>
</td>
<td style="vertical-align: top;"><ul>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/ucb_Procedura_prinuditelnogo_spisaniya_200922_131022.pdf" target="_blank" rel="noopener noreferrer">Процедура принудительного списания (действительна с&nbsp;20.09.2022 по&nbsp;13.10.2022)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/ucb_Procedura_prinuditelnogo_spisaniya.pdf" target="_blank" rel="noopener noreferrer">Процедура принудительного списания (действительна с&nbsp;14.10.2022)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/ucb_Prilozhenie1_Zayavlenie_k_Procedure_prinuditelnogo_spisaniya.docx" target="_blank" rel="noopener noreferrer">Приложение №1. Заявление к Процедуре принудительного списания</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/ucb_Prilozhenie2_Perechen_dokumentov_k_Procedure_prinuditelnogo_spisaniya.pdf" target="_blank" rel="noopener noreferrer">Приложение №2. Перечень документов к Процедуре принудительного списания</a></li>
</ul>
</td>
</tr><tr><td style="vertical-align: top;text-align: center;"><p>29.6</p>
</td>
<td style="vertical-align: top;"><p>Процедура принудительного перевода учета прав на&nbsp;ценные бумаги со&nbsp;счетов депо владельца в&nbsp;соответствии с&nbsp;Федеральным законом от&nbsp;14.07.2022 №&nbsp;319-ФЗ «О&nbsp;внесении изменений в&nbsp;отдельные законодательные акты Российской Федерации» (с&nbsp;изменениями и&nbsp;дополнениями) ст.&nbsp;5.3</p>
</td>
<td style="vertical-align: top;"><ul>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Procedura_prinuditelnogo_perevoda_ucheta_prav_from10032023.pdf" target="_blank" rel="noopener noreferrer">Процедура принудительного перевода учета прав на ценные бумаги согласно п.5.3. 319-ФЗ (действует с 10.03.2023, размещена на сайте 10.03.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril1_zayavlenie_k_Procedure_prinuditelnogo_perevoda_ucheta_prav_from10032023.docx" target="_blank" rel="noopener noreferrer">Приложение № 1. Заявление к Процедуре принудительного перевода (действует с 10.03.2023, размещено на сайте 10.03.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril2_Docs_k_Procedure_prinuditelnogo_perevoda_ucheta_prav_from10032023.docx" target="_blank" rel="noopener noreferrer">Приложение № 2. Перечень документов к Процедуре принудительного перевода (действует с 10.03.2023, размещено на сайте 10.03.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Procedura_prinuditelnogo_perevoda_ucheta_prav_from200223.pdf" target="_blank" rel="noopener noreferrer">Процедура принудительного перевода учета прав на&nbsp;ценные бумаги согласно ст.5.3. 319-ФЗ (действует с&nbsp;20.02.2023 по 09.03.2023, размещена на&nbsp;сайте 17.02.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril1_zayavlenie_k_Procedure_prinuditelnogo_perevoda_ucheta_prav_from200223.docx" target="_blank" rel="noopener noreferrer">Приложение №&nbsp;1. Заявление к&nbsp;Процедуре принудительного перевода (действуют с&nbsp;20.02.2023&nbsp;по 09.03.2023, размещено на&nbsp;сайте 17.02.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril2_Docs_k_Procedure_prinuditelnogo_perevoda_ucheta_prav_from200223.pdf" target="_blank" rel="noopener noreferrer">Приложение №&nbsp;2. Перечень документов к&nbsp;Процедуре принудительного перевода (действует с&nbsp;20.02.2023&nbsp;по 09.03.2023, размещено на&nbsp;сайте 17.02.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Procedura_prinuditelnogo_perevoda_ucheta_prav_to190223.pdf" target="_blank" rel="noopener noreferrer">Процедура принудительного перевода учета прав на&nbsp;ценные бумаги согласно п.5.3. 319-ФЗ (действует с&nbsp;01.01.2023 по&nbsp;19.02.2023, размещена на&nbsp;сайте 30.12.2022)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril1_zayavlenie_k_Procedure_prinuditelnogo_perevoda_ucheta_prav_to190223.docx" target="_blank" rel="noopener noreferrer">Приложение №&nbsp;1. Заявление к&nbsp;Процедуре принудительного перевода (действует с&nbsp;01.01.2023 по&nbsp;19.02.2023, размещено на&nbsp;сайте 30.12.2022)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril2_Docs_k_Procedure_prinuditelnogo_perevoda_ucheta_prav_to190223.pdf" target="_blank" rel="noopener noreferrer">Приложение №&nbsp;2. Перечень документов к&nbsp;Процедуре принудительного перевода (действует с&nbsp;01.01.2023 по&nbsp;19.02.2023, размещено на&nbsp;сайте 30.12.2022)</a></li>
</ul>
</td>
</tr><tr><td style="vertical-align: top;"><p>29.7</p>
</td>
<td style="vertical-align: top;"><p>Процедура принудительного перевода учета прав на&nbsp;ценные бумаги со&nbsp;счетов депо ИНД в&nbsp;соответствии с&nbsp;Федеральным законом от&nbsp;14.07.2022 №&nbsp;319-ФЗ «О&nbsp;внесении изменений в&nbsp;отдельные законодательные акты Российской Федерации» (с&nbsp;изменениями и&nbsp;дополнениями) ст.&nbsp;5.5</p>
</td>
<td style="vertical-align: top;"><ul>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Procedura_prinuditelnogo_perevoda_ucheta_prav_st55_319fz_from100323.pdf" target="_blank" rel="noopener noreferrer">Процедура принудительного перевода учета прав на&nbsp;ценные бумаги согласно п.5.5. 319-ФЗ (действует с&nbsp;10.03.2023, размещена на&nbsp;сайте 10.03.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril1_zayavlenie_k_Procedure_prinuditelnogo_perevoda_ucheta_prav_st55_319fz_from100323.docx" target="_blank" rel="noopener noreferrer">Приложение №&nbsp;1. Заявление к&nbsp;Процедуре принудительного перевода (действуют с&nbsp;10.03.2023, размещено на&nbsp;сайте 10.03.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril2_Docs_k_Procedure_prinuditelnogo_perevoda_ucheta_prav__st55_319fz_from100323.pdf" target="_blank" rel="noopener noreferrer">Приложение №&nbsp;2. Перечень документов к&nbsp;Процедуре принудительного перевода (действует с&nbsp;10.03.2023, размещено на&nbsp;сайте 10.03.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Procedura_prinuditelnogo_perevoda_ucheta_prav_st55_319fz_from210223.pdf" target="_blank" rel="noopener noreferrer">Процедура принудительного перевода учета прав на&nbsp;ценные бумаги согласно ст.5.5. 319-ФЗ (действует с&nbsp;21.02.2023 по 09.03.2023, размещена на&nbsp;сайте 22.02.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril1_zayavlenie_k_Procedure_prinuditelnogo_perevoda_ucheta_prav_st55_319fz_from210223.docx" target="_blank" rel="noopener noreferrer">Приложение №&nbsp;1. Заявление к&nbsp;Процедуре принудительного перевода (действует с&nbsp;21.02.2023&nbsp;по 09.03.2023, размещено на&nbsp;сайте 22.02.2023)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Pril2_Docs_k_Procedure_prinuditelnogo_perevoda_ucheta_prav__st55_319fz_from210223.pdf" target="_blank" rel="noopener noreferrer">Приложение №&nbsp;2. Перечень документов к&nbsp;Процедуре принудительного перевода (действует с&nbsp;21.02.2023&nbsp;по 09.03.2023, размещено на&nbsp;сайте 22.02.2023)</a></li>
</ul>
</td>
</tr></tbody></table>',
                    ],
                    'information_item_id' => '01961f35-c85f-72d6-9ff9-18c9725d328e',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                6 => [
                    'data' => [
                        'buttons' => [
                            1 => [
                                'name' => 'Оставить заявку на открытие вклада',
                                'link' => '/',
                            ],
                        ],
                    ],
                    'information_item_id' => '9e35cba6-45ad-43b0-9548-b8d1a0a0e974',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                7 => [
                    'data' => [
                        'table' => '<table width="100%" border="1">
<tbody><tr><th width="3%"><p><b>№&nbsp;П/П</b></p>
</th>
<th width="48%"><p><b>Информация, подлежащая обязательному раскрытию</b></p>
</th>
<th width="49%"><p><b>Содержание информации, подлежащей обязательному раскрытию</b></p>
</th>
</tr><tr><td><p>1</p>
</td>
<td><p>Заявление для получения выплат по ценным бумагам и список документов в соответствии с Указом Президента РФ от 19.03.2024 №198 «О дополнительных временных мерах экономического характера, связанных с исполнением обязательств по некоторым ценным бумагам» и Решением Совета директоров о перечне сведений, которые должны содержаться в заявлении об осуществлении выплат по ценным бумагам, и перечне документов, подтверждающих заявленные владельцем ценных бумаг требования от 12.04.2024.</p>
<p>&nbsp;</p>
<p>Обращаем Ваше внимание, что Заявление может быть направлено в срок до 17.06.2024 г.</p>
</td>
<td><ul>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Zayavlenie_peredachi_viplati_Ukaz198.docx" target="_blank" rel="noopener noreferrer">Заявление об осуществлении выплаты по ценным бумагам в соответствии с пунктом 3 Указа № 198 (действует с 20.05.2024 по 17.06.2024 включительно)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Prilozhenie1_%20Zayavlenie_peredachi_viplati_Ukaz198.pdf" target="_blank" rel="noopener noreferrer">Приложение №1 к Заявлению об осуществлении выплаты по ценным бумагам в соответствии с пунктом 3 Указа №198. Перечень подтверждающих документов. (Действует с 20.05.2024 по 17.06.2024 включительно)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Zayavlenie_peredachi_viplati_Ukaz198_ogranichen_meri.docx" target="_blank" rel="noopener noreferrer">Заявление об осуществлении выплаты по ценным бумагам в соответствии с пунктом 3 Указа № 198 (для лиц, в отношении которых были введены ограничительные меры) (действует с 20.05.2024 по 17.06.2024 включительно)</a></li>
<li><a href="/content/dam/cee2020-pws-ru/issuer-reports/pro-participant/Prilozhenie1_Zayavlenie_peredachi_viplati_Ukaz198_ogranichen_meri.pdf" target="_blank" rel="noopener noreferrer">Приложение №1 к Заявлению об осуществлении выплаты в соответствии с пунктом 3 Указа №198 (для лиц, в отношении которых были введены ограничительные меры). Перечень подтверждающих документов. (Действует с 20.05.2024 по 17.06.2024 включительно)</a></li>
</ul>
<div>&nbsp;</div>
<div>Дата размещения: 20.05.2024</div>
<div>Время размещения: 17:00</div>
</td>
</tr></tbody></table>',
                    ],
                    'information_item_id' => '01961f54-4afd-7307-90f4-f8e27e2cc66f',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                8 => [
                    'data' => [
                        'title' => 'Санкт-Петербург',
                        'text' => [
                            1 => [
                                'text' => 'Полное наименование: Филиал Акционерного общества «ЮниКредит Банк» в г. Санкт-Петербурге',
                            ],
                            2 => [
                                'text' => 'Сокращенное наименование: Петербургский Филиал АО&nbsp;ЮниКредит Банка',
                            ],
                            3 => [
                                'text' => 'ИНН: 7710030411',
                            ],
                            4 => [
                                'text' => 'КПП: 784043001',
                            ],
                            5 => [
                                'text' => 'ОГРН: 1027739082106',
                            ],
                            6 => [
                                'text' => 'ОКПО: 33182175',
                            ],
                            7 => [
                                'text' => 'БИК: 044030858',
                            ],
                            8 => [
                                'text' => 'Кор.счет 30101810800000000858 в Северо-Западном ГУ Банка России, Санкт-Петербург',
                            ],
                            9 => [
                                'text' => '<a href="/o-nas/o-merah-po-protivodeystviyu-rasprostraneniyu-v-sankt-peterburge-novoy-koronavirusnoy-infektsii-covid-19" target="_blank">Реализация&nbsp;постановления Правительства Санкт-Петербурга от&nbsp;13.03.2020&nbsp;N 121 «О&nbsp;мерах по&nbsp;противодействию распространению в&nbsp;Санкт-Петербурге новой коронавирусной инфекции (COVID-19)» в&nbsp;части соблюдения стандартов ведения безопасной деятельности</a>',
                                'classes' => [
                                    0 => 'mt-20',
                                ],
                            ],
                        ],
                        'classes' => null,
                        'list' => '0',
                        'list_tag' => 'ul',
                        'line' => '0',
                    ],
                    'information_item_id' => '019614d9-c5ca-701e-9f0c-0708ede9ee00',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                9 => [
                    'data' => [
                        'table' => '<table class="table__table minW-[791px]@xs">
								<tbody>
									<tr>
										<td>Полное наименование
										</td>
										<td align="center">Акционерное общество «ЮниКредит Банк»
										</td>
									</tr>
									<tr>
										<td>Сокращенное наименование
										</td>
										<td align="center">АО&nbsp;ЮниКредит Банк*
										</td>
									</tr>
									<tr>
										<td>Организационно-правовая форма
										</td>
										<td align="center">Акционерное общество
										</td>
									</tr>
									<tr>
										<td>Регистрационный номер
										</td>
										<td align="center">1
										</td>
									</tr>
									<tr>
										<td>Дата регистрации Банком России
										</td>
										<td align="center">15.11.1991
										</td>
									</tr>
									<tr>
										<td>Основной государственный<br> регистрационный номер
										</td>
										<td align="center">1027739082106 (19.08.2002]
										</td>
									</tr>
									<tr>
										<td>БИК
										</td>
										<td align="center">044525545
										</td>
									</tr>
									<tr>
										<td>Адрес
										</td>
										<td align="center">119034, г. Москва, Пречистенская набережная, д.9
										</td>
									</tr>
									<tr>
										<td>Телефон
										</td>
										<td align="center"><a href="tel:88007001020">8&nbsp;800&nbsp;700&nbsp;10&nbsp;20</a>
										</td>
									</tr>
									<tr>
										<td>Уставный капитал
										</td>
										<td align="center">40&nbsp;438&nbsp;324 420,00&nbsp;руб., (дата изменения величины уставного капитала: 16.11.2012&nbsp;г.]
										</td>
									</tr>
									<tr>
										<td>Лицензия (дата выдачи/последней замены]
										</td>
										<td align="center">Генеральная лицензия №&nbsp;1&nbsp;на осуществление банковских операций (22.12.2014) Лицензия&nbsp;№&nbsp;1&nbsp;на&nbsp;привлечение во&nbsp;вклады и&nbsp;размещение драгоценных металлов (22.12.2014)**
										</td>
									</tr>
									<tr>
										<td>Участие в&nbsp;системе страхования вкладов
										</td>
										<td align="center"><a href="/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent/deposits-insurance" target="_blank">Да</a>
										</td>
									</tr>
									<tr>
										<td>Аудиторская организация
										</td>
										<td align="center">АО&nbsp;«Кэпт» Адрес:&nbsp;125040,&nbsp;Москва,&nbsp;БЦ&nbsp;«Алкон&nbsp;III»,&nbsp;Ленинградский&nbsp;проспект&nbsp;34А
										</td>
									</tr>
									<tr>
										<td>Территориальное учреждение Банка России
										</td>
										<td align="center">Главное управление Центрального банка Российской Федерации по&nbsp;Центральному федеральному округу г.&nbsp;Москва Контакты:&nbsp;<a href="https://www.cbr.ru/cfo/contacts" rel="nofollow" target="_blank">www.cbr.ru/cfo/contacts
										</a></td>
									</tr>
									<tr>
										<td>Надзорное подразделение Банка России
										</td>
										<td align="center">Департамент надзора за&nbsp;системно значимыми кредитными организациями
										</td>
									</tr>
								</tbody>
							</table>',
                    ],
                    'information_item_id' => '019615e4-ec17-7376-8aca-7292ed24da69',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
            ],
        ];
    }
};
