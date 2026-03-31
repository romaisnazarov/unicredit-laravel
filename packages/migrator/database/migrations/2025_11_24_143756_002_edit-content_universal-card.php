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
                    'id' => '9e3dbf02-f0e5-4352-9484-941176b7cf6b',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '9e3dbe7c-d9fc-4aa4-bc45-eee1b22a7531',
                ],
                1 => [
                    'id' => '9e3dbf4a-f73f-4efa-b699-c8fd8a758e53',
                    'active' => true,
                    'sort' => 30,
                    'icon' => null,
                    'universal_card_section_category_id' => '9e3dbe7c-d9fc-4aa4-bc45-eee1b22a7531',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 40,
                    'title' => 'В интернет-банке',
                    'description' => '<a href="https://enter.unicredit.ru/" target="_blank">Enter.UniCredit</a> — личный кабинет с удобной навигацией',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '9e3dbf02-f0e5-4352-9484-941176b7cf6b',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 41,
                    'title' => 'В приложении',
                    'description' => 'Подключить опцию в <a href="https://app.unicredit.ru/" target="_blank">Mobile.UniCredit</a>  легко и быстро',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '9e3dbf4a-f73f-4efa-b699-c8fd8a758e53',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
