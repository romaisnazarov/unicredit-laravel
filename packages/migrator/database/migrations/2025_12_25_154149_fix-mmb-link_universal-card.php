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
                            'link' => '/malomy-biznesy/raschetnyy-schet/obnovlenie-dannyh',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0197f456-aff2-731a-999d-8038b7e410c7',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
