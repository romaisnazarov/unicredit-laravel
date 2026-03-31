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
                    'id' => '9e2dac3b-ebdc-495c-a248-6c45fcc4995b',
                    'active' => true,
                    'sort' => 1,
                    'icon' => 'svg-saving-products-rubles',
                    'universal_card_section_category_id' => '9e2dab99-5a99-40f9-b4cf-1e8df7637719',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 1,
                    'title' => 'Безопасность',
                    'description' => 'Хранить средства на счете в Банке безопаснее, чем на дебетовой карте',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '9e2dac3b-ebdc-495c-a248-6c45fcc4995b',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 2,
                    'title' => 'Safety',
                    'description' => 'It is safer to keep funds in a bank account than on a debit card.',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '9e2dac3b-ebdc-495c-a248-6c45fcc4995b',
                    'locale' => 'en',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
