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
                    'id' => '019a355d-8133-723b-87e5-df8201db4974',
                    'active' => true,
                    'sort' => 10,
                    'icon' => 'arrow-right',
                    'universal_card_section_category_id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                ],
                1 => [
                    'id' => '019a355d-b472-70a5-b958-27066ff9bf34',
                    'active' => true,
                    'sort' => 20,
                    'icon' => 'arrow-right',
                    'universal_card_section_category_id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                ],
                2 => [
                    'id' => '019a355d-de09-73b7-acfa-36baaf0c1325',
                    'active' => true,
                    'sort' => 30,
                    'icon' => 'arrow-right',
                    'universal_card_section_category_id' => '019a355d-156b-73b3-8c46-4a73768eddb7',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 667,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a355d-8133-723b-87e5-df8201db4974',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 668,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a355d-b472-70a5-b958-27066ff9bf34',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                2 => [
                    'id' => 669,
                    'title' => 'Title',
                    'description' => 'Text',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '019a355d-de09-73b7-acfa-36baaf0c1325',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
