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
                    'id' => '01980cf0-edc6-7128-abd0-b9ffa37284f7',
                    'active' => true,
                    'sort' => 50,
                    'page_builder_id' => '0197ee3c-584b-727f-acd6-f964fd3bf282',
                    'type' => 'table',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'html_table',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1760,
                    'title' => 'Тариф, подходящий вашему бизнесу',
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
                            'tableClass' => 'table_no-column-line',
                            'showTableHeaders' => '0',
                            'source' => '<table class="table__table minW-[857px]@xs">
						<tbody>
							<tr>
								<td>
								</td>
								<td><b>Бизнес оптимальный</b>
								</td>
								<td><b>PRO ВЭД</b>
								</td>
							</tr>
							<tr>
								<td>Стоимость
								</td>
								<td><b>1 000 ₽ / мес.</b>
								</td>
								<td><b>2 900 ₽ / мес.</b>
								</td>
							</tr>
							<tr>
								<td>Расчетный счет и Интернет-Банк
								</td>
								<td><b>Да</b>
								</td>
								<td><b>Да</b>
								</td>
							</tr>
							<tr>
								<td>Рублевые платежи в другой банк
								</td>
								<td><b>30 ₽</b>
								</td>
								<td><b>0 ₽</b>
								</td>
							</tr>
							<tr>
								<td>Срочные рублевые платежи в другой банк (ССП]
								</td>
								<td><b>300 ₽</b>
								</td>
								<td><b>0 ₽</b>
								</td>
							</tr>
							<tr>
								<td>Валютные платежи в другой банк
								</td>
								<td><b>0,3%</b><br>40 / 250$
								</td>
								<td><b>0,08%</b><br>20 / 250$
								</td>
							</tr>
							<tr>
								<td>Конверсионный курс
								</td>
								<td><b>Стандартный</b>
								</td>
								<td><b>Супер выгодный <sup class="primary-r1">¹</sup></b>
								</td>
							</tr>
							<tr>
								<td>Валютный контроль
								</td>
								<td><b>0,15%</b><br>80 / 50 000 ₽
								</td>
								<td><b>0,08%</b><br>80 / 50 000 ₽
								</td>
							</tr>
							<tr>
								<td>Бизнес-карта
								</td>
								<td><b>1 карта</b>
								</td>
								<td><b>1 карта</b>
								</td>
							</tr>
							<tr>
								<td>Карта для руководителя
								</td>
								<td><b>GOLD</b>
								</td>
								<td><b>GOLD</b>
								</td>
							</tr>
							<tr>
								<td>Взнос наличных <span class="info info_text d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body&quot;&gt;Через корпкарту&lt;/p&gt;&lt;button class=&quot;info__button-close&quot;&gt;&lt;svg&gt;&lt;use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;&gt;&lt;/use&gt;&lt;/svg&gt;&lt;/button&gt;" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="196"></i></span>
								</td>
								<td><b>0 ₽ <sup class="primary-r1">²</sup></b>
								</td>
								<td><b>0 ₽</b>
								</td>
							</tr>
							<tr>
								<td>Снятие наличных <span class="info info_text d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body&quot;&gt;Через корпкарту&lt;/p&gt;&lt;button class=&quot;info__button-close&quot;&gt;&lt;svg&gt;&lt;use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;&gt;&lt;/use&gt;&lt;/svg&gt;&lt;/button&gt;" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="196"></i></span>
								</td>
								<td><b>0 ₽ <sup class="primary-r1">³</sup></b>
								</td>
								<td><b>0 ₽ <sup class="primary-r1">³</sup></b>
								</td>
							</tr>
						</tbody>
					</table>',
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '01980cf0-edc6-7128-abd0-b9ffa37284f7',
                ],
            ],
        ];
    }
};
