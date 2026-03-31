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
                    'id' => '0199b985-7195-73c3-9015-ca556911708c',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '0199b985-7151-7324-9a9d-c9b8e47ced2e',
                ],
                1 => [
                    'id' => '0199b96f-cc96-73aa-a7dd-31365e6d20c8',
                    'active' => true,
                    'sort' => 2,
                    'icon' => null,
                    'universal_card_section_category_id' => '0199b96f-cc7c-708c-b0ee-ec1505e4ca56',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 154,
                    'title' => 'Insurance companies',
                    'description' => '<a href="#">Insurance companies that meet the Bank\'s requirements</a>',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cc96-73aa-a7dd-31365e6d20c8',
                    'locale' => 'en',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 153,
                    'title' => 'Страховые компании',
                    'description' => '<a href="/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/insurance">Страховые компании, соответствующие требованиям Банка</a>',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '0199b96f-cc96-73aa-a7dd-31365e6d20c8',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                2 => [
                    'id' => 583,
                    'title' => 'Реструктуризация',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'ипотечного кредита',
                            'link' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/restrukturizatsiya-kredita',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0199b985-7195-73c3-9015-ca556911708c',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
