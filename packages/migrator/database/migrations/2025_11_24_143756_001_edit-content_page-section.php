<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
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
                    'id' => '0199fd95-f8e0-702c-9cd4-febb79026f04',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '1d97bb22-9bab-449f-8434-e136c405b787',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1709,
                    'title' => 'Ваши привилегии',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => 'mt-60',
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"time":1761031660328,"blocks":[{"id":"MX1AqspMB_","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u041e\\u043f\\u043b\\u0430\\u0442\\u0430 \\u0441\\u043c\\u0430\\u0440\\u0442\\u0444\\u043e\\u043d\\u043e\\u043c","meta":[],"items":[]},{"content":"\\u0422\\u0440\\u0430\\u043d\\u0441\\u0444\\u0435\\u0440 \\u0432 \\u0430\\u044d\\u0440\\u043e\\u043f\\u043e\\u0440\\u0442\\u044b, \\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u0438\\u0435 \\u0432 \\u043f\\u043e\\u0435\\u0437\\u0434\\u0430\\u0445, \\u0431\\u0438\\u0437\\u043d\\u0435\\u0441-\\u0437\\u0430\\u043b\\u044b","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199fd95-f8e0-702c-9cd4-febb79026f04',
                ],
            ],
        ];
    }
};
