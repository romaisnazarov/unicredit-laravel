<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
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
                    'id' => '0198e601-e21b-708a-8660-5faeaa16b210',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '0198e601-845f-7292-a5a2-63a24ad88b5d',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Финансирование, синдицированные и&nbsp;клубные кредиты',
                    'description' => 'Специалисты банка помогут определить наиболее удобную форму кредитования, учитывая специфику каждого бизнеса',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/finansirovanie/',
                        ],
                    ],
                    'offer_id' => '0198e601-e21b-708a-8660-5faeaa16b210',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/09/16/7c041e0d2269d0c5d8cae61078e0f59e85ee7f6b.webp',
                    'key' => 'translation|ru|0198e601-e21b-708a-8660-5faeaa16b210',
                    'original_name' => 'fi-main-page-cards-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                1 => [
                    'path' => '2025/09/16/ce2d526622488b39985ece3e9ebbe6a3f6f59861.webp',
                    'key' => 'translation|ru|0198e601-e21b-708a-8660-5faeaa16b210',
                    'original_name' => 'fi-main-page-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                2 => [
                    'path' => '2025/09/16/0f22f9c698de271cc323165444603244f789bfd9.webp',
                    'key' => 'translation|ru|0198e601-e21b-708a-8660-5faeaa16b210',
                    'original_name' => 'fi-main-page-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
