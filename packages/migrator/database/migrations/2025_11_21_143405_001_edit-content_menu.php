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
                    'id' => '9e11a7d4-e5b6-48e0-bded-32d0d5e8180e',
                    'active' => true,
                    'sort' => 530,
                    'url' => '/vklady-i-investitsii/investitsionye-fondy',
                    'menu_type_id' => '9e11a561-c237-495c-82b0-c0fb38b6529a',
                    'parent_id' => '9e11a713-3b08-47b3-bbaa-0ecf520fff2d',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '9e11a7bb-d6f3-43f9-ae74-b1b5fe4971c6',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/vklady-i-investitsii/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent',
                    'menu_type_id' => '9e11a561-c237-495c-82b0-c0fb38b6529a',
                    'parent_id' => '9e11a713-3b08-47b3-bbaa-0ecf520fff2d',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '9e11a838-d6d3-45bb-8efe-37e7045e4aee',
                    'active' => true,
                    'sort' => 500,
                    'url' => '/zaemschikam/ipoteka',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'parent_id' => '9e11a818-20a2-413b-baa8-b991942acb69',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Вклады',
                    'locale' => 'ru',
                    'menu_id' => '9e11a7bb-d6f3-43f9-ae74-b1b5fe4971c6',
                ],
                1 => [
                    'title' => 'Паевые инвестиционные фонды',
                    'locale' => 'ru',
                    'menu_id' => '9e11a7d4-e5b6-48e0-bded-32d0d5e8180e',
                ],
                2 => [
                    'title' => 'Ипотека',
                    'locale' => 'ru',
                    'menu_id' => '9e11a838-d6d3-45bb-8efe-37e7045e4aee',
                ],
                3 => [
                    'title' => 'Deposits',
                    'locale' => 'en',
                    'menu_id' => '9e11a7bb-d6f3-43f9-ae74-b1b5fe4971c6',
                ],
                4 => [
                    'title' => 'Mutual funds',
                    'locale' => 'en',
                    'menu_id' => '9e11a7d4-e5b6-48e0-bded-32d0d5e8180e',
                ],
                5 => [
                    'title' => 'Mortgage',
                    'locale' => 'en',
                    'menu_id' => '9e11a838-d6d3-45bb-8efe-37e7045e4aee',
                ],
            ],
        ];
    }
};
