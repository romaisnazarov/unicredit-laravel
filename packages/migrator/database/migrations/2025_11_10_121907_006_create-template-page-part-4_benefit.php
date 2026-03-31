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
                    'id' => '019a5e79-ad5e-72bf-a78b-3529e3b448f9',
                    'active' => true,
                ],
                1 => [
                    'id' => '019a5e7b-f4f5-706d-9488-2cb470e43ee7',
                    'active' => true,
                ],
                2 => [
                    'id' => '019a5e89-f7ce-706d-9494-4339289f8b04',
                    'active' => true,
                ],
                3 => [
                    'id' => '019a6c46-4b8d-72b5-8646-99b8c79d8dc2',
                    'active' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Title',
                    'description' => null,
                    'link' => '#',
                    'link_caption' => 'Primary CTA',
                    'benefits' => [
                        1 => [
                            'icon' => null,
                            'name' => 'Subtitle',
                            'text' => 'Text',
                        ],
                        2 => [
                            'icon' => null,
                            'name' => 'Subtitle',
                            'text' => 'Text',
                        ],
                        3 => [
                            'icon' => null,
                            'name' => 'Subtitle',
                            'text' => 'Text',
                        ],
                        4 => [
                            'icon' => null,
                            'name' => 'Subtitle',
                            'text' => 'Text',
                        ],
                    ],
                    'benefit_id' => '019a5e79-ad5e-72bf-a78b-3529e3b448f9',
                    'locale' => 'ru',
                    'link_as_button' => true,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => true,
                    'benefits_after_text' => false,
                    'content' => '{"time":1762521583452,"blocks":[{"id":"s041mORKst","type":"paragraph","data":{"text":"Subtitle"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"ZntYGednis","type":"list","data":{"style":"unordered","meta":{},"items":[{"content":"Bullet","meta":{},"items":[]},{"content":"Bullet","meta":{},"items":[]}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                ],
                1 => [
                    'title' => 'Title',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => null,
                    'benefit_id' => '019a5e79-ad5e-72bf-a78b-3529e3b448f9',
                    'locale' => 'en',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
                2 => [
                    'title' => 'Title',
                    'description' => null,
                    'link' => '#',
                    'link_caption' => 'Primary CTA',
                    'benefits' => [
                        1 => [
                            'icon' => 'svg-one',
                            'name' => 'Title',
                            'text' => 'Body',
                        ],
                        2 => [
                            'icon' => 'svg-two',
                            'name' => 'Title',
                            'text' => 'Body',
                        ],
                    ],
                    'benefit_id' => '019a5e7b-f4f5-706d-9488-2cb470e43ee7',
                    'locale' => 'ru',
                    'link_as_button' => true,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'numbered',
                    'with_title' => true,
                    'benefits_after_text' => false,
                    'content' => '{"time":1762521699519,"blocks":[{"id":"-LPrB2T6pf","type":"paragraph","data":{"text":"Subtitle"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"pfV2QE3xOs","type":"list","data":{"style":"unordered","meta":{},"items":[{"content":"Bullet","meta":{},"items":[]},{"content":"Bullet","meta":{},"items":[]}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                ],
                3 => [
                    'title' => 'Title',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => null,
                    'benefit_id' => '019a5e7b-f4f5-706d-9488-2cb470e43ee7',
                    'locale' => 'en',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
                4 => [
                    'title' => 'Title',
                    'description' => null,
                    'link' => '#',
                    'link_caption' => 'text button',
                    'benefits' => [
                    ],
                    'benefit_id' => '019a5e89-f7ce-706d-9494-4339289f8b04',
                    'locale' => 'ru',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => true,
                    'benefits_after_text' => false,
                    'content' => '{"time":1762522656053,"blocks":[{"id":"e9fJLGJtR8","type":"paragraph","data":{"text":"Text"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                ],
                5 => [
                    'title' => 'Title',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => null,
                    'benefit_id' => '019a5e89-f7ce-706d-9494-4339289f8b04',
                    'locale' => 'en',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
                6 => [
                    'title' => 'Title',
                    'description' => null,
                    'link' => '#',
                    'link_caption' => 'Primary CTA',
                    'benefits' => [
                        1 => [
                            'icon' => null,
                            'name' => 'Subtitle',
                            'text' => 'Text',
                        ],
                        2 => [
                            'icon' => null,
                            'name' => 'Subtitle',
                            'text' => 'Text',
                        ],
                        3 => [
                            'icon' => null,
                            'name' => 'Subtitle',
                            'text' => 'Text',
                        ],
                        4 => [
                            'icon' => null,
                            'name' => 'Subtitle',
                            'text' => 'Text',
                        ],
                    ],
                    'benefit_id' => '019a6c46-4b8d-72b5-8646-99b8c79d8dc2',
                    'locale' => 'ru',
                    'link_as_button' => true,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => true,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
                7 => [
                    'title' => 'Title',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => null,
                    'benefit_id' => '019a6c46-4b8d-72b5-8646-99b8c79d8dc2',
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
                    'path' => '2025/11/07/bfb0b21231ac713a34119cc2e40f158ba97916ed.jpg',
                    'key' => 'translation|ru|019a5e79-ad5e-72bf-a78b-3529e3b448f9',
                    'original_name' => 'test.jpg',
                    'group' => 'benefit_xs',
                ],
                1 => [
                    'path' => '2025/11/07/bfb0b21231ac713a34119cc2e40f158ba97916ed.jpg',
                    'key' => 'translation|ru|019a5e7b-f4f5-706d-9488-2cb470e43ee7',
                    'original_name' => 'test.jpg',
                    'group' => 'benefit_xs',
                ],
                2 => [
                    'path' => '2025/11/07/bfb0b21231ac713a34119cc2e40f158ba97916ed.jpg',
                    'key' => 'translation|ru|019a5e89-f7ce-706d-9494-4339289f8b04',
                    'original_name' => 'test.jpg',
                    'group' => 'benefit_xs',
                ],
                3 => [
                    'path' => '2025/11/07/bfb0b21231ac713a34119cc2e40f158ba97916ed.jpg',
                    'key' => 'translation|ru|019a6c46-4b8d-72b5-8646-99b8c79d8dc2',
                    'original_name' => 'test.jpg',
                    'group' => 'benefit_xs',
                ],
            ],
        ];
    }
};
