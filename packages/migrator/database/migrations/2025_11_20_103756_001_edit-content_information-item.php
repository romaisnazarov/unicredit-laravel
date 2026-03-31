<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemMigration::class)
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
                    'id' => '0198eaa4-28de-70c0-888c-307c0bceea84',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '0198ea8a-b5e3-73d1-81f1-190d5a5f8c38',
                    'information_tab_id' => '0198c244-3a6f-73f8-bf50-aa17c3b2bcc0',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'список',
                        'description' => null,
                        'content' => '{"time":1763624245963,"blocks":[{"id":"Rtvxp0Spbi","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u041d\\u0430&nbsp;\\u0442\\u0435\\u0440\\u0440\\u0438\\u0442\\u043e\\u0440\\u0438\\u0438 \\u0420\\u0424","meta":[],"items":[]},{"content":"\\u0412\\u043e \\u0432\\u043d\\u0435\\u0448\\u043d\\u0435\\u0439 \\u0442\\u043e\\u0440\\u0433\\u043e\\u0432\\u043b\\u0435","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0198eaa4-28de-70c0-888c-307c0bceea84',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => null,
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
                    'content' => null,
                ],
            ],
        ];
    }
};
