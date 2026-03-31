<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\BenefitMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\BenefitMigration::class)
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
                    'id' => '0197ca0d-57cd-7258-8003-6b80c1008c4e',
                    'active' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Система быстрых платежей для&nbsp;юридических лиц и ИП',
                    'description' => null,
                    'link' => '/malomy-biznesy/raschetnyy-schet/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute',
                    'link_caption' => 'Узнать больше',
                    'benefits' => [
                    ],
                    'benefit_id' => '0197ca0d-57cd-7258-8003-6b80c1008c4e',
                    'locale' => 'ru',
                    'link_as_button' => true,
                    'description_has_wrap' => false,
                    'title_class' => 'text-title no-uppercase white',
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
                1 => [
                    'title' => 'Система быстрых платежей для&nbsp;юридических лиц и ИП',
                    'description' => null,
                    'link' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute',
                    'link_caption' => 'Узнать больше',
                    'benefits' => null,
                    'benefit_id' => '0197ca0d-57cd-7258-8003-6b80c1008c4e',
                    'locale' => 'en',
                    'link_as_button' => true,
                    'description_has_wrap' => false,
                    'title_class' => 'text-title no-uppercase white',
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/27/57a667453501ab749deb3a71571ba39a625f988a.webp',
                    'key' => 'translation|ru|0197ca0d-57cd-7258-8003-6b80c1008c4e',
                    'original_name' => 'photo_2025-11-07_18-38-51_922.webp',
                    'group' => 'benefit_xs',
                ],
                1 => [
                    'path' => '2025/12/27/57a667453501ab749deb3a71571ba39a625f988a.webp',
                    'key' => 'translation|ru|0197ca0d-57cd-7258-8003-6b80c1008c4e',
                    'original_name' => 'photo_2025-11-07_18-38-51_922.webp',
                    'group' => 'benefit_lg',
                ],
                2 => [
                    'path' => '2025/12/27/57a667453501ab749deb3a71571ba39a625f988a.webp',
                    'key' => 'translation|ru|0197ca0d-57cd-7258-8003-6b80c1008c4e',
                    'original_name' => 'photo_2025-11-07_18-38-51_922.webp',
                    'group' => 'benefit_xxl',
                ],
                3 => [
                    'path' => '2025/12/27/57a667453501ab749deb3a71571ba39a625f988a.webp',
                    'key' => 'translation|en|0197ca0d-57cd-7258-8003-6b80c1008c4e',
                    'original_name' => 'photo_2025-11-07_18-38-51_922.webp',
                    'group' => 'benefit_xs',
                ],
                4 => [
                    'path' => '2025/12/27/57a667453501ab749deb3a71571ba39a625f988a.webp',
                    'key' => 'translation|en|0197ca0d-57cd-7258-8003-6b80c1008c4e',
                    'original_name' => 'photo_2025-11-07_18-38-51_922.webp',
                    'group' => 'benefit_lg',
                ],
                5 => [
                    'path' => '2025/12/27/57a667453501ab749deb3a71571ba39a625f988a.webp',
                    'key' => 'translation|en|0197ca0d-57cd-7258-8003-6b80c1008c4e',
                    'original_name' => 'photo_2025-11-07_18-38-51_922.webp',
                    'group' => 'benefit_xxl',
                ],
            ],
        ];
    }
};
