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
                    'id' => '019a34be-bc98-7391-bead-237fa19328c1',
                    'active' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Title',
                    'description' => 'Text',
                    'link' => '#',
                    'link_caption' => 'Secondaty CTA',
                    'benefits' => [
                    ],
                    'benefit_id' => '019a34be-bc98-7391-bead-237fa19328c1',
                    'locale' => 'ru',
                    'link_as_button' => true,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => '{"time":1761822373469,"blocks":[{"id":"03sz-mc6Yb","type":"paragraph","data":{"text":"<br>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                ],
                1 => [
                    'title' => 'Title',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => null,
                    'benefit_id' => '019a34be-bc98-7391-bead-237fa19328c1',
                    'locale' => 'en',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a34be-bc98-7391-bead-237fa19328c1',
                    'original_name' => 'test.jpg',
                    'group' => 'benefit_xs',
                ],
                1 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a34be-bc98-7391-bead-237fa19328c1',
                    'original_name' => 'test.jpg',
                    'group' => 'benefit_lg',
                ],
                2 => [
                    'path' => '2025/10/30/b83c3aafab0afe9985a8cb43beb0db0132d065dd.jpg',
                    'key' => 'translation|ru|019a34be-bc98-7391-bead-237fa19328c1',
                    'original_name' => 'test.jpg',
                    'group' => 'benefit_xxl',
                ],
            ],
        ];
    }
};
