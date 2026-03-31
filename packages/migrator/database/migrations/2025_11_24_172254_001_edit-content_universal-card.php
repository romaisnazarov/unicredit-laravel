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
                    'id' => '0197f448-7db7-72c6-943e-47298589f9d4',
                    'active' => true,
                    'sort' => 10,
                    'icon' => null,
                    'universal_card_section_category_id' => '0197f447-4626-73fc-826c-cbc558c268eb',
                ],
                1 => [
                    'id' => '0197f456-aff2-731a-999d-8038b7e410c7',
                    'active' => true,
                    'sort' => 40,
                    'icon' => null,
                    'universal_card_section_category_id' => '0197f447-4626-73fc-826c-cbc558c268eb',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 137,
                    'title' => 'Обновление данных',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'link' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/obnovlenie-dannyh',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0197f456-aff2-731a-999d-8038b7e410c7',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 332,
                    'title' => 'Расчетный счет',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'link' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0197f448-7db7-72c6-943e-47298589f9d4',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
