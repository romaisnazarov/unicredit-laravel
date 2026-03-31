<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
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
                    'id' => '0198082a-5a81-72e2-b621-e597821d1310',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                1 => [
                    'id' => '0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                2 => [
                    'id' => '0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Страховой полис',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '0198082a-5a81-72e2-b621-e597821d1310',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Держатели карты имеют возможность за дополнительную плату приобрести полис страховой компании АО СК «Альянс» <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>С 6 августа 2020 года Услуга предоставляется АО СК «Альянс» в соответствии с условиями договоров страхования между АО СК «Альянс» и АО ЮниКредит Банк. Лицензия на осуществление страхования — СИ № 0290, СЛ № 0290. <a href=\'https://www.allianz.ru/ru_RU/shared/about-us.html\' target=\'_blank\' style=\'text-decoration: none;\'>www.allianz.ru</a></p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span> для владельца карты.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                1 => [
                    'title' => 'Страховой полис',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Держатели карты имеют возможность за дополнительную плату приобрести полис страховой компании АО СК «Альянс»<span class="info d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body&quot;&gt;>С 6 августа 2020 года Услуга предоставляется АО СК «Альянс» в соответствии с условиями договоров страхования между АО СК «Альянс» и АО ЮниКредит Банк. Лицензия на осуществление страхования — СИ № 0290, СЛ № 0290. <a href=\'https://www.allianz.ru/ru_RU/shared/about-us.html\' target=\'_blank\' style=\'text-decoration: none;\'>www.allianz.ru</a></p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span> для владельца карты.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                2 => [
                    'title' => 'Страховой полис',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Держатели карты имеют возможность за дополнительную плату приобрести полис страховой компании АО СК «Альянс» <span class="info d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body&quot;&gt;С 6 августа 2020 года Услуга предоставляется АО СК «Альянс» в соответствии с условиями договоров страхования между АО СК «Альянс» и АО ЮниКредит Банк. Лицензия на осуществление страхования — СИ № 0290, СЛ № 0290. <a href=\'https://www.allianz.ru/ru_RU/shared/about-us.html\' target=\'_blank\' style=\'text-decoration: none;\'>www.allianz.ru</a>&lt;/p&gt;&lt;button class=&quot;info__button-close&quot;&gt;&lt;svg&gt;&lt;use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;&gt;&lt;/use&gt;&lt;/svg&gt;&lt;/button&gt;" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span> для владельца карты.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/23/527dde93d237fc0c593f67608a787e8bd545e73c.webp',
                    'key' => 'translation|ru|0198082a-5a81-72e2-b621-e597821d1310',
                    'original_name' => 'card-feature-mmb-insurance-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/10/23/638d7e0dfe735adfe6322200f44ca6d649718ed3.webp',
                    'key' => 'translation|ru|0198082a-5a81-72e2-b621-e597821d1310',
                    'original_name' => 'card-feature-mmb-insurance-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/10/23/50479735fe7e0c6cbe6ae1436e4a6de1203118fc.webp',
                    'key' => 'translation|ru|0198082a-5a81-72e2-b621-e597821d1310',
                    'original_name' => 'card-feature-mmb-insurance-xs.webp',
                    'group' => 'news_xs',
                ],
                3 => [
                    'path' => '2025/10/23/527dde93d237fc0c593f67608a787e8bd545e73c.webp',
                    'key' => 'translation|ru|0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'original_name' => 'card-feature-mmb-insurance-xxl.webp',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/10/23/638d7e0dfe735adfe6322200f44ca6d649718ed3.webp',
                    'key' => 'translation|ru|0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'original_name' => 'card-feature-mmb-insurance-lg.webp',
                    'group' => 'news_lg',
                ],
                5 => [
                    'path' => '2025/10/23/50479735fe7e0c6cbe6ae1436e4a6de1203118fc.webp',
                    'key' => 'translation|ru|0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'original_name' => 'card-feature-mmb-insurance-xs.webp',
                    'group' => 'news_xs',
                ],
                6 => [
                    'path' => '2025/10/23/527dde93d237fc0c593f67608a787e8bd545e73c.webp',
                    'key' => 'translation|ru|0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'original_name' => 'card-feature-mmb-insurance-xxl.webp',
                    'group' => 'news_xxl',
                ],
                7 => [
                    'path' => '2025/10/23/638d7e0dfe735adfe6322200f44ca6d649718ed3.webp',
                    'key' => 'translation|ru|0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'original_name' => 'card-feature-mmb-insurance-lg.webp',
                    'group' => 'news_lg',
                ],
                8 => [
                    'path' => '2025/10/23/50479735fe7e0c6cbe6ae1436e4a6de1203118fc.webp',
                    'key' => 'translation|ru|0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'original_name' => 'card-feature-mmb-insurance-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
