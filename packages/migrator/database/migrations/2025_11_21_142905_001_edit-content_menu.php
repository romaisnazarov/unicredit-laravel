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
                    'id' => '01985669-6e0d-707d-a31f-e5f3822d0aab',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov',
                    'menu_type_id' => '01985667-6d1d-7216-8fda-0a723789c84a',
                    'parent_id' => '01985668-6113-708e-858c-abe05a73a038',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '01985669-a175-73f5-9800-00000692fff0',
                    'active' => true,
                    'sort' => 200,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/kartochnye-resheniya',
                    'menu_type_id' => '01985667-6d1d-7216-8fda-0a723789c84a',
                    'parent_id' => '01985668-6113-708e-858c-abe05a73a038',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '019a9ca5-8c88-7336-87ba-d8acb03eba1d',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/korporativnym-klientam/depozitariy/depozitariy-i-edo-dlya-korporativnyh-klientov',
                    'menu_type_id' => '0198566c-3eb2-73c3-b009-dc6121682890',
                    'parent_id' => '0198566c-8016-71ba-bbc6-49e0085a9ca0',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                3 => [
                    'id' => '0198566d-68d4-7255-8ecb-8f0f99d96fe5',
                    'active' => true,
                    'sort' => 120,
                    'url' => '/korporativnym-klientam/depozity/obligatsii',
                    'menu_type_id' => '0198566c-3eb2-73c3-b009-dc6121682890',
                    'parent_id' => '0198566c-8016-71ba-bbc6-49e0085a9ca0',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                4 => [
                    'id' => '019a9c8a-02ef-7334-9ab9-acaeb228b213',
                    'active' => true,
                    'sort' => 110,
                    'url' => '/korporativnym-klientam/onlayn-obsluzhivanie/distantsionnoe-obsluzhivanie',
                    'menu_type_id' => '01985667-6d1d-7216-8fda-0a723789c84a',
                    'parent_id' => '01985668-6113-708e-858c-abe05a73a038',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                5 => [
                    'id' => '019a9ca1-561a-725c-afbe-258f56eeda7d',
                    'active' => true,
                    'sort' => 100,
                    'url' => '/korporativnym-klientam/depozity/depozity',
                    'menu_type_id' => '0198566c-3eb2-73c3-b009-dc6121682890',
                    'parent_id' => '0198566c-8016-71ba-bbc6-49e0085a9ca0',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                6 => [
                    'id' => '019a9c92-38fb-71a2-bd6c-7afab3338ccc',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/korporativnym-klientam/finansovye-rynki/produkty-i-operatsii-na-finansovyh-rynkah',
                    'menu_type_id' => '01985667-6d1d-7216-8fda-0a723789c84a',
                    'parent_id' => '019a9c8d-15ab-7042-b31c-f19c5396c973',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                7 => [
                    'id' => '0198566a-97c3-71e7-9c89-1776c020a6b2',
                    'active' => true,
                    'sort' => 120,
                    'url' => '/korporativnym-klientam/raschetnyy-biznes/upravlenie-likvidnost-yu',
                    'menu_type_id' => '01985667-6d1d-7216-8fda-0a723789c84a',
                    'parent_id' => '01985668-6113-708e-858c-abe05a73a038',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Расчётно-кассовое обслуживание',
                    'locale' => 'ru',
                    'menu_id' => '01985669-6e0d-707d-a31f-e5f3822d0aab',
                ],
                1 => [
                    'title' => 'Управление ликвидностью',
                    'locale' => 'ru',
                    'menu_id' => '0198566a-97c3-71e7-9c89-1776c020a6b2',
                ],
                2 => [
                    'title' => 'Карточные решения',
                    'locale' => 'ru',
                    'menu_id' => '01985669-a175-73f5-9800-00000692fff0',
                ],
                3 => [
                    'title' => 'Облигации',
                    'locale' => 'ru',
                    'menu_id' => '0198566d-68d4-7255-8ecb-8f0f99d96fe5',
                ],
                4 => [
                    'title' => 'Дистанционное обслуживание',
                    'locale' => 'ru',
                    'menu_id' => '019a9c8a-02ef-7334-9ab9-acaeb228b213',
                ],
                5 => [
                    'title' => 'Финансовые рынки',
                    'locale' => 'ru',
                    'menu_id' => '019a9c92-38fb-71a2-bd6c-7afab3338ccc',
                ],
                6 => [
                    'title' => 'Депозиты и инвестиции',
                    'locale' => 'ru',
                    'menu_id' => '019a9ca1-561a-725c-afbe-258f56eeda7d',
                ],
                7 => [
                    'title' => 'Депозитарий',
                    'locale' => 'ru',
                    'menu_id' => '019a9ca5-8c88-7336-87ba-d8acb03eba1d',
                ],
            ],
        ];
    }
};
