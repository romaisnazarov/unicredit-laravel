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
                    'id' => '019615e4-ec17-7376-8aca-7292ed24da69',
                    'active' => true,
                    'type' => 'html_table',
                    'sort' => 0,
                    'information_id' => '019614b4-33ba-70db-a793-0c68ab1c8825',
                    'information_tab_id' => '019614b6-67aa-71cb-9301-9a1ffb35d700',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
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
										<td align="center"><a href="/vklady-i-investitsii/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent/deposits-insurance">Да</a>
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
            ],
        ];
    }
};
