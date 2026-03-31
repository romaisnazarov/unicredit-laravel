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
                    'id' => '0199b9f6-9d96-72bf-b325-0c09f623e758',
                    'active' => true,
                    'type' => 'button',
                    'sort' => 1,
                    'information_id' => '0199b9f6-9d4b-713e-ad44-8ec036649311',
                    'information_tab_id' => '01999ea4-e4a7-711e-a1fa-405b34b9c774',
                    'template' => null,
                ],
                1 => [
                    'id' => '0199b9f6-9d78-70dd-ae91-6a428468b923',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 0,
                    'information_id' => '0199b9f6-9d4b-713e-ad44-8ec036649311',
                    'information_tab_id' => '01999ea4-e4a7-711e-a1fa-405b34b9c774',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'buttons' => [
                            1 => [
                                'name' => 'Скачать приложение',
                                'link' => '/ru/personal/promo/appdl.html',
                                'class' => 'button',
                                'type' => 'a',
                                'target_blank' => '1',
                            ],
                        ],
                    ],
                    'information_item_id' => '0199b9f6-9d96-72bf-b325-0c09f623e758',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'title' => 'Мобильное приложение Mobile.UniCredit',
                        'description' => null,
                        'content' => '{"time":1761632609445,"blocks":[{"id":"aIM-J0_pj3","type":"list","data":{"style":"ordered","meta":{"counterType":"numeric"},"items":[{"content":"<span style=\\"color: rgb(33, 37, 41); font-size: 18px; white-space-collapse: collapse;\\">\\u0421\\u043a\\u0430\\u0447\\u0430\\u0439\\u0442\\u0435 \\u043c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u043e\\u0435 \\u043f\\u0440\\u0438\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0435 Mobile.UniCredit \\u0432&nbsp;<\\/span><a href=\\"https:\\/\\/itunes.apple.com\\/ru\\/app\\/mobile.unicredit-2.0\\/id665861209\\" target=\\"_blank\\">App Store<\\/a><span style=\\"color: rgb(33, 37, 41); font-size: 18px; white-space-collapse: collapse;\\">&nbsp;\\/&nbsp;<\\/span><a href=\\"https:\\/\\/play.google.com\\/store\\/apps\\/details?id=ru.ucb.android\\" target=\\"_blank\\">Google Play<\\/a><span style=\\"color: rgb(33, 37, 41); font-size: 18px; white-space-collapse: collapse;\\">, \\u043f\\u043e \\u043a\\u043d\\u043e\\u043f\\u043a\\u0435 \\u043d\\u0438\\u0436\\u0435 \\u0438\\u043b\\u0438 \\u0441\\u0447\\u0438\\u0442\\u0430\\u0432 QR-\\u043a\\u043e\\u0434 \\u043a\\u0430\\u043c\\u0435\\u0440\\u043e\\u0439 \\u0432\\u0430\\u0448\\u0435\\u0433\\u043e \\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d\\u0430<\\/span>","meta":[],"items":[]},{"content":"<span style=\\"color: rgb(33, 37, 41); font-size: 18px; white-space-collapse: collapse;\\"><\\/span><span style=\\"color: rgb(33, 37, 41); font-size: 18px; white-space-collapse: collapse;\\">\\u041d\\u0430\\u0436\\u043c\\u0438\\u0442\\u0435&nbsp;<\\/span><b>\\u00ab\\u041f\\u043e\\u0434\\u043a\\u043b\\u044e\\u0447\\u0438\\u0442\\u044c\\u0441\\u044f \\u0441\\u0435\\u0439\\u0447\\u0430\\u0441\\u00bb<\\/b>","meta":[],"items":[]},{"content":"<b><\\/b><span style=\\"color: rgb(33, 37, 41); font-size: 18px; white-space-collapse: collapse;\\">\\u0412\\u0432\\u0435\\u0434\\u0438\\u0442\\u0435&nbsp;<\\/span><b>\\u043d\\u043e\\u043c\\u0435\\u0440 \\u043b\\u044e\\u0431\\u043e\\u0433\\u043e \\u0441\\u0447\\u0435\\u0442\\u0430 \\u0438\\u043b\\u0438 \\u043a\\u0430\\u0440\\u0442\\u044b<\\/b><span style=\\"color: rgb(33, 37, 41); font-size: 18px; white-space-collapse: collapse;\\">&nbsp;\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430 \\u0438&nbsp;\\u043f\\u043e\\u0441\\u043b\\u0435\\u0434\\u043d\\u0438\\u0435 4&nbsp;\\u0446\\u0438\\u0444\\u0440\\u044b \\u043d\\u043e\\u043c\\u0435\\u0440\\u0430 \\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d\\u0430<\\/span>","meta":[],"items":[]},{"content":"<span style=\\"color: rgb(33, 37, 41); font-size: 18px; white-space-collapse: collapse;\\"><\\/span><span style=\\"color: rgb(33, 37, 41); font-size: 18px; white-space-collapse: collapse;\\">\\u041f\\u0440\\u0438\\u0434\\u0443\\u043c\\u0430\\u0439\\u0442\\u0435 \\u043b\\u043e\\u0433\\u0438\\u043d \\u0441 \\u043f\\u0430\\u0440\\u043e\\u043b\\u0435\\u043c \\u0438 \\u043d\\u0430\\u0447\\u043d\\u0438\\u0442\\u0435 \\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u0442\\u044c\\u0441\\u044f \\u043f\\u0440\\u0438\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0435\\u043c<\\/span>\\n","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}},{"id":"ZfbpmUZY-X","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"4522e7eb6a176f089c4039233fa7eaad6ec4f288"}],"width":"682px","height":""},"tunes":{"anchorTune":{"id":null}}},{"id":"FmJKxLfLpe","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"2232fbf244abf056b73580606265cc99414b1fb9"}],"width":"272px","height":""},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'information_item_id' => '0199b9f6-9d78-70dd-ae91-6a428468b923',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => 'mt-0',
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
            'attachments' => [
                0 => [
                    'path' => '2025/10/28/d25bf5062bc0c147dae7ab0b3a441c7447f6899b.webp',
                    'key' => 'translation|ru|0199b9f6-9d78-70dd-ae91-6a428468b923',
                    'original_name' => 'muc_connect_680x350.webp',
                    'group' => 'editor_section_xs',
                ],
                1 => [
                    'path' => '2025/10/27/1fb0848286857dc646b615ee7456e703717650cb.png',
                    'key' => 'translation|ru|0199b9f6-9d78-70dd-ae91-6a428468b923',
                    'original_name' => 'qr_app.unicredit_268x260 (1).png',
                    'group' => 'editor_section_xs',
                ],
            ],
        ];
    }
};
