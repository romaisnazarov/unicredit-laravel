<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsTagMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsTagMigration::class)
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
                    'id' => '9e6e1767-29b0-44f8-925a-e2104193964b',
                    'active' => true,
                    'sort' => 300,
                    'color' => 'orange',
                ],
                1 => [
                    'id' => '9e664eb2-fbc3-4827-9cc7-455f79b7c294',
                    'active' => true,
                    'sort' => 100,
                    'color' => 'green',
                ],
                2 => [
                    'id' => '9e6e1744-06b6-46b2-9ef4-286dcfd60bad',
                    'active' => true,
                    'sort' => 200,
                    'color' => 'blue',
                ],
                3 => [
                    'id' => '9e6e1778-8139-46af-be2f-5f8c889c4480',
                    'active' => true,
                    'sort' => 600,
                    'color' => 'red',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 1,
                    'title' => 'Bank products',
                    'news_tag_id' => '9e664eb2-fbc3-4827-9cc7-455f79b7c294',
                    'locale' => 'en',
                ],
                1 => [
                    'id' => 2,
                    'title' => 'Продукты банка',
                    'news_tag_id' => '9e664eb2-fbc3-4827-9cc7-455f79b7c294',
                    'locale' => 'ru',
                ],
                2 => [
                    'id' => 3,
                    'title' => 'Новость',
                    'news_tag_id' => '9e6e1744-06b6-46b2-9ef4-286dcfd60bad',
                    'locale' => 'ru',
                ],
                3 => [
                    'id' => 4,
                    'title' => 'Статья',
                    'news_tag_id' => '9e6e1767-29b0-44f8-925a-e2104193964b',
                    'locale' => 'ru',
                ],
                4 => [
                    'id' => 5,
                    'title' => 'Уведомление',
                    'news_tag_id' => '9e6e1778-8139-46af-be2f-5f8c889c4480',
                    'locale' => 'ru',
                ],
            ],
        ];
    }
};
