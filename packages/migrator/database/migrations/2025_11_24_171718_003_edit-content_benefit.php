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
                    'id' => '019ab632-a7fa-739b-ae04-4daf4e883e37',
                    'active' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Расчетный счет',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => [
                    ],
                    'benefit_id' => '019ab632-a7fa-739b-ae04-4daf4e883e37',
                    'locale' => 'ru',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => '{"time":1763993287530,"blocks":[{"id":"jesNIXf_GU","type":"paragraph","data":{"text":"Тариф подходящий вашему бизнесу"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                ],
                1 => [
                    'title' => 'Расчетный счет',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => null,
                    'benefit_id' => '019ab632-a7fa-739b-ae04-4daf4e883e37',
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
                    'path' => '2025/11/21/1a56a2939dc9dd2f6934782886a4ffdcc1938b71.webp',
                    'key' => 'translation|ru|019ab632-a7fa-739b-ae04-4daf4e883e37',
                    'original_name' => '1a56a2939dc9dd2f6934782886a4ffdcc1938b71.webp',
                    'group' => 'benefit_xs',
                ],
                1 => [
                    'path' => '2025/11/21/4bd473cb55f2c80a5b7314a350fb27d4cfb9c211.webp',
                    'key' => 'translation|ru|019ab632-a7fa-739b-ae04-4daf4e883e37',
                    'original_name' => '4bd473cb55f2c80a5b7314a350fb27d4cfb9c211.webp',
                    'group' => 'benefit_lg',
                ],
                2 => [
                    'path' => '2025/11/21/61a5036d09f22c72fa3fea16ac15ccb9ccce5529.webp',
                    'key' => 'translation|ru|019ab632-a7fa-739b-ae04-4daf4e883e37',
                    'original_name' => '61a5036d09f22c72fa3fea16ac15ccb9ccce5529.webp',
                    'group' => 'benefit_xxl',
                ],
            ],
        ];
    }
};
