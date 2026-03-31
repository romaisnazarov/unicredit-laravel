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
                    'id' => '0199b8bb-9ff7-720c-92d6-6bd92f3077ee',
                    'active' => true,
                    'type' => 'html_table',
                    'sort' => 50,
                    'information_id' => '0199b8bb-9e6b-73e0-81f0-8be0c5675b87',
                    'information_tab_id' => '01980880-b2e0-73d3-800c-713d2e37d2e5',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'table' => null,
                    ],
                    'information_item_id' => '0199b8bb-9ff7-720c-92d6-6bd92f3077ee',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'table' => '<table class="table__table minW-[791px]@xs">
										<tbody>
											<tr>
												<td>1
												</td>
												<td>Выпуск/перевыпуск карты, открытие и&nbsp;ведение карточного счета
												</td>
												<td>комиссия не&nbsp;взимается
												</td>
											</tr>
											<tr>
												<td>1.1
												</td>
												<td>Срочный выпуск&nbsp;/ перевыпуск карты (не&nbsp;позднее следующего рабочего дня)<b class="red">¹</b>
												</td>
												<td>2700&nbsp;₽
												</td>
											</tr>
											<tr>
												<td>2
												</td>
												<td>Обслуживание операций, совершенных с&nbsp;использованием карты
												</td>
												<td>
												</td>
											</tr>
											<tr>
												<td>
												</td>
												<td>
													<ul class="list">
														<li>Visa Business</li>
														<li>Masterсard Business Card</li>
														<li>Visa Gold/ Mastercard Gold Card</li>
														<li>Mastercard Business World</li>
													</ul>
												</td>
												<td>1200&nbsp;₽ в&nbsp;год
												</td>
											</tr>
											<tr>
												<td>3
												</td>
												<td>Обслуживание операций, совершенных с&nbsp;использованием карты с&nbsp;предоставлением участия в&nbsp;страховой программе выезжающих за&nbsp;рубеж
												</td>
												<td>
												</td>
											</tr>
											<tr>
												<td>
												</td>
												<td>
													<ul class="list">
														<li>Мир Бизнес</li>
													</ul>
												</td>
												<td>1200&nbsp;₽ в&nbsp;год
												</td>
											</tr>
											<tr>
												<td>
												</td>
												<td>
													<ul class="list">
														<li>Visa Business</li>
														<li>Masterсard Business Card</li>
														<li>Visa Platunum Business</li>
														<li>Mastercard Business World</li>
													</ul>
												</td>
												<td>1750&nbsp;₽ в&nbsp;год
												</td>
											</tr>
											<tr>
												<td>4
												</td>
												<td>Оплата товаров и&nbsp;услуг с&nbsp;использованием карты
												</td>
												<td>комиссия не&nbsp;взимается
												</td>
											</tr>
											<tr>
												<td>5
												</td>
												<td>Изменение ежемесячного расходного лимита
												</td>
												<td>150&nbsp;₽
												</td>
											</tr>
											<tr>
												<td>6
												</td>
												<td>Блокирование карты в&nbsp;случае ее&nbsp;утраты/кражи
												</td>
												<td>1350&nbsp;₽
												</td>
											</tr>
											<tr>
												<td>7
												</td>
												<td>Предоставление дубликата выписки или другой дополнительной информации по&nbsp;операциям с&nbsp;картой, предоставление копий подтверждающих документов
												</td>
												<td>135&nbsp;₽
												</td>
											</tr>
											<tr>
												<td>8
												</td>
												<td>Предоставление информации об&nbsp;операциях по&nbsp;карте на&nbsp;номер мобильного телефона<b class="red">²</b>
												</td>
												<td>250&nbsp;₽
												</td>
											</tr>
											<tr>
												<td>9
												</td>
												<td>Получение наличных денежных средств по&nbsp;карте в&nbsp;банкоматах и&nbsp;пунктах выдачи наличных ЮниКредит Банка
												</td>
												<td>0,5% от&nbsp;суммы операции
												</td>
											</tr>
											<tr>
												<td>10
												</td>
												<td>Получение наличных денежных средств по&nbsp;карте в&nbsp;банкоматах других банков
												</td>
												<td>1%, мин.&nbsp;85&nbsp;₽
												</td>
											</tr>
											<tr>
												<td>11
												</td>
												<td>Получение наличных денежных средств по&nbsp;карте в&nbsp;пунктах выдачи наличных других банков
												</td>
												<td>1%, мин.&nbsp;110&nbsp;₽
												</td>
											</tr>
											<tr>
												<td>12
												</td>
												<td>Смена ПИН-кода карты в&nbsp;банкоматах Банка
												</td>
												<td>90&nbsp;₽
												</td>
											</tr>
											<tr>
												<td>13
												</td>
												<td>Внесение наличных денежных средств в валюте РФ с использованием карты на расчетный счет в валюте РФ в банкоматах ЮниКредит Банка<b class="red">³</b>
												</td>
												<td>0,2% от&nbsp;суммы операции
												</td>
											</tr>
										</tbody>
									</table>',
                        'disclaimer' => [
                            1 => [
                                'num' => '1',
                                'text' => 'При срочном выпуске / перевыпуске выдача карты осуществляется в дополнительном офисе «Казачий»',
                            ],
                            2 => [
                                'num' => '2',
                                'text' => 'Комиссия взимается за каждую банковскую карту',
                            ],
                            3 => [
                                'num' => '3',
                                'text' => 'Комиссия по настоящему пункту взимается в календарном месяце, следующем за месяцем совершения операции',
                            ],
                        ],
                    ],
                    'information_item_id' => '0199b8bb-9ff7-720c-92d6-6bd92f3077ee',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
            ],
        ];
    }
};
