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
                    'id' => '0199bedb-6515-72ca-b0a6-72db88527f5e',
                    'active' => true,
                    'sort' => 0,
                    'icon' => null,
                    'universal_card_section_category_id' => '0199bed9-a929-7321-a354-e7dc14253d33',
                ],
            ],
            'translations' => [
                0 => [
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
                            'link' => '/vklady-i-investitsii/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent/deposits-insurance',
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
