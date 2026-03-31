<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\FaqMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\FaqMigration::class)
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
                    'id' => '019a09fd-f040-7164-9286-4408b71385c8',
                    'active' => true,
                    'sort' => 3,
                    'faq_group_id' => '019a09f1-e2e7-7145-85dd-2fc9ff37e770',
                    'created_at' => '2025-12-27T12:20:37.000000Z',
                    'updated_at' => '2026-01-15T11:51:00.000000Z',
                ],
                1 => [
                    'id' => '019a09fa-4f09-7379-813f-a41ed7fd2676',
                    'active' => true,
                    'sort' => 2,
                    'faq_group_id' => '019a09f1-e2e7-7145-85dd-2fc9ff37e770',
                    'created_at' => '2025-12-27T12:20:37.000000Z',
                    'updated_at' => '2026-01-15T11:55:35.000000Z',
                ],
                2 => [
                    'id' => '019a09f1-ef73-71da-b379-a4ebe218bcd5',
                    'active' => true,
                    'sort' => 1,
                    'faq_group_id' => '019a09f1-e2e7-7145-85dd-2fc9ff37e770',
                    'created_at' => '2025-12-27T12:20:37.000000Z',
                    'updated_at' => '2026-01-15T12:29:45.000000Z',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Как подключиться?',
                    'content' => null,
                    'faq_id' => '019a09f1-ef73-71da-b379-a4ebe218bcd5',
                    'locale' => 'en',
                ],
                1 => [
                    'title' => 'Документация при заключении договора на Business.Online в рамках ДКО',
                    'content' => null,
                    'faq_id' => '019a09fa-4f09-7379-813f-a41ed7fd2676',
                    'locale' => 'en',
                ],
                2 => [
                    'title' => 'Документы',
                    'content' => null,
                    'faq_id' => '019a09fd-f040-7164-9286-4408b71385c8',
                    'locale' => 'en',
                ],
                3 => [
                    'title' => 'Как подключиться?',
                    'content' => '{"time":1768480184581,"blocks":[{"id":"BoUW2PvwyZ","type":"paragraph","data":{"text":"Если вы&nbsp;еще не&nbsp;используете продукты дистанционного обслуживания банка, для подключения к&nbsp;системе <b>Business.Online</b> выполните следующие действия:"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"Qs495QKbDZ","type":"list","data":{"style":"ordered","meta":{"counterType":"numeric"},"items":[{"content":"Оформите договор на подключение к системе.","meta":{},"items":[{"content":"\\nЗагрузите и&nbsp;заполните: <a href=\\"/documents/ucb_dbo_agreement__WithAcc.docx\\" target=\\"_blank\\">Договор об&nbsp;электронном документообороте с&nbsp;использованием системы «Business.Online»</a>&nbsp;/ <a href=\\"/documents/ucb_dbo_agreement__NoAcc.docx\\" target=\\"_blank\\">версия для клиентов, не&nbsp;имеющих расчетных счетов в&nbsp;Банке</a>.\\n\\n","meta":{},"items":[]},{"content":"\\nЗагрузите и&nbsp;заполните: <a href=\\"/documents/ucb_authorized_persons__WithAcc.docx\\" target=\\"_blank\\">Список лиц, уполномоченных на&nbsp;использование системы «Business.Online»</a> (Приложение №&nbsp;2&nbsp;к <a href=\\"/documents/ucb_businessonline_rules__WithAcc.docx\\" target=\\"_blank\\">Правилам электронного документооборота с&nbsp;использованием системы «Business.Online»</a>)&nbsp;/ версия <a href=\\"/documents/ucb_authorized_persons__NoAcc.docx\\" target=\\"_blank\\">СУЛ</a> и&nbsp;<a href=\\"/documents/ucb_businessonline_rules__NoAcc.docx\\" target=\\"_blank\\">Правил</a> для клиентов, не&nbsp;имеющих расчетных счетов в&nbsp;Банке.<br>\\n<br>\\nВ&nbsp;первой таблице укажите лиц, которым должно быть предоставлено право \\nподписи документов. Во&nbsp;второй таблице укажите лиц, которые будут \\nработать с&nbsp;системой, но&nbsp;не&nbsp;будут подписывать документы. Обязательно \\nукажите для каждого пользователя e-mail и&nbsp;номер мобильного телефона. Эти\\n данные будут использоваться для отправки логина и&nbsp;пароля на&nbsp;вход \\nв&nbsp;Систему.<br>\\n<br>\\n<a href=\\"/documents/ucb_authorized_persons_instruction.docx\\" target=\\"_blank\\">Инструкция по&nbsp;заполнению Списка уполномоченных лиц.</a><br>\\n<br>\\n<b>Совет:</b> вы&nbsp;можете добавить графы в&nbsp;секции, если их&nbsp;не&nbsp;хватает.","meta":{},"items":[]},{"content":"\\nВ&nbsp;дополнение, для повышения безопасности рекомендуем оформить <a href=\\"/documents/ucb_appl_ip_mac_limit.pdf\\" target=\\"_blank\\">Заявку на&nbsp;ограничение по&nbsp;IP/MAC адресам</a> (Приложение № 5&nbsp;к <a href=\\"/documents/ucb_businessonline_rules__WithAcc.docx\\" target=\\"_blank\\">Правилам электронного документооборота с&nbsp;использованием системы «Business.Online»</a>)&nbsp;/ версия и&nbsp;<a href=\\"/documents/ucb_businessonline_rules__NoAcc.docx\\" target=\\"_blank\\">Правил</a> для клиентов, не&nbsp;имеющих расчетных счетов в&nbsp;Банке.<br>\\n<br>\\n<b>Пояснение:</b> Если вы&nbsp;оформите это заявление, система будет допускать вход только с&nbsp;тех IP/MAC адресов, которые вы&nbsp;указали.","meta":{},"items":[]}]},{"content":"\\n\\nРаспечатайте договор (2 экземпляра) и Список уполномоченных лиц (1 экземпляр), подпишите и предоставьте оригиналы документов в офис обслуживания.","meta":{},"items":[]},{"content":"Получите в банке защищенные носители (ruToken) для хранения Ключей ЭП на всех пользователей с правом подписи документов.","meta":{},"items":[]}]},"tunes":{"anchorTune":{"id":null}}},{"id":"JK1MjAuRKb","type":"paragraph","data":{"text":"В&nbsp;течение семи дней банк произведет подключение к&nbsp;системе. Всем \\nпользователям на&nbsp;указанные в&nbsp;договоре e-mail будет отправлены их&nbsp;логины,\\n на&nbsp;указанные номера мобильных телефонов будет отправлен SMS с&nbsp;паролем \\nна&nbsp;первый вход в&nbsp;систему."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"Gn-9aXDPbz","type":"paragraph","data":{"text":"Если у&nbsp;вас возникнут вопросы, пожалуйста, обращайтесь в&nbsp;информационный центр для юридических лиц: <a href=\\"tel:88007002572\\">8&nbsp;800&nbsp;700&nbsp;25&nbsp;72</a>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    'faq_id' => '019a09f1-ef73-71da-b379-a4ebe218bcd5',
                    'locale' => 'ru',
                ],
                4 => [
                    'title' => 'Документы',
                    'content' => '{"time":1768477857839,"blocks":[{"id":"-vWKYA8GTO","type":"paragraph","data":{"text":"<a href=\\"/documents/Pravila_Business.Online_with_account.pdf\\" target=\\"_blank\\">Инструкция по заполнению Списка уполномоченных лиц&nbsp;</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"u5wRf2aIF8","type":"paragraph","data":{"text":"<a href=\\"/documents/Usloviya_ispolzovaniya_elektronnogo_dokumentooborota.pdf\\" target=\\"_blank\\">Условия использования электронного документооборота</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"O7PaEMuwwH","type":"paragraph","data":{"text":"Для клиентов, имеющих расчетные счета в Банке"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"0_H7EaLR75","type":"paragraph","data":{"text":"<a href=\\"/documents/Dogovor_Business.Online_with_account.pdf\\" target=\\"_blank\\">Договор об электронном документообороте с использованием системы «Business.Online»</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"XrzBZwMjlA","type":"paragraph","data":{"text":"<a href=\\"/documents/ucb_authorized_persons__WithAcc.docx\\" target=\\"_blank\\">Список лиц, уполномоченных на использование системы «Business.Online»</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"H6swkiRf-0","type":"paragraph","data":{"text":"<a href=\\"/documents/Pravila_Business.Online_with_account.pdf\\" target=\\"_blank\\">Правила электронного документооборота с использованием системы «Business.Online»</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"Qnq_a0SbKZ","type":"paragraph","data":{"text":"Для клиентов, не имеющих расчетных счетов в Банке"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"r1y__q_VL2","type":"paragraph","data":{"text":"<a href=\\"/documents/Dogovor_Business.Online_Noacc.pdf\\" target=\\"_blank\\">Договор об электронном документообороте с использованием системы «Business.Online» (без счета)</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"ptvSysKvyu","type":"paragraph","data":{"text":"<a href=\\"/documents/ucb_authorized_persons__NoAcc.docx\\" target=\\"_blank\\">Список лиц, уполномоченных на использование системы «Business.Online» (без счета)</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"9BwswpwhZX","type":"paragraph","data":{"text":"<a href=\\"/documents/Pravila_Business.Online_Noacc.pdf\\" target=\\"_blank\\">Правила электронного документооборота с использованием системы «Business.Online» (без счета)</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    'faq_id' => '019a09fd-f040-7164-9286-4408b71385c8',
                    'locale' => 'ru',
                ],
                5 => [
                    'title' => 'Документация при заключении договора на Business.Online в рамках ДКО',
                    'content' => '{"time":1768478133324,"blocks":[{"id":"Ovm6IRvRUQ","type":"paragraph","data":{"text":"<a href=\\"/documents/zaiavlenie_oferta_k_usloviyam_dko.pdf\\" target=\\"_blank\\">Заявление-оферта на присоединение к «Условиям комплексного банковского обслуживания юридических лиц, индивидуальных предпринимателей и лиц, занимающихся частной практикой в АО ЮниКредит Банк»</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"ceA2skUNu-","type":"paragraph","data":{"text":"<a href=\\"/documents/ucb_appl_SUL_regdata.pdf\\" target=\\"_blank\\">Заявка на изменение СУЛ/регистрационных данных лиц, уполномоченных на использование системы</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"pQioUmF0kz","type":"paragraph","data":{"text":"<a href=\\"/documents/ucb_appl_ip_mac_limit.pdf\\" target=\\"_blank\\">Заявка на ограничение по IP/MAC адресам</a>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    'faq_id' => '019a09fa-4f09-7379-813f-a41ed7fd2676',
                    'locale' => 'ru',
                ],
            ],
        ];
    }
};
