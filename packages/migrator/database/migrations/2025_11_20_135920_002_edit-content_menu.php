<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\MenuMigration::class)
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
            'version' => '0.0.2',
            'items' => [
                0 => [
                    'id' => '0197c7bd-c3a8-719b-8e83-345c8a287615',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'parent_id' => '0197c7bc-fa7b-702f-b53e-79abfb3894ff',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '0197c7bf-09e4-73b8-84e9-29eeddfe1eba',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/malomy-biznesy/produkty-dlya-biznesa/perevody-v-rublyah-i-valyute#a41508c7',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'parent_id' => '0197c7bb-f426-73b9-9853-d21dcef2b051',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
                2 => [
                    'id' => '0197c7be-6217-714a-b91e-e01a34f6e13a',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/malomy-biznesy/raschetnyy-schet/spetsial-nye-bankovskie-scheta-dlya-biznesa',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'parent_id' => '0197c7bd-60da-70ee-84b7-b8ad41e8b85a',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                3 => [
                    'id' => '0197c7bd-9adf-70b5-8eb0-3f36f92fedbb',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/otkrytie-scheta',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'parent_id' => '0197c7bc-fa7b-702f-b53e-79abfb3894ff',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                4 => [
                    'id' => '0197c7bc-fa7b-702f-b53e-79abfb3894ff',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'parent_id' => '0197c7bb-b7bd-70f6-8db0-e092199c6559',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Открытие счета',
                    'locale' => 'ru',
                    'menu_id' => '0197c7bd-9adf-70b5-8eb0-3f36f92fedbb',
                ],
                1 => [
                    'title' => 'Переводы в рублях и валюте',
                    'locale' => 'ru',
                    'menu_id' => '0197c7bd-c3a8-719b-8e83-345c8a287615',
                ],
                2 => [
                    'title' => 'Расчетно-кассовое обслуживание',
                    'locale' => 'ru',
                    'menu_id' => '0197c7bc-fa7b-702f-b53e-79abfb3894ff',
                ],
                3 => [
                    'title' => 'Счета 44-ФЗ, 223-ФЗ',
                    'locale' => 'ru',
                    'menu_id' => '0197c7be-6217-714a-b91e-e01a34f6e13a',
                ],
                4 => [
                    'title' => 'Система быстрых платежей',
                    'locale' => 'ru',
                    'menu_id' => '0197c7bf-09e4-73b8-84e9-29eeddfe1eba',
                ],
            ],
        ];
    }
};
