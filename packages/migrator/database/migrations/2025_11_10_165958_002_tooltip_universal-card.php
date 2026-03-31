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
                    'id' => '0199b96f-cb12-7372-9d4a-fd5301accfd1',
                    'active' => true,
                    'sort' => 20,
                    'icon' => 'svg-badge',
                    'universal_card_section_category_id' => '0199b96f-caf5-71ce-82cb-01eb00aec83d',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 456,
                    'title' => 'Personal characteristics',
                    'description' => 'We offer car loans to individuals who have:',
                    'description_list' => [
                        1 => [
                            'text' => 'Russian citizenship;',
                        ],
                        2 => [
                            'text' => 'permanent registration in the region of the bank\'s branches <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class="text-body mr-30">*Except for the following regions Republic of Crimea, Karachay-Cherkessia, Chechnya, Dagestan, Kabardino-Balkaria, Ingushetia, North Ossetia.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339" aria-expanded="false"></i></span>',
                        ],
                    ],
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cb12-7372-9d4a-fd5301accfd1',
                    'locale' => 'en',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 455,
                    'title' => 'Личные характеристики',
                    'description' => 'Мы предлагаем автокредиты физическим лицам, которые имеют:',
                    'description_list' => [
                        1 => [
                            'text' => 'российское гражданство;',
                        ],
                        2 => [
                            'text' => 'постоянную регистрацию в&nbsp;регионе присутствия отделений <nobr>банка <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>*Кроме следующих регионов: Республика Крым, Карачаево-Черкесия, Чечня, Дагестан, Кабардино-Балкария, Ингушетия, Северная Осетия.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span></nobr>',
                        ],
                    ],
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cb12-7372-9d4a-fd5301accfd1',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
