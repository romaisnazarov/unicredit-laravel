<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderMigration::class)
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
                    'id' => '01985640-a407-7297-9e74-20c5ea3f24d2',
                    'sort' => 20,
                    'active' => true,
                    'url_pattern' => 'korporativnym-klientam',
                    'parent_id' => null,
                    'site_section_type_id' => '87b78660-d8af-42c1-8d19-8834c0987a8b',
                    'search_index' => false,
                    'route_name' => '01985640-a407-7297-9e74-20c5ea3f24d2',
                    'hide_through' => [
                        'header:base' => '0',
                        'sections' => '0',
                        'footer:base' => '0',
                    ],
                    'version_data' => null,
                    'copy_id' => null,
                    'is_draft_version' => false,
                    '_lft' => 483,
                    '_rgt' => 530,
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Главная страница',
                    'description' => null,
                    'page_builder_id' => '01985640-a407-7297-9e74-20c5ea3f24d2',
                    'locale' => 'ru',
                    'navigation_name' => 'Главная',
                    'admin_title' => 'Главная страница (Корпоративным клиентам)'
                ],
            ],
        ];
    }
};
