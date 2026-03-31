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
                    'id' => '0197c801-9d59-7391-8631-530a34ac1ddc',
                    'active' => true,
                    'sort' => 20,
                    'icon' => null,
                    'universal_card_section_category_id' => '0197c800-ab55-721a-9b4c-7199936bd13b',
                ],
                1 => [
                    'id' => '0197c812-5105-7316-a636-1e7a8ebdc3e1',
                    'active' => true,
                    'sort' => 10,
                    'icon' => null,
                    'universal_card_section_category_id' => '0197c800-ab55-721a-9b4c-7199936bd13b',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 102,
                    'title' => 'Счета 44-ФЗ, 223-ФЗ',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'узнать большe',
                            'link' => '/malomy-biznesy/raschetnyy-schet/spetsial-nye-bankovskie-scheta-dlya-biznesa',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0197c801-9d59-7391-8631-530a34ac1ddc',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
                1 => [
                    'id' => 101,
                    'title' => 'Переводы в рублях и валюте',
                    'description' => null,
                    'description_list' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'узнать большe',
                            'link' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute',
                            'target_blank' => '0',
                        ],
                    ],
                    'universal_card_id' => '0197c812-5105-7316-a636-1e7a8ebdc3e1',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
