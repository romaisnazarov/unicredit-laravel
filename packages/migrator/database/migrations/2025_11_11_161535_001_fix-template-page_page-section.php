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
                    'id' => '019a6c29-68b4-727b-9f63-38d2c001623f',
                    'active' => true,
                    'sort' => 298,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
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
                    'id' => 1870,
                    'title' => 'User Table',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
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
                    'data' => [
                        'content' => '{"time":1762924367752,"blocks":[{"id":"bGhVM_hZkf","type":"custom_table","data":{"rows":[[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"\\u0422\\u0435\\u043a\\u0441\\u0442","colspan":2,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"center"},{"content":"","colspan":1,"rowspan":1,"display":false,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"\\u0422\\u0435\\u043a\\u0441\\u0442","colspan":2,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"center"},{"content":"","colspan":1,"rowspan":1,"display":false,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"<b>\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<b>\\u0422\\u0435\\u043a\\u0441\\u0442<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"center"},{"content":"<b>\\u0422\\u0435\\u043a\\u0441\\u0442<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"center"}],[{"content":"<b>\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(234, 251, 254)","isHeader":false,"textAlign":"left"},{"content":"<b>\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435<\\/b>","colspan":2,"rowspan":1,"display":true,"bgColor":"rgb(234, 251, 254)","isHeader":false,"textAlign":"center"},{"content":"","colspan":1,"rowspan":1,"display":false,"bgColor":"rgb(234, 251, 254)","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<br>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}]],"colgroup":[{"span":1,"width":""},{"span":1,"width":""},{"span":1,"width":""}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c29-68b4-727b-9f63-38d2c001623f',
                ],
            ],
        ];
    }
};
