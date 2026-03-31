<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsNewsTagMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsNewsTagMigration::class)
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
                    'news_id' => '9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'news_tag_id' => '9e664eb2-fbc3-4827-9cc7-455f79b7c294',
                    'sort' => 500,
                ],
                1 => [
                    'news_id' => '9e6e1e53-fba2-4325-9049-af9d5bb6c33b',
                    'news_tag_id' => '9e6e1778-8139-46af-be2f-5f8c889c4480',
                    'sort' => 500,
                ],
                2 => [
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba4',
                    'news_tag_id' => '9e664eb2-fbc3-4827-9cc7-455f79b7c294',
                    'sort' => 500,
                ],
                3 => [
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba5',
                    'news_tag_id' => '9e664eb2-fbc3-4827-9cc7-455f79b7c294',
                    'sort' => 500,
                ],
                4 => [
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba7',
                    'news_tag_id' => '9e664eb2-fbc3-4827-9cc7-455f79b7c294',
                    'sort' => 500,
                ],
                5 => [
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba6',
                    'news_tag_id' => '9e664eb2-fbc3-4827-9cc7-455f79b7c294',
                    'sort' => 500,
                ],
                6 => [
                    'news_id' => '9e6e1e53-fba2-4325-9049-af9d5bb6c33b',
                    'news_tag_id' => '9e6e1744-06b6-46b2-9ef4-286dcfd60bad',
                    'sort' => 500,
                ],
                7 => [
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba6',
                    'news_tag_id' => '9e6e1744-06b6-46b2-9ef4-286dcfd60bad',
                    'sort' => 500,
                ],
                8 => [
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba4',
                    'news_tag_id' => '9e6e1744-06b6-46b2-9ef4-286dcfd60bad',
                    'sort' => 500,
                ],
            ],
        ];
    }
};
