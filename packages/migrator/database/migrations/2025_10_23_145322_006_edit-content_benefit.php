<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\BenefitMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\BenefitMigration::class)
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
                    'id' => '9e43994a-4988-4798-8e8c-4afa69a04ef1',
                    'active' => true,
                ],
                1 => [
                    'id' => '9e3d8684-ce20-4783-959d-55aa7f94acf3',
                    'active' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Three reasons to take out a car loan',
                    'description' => '<p class="text-body">Are you going to buy a car? We will give you not one, but three answers to the question of why it is better to take out a car loan than to postpone buying a car or borrow cash:</p>',
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => [
                        1 => [
                            'icon' => null,
                            'name' => 'Costs are reduced',
                            'text' => 'with the help of targeted car loan programs',
                        ],
                        2 => [
                            'icon' => null,
                            'name' => 'The cost is fixed and does not depend on price increases',
                            'text' => 'when buying a car with a car loan',
                        ],
                        3 => [
                            'icon' => null,
                            'name' => 'Insurance of the purchased car',
                            'text' => 'minimizes your financial risks when getting a loan',
                        ],
                    ],
                    'benefit_id' => '9e3d8684-ce20-4783-959d-55aa7f94acf3',
                    'locale' => 'en',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
                1 => [
                    'title' => 'General Licence<br> No. 1 of the Bank of Russia',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => null,
                    'benefit_id' => '9e43994a-4988-4798-8e8c-4afa69a04ef1',
                    'locale' => 'en',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => true,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
                2 => [
                    'title' => 'Три причины взять автокредит',
                    'description' => '<p class="text-body">Собираетесь купить автомобиль? Мы&nbsp;дадим вам&nbsp;не&nbsp;один, а&nbsp;целых три&nbsp;ответа на&nbsp;вопрос о&nbsp;том, почему лучше взять автокредит, чем&nbsp;откладывать покупку машины или&nbsp;занимать наличные:</p>',
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => [
                        1 => [
                            'icon' => 'svg-one',
                            'name' => 'Затраты сокращаются',
                            'text' => 'при помощи целевых программ автокредитования',
                        ],
                        2 => [
                            'icon' => 'svg-two',
                            'name' => 'Стоимость фиксируется и не зависит от роста цен',
                            'text' => 'при покупке машины с помощью кредита на авто',
                        ],
                        3 => [
                            'icon' => 'svg-three',
                            'name' => 'Страхование приобретаемого автомобиля',
                            'text' => 'минимизирует ваши финансовые риски при получении кредита',
                        ],
                    ],
                    'benefit_id' => '9e3d8684-ce20-4783-959d-55aa7f94acf3',
                    'locale' => 'ru',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'numbered',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
                3 => [
                    'title' => 'Генеральная лицензия<br> № 1 Банка России',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => [
                        1 => [
                            'icon' => 'svg-team',
                            'name' => null,
                            'text' => 'Основан в Москве в 1989 г.<br> как Международный Московский Банк, переименован в ЮниКредит Банк в 2007 г.',
                        ],
                        2 => [
                            'icon' => 'svg-abroad',
                            'name' => null,
                            'text' => 'Входит в список системно значимых банков России',
                        ],
                        3 => [
                            'icon' => 'svg-challenge',
                            'name' => null,
                            'text' => 'Первый банк с привлечением иностранного капитала в России',
                        ],
                        4 => [
                            'icon' => 'svg-bank',
                            'name' => null,
                            'text' => '100% акций принадлежит Группе UniCredit (UniCredit S.p.A.)',
                        ],
                    ],
                    'benefit_id' => '9e43994a-4988-4798-8e8c-4afa69a04ef1',
                    'locale' => 'ru',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => true,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/09/16/e1ddcfef81ca2f699f18bab1ad30daa274afc894.webp',
                    'key' => 'translation|en|9e3d8684-ce20-4783-959d-55aa7f94acf3',
                    'original_name' => 'card-long-autocredit-xxl.webp',
                    'group' => 'benefit_xxl',
                ],
                1 => [
                    'path' => '2025/09/16/ea00f1991071bd36d87c0c7884ec88cd19775d39.webp',
                    'key' => 'translation|en|9e3d8684-ce20-4783-959d-55aa7f94acf3',
                    'original_name' => 'card-long-autocredit-lg.webp',
                    'group' => 'benefit_lg',
                ],
                2 => [
                    'path' => '2025/09/16/3e3647092919af20e8a519b64cbcc091ed8d2b6f.webp',
                    'key' => 'translation|en|9e3d8684-ce20-4783-959d-55aa7f94acf3',
                    'original_name' => 'card-long-autocredit-xs.webp',
                    'group' => 'benefit_xs',
                ],
                3 => [
                    'path' => '2025/09/16/22cd44177749b2d7305e162a5a0c5104d40ba3aa.webp',
                    'key' => 'translation|en|9e43994a-4988-4798-8e8c-4afa69a04ef1',
                    'original_name' => 'office-workers-lg.webp',
                    'group' => 'benefit_lg',
                ],
                4 => [
                    'path' => '2025/09/16/a54c65b64ecdbe895d9fc3190ff2685370693870.webp',
                    'key' => 'translation|en|9e43994a-4988-4798-8e8c-4afa69a04ef1',
                    'original_name' => 'office-workers-xxl.webp',
                    'group' => 'benefit_xxl',
                ],
                5 => [
                    'path' => '2025/09/16/1ef3c944b2e657cf4415330154d44ec7265b598e.webp',
                    'key' => 'translation|en|9e43994a-4988-4798-8e8c-4afa69a04ef1',
                    'original_name' => 'office-workers-xs.webp',
                    'group' => 'benefit_xs',
                ],
                6 => [
                    'path' => '2025/09/16/e1ddcfef81ca2f699f18bab1ad30daa274afc894.webp',
                    'key' => 'translation|ru|9e3d8684-ce20-4783-959d-55aa7f94acf3',
                    'original_name' => 'card-long-autocredit-xxl.webp',
                    'group' => 'benefit_xxl',
                ],
                7 => [
                    'path' => '2025/09/16/ea00f1991071bd36d87c0c7884ec88cd19775d39.webp',
                    'key' => 'translation|ru|9e3d8684-ce20-4783-959d-55aa7f94acf3',
                    'original_name' => 'card-long-autocredit-lg.webp',
                    'group' => 'benefit_lg',
                ],
                8 => [
                    'path' => '2025/09/16/3e3647092919af20e8a519b64cbcc091ed8d2b6f.webp',
                    'key' => 'translation|ru|9e3d8684-ce20-4783-959d-55aa7f94acf3',
                    'original_name' => 'card-long-autocredit-xs.webp',
                    'group' => 'benefit_xs',
                ],
                9 => [
                    'path' => '2025/09/16/22cd44177749b2d7305e162a5a0c5104d40ba3aa.webp',
                    'key' => 'translation|ru|9e43994a-4988-4798-8e8c-4afa69a04ef1',
                    'original_name' => 'office-workers-lg.webp',
                    'group' => 'benefit_lg',
                ],
                10 => [
                    'path' => '2025/09/16/a54c65b64ecdbe895d9fc3190ff2685370693870.webp',
                    'key' => 'translation|ru|9e43994a-4988-4798-8e8c-4afa69a04ef1',
                    'original_name' => 'office-workers-xxl.webp',
                    'group' => 'benefit_xxl',
                ],
                11 => [
                    'path' => '2025/09/16/1ef3c944b2e657cf4415330154d44ec7265b598e.webp',
                    'key' => 'translation|ru|9e43994a-4988-4798-8e8c-4afa69a04ef1',
                    'original_name' => 'office-workers-xs.webp',
                    'group' => 'benefit_xs',
                ],
            ],
        ];
    }
};
