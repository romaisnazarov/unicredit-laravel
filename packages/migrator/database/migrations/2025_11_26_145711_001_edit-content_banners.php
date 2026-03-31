<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\BannersMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\BannersMigration::class)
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
                    'id' => '01980d32-e744-73ca-86d4-c778d7f8661c',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Специальные банковские счета<br>для бизнеса',
                    'bullets' => [
                    ],
                    'banner_id' => '01980d32-e744-73ca-86d4-c778d7f8661c',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/26/c49a29216cc404195f1bcc0621f9800b1643aebf.webp',
                    'key' => 'translation|ru|01980d32-e744-73ca-86d4-c778d7f8661c',
                    'original_name' => 'banner-mmb-special-accounts-xxl.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/11/26/eed25276422272684599ce59ccb8e04dce01c481.webp',
                    'key' => 'translation|ru|01980d32-e744-73ca-86d4-c778d7f8661c',
                    'original_name' => 'banner-mmb-special-accounts-lg.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/11/26/477323dde6edf99402ff566d26bccbe4add2bb1b.webp',
                    'key' => 'translation|ru|01980d32-e744-73ca-86d4-c778d7f8661c',
                    'original_name' => 'banner-mmb-special-accounts-xs.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
