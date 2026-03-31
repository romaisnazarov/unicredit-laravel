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
                    'id' => '0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'active' => true,
                    'sort' => 500,
                    'setting_icon_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Срочные вклады',
                    'bullets' => [
                    ],
                    'banner_id' => '0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'locale' => 'ru',
                    'description_position_top' => false,
                    'button_target_blank' => false,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/02/f3251879e46aadd395064ff68b7f2a8a07ce848d.webp',
                    'key' => 'translation|ru|0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'original_name' => '609ad7a051f56d7986ea735dacd6a86f47595f89.webp',
                    'group' => 'banner_xxl',
                ],
                1 => [
                    'path' => '2025/12/02/f3251879e46aadd395064ff68b7f2a8a07ce848d.webp',
                    'key' => 'translation|ru|0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'original_name' => '609ad7a051f56d7986ea735dacd6a86f47595f89.webp',
                    'group' => 'banner_lg',
                ],
                2 => [
                    'path' => '2025/12/02/37fa95aa49bc9a169713ac16e19825aa924f0268.webp',
                    'key' => 'translation|ru|0198d0f9-6375-73ad-bdd5-c39add9f138c',
                    'original_name' => '16ffa2d5968fd044e8abaf335ecf9a2d297eb17d.webp',
                    'group' => 'banner_xs',
                ],
            ],
        ];
    }
};
