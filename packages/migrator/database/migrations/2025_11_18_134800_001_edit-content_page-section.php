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
                    'id' => '01995d3f-d53e-7039-938a-82df75f8ac44',
                    'active' => true,
                    'sort' => 80,
                    'page_builder_id' => '0197ee3e-ee1a-71e0-8840-1e2c1fd97496',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1756,
                    'title' => 'Обращаем ваше внимание',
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
                        'content' => [
                            1 => [
                                'text' => 'Сроки исполнения переводов за границу могут быть увеличены на стороне зарубежных банков-корреспондентов. Помимо этого существует риск возврата денежных средств иностранным банком-корреспондентом без исполнения. Также просим обратить внимание, что даже в случае возврата средств на счет отправителя комиссия АО ЮниКредит Банк будет списана в полном объеме в соответствии с Тарифами за перевод (<a href=\'/content/dam/cee2020-pws-ru/sme/files/tariff_business_part2_for_sme.pdf\' target=\'_blank\'>Тариф для юридических лиц и индивидуальных предпринимателей</a>), а также возможно списание комиссий иностранными банками, которые также в соответствии с Тарифами Банка (п.3 Общих положений <a href=\'/content/dam/cee2020-pws-ru/sme/files/tariff_business_part2_for_sme.pdf\' target=\'_blank\'>Тарифа для юридических лиц и индивидуальных предпринимателей</a>) подлежат возмещению по их фактической стоимости.',
                                'type' => 'text',
                                'divider' => '0',
                                'class' => null,
                            ],
                        ],
                        'editor' => [
                            'content' => null,
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '01995d3f-d53e-7039-938a-82df75f8ac44',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/18/662314550045b58b6d6f76eef110157de1227257.png',
                    'key' => 'translation|ru|01995d3f-d53e-7039-938a-82df75f8ac44',
                    'original_name' => 'G_Info_rG_64x64.png',
                    'group' => 'first_section_picture_xxl',
                ],
            ],
        ];
    }
};
