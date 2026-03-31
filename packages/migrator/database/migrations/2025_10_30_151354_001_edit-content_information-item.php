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
                    'id' => '0199b988-f7dc-716f-a759-e0c896e1eddf',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '9e679f5d-a2e7-45df-8f26-c96afee5fb38',
                    'template' => null,
                ],
                1 => [
                    'id' => '0199b988-f858-728e-b0fe-67ce068f096a',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01994c0c-2682-72f8-bbbc-a5f34005bc0e',
                    'template' => null,
                ],
                2 => [
                    'id' => '0199b988-f8a2-70f5-be99-f44a1c34d32b',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01994c10-39f4-72dc-8fce-4a549b837714',
                    'template' => null,
                ],
                3 => [
                    'id' => '0199b988-f945-73fb-b887-9a027abac601',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 2,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01993e37-0f33-73a1-a10a-7ca733b4d86d',
                    'template' => null,
                ],
                4 => [
                    'id' => '0199b988-f963-73bf-bcce-7fdc20ca6d63',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 3,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01993e37-0f33-73a1-a10a-7ca733b4d86d',
                    'template' => null,
                ],
                5 => [
                    'id' => '0199b988-f8d5-7163-9897-9d9e6df7d225',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 1,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01994c11-d782-70cf-8bf1-12635cb6ac23',
                    'template' => null,
                ],
                6 => [
                    'id' => '0199b988-f8ef-7128-b588-6beb4a7536d2',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 2,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01994c11-d782-70cf-8bf1-12635cb6ac23',
                    'template' => null,
                ],
                7 => [
                    'id' => '0199b988-f7c0-7301-80a1-bb5582095aa8',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 0,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01993e37-0f33-73a1-a10a-7ca733b4d86d',
                    'template' => null,
                ],
                8 => [
                    'id' => '0199b988-f928-7252-a02c-973fba2a173e',
                    'active' => true,
                    'type' => 'accordion',
                    'sort' => 1,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01993e37-0f33-73a1-a10a-7ca733b4d86d',
                    'template' => null,
                ],
                9 => [
                    'id' => '0199b988-f8bd-7213-9d03-5a22d6281781',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 0,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01994c11-d782-70cf-8bf1-12635cb6ac23',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Бесплатно по номеру телефона (через СБП)',
                        'text' => '<p class="text-body"><b>Сроки зачисления:</b> моментально</p>
<p class="text-body"><b>Как внести платёж</b></p>
<ol class="list">
<li>Откройте раздел Платежи →&nbsp;По номеру телефона через СБП → Запросить из другого банка</li>
<li>Укажите счет для зачисления средств в&nbsp;ЮниКредит Банке</li>
<li>Выберите банк отправителя, в&nbsp;котором у&nbsp;вас открыт счет и&nbsp;подключена услуга СБП (Системы быстрых платежей)</li>
<li>Укажите сумму и&nbsp;нажмите «Запросить»</li>
<li>Введите код из&nbsp;СМС для подтверждения перевода</li>
</ol>
<p class="text-body"><b>Правила внесения</b></p>
<p class="text-body">При первом переводе может потребоваться подтвердить операцию&nbsp;в&nbsp;приложении банка отправителя.</p>
<p class="text-body">После вы&nbsp;можете разрешить дальнейшие переводы из&nbsp;этого банка без дополнительного подтверждения.</p>
<p class="text-body"><b>Стоимость:</b> без комиссии до&nbsp;100&nbsp;000&nbsp;₽ в&nbsp;месяц, в&nbsp;дальнейшем размер комиссии зависит от&nbsp;условий банка отправителя.</p>',
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '0199b988-f928-7252-a02c-973fba2a173e',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                1 => [
                    'data' => [
                        'title' => 'С карт сторонних банков',
                        'text' => '<p class="text-body"><b>Условия перевода</b></p>
<ul class="list">
<li>Сроки зачисления - до&nbsp;двух рабочих дней, не&nbsp;считая дня приема распоряжения на&nbsp;перевод</li>
<li>Комиссия за&nbsp;внесение денежных средств на&nbsp;счет с&nbsp;карт любых российских банков через Mobile.UniCredit - 1,2% + 35&nbsp;₽</li>
</ul>
<p class="text-body"><b>Как внести платёж</b></p>
<ol class="list">
<li>Выберите кредит или счет для пополнения</li>
<li>Заполните реквизиты карты отправителя</li>
<li>Подтвердите операцию<br>
</li>
<li>Уведомление об&nbsp;операции будет отправлено на&nbsp;указанный e-mail</li>
</ol>
<p class="text-body">Сохраняйте письмо с&nbsp;уведомлением об&nbsp;операции, оно подтверждает внесение платежа.</p>
<p class="text-body"><b>Правила внесения</b></p>
<ul class="list">
<li>Можно использовать карту любого российского банка, подтверждение операций по&nbsp;которой осуществляется по&nbsp;технологии 3D-Secure</li>
<li>Платежи осуществляются в&nbsp;рублях</li>
<li>Сумма операции от&nbsp;10&nbsp;₽ до&nbsp;150&nbsp;000&nbsp;₽</li>
<li>Банк отправителя может взимать дополнительную комиссию за&nbsp;платеж в&nbsp;соответствии со&nbsp;своими тарифами</li>
</ul>',
                        'is_top_line' => '0',
                        'is_raw_text' => '1',
                    ],
                    'information_item_id' => '0199b988-f945-73fb-b887-9a027abac601',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                2 => [
                    'data' => [
                        'title' => 'С карт сторонних банков',
                        'text' => '<p class="text-body"><b>Условия перевода</b></p>
<ul class="list">
<li>Сроки зачисления - до&nbsp;двух рабочих дней, не&nbsp;считая дня приема распоряжения на&nbsp;перевод</li>
<li>Комиссия за&nbsp;внесение денежных средств на&nbsp;счет с&nbsp;карт любых российских банков через Mobile.UniCredit - 1,2% + 35&nbsp;₽</li>
</ul>
<p class="text-body"><b>Как внести платёж</b></p>
<ol class="list">
<li>Выберите кредит или счет для пополнения</li>
<li>Заполните реквизиты карты отправителя</li>
<li>Подтвердите операцию<br>
</li>
<li>Уведомление об&nbsp;операции будет отправлено на&nbsp;указанный e-mail</li>
</ol>
<p class="text-body">Сохраняйте письмо с&nbsp;уведомлением об&nbsp;операции, оно подтверждает внесение платежа.</p>
<p class="text-body"><b>Правила внесения</b></p>
<ul class="list">
<li>Можно использовать карту любого российского банка, подтверждение операций по&nbsp;которой осуществляется по&nbsp;технологии 3D-Secure</li>
<li>Платежи осуществляются в&nbsp;рублях</li>
<li>Сумма операции от&nbsp;10&nbsp;₽ до&nbsp;150&nbsp;000&nbsp;₽</li>
<li>Банк отправителя может взимать дополнительную комиссию за&nbsp;платеж в&nbsp;соответствии со&nbsp;своими тарифами</li>
</ul>',
                        'is_top_line' => '0',
                        'is_raw_text' => '1',
                    ],
                    'information_item_id' => '0199b988-f945-73fb-b887-9a027abac601',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                3 => [
                    'data' => [
                        'title' => 'Бесплатно по номеру телефона (через СБП)',
                        'text' => '<p class="text-body"><b>Сроки зачисления:</b> моментально</p>
<p class="text-body"><b>Как внести платёж</b></p>
<ol class="list">
<li>Откройте раздел Платежи →&nbsp;По номеру телефона через СБП → Запросить из другого банка</li>
<li>Укажите счет для зачисления средств в&nbsp;ЮниКредит Банке</li>
<li>Выберите банк отправителя, в&nbsp;котором у&nbsp;вас открыт счет и&nbsp;подключена услуга СБП (Системы быстрых платежей)</li>
<li>Укажите сумму и&nbsp;нажмите «Запросить»</li>
<li>Введите код из&nbsp;СМС для подтверждения перевода</li>
</ol>
<p class="text-body"><b>Правила внесения</b></p>
<p class="text-body">При первом переводе может потребоваться подтвердить операцию&nbsp;в&nbsp;приложении банка отправителя.</p>
<p class="text-body">После вы&nbsp;можете разрешить дальнейшие переводы из&nbsp;этого банка без дополнительного подтверждения.</p>
<p class="text-body"><b>Стоимость:</b> без комиссии до&nbsp;100&nbsp;000&nbsp;₽ в&nbsp;месяц, в&nbsp;дальнейшем размер комиссии зависит от&nbsp;условий банка отправителя.</p>',
                        'is_top_line' => '0',
                        'is_raw_text' => '1',
                    ],
                    'information_item_id' => '0199b988-f928-7252-a02c-973fba2a173e',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                4 => [
                    'data' => [
                        'title' => 'Отделения<br> ЮниКредит Банка',
                        'description' => null,
                        'content' => '{"time":1757917792109,"blocks":[{"id":"_JPtt-3Mh3","type":"paragraph","data":{"text":"\\u0412&nbsp;<a href=\\"https:\\/\\/www.unicreditbank.ru\\/ru\\/moscow\\/branch-finder.html\\">\\u043b\\u044e\\u0431\\u043e\\u043c&nbsp;\\u043e\\u0442\\u0434\\u0435\\u043b\\u0435\\u043d\\u0438\\u0438<\\/a>&nbsp;\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430&nbsp;\\u2014&nbsp;<b>\\u0431\\u0435\\u0437 \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u0438.<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199b988-f8a2-70f5-be99-f44a1c34d32b',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => 'mt-0',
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
                    'content' => null,
                ],
                5 => [
                    'data' => [
                        'title' => 'Сайт ЮниКредит Банка',
                        'description' => null,
                        'content' => '{"time":1757917976658,"blocks":[{"id":"5TkmLvsW7s","type":"paragraph","data":{"text":"\\u041a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u044f \\u0437\\u0430&nbsp;\\u0432\\u043d\\u0435\\u0441\\u0435\\u043d\\u0438\\u0435 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432 \\u043d\\u0430&nbsp;\\u0441\\u0447\\u0435\\u0442 \\u0441&nbsp;\\u043a\\u0430\\u0440\\u0442 \\u043b\\u044e\\u0431\\u044b\\u0445 \\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u0438\\u0445 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432 \\u0447\\u0435\\u0440\\u0435\\u0437&nbsp;<a href=\\"https:\\/\\/www.unicreditbank.ru\\/ru\\/moscow\\/pay.html\\">\\u0441\\u0430\\u0439\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430<\\/a>&nbsp;\\u2014&nbsp;<b>1,5%, \\u043c\\u0438\\u043d\\u0438\\u043c\\u0443\\u043c 50&nbsp;\\u0440\\u0443\\u0431\\u043b\\u0435\\u0439<\\/b>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"pbnHhXfZuW","type":"paragraph","data":{"text":"<b>\\u041f\\u043e\\u0447\\u0435\\u043c\\u0443 \\u044d\\u0442\\u043e \\u0443\\u0434\\u043e\\u0431\\u043d\\u043e?<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"BE7JeXzlki","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u0412\\u044b&nbsp;\\u043c\\u043e\\u0436\\u0435\\u0442\\u0435 \\u0432\\u043d\\u0435\\u0441\\u0442\\u0438 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436 \\u0432&nbsp;\\u0443\\u0434\\u043e\\u0431\\u043d\\u043e\\u0435 \\u0432\\u0440\\u0435\\u043c\\u044f, \\u043b\\u044e\\u0431\\u043e\\u043c \\u043c\\u0435\\u0441\\u0442\\u0435, \\u0433\\u0434\\u0435 \\u0435\\u0441\\u0442\\u044c \\u0438\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442","meta":[],"items":[]},{"content":"\\u041f\\u043b\\u0430\\u0442\\u0435\\u0436 \\u043f\\u043e\\u0441\\u0442\\u0443\\u043f\\u0438\\u0442 \\u043d\\u0430&nbsp;\\u0441\\u0447\\u0435\\u0442 \\u043d\\u0430&nbsp;\\u0441\\u043b\\u0435\\u0434\\u0443\\u044e\\u0449\\u0438\\u0439 \\u0440\\u0430\\u0431\\u043e\\u0447\\u0438\\u0439 \\u0434\\u0435\\u043d\\u044c","meta":[],"items":[]}]}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199b988-f8bd-7213-9d03-5a22d6281781',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => 'mt-0',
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
                    'content' => null,
                ],
                6 => [
                    'data' => [
                        'title' => 'Как внести платеж',
                        'description' => null,
                        'content' => '{"time":1758635961943,"blocks":[{"id":"FIQyJ6vvLx","type":"paragraph","data":{"text":"&lt;ol class=\\"list\\"&gt;&lt;li&gt;\\u0412\\u044b\\u0431\\u0435\\u0440\\u0438\\u0442\\u0435 &lt;a href=\\"https:\\/\\/www.unicreditbank.ru\\/ru\\/pay.html\\"&gt;\\u041f\\u043e\\u0433\\u0430\\u0448\\u0435\\u043d\\u0438\\u0435 \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u043e\\u0432&lt;\\/a&gt; \\u0438&amp;nbsp;\\u043d\\u0430\\u0436\\u043c\\u0438\\u0442\\u0435 \\u043d\\u0430&amp;nbsp;\\u043a\\u043d\\u043e\\u043f\\u043a\\u0443 &lt;b&gt;\\u041e\\u043f\\u043b\\u0430\\u0442\\u0438\\u0442\\u044c&lt;\\/b&gt;&lt;\\/li&gt;&lt;li&gt;\\u0412\\u0432\\u0435\\u0434\\u0438\\u0442\\u0435 \\u0424\\u0418\\u041e \\u043f\\u043e\\u043b\\u0443\\u0447\\u0430\\u0442\\u0435\\u043b\\u044f \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0430, 20-\\u0437\\u043d\\u0430\\u0447\\u043d\\u044b\\u0439 \\u043d\\u043e\\u043c\\u0435\\u0440 \\u0441\\u0447\\u0435\\u0442\\u0430, email \\u0438&amp;nbsp;\\u0441\\u0443\\u043c\\u043c\\u0443 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0430&lt;\\/li&gt;&lt;li&gt;\\u0417\\u0430\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435 \\u0440\\u0435\\u043a\\u0432\\u0438\\u0437\\u0438\\u0442\\u044b \\u043a\\u0430\\u0440\\u0442\\u044b \\u043e\\u0442\\u043f\\u0440\\u0430\\u0432\\u0438\\u0442\\u0435\\u043b\\u044f&lt;\\/li&gt;&lt;li&gt;\\u041f\\u043e\\u0434\\u0442\\u0432\\u0435\\u0440\\u0434\\u0438\\u0442\\u0435 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u044e&lt;\\/li&gt;&lt;li&gt;\\u0423\\u0432\\u0435\\u0434\\u043e\\u043c\\u043b\\u0435\\u043d\\u0438\\u0435 \\u043f\\u043e&amp;nbsp;\\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0438 \\u0431\\u0443\\u0434\\u0435\\u0442 \\u043e\\u0442\\u043f\\u0440\\u0430\\u0432\\u043b\\u0435\\u043d\\u043e \\u043d\\u0430&amp;nbsp;\\u0443\\u043a\\u0430\\u0437\\u0430\\u043d\\u043d\\u044b\\u0439 \\u0440\\u0430\\u043d\\u0435\\u0435 email&lt;\\/li&gt;&lt;\\/ol&gt;"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"2N4mtxFyQC","type":"paragraph","data":{"text":"<b>\\u0421\\u043e\\u0445\\u0440\\u0430\\u043d\\u044f\\u0439\\u0442\\u0435 \\u043f\\u0438\\u0441\\u044c\\u043c\\u043e \\u0441&nbsp;\\u0443\\u0432\\u0435\\u0434\\u043e\\u043c\\u043b\\u0435\\u043d\\u0438\\u0435\\u043c \\u043f\\u043e&nbsp;\\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0438, \\u043e\\u043d\\u043e \\u043f\\u043e\\u0434\\u0442\\u0432\\u0435\\u0440\\u0436\\u0434\\u0430\\u0435\\u0442 \\u0432\\u043d\\u0435\\u0441\\u0435\\u043d\\u0438\\u0435 \\u0432\\u0430\\u043c\\u0438 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0430.<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199b988-f8d5-7163-9897-9d9e6df7d225',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
                7 => [
                    'data' => [
                        'title' => 'Правила внесения',
                        'description' => null,
                        'content' => '{"time":1757918082072,"blocks":[{"id":"qbFDxxxZZR","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u041c\\u043e\\u0436\\u043d\\u043e \\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u0442\\u044c \\u043a\\u0430\\u0440\\u0442\\u0443 \\u043b\\u044e\\u0431\\u043e\\u0433\\u043e \\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u043e\\u0433\\u043e \\u0431\\u0430\\u043d\\u043a\\u0430, \\u043f\\u043e\\u0434\\u0442\\u0432\\u0435\\u0440\\u0436\\u0434\\u0435\\u043d\\u0438\\u0435 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0439 \\u043f\\u043e&nbsp;\\u043a\\u043e\\u0442\\u043e\\u0440\\u043e\\u0439 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u0435\\u0442\\u0441\\u044f \\u043f\\u043e&nbsp;\\u0442\\u0435\\u0445\\u043d\\u043e\\u043b\\u043e\\u0433\\u0438\\u0438 3D-Secure","meta":[],"items":[]},{"content":"\\u041f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0438 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u044e\\u0442\\u0441\\u044f \\u0432&nbsp;\\u0440\\u0443\\u0431\\u043b\\u044f\\u0445","meta":[],"items":[]},{"content":"\\u0421\\u0443\\u043c\\u043c\\u0430 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0438 \\u043e\\u0442&nbsp;10&nbsp;\\u0434\\u043e 150 000&nbsp;\\u0440\\u0443\\u0431\\u043b\\u0435\\u0439","meta":[],"items":[]},{"content":"\\u0411\\u0430\\u043d\\u043a \\u043e\\u0442\\u043f\\u0440\\u0430\\u0432\\u0438\\u0442\\u0435\\u043b\\u044f \\u043c\\u043e\\u0436\\u0435\\u0442 \\u0432\\u0437\\u0438\\u043c\\u0430\\u0442\\u044c \\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u0443\\u044e \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u044e \\u0437\\u0430&nbsp;\\u043f\\u043b\\u0430\\u0442\\u0435\\u0436 \\u0432&nbsp;\\u0441\\u043e\\u043e\\u0442\\u0432\\u0435\\u0442\\u0441\\u0442\\u0432\\u0438\\u0435 \\u0441\\u043e&nbsp;\\u0441\\u0432\\u043e\\u0438\\u043c\\u0438 \\u0442\\u0430\\u0440\\u0438\\u0444\\u0430\\u043c\\u0438","meta":[],"items":[]},{"content":"\\u041f\\u0440\\u0438 \\u043f\\u0435\\u0440\\u0435\\u0432\\u043e\\u0434\\u0435 \\u0441&nbsp;\\u043a\\u0430\\u0440\\u0442 \\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430 \\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u0430\\u044f \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u044f \\u043d\\u0435&nbsp;\\u0432\\u0437\\u0438\\u043c\\u0430\\u0435\\u0442\\u0441\\u044f","meta":[],"items":[]}]}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199b988-f8ef-7128-b588-6beb4a7536d2',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
                8 => [
                    'data' => [
                        'title' => 'Подключение к Mobile.UniCredit',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                        'buttons' => [
                            1 => [
                                'name' => 'Скачать приложение',
                                'link' => 'https://app.unicredit.ru?utm_source=website&utm_medium=repayment_page',
                            ],
                        ],
                    ],
                    'information_item_id' => '0199b988-f963-73bf-bcce-7fdc20ca6d63',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => [
                        'time' => 1758635224524,
                        'blocks' => [
                            0 => [
                                'id' => 'TBy-AcI1d_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Скачайте мобильное приложение Mobile.UniCredit в&amp;nbsp;&lt;a href="https://apps.apple.com/ru/app/юникредит-банк/id1486800854" target="_blank" rel="noopener noreferrer"&gt;App Store&lt;/a&gt;,&amp;nbsp;&lt;a href="https://play.google.com/store/apps/details?id=ru.unicredit.android" target="_blank" rel="noopener noreferrer"&gt;Google Play&lt;/a&gt;&amp;nbsp;или &lt;a href="https://appgallery.huawei.com/#/app/C103291991" target="_blank" rel="noopener noreferrer"&gt;AppGallery&lt;/a&gt; и&amp;nbsp;нажмите «Подключиться сейчас».',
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
                            1 => [
                                'id' => 'oEW2WRfRlr',
                                'type' => 'table',
                                'data' => [
                                    'withHeadings' => true,
                                    'stretched' => false,
                                    'content' => [
                                        0 => [
                                            0 => 'Если вы&amp;nbsp;подключены к&amp;nbsp;интернет-банку Enter.UniCredit',
                                            1 => 'Если логина и&amp;nbsp;пароля еще нет',
                                        ],
                                        1 => [
                                            0 => 'Для входа в&amp;nbsp;Mobile.UniCredit используйте ваш логин и&amp;nbsp;пароль.',
                                            1 => 'Введите номер счета или карты ЮниКредит Банка и&amp;nbsp;телефонный номер, подключенный к&amp;nbsp;сервису СМС-информирования SMS.UniCredit.<br><br>Придумайте логин и&amp;nbsp;пароль для доступа и&amp;nbsp;начните пользоваться приложением.',
                                        ],
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'T5HJgBHd2H',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Вы можете задать короткий 5-значный код и при необходимости сбросить его или задать новый.',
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
                            3 => [
                                'id' => 'xPwpQgzVjl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Подключиться к&amp;nbsp;MobileUniCredit вы&amp;nbsp;также можете &lt;a href="/ofisy-i-bankomaty/"&gt;в&amp;nbsp;любом отделении Банка&lt;/a&gt; (&lt;b&gt;не&amp;nbsp;забудьте взять паспорт&lt;/b&gt;) или по&amp;nbsp;телефону 8&amp;nbsp;800&amp;nbsp;700&amp;nbsp;10&amp;nbsp;20.',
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
                            4 => [
                                'id' => 'fl0NBBSzh8',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Если вы&amp;nbsp;забыли пароль, восстановить его можно прямо в&amp;nbsp;мобильном приложении Mobile.UniCredit или в&amp;nbsp;интернет-банке &lt;a href="https://enter.unicredit.ru?utm_source=website&amp;amp;utm_medium=repayment_page" target="_blank" rel="noopener noreferrer"&gt;Enter.UniCredit&lt;/a&gt;.',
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
                ],
                9 => [
                    'data' => [
                        'title' => 'Подключение к Mobile.UniCredit',
                        'text' => null,
                        'is_top_line' => '0',
                        'is_raw_text' => '0',
                    ],
                    'information_item_id' => '0199b988-f963-73bf-bcce-7fdc20ca6d63',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                ],
                10 => [
                    'data' => [
                        'title' => 'Мобильное приложение Mobile.UniCredit',
                        'description' => null,
                        'content' => '{"time":1757685943979,"blocks":[{"id":"Orgqiv6FKf","type":"paragraph","data":{"text":"\\u041f\\u043e\\u043f\\u043e\\u043b\\u043d\\u044f\\u0439\\u0442\\u0435 \\u0441\\u0447\\u0435\\u0442\\u0430 \\u0438 \\u043f\\u043e\\u0433\\u0430\\u0448\\u0430\\u0439\\u0442\\u0435 \\u043a\\u0440\\u0435\\u0434\\u0438\\u0442\\u044b \\u0447\\u0435\\u0440\\u0435\\u0437 Mobile.UniCredit <b>\\u0431\\u0435\\u0437 \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u0438 \\u0447\\u0435\\u0440\\u0435\\u0437 \\u0421\\u0411\\u041f<\\/b>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199b988-f7c0-7301-80a1-bb5582095aa8',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => 'mt-0',
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => 'pb-40',
                                    'xs' => 'pb-20',
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'content' => null,
                ],
                11 => [
                    'data' => [
                        'title' => 'Интернет-банк Enter.UniCredit',
                        'description' => null,
                        'content' => '{"time":1757689026364,"blocks":[{"id":"9FjbHgr8f1","type":"paragraph","data":{"text":"\\u041a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u044f \\u0437\\u0430&nbsp;\\u0432\\u043d\\u0435\\u0441\\u0435\\u043d\\u0438\\u0435 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432 \\u043d\\u0430&nbsp;\\u0441\\u0447\\u0435\\u0442 \\u0441&nbsp;\\u043a\\u0430\\u0440\\u0442 \\u043b\\u044e\\u0431\\u044b\\u0445 \\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u0438\\u0445 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432 \\u0447\\u0435\\u0440\\u0435\\u0437 Enter.UniCredit&nbsp;\\u2014&nbsp;<b>1,2% + 35&nbsp;\\u20bd.<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199b988-f7dc-716f-a759-e0c896e1eddf',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => 'mt-0',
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
                    'content' => null,
                ],
                12 => [
                    'data' => [
                        'title' => 'Банкоматы<br> ЮниКредит Банка',
                        'description' => null,
                        'content' => '{"time":1759308636054,"blocks":[{"id":"FFjellEFdU","type":"paragraph","data":{"text":"\\u0412\\u043d\\u0435\\u0441\\u0435\\u043d\\u0438\\u0435 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432 \\u0441&nbsp;\\u043f\\u043e\\u043c\\u043e\\u0449\\u044c\\u044e \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u043e\\u0439 \\u043a\\u0430\\u0440\\u0442\\u044b \\u0447\\u0435\\u0440\\u0435\\u0437 \\u0431\\u0430\\u043d\\u043a\\u043e\\u043c\\u0430\\u0442\\u044b \\u0441&nbsp;\\u0444\\u0443\\u043d\\u043a\\u0446\\u0438\\u0435\\u0439 \\u043f\\u0440\\u0438\\u0435\\u043c\\u0430 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 (cash-in) \\u0438&nbsp;\\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0442\\u0435\\u0440\\u043c\\u0438\\u043d\\u0430\\u043b\\u044b \\u0411\\u0430\\u043d\\u043a\\u0430&nbsp;\\u2014&nbsp;<b>\\u0431\\u0435\\u0437 \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u0438<\\/b>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"p3dm3g-9dk","type":"paragraph","data":{"text":"<b>\\u041f\\u043e\\u0447\\u0435\\u043c\\u0443 \\u044d\\u0442\\u043e \\u0443\\u0434\\u043e\\u0431\\u043d\\u043e?<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"LBmrpTzFfZ","type":"paragraph","data":{"text":"&lt;ul class=\\"list\\"&gt;&lt;li&gt;&lt;a href=\\"\\/ofisy-i-bankomaty\\"&gt;\\u0428\\u0438\\u0440\\u043e\\u043a\\u0430\\u044f \\u0441\\u0435\\u0442\\u044c&amp;nbsp;\\u0431\\u0430\\u043d\\u043a\\u043e\\u043c\\u0430\\u0442\\u043e\\u0432 \\u0438 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0442\\u0435\\u0440\\u043c\\u0438\\u043d\\u0430\\u043b\\u043e\\u0432&lt;\\/a&gt;&lt;\\/li&gt;&lt;li&gt;\\u0411\\u043e\\u043b\\u044c\\u0448\\u0438\\u043d\\u0441\\u0442\\u0432\\u043e \\u0431\\u0430\\u043d\\u043a\\u043e\\u043c\\u0430\\u0442\\u043e\\u0432 \\u0441 \\u0444\\u0443\\u043d\\u043a\\u0446\\u0438\\u0435\\u0439 \\u043f\\u0440\\u0438\\u0435\\u043c\\u0430 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 \\u0438 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0442\\u0435\\u0440\\u043c\\u0438\\u043d\\u0430\\u043b\\u043e\\u0432 \\u0411\\u0430\\u043d\\u043a\\u0430 \\u0440\\u0430\\u0431\\u043e\\u0442\\u0430\\u044e\\u0442 \\u043a\\u0440\\u0443\\u0433\\u043b\\u043e\\u0441\\u0443\\u0442\\u043e\\u0447\\u043d\\u043e, \\u0432\\u043d\\u0435\\u0441\\u0442\\u0438 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436 \\u043c\\u043e\\u0436\\u043d\\u043e \\u0432 \\u043b\\u044e\\u0431\\u043e\\u0435 \\u0432\\u0440\\u0435\\u043c\\u044f&lt;\\/li&gt;&lt;li&gt;&lt;a href=\\"\\/distantsionnoe-obsluzhivanie\\"&gt;\\u041a\\u0440\\u0430\\u0442\\u0447\\u0430\\u0439\\u0448\\u0438\\u0435 \\u0441\\u0440\\u043e\\u043a\\u0438&lt;\\/a&gt; \\u0437\\u0430\\u0447\\u0438\\u0441\\u043b\\u0435\\u043d\\u0438\\u044f \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0435\\u0439&lt;\\/li&gt;&lt;\\/ul&gt;"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199b988-f858-728e-b0fe-67ce068f096a',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => 'mt-0',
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
                    'content' => null,
                ],
            ],
        ];
    }
};
