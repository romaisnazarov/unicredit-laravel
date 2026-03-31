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
                    'id' => '9e218b34-99a6-4546-b517-6009bfb5e2e9',
                    'active' => true,
                    'sort' => 100,
                    'url' => 'https://www.unicreditgroup.eu/en/unicredit-at-a-glance/our-identity.html?topmenu=INT-TM_ABO1_en053',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '9e218bba-e18e-43d7-a0a8-583b8905c826',
                    'active' => true,
                    'sort' => 600,
                    'url' => 'https://www.unicreditgroup.eu/en/careers.html',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '9e218bd4-1e28-4935-b36a-f5a9d1a8ecf6',
                    'active' => true,
                    'sort' => 700,
                    'url' => 'https://www.unicreditgroup.eu/en/press-media.html',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                3 => [
                    'id' => '9e218b6a-8b89-4da1-9d13-ea033d9ac3d3',
                    'active' => false,
                    'sort' => 300,
                    'url' => 'https://www.unicreditgroup.eu/en/investors.html',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                4 => [
                    'id' => '9e218b4e-e90d-4bc7-a7a4-ba0fadb7cb86',
                    'active' => true,
                    'sort' => 200,
                    'url' => 'https://www.unicreditgroup.eu/en/worldwide/our-worldwide-presence.html',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                5 => [
                    'id' => '9e218b89-5717-473f-9c64-c94a0888f488',
                    'active' => true,
                    'sort' => 400,
                    'url' => 'https://www.unicreditgroup.eu/en/esg-and-sustainability.html',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                6 => [
                    'id' => '9e218b9f-72d0-494a-8c7a-7094a2d68fa3',
                    'active' => true,
                    'sort' => 500,
                    'url' => 'https://www.unicreditgroup.eu/en/governance.html',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'parent_id' => null,
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Международное присутствие',
                    'locale' => 'ru',
                    'menu_id' => '9e218b4e-e90d-4bc7-a7a4-ba0fadb7cb86',
                ],
                1 => [
                    'title' => 'Устойчивое развитие',
                    'locale' => 'ru',
                    'menu_id' => '9e218b89-5717-473f-9c64-c94a0888f488',
                ],
                2 => [
                    'title' => 'Инвесторам',
                    'locale' => 'ru',
                    'menu_id' => '9e218b6a-8b89-4da1-9d13-ea033d9ac3d3',
                ],
                3 => [
                    'title' => 'Управление',
                    'locale' => 'ru',
                    'menu_id' => '9e218b9f-72d0-494a-8c7a-7094a2d68fa3',
                ],
                4 => [
                    'title' => 'Карьера',
                    'locale' => 'ru',
                    'menu_id' => '9e218bba-e18e-43d7-a0a8-583b8905c826',
                ],
                5 => [
                    'title' => 'Пресса и медиа',
                    'locale' => 'ru',
                    'menu_id' => '9e218bd4-1e28-4935-b36a-f5a9d1a8ecf6',
                ],
                6 => [
                    'title' => 'Культура, Цель и Ценности',
                    'locale' => 'ru',
                    'menu_id' => '9e218b34-99a6-4546-b517-6009bfb5e2e9',
                ],
            ],
        ];
    }
};
