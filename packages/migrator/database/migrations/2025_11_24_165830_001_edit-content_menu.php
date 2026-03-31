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
                    'id' => '9e11a8ac-01d1-4fa1-b594-9542bcd0aec6',
                    'active' => true,
                    'sort' => 570,
                    'url' => '/zaemschikam/pomosch-po-deystvuyuschemu-kreditu/insurance',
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
                    'title' => 'Insurance companies that meet<br class="d-none@md"> Bank requirements',
                    'locale' => 'en',
                    'menu_id' => '9e11a8ac-01d1-4fa1-b594-9542bcd0aec6',
                ],
                1 => [
                    'title' => 'Страховые компании, соответствующие<br class="d-none@md"> требованиям Банка',
                    'locale' => 'ru',
                    'menu_id' => '9e11a8ac-01d1-4fa1-b594-9542bcd0aec6',
                ],
            ],
        ];
    }
};
