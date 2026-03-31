<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\FaqMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\FaqMigration::class)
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
                    'id' => '0199e340-1101-722f-a9cc-640759bacaf1',
                    'active' => false,
                    'sort' => 20,
                    'faq_group_id' => '0199e340-0c49-718c-86f5-1d8a352e333d',
                    'created_at' => '2025-10-14T15:04:10.000000Z',
                    'updated_at' => '2025-10-14T15:04:10.000000Z',
                ],
                1 => [
                    'id' => '0199e34c-a26f-70db-9ae2-8a1560024a2c',
                    'active' => true,
                    'sort' => 20,
                    'faq_group_id' => '0199e34c-9e20-738e-a71c-f84e8b5bad28',
                    'created_at' => '2025-10-14T15:17:54.000000Z',
                    'updated_at' => '2025-10-14T15:18:05.000000Z',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'ывыаыв',
                    'content' => '{"time":1760455083658,"blocks":[{"id":"TN89jC0Qev","type":"paragraph","data":{"text":"ываыва"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                    'faq_id' => '0199e34c-a26f-70db-9ae2-8a1560024a2c',
                    'locale' => 'ru',
                ],
                1 => [
                    'title' => 'ываываыв',
                    'content' => null,
                    'faq_id' => '0199e34c-a26f-70db-9ae2-8a1560024a2c',
                    'locale' => 'en',
                ],
            ],
        ];
    }
};
