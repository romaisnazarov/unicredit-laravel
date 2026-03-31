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
                    'id' => '9e11a92b-d70e-4c20-8d25-b8dc725030ab',
                    'active' => true,
                    'sort' => 510,
                    'url' => '/perevody/raschetno-kassovoe-obsluzhivanie-rko-dlya-fizicheskih-lits',
                    'menu_type_id' => '9e11a595-b342-40af-91e5-11df00c5a007',
                    'parent_id' => '9e11a8fc-be91-4d39-8446-8910e28c362f',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                1 => [
                    'id' => '9e11a93a-ffe1-4e62-966e-558e028faa10',
                    'active' => true,
                    'sort' => 520,
                    'url' => '/onlayn-bank/distantsionnoe-obsluzhivanie',
                    'menu_type_id' => '9e11a595-b342-40af-91e5-11df00c5a007',
                    'parent_id' => '9e11a8fc-be91-4d39-8446-8910e28c362f',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
                2 => [
                    'id' => '019a9c7e-c3f9-7125-bdb0-498a366dc203',
                    'active' => true,
                    'sort' => 530,
                    'url' => '/servisy/kursy-valyut',
                    'menu_type_id' => '9e11a595-b342-40af-91e5-11df00c5a007',
                    'parent_id' => '9e11a8fc-be91-4d39-8446-8910e28c362f',
                    'icon' => null,
                    'cnt_columns' => null,
                    'in_column' => 1,
                    'is_link' => true,
                    'is_bold' => false,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Переводы и операции по счетам (PKO)',
                    'locale' => 'ru',
                    'menu_id' => '9e11a92b-d70e-4c20-8d25-b8dc725030ab',
                ],
                1 => [
                    'title' => 'Дистанционное банковское обслуживание',
                    'locale' => 'ru',
                    'menu_id' => '9e11a93a-ffe1-4e62-966e-558e028faa10',
                ],
                2 => [
                    'title' => 'Transfers and Account Transactions (PKO)',
                    'locale' => 'en',
                    'menu_id' => '9e11a92b-d70e-4c20-8d25-b8dc725030ab',
                ],
                3 => [
                    'title' => 'Remote banking services',
                    'locale' => 'en',
                    'menu_id' => '9e11a93a-ffe1-4e62-966e-558e028faa10',
                ],
                4 => [
                    'title' => 'Курсы валют',
                    'locale' => 'ru',
                    'menu_id' => '019a9c7e-c3f9-7125-bdb0-498a366dc203',
                ],
            ],
        ];
    }
};
