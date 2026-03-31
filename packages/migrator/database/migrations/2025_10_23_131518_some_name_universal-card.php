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
                    'id' => '0197f467-d94b-707f-9434-6fd71409e7ae',
                    'active' => true,
                    'sort' => 70,
                    'icon' => 'svg-promo',
                    'universal_card_section_category_id' => '0197f447-4626-73fc-826c-cbc558c268eb',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 328,
                    'title' => 'Тарифы',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'link' => '/content/dam/cee2020-pws-ru/sme/files/tariff_business_part2_for_sme.pdf',
                            'target_blank' => '1',
                        ],
                    ],
                    'universal_card_id' => '0197f467-d94b-707f-9434-6fd71409e7ae',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
