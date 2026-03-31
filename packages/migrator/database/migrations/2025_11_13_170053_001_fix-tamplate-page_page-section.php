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
                1 => [
                    'id' => '019a6c29-14bb-7314-8a4b-c5f44ed2ec0d',
                    'active' => true,
                    'sort' => 304,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '019a6c39-175b-726d-b348-7041172d1cf9',
                    'active' => true,
                    'sort' => 310,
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
                        'content' => '{"time":1763042110896,"blocks":[{"id":"bGhVM_hZkf","type":"custom_table","data":{"rows":[[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"\\u0422\\u0435\\u043a\\u0441\\u0442","colspan":2,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"center"},{"content":"","colspan":1,"rowspan":1,"display":false,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"\\u0422\\u0435\\u043a\\u0441\\u0442","colspan":2,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"center"},{"content":"","colspan":1,"rowspan":1,"display":false,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"<b>\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<b>\\u0422\\u0435\\u043a\\u0441\\u0442<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"center"},{"content":"<b>\\u0422\\u0435\\u043a\\u0441\\u0442<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"center"}],[{"content":"<b>\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(234, 251, 254)","isHeader":false,"textAlign":"left"},{"content":"<b>\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435<\\/b>","colspan":2,"rowspan":1,"display":true,"bgColor":"rgb(234, 251, 254)","isHeader":false,"textAlign":"center"},{"content":"","colspan":1,"rowspan":1,"display":false,"bgColor":"rgb(234, 251, 254)","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<br>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}]],"colgroup":[{"span":1,"width":""},{"span":1,"width":""},{"span":1,"width":""}]},"tunes":{"tableTypeTune":{"typeClassName":"table"},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c29-68b4-727b-9f63-38d2c001623f',
                ],
                1 => [
                    'id' => 1872,
                    'title' => 'tariff Table - 1',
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
                        'content' => '{"time":1763042142798,"blocks":[{"id":"Y1XNuug1XQ","type":"custom_table","data":{"rows":[[{"content":"","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>PRO \\u0411\\u0438\\u0437\\u043d\\u0435\\u0441<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0421\\u0442\\u043e\\u0438\\u043c\\u043e\\u0441\\u0442\\u044c<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>1 500 \\u20bd \\/ \\u043c\\u0435\\u0441.<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0412\\u0430\\u043b\\u044e\\u0442\\u043d\\u044b\\u0435 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0438 \\u0432 \\u0434\\u0440\\u0443\\u0433\\u043e\\u0439 \\u0431\\u0430\\u043d\\u043a<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0,3%<\\/b>\\n<\\/span><span style=\\"white-space-collapse: preserve;\\">40 \\/ 250$<\\/span>&nbsp;&nbsp;<span style=\\"white-space-collapse: preserve;\\"><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0421\\u043d\\u044f\\u0442\\u0438\\u0435 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445<span class=\\"tippy-wrapper\\"><span class=\\"info info-text d-inline-block\\" style=\\"margin-left: 4px;\\"><i class=\\"info__img\\" data-tooltip=\\"Lorem ipsum\\" data-tippy=\\"<p class=&quot;text-body&quot;>Lorem ipsum<\\/p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot;><\\/use><\\/svg><\\/button>\\" data-tippy-position=\\"top-start\\" data-tippy-theme=\\"info-theme\\" data-tippy-trigger=\\"click\\" data-tippy-max-width=\\"347\\"><\\/i><\\/span><\\/span><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0 \\u20bd<sup> \\u00b3<\\/sup><\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}]],"colgroup":[{"span":1,"width":""},{"span":1,"width":""}]},"tunes":{"tableTypeTune":{"typeClassName":"table table_no-column-line"},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c29-14bb-7314-8a4b-c5f44ed2ec0d',
                ],
                2 => [
                    'id' => 1874,
                    'title' => 'tariff Table - 3',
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
                        'content' => '{"time":1763042152307,"blocks":[{"id":"1hty2HPKcE","type":"custom_table","data":{"rows":[[{"content":"","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>\\u0411\\u0438\\u0437\\u043d\\u0435\\u0441 \\u043e\\u043f\\u0442\\u0438\\u043c\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>PRO \\u0411\\u0438\\u0437\\u043d\\u0435\\u0441<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(244, 245, 247)","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>PRO \\u0412\\u042d\\u0414<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0421\\u0442\\u043e\\u0438\\u043c\\u043e\\u0441\\u0442\\u044c<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>1 000 \\u20bd \\/ \\u043c\\u0435\\u0441.<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>1 500 \\u20bd \\/ \\u043c\\u0435\\u0441<span class=\\"tippy-wrapper\\"><span class=\\"info info-text d-inline-block\\" style=\\"margin-left: 4px;\\"><i class=\\"info__img\\" data-tooltip=\\"Lorem ipsum\\" data-tippy=\\"<p class=&quot;text-body&quot;>Lorem ipsum<\\/p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot;><\\/use><\\/svg><\\/button>\\" data-tippy-position=\\"top-start\\" data-tippy-theme=\\"info-theme\\" data-tippy-trigger=\\"click\\" data-tippy-max-width=\\"347\\"><\\/i><\\/span><\\/span><\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(244, 245, 247)","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>2 900 \\u20bd \\/ \\u043c\\u0435\\u0441.<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0412\\u0430\\u043b\\u044e\\u0442\\u043d\\u044b\\u0435 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0438 \\u0432 \\u0434\\u0440\\u0443\\u0433\\u043e\\u0439 \\u0431\\u0430\\u043d\\u043a<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0,3%<\\/b>\\n<\\/span><span style=\\"white-space-collapse: preserve;\\">40 \\/ 250$<\\/span>&nbsp;&nbsp;<span style=\\"white-space-collapse: preserve;\\"><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0,3%<\\/b>\\n<\\/span><span style=\\"white-space-collapse: preserve;\\">40 \\/ 250$<\\/span>&nbsp;&nbsp;<span style=\\"white-space-collapse: preserve;\\"><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(244, 245, 247)","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0,08%<\\/b>\\n<\\/span><span style=\\"white-space-collapse: preserve;\\">20 \\/ 250$<\\/span>&nbsp;&nbsp;<span style=\\"white-space-collapse: preserve;\\"><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0421\\u043d\\u044f\\u0442\\u0438\\u0435 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 \\u24d8<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\">0 \\u20bd <sup>\\u00b3<\\/sup><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\">0 \\u20bd<\\/span><sup><span style=\\"white-space-collapse: preserve;\\"> <\\/span><sup>\\u00b3<\\/sup><\\/sup><sup><\\/sup>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(244, 245, 247)","isHeader":false,"textAlign":"left"},{"content":"<span style=\\"white-space-collapse: preserve;\\">0 \\u20bd <\\/span><sup><sup>\\u00b3<\\/sup><\\/sup>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false,"textAlign":"left"}]],"colgroup":[{"span":1,"width":""},{"span":1,"width":""},{"span":1,"width":""},{"span":1,"width":""}]},"tunes":{"tableTypeTune":{"typeClassName":"table table_no-column-line"},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c39-175b-726d-b348-7041172d1cf9',
                ],
            ],
        ];
    }
};
