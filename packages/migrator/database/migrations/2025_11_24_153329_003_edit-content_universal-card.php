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
                    'id' => '0199b971-e322-7001-86c7-9bc688fcd96f',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '0199b971-e2fc-7329-be6d-24b70b907bfa',
                ],
                1 => [
                    'id' => '0199bdd4-e3d4-73c0-b1e7-4c2a6faccbf5',
                    'active' => true,
                    'sort' => 0,
                    'icon' => null,
                    'universal_card_section_category_id' => '0199bdd4-e3cc-73c9-904c-98ccc1c7a55d',
                ],
                2 => [
                    'id' => '0199b97a-df87-71d9-a7b9-0684e558fb19',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '0199b97a-df7d-7179-90a5-7ecd0072144a',
                ],
                3 => [
                    'id' => '0199bedb-6515-72ca-b0a6-72db88527f5e',
                    'active' => true,
                    'sort' => 0,
                    'icon' => null,
                    'universal_card_section_category_id' => '0199bed9-a929-7321-a354-e7dc14253d33',
                ],
                4 => [
                    'id' => '0199bdd4-e3e4-7214-901e-74a8048316f2',
                    'active' => true,
                    'sort' => 0,
                    'icon' => null,
                    'universal_card_section_category_id' => '0199bdd4-e3cc-73c9-904c-98ccc1c7a55d',
                ],
                5 => [
                    'id' => '0199bdc0-475d-72b9-9429-4804adf08fbb',
                    'active' => true,
                    'sort' => 30,
                    'icon' => null,
                    'universal_card_section_category_id' => '0199bdc0-4739-71d3-a97f-b3331f9fefba',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 572,
                    'title' => 'Бесплатные переводы',
                    'description' => 'Переводите деньги на другие карты по номеру телефона по Системе быстрых платежей',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать подробнее',
                            'link' => '/onlayn-bank/distantsionnoe-obsluzhivanie?tab=aefa09c0',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0199bdd4-e3d4-73c0-b1e7-4c2a6faccbf5',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 573,
                    'title' => 'Снятие без комиссии',
                    'description' => 'В банкоматах ЮниКредит Банка, банков-партнеров и 2 раза в месяц — в любых банкоматах в России',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Посмотреть партнеров',
                            'link' => '/onlayn-bank/distantsionnoe-obsluzhivanie?tab=ae62097e',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0199bdd4-e3e4-7214-901e-74a8048316f2',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                2 => [
                    'id' => 514,
                    'title' => 'Почтой России',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'подробнее',
                            'link' => '/o-nas/upravlenie/rekvizity',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0199bdc0-475d-72b9-9429-4804adf08fbb',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                3 => [
                    'id' => 479,
                    'title' => 'Реструктуризация',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'потребительского кредита',
                            'link' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/restrukturizatsiya-kredita',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0199b97a-df87-71d9-a7b9-0684e558fb19',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                4 => [
                    'id' => 504,
                    'title' => 'Реструктуризация',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'автокредита',
                            'link' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/restrukturizatsiya-kredita',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0199b971-e322-7001-86c7-9bc688fcd96f',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                5 => [
                    'id' => 659,
                    'title' => 'Безопасность сбережений',
                    'description' => 'Все банковские вклады от ЮниКредит Банка включены в систему обязательного страхования вкладов.
Финансовая защита размещенных средств распространяется на депозитные продукты для физических лиц и на счета индивидуальных предпринимателей. Лимит гарантированного возмещения в 1 400 000 рублей применяется с учетом начисленных процентов по вкладу.
Если банк надежный, то о получении страхового возмещения не придется задумываться вовсе.
ЮниКредит Банк является одним из крупнейших российских банков. Сохранность ваших средств гарантирует не только участие в системе страхования вкладов, но и более чем 35-летний опыт работы на российском рынке.
Создание <a href="/vklady-i-investitsii/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent/deposits-insurance">системы обязательного страхования банковских вкладов</a> населения является специальной государственной программой, реализуемой в соответствии с Федеральным законом «О страховании вкладов физических лиц в банках Российской Федерации».',
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'link' => '/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent/deposits-insurance',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0199bedb-6515-72ca-b0a6-72db88527f5e',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
