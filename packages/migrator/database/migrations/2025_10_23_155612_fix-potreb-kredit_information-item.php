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
                    'id' => '0199b977-2ecd-7119-8212-ef395de07ffa',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 1,
                    'information_id' => '0199b977-2bf2-736a-b9ae-248521c20f77',
                    'information_tab_id' => '9e438149-3602-44ca-9211-ddf36861a8d2',
                    'template' => null,
                ],
                1 => [
                    'id' => '0199b977-2bfc-70c4-a4de-0a173a352500',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 0,
                    'information_id' => '0199b977-2bf2-736a-b9ae-248521c20f77',
                    'information_tab_id' => '9e438149-3602-44ca-9211-ddf36861a8d2',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Consumer loan for payroll customers',
                        'text' => '<p class="text-body mx-20">data not provided</p>',
                        'is_top_line' => '0',
                        'is_raw_text' => '1',
                    ],
                    'information_item_id' => '0199b977-2ecd-7119-8212-ef395de07ffa',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                1 => [
                    'data' => [
                        'title' => 'Потребительский кредит на стандартных условиях',
                        'text' => '<div class="table">
													<table class="table__table minW-[925px]@xs">
														<tbody>
															<tr>
																<th><b>Условие</b>
																</th>
																<th><b>Срок, мес.</b>
																</th>
																<th><b>Процентные ставки, % <nobr>годовых </b><span class="info d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>Процентная ставка по каждой кредитной заявке клиента, поданной в Банке по настоящей программе, рассчитывается при помощи аналитической модели с учетом риска и кредитоспособности заемщика. Размер процентной ставки клиент может узнать при подаче заявки на кредит.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span></nobr>
																</th>
																<th><b>Сумма кредита, <nobr>₽ </b><span class="info d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>2 Сумма кредита рассчитывается Банком индивидуально каждому заемщику и указывается  в соответствующих параметрах потребительского кредита.
</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span></nobr>
																</th>
															</tr>
															<tr>
																<td>При оформлении полиса<br> добровольного страхования<br> жизни и&nbsp;здоровья заемщика
																</td>
																<td rowspan="2" align="center">24,36,48,60
																</td>
																<td align="center">28,9
																</td>
																<td rowspan="2" align="center">от 100 000<br> до 1 500 000
																</td>
															</tr>
															<tr>
																<td>Без оформления полиса<br> добровольного страхования<br> жизни и здоровья заемщика
																</td>
																<td align="center">35,9
																</td>
															</tr>
														</tbody>
													</table>
												</div>',
                        'is_top_line' => '0',
                        'is_raw_text' => '1',
                    ],
                    'information_item_id' => '0199b977-2bfc-70c4-a4de-0a173a352500',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                2 => [
                    'data' => [
                        'title' => 'Consumer loan on standard terms and conditions',
                        'text' => '<div class="table">
													<table class="table__table minW-[925px]@xs">
														<tbody>
															<tr>
																<th><b>Условие</b>
																</th>
																<th><b>Срок, мес.</b>
																</th>
																<th><b>Процентные ставки, % годовых </b><span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>Процентная ставка по каждой кредитной заявке клиента, поданной в Банке по настоящей программе, рассчитывается при помощи аналитической модели с учетом риска и кредитоспособности заемщика. Размер процентной ставки клиент может узнать при подаче заявки на кредит.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span>
																</th>
																<th><b>Сумма кредита, ₽ </b><span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>2 Сумма кредита рассчитывается Банком индивидуально каждому заемщику и указывается  в соответствующих параметрах потребительского кредита.
</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span>
																</th>
															</tr>
															<tr>
																<td>При оформлении полиса<br> добровольного страхования<br> жизни и&nbsp;здоровья заемщика
																</td>
																<td rowspan="2" align="center">24,36,48,60
																</td>
																<td align="center">28,9
																</td>
																<td rowspan="2" align="center">от 100 000<br> до 1 500 000
																</td>
															</tr>
															<tr>
																<td>Без оформления полиса<br> добровольного страхования<br> жизни и здоровья заемщика
																</td>
																<td align="center">35,9
																</td>
															</tr>
														</tbody>
													</table>
												</div>',
                        'is_top_line' => '0',
                        'is_raw_text' => '1',
                    ],
                    'information_item_id' => '0199b977-2bfc-70c4-a4de-0a173a352500',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                3 => [
                    'data' => [
                        'title' => 'Потребительский кредит для зарплатных клиентов',
                        'text' => '<div class="table"><table border="1">
<tbody>
															<tr>
																<th><b>Условие</b>
																</th>
																<th><b>Срок, мес.</b>
																</th>
																<th><b>Процентные ставки, % <nobr>годовых </b><span class="info d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>Процентная ставка по каждой кредитной заявке клиента, поданной в Банке по настоящей программе, рассчитывается при помощи аналитической модели с учетом риска и кредитоспособности заемщика. Размер процентной ставки клиент может узнать при подаче заявки на кредит.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span></nobr>
																</th>
																<th><b>Сумма кредита, <nobr>₽ </b><span class="info d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>2 Сумма кредита рассчитывается Банком индивидуально каждому заемщику и указывается  в соответствующих параметрах потребительского кредита.
</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span></nobr>
																</th>
															</tr><tr><td>При оформлении полиса добровольного страхования жизни и&nbsp;здоровья заемщика</td>
<td rowspan="2">24, 36, 48, 60</td>
<td style="text-align: center;">27,9</td>
<td rowspan="2">от 200&nbsp;000 до&nbsp;2&nbsp;000&nbsp;000</td>
</tr><tr><td>Без оформления полиса добровольного страхования жизни и&nbsp;здоровья заемщика</td>
<td style="text-align: center;">35,9</td>
</tr></tbody></table></div>',
                        'is_top_line' => '0',
                        'is_raw_text' => '1',
                    ],
                    'information_item_id' => '0199b977-2ecd-7119-8212-ef395de07ffa',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
            ],
        ];
    }
};
