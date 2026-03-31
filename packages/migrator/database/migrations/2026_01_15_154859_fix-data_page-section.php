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
                    'id' => '0199fe53-620c-714e-bae0-4126972cb598',
                    'active' => true,
                    'sort' => 30,
                    'page_builder_id' => '019961e8-b7e6-7158-9dbb-8b55048a03bf',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '01999f72-82f0-7119-a5c2-919c69c45303',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '019961e8-b7e6-7158-9dbb-8b55048a03bf',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '0199b94c-a58c-72e2-ad63-ad0d8612d873',
                    'active' => true,
                    'sort' => 4,
                    'page_builder_id' => 'e2e25559-2ab8-44f0-bbfa-447a74e958d4',
                    'type' => 'exchange-rate-service',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1210,
                    'title' => 'Useful services',
                    'description' => null,
                    'settings' => null,
                    'data' => [
                        'buttons' => [
                            0 => [
                                'name' => 'Calculate',
                                'link' => '/',
                            ],
                            1 => [
                                'name' => 'All courses',
                                'link' => '/',
                            ],
                        ],
                        'links' => [
                            0 => [
                                'name' => 'Find branches and ATMs',
                                'text' => 'Addresses on the map, office hours',
                                'link' => '/',
                            ],
                            1 => [
                                'name' => 'Transfer money',
                                'text' => 'Instant transfers from card to card',
                                'link' => '/',
                            ],
                            2 => [
                                'name' => 'Repay the loan',
                                'text' => 'Payment with a card of any Russian bank',
                                'link' => '/',
                            ],
                        ],
                    ],
                    'locale' => 'en',
                    'section_id' => '0199b94c-a58c-72e2-ad63-ad0d8612d873',
                ],
                1 => [
                    'id' => 1733,
                    'title' => 'Дистанционное банковское обслуживание',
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
                        'content' => '{"time":1768464435856,"blocks":[{"id":"GB1plRT9t-","type":"paragraph","data":{"text":"\\u0412\\u0440\\u0435\\u043c\\u044f&nbsp;\\u2014 \\u043e\\u0434\\u0438\\u043d \\u0438\\u0437&nbsp;\\u0432\\u0430\\u0436\\u043d\\u0435\\u0439\\u0448\\u0438\\u0445 \\u0440\\u0435\\u0441\\u0443\\u0440\\u0441\\u043e\\u0432 \\u0432&nbsp;\\u0431\\u0438\\u0437\\u043d\\u0435\\u0441\\u0435. \\u0415\\u0433\\u043e \\u043c\\u043e\\u0436\\u043d\\u043e \\u0440\\u0430\\u0441\\u0445\\u043e\\u0434\\u043e\\u0432\\u0430\\u0442\\u044c \\n\\u0431\\u043e\\u043b\\u0435\\u0435 \\u044d\\u0444\\u0444\\u0435\\u043a\\u0442\\u0438\\u0432\\u043d\\u043e \\u0438&nbsp;\\u044d\\u043a\\u043e\\u043d\\u043e\\u043c\\u043d\\u043e, \\u0435\\u0441\\u043b\\u0438 \\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u0442\\u044c \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u044b \\u0414\\u0438\\u0441\\u0442\\u0430\\u043d\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u0433\\u043e \\n\\u0411\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u043e\\u0433\\u043e \\u041e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u044f (\\u0414\\u0411\\u041e) \\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"blCean7CnU","type":"paragraph","data":{"text":"\\u0427\\u0442\\u043e \\u044d\\u0442\\u043e \\u0434\\u0430\\u0435\\u0442 \\u0438&nbsp;\\u0447\\u0435\\u043c \\u044d\\u0442\\u043e \\u0432\\u044b\\u0433\\u043e\\u0434\\u043d\\u043e?"},"tunes":{"paragraphType":{"typeClassName":"text-hero"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"b4v42THdlU","type":"paragraph","data":{"text":"\\u0414\\u0438\\u0441\\u0442\\u0430\\u043d\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u0435 \\u0411\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u043e\\u0435 \\u041e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u0435 (\\u0414\\u0411\\u041e)&nbsp;\\u2014 \\u044d\\u0442\\u043e \\u0432\\u043e\\u0437\\u043c\\u043e\\u0436\\u043d\\u043e\\u0441\\u0442\\u044c \\n\\u0441\\u043e\\u0432\\u0435\\u0440\\u0448\\u0435\\u043d\\u0438\\u044f \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u0438\\u0445 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0439 \\u0438&nbsp;\\u043f\\u043e\\u043b\\u0443\\u0447\\u0435\\u043d\\u0438\\u044f \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u0438\\u0445 \\u0443\\u0441\\u043b\\u0443\\u0433, \\u043d\\u0435&nbsp;\\u043f\\u0440\\u0438\\u0445\\u043e\\u0434\\u044f \\n\\u0432&nbsp;\\u0431\\u0430\\u043d\\u043a, \\u0432&nbsp;\\u043b\\u044e\\u0431\\u043e\\u0435 \\u0443\\u0434\\u043e\\u0431\\u043d\\u043e\\u0435 \\u0434\\u043b\\u044f \\u0432\\u0430\\u0441 \\u0432\\u0440\\u0435\\u043c\\u044f, \\u0432&nbsp;\\u043b\\u044e\\u0431\\u043e\\u043c \\u043c\\u0435\\u0441\\u0442\\u0435, \\u0433\\u0434\\u0435 \\u0435\\u0441\\u0442\\u044c \\u0445\\u043e\\u0442\\u044c \\n\\u043a\\u0430\\u043a\\u043e\\u0435-\\u0442\\u043e \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u043e \\u0441\\u0432\\u044f\\u0437\\u0438: \\u0434\\u043e\\u0441\\u0442\\u0443\\u043f \\u0432&nbsp;\\u0438\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442, \\u043e\\u0431\\u044b\\u0447\\u043d\\u044b\\u0439 \\u0438\\u043b\\u0438 \\u043c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u044b\\u0439 \\n\\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"IkgzM6y14f","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u0414\\u0411\\u041e \\u043e\\u0442&nbsp;\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430&nbsp;\\u2014 \\u044d\\u0442\\u043e \\u0438\\u043d\\u0444\\u043e\\u0440\\u043c\\u0430\\u0446\\u0438\\u043e\\u043d\\u043d\\u044b\\u0435 \\u0441\\u0435\\u0440\\u0432\\u0438\\u0441\\u044b, \\u0430&nbsp;\\u0442\\u0430\\u043a\\u0436\\u0435 \\u043f\\u043e\\u043b\\u043d\\u043e\\u0446\\u0435\\u043d\\u043d\\u044b\\u0435 \\u0440\\u0430\\u0441\\u0447\\u0435\\u0442\\u044b \\u043f\\u043e&nbsp;\\u0440\\u0443\\u0431\\u043b\\u0435\\u0432\\u044b\\u043c \\u0438&nbsp;\\u0432\\u0430\\u043b\\u044e\\u0442\\u043d\\u044b\\u043c \\u0441\\u0447\\u0435\\u0442\\u0430\\u043c","meta":[],"items":[]},{"content":"\\u0414\\u0411\\u041e \\u043e\\u0442&nbsp;\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430&nbsp;\\u2014 \\u044d\\u0442\\u043e \\u043c\\u043d\\u043e\\u0433\\u043e\\u0443\\u0440\\u043e\\u0432\\u043d\\u0435\\u0432\\u0430\\u044f \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u0430 \\u0437\\u0430\\u0449\\u0438\\u0442\\u044b \\u0441&nbsp;\\u0443\\u0447\\u0435\\u0442\\u043e\\u043c \\n\\u043f\\u043e\\u0441\\u043b\\u0435\\u0434\\u043d\\u0438\\u0445 \\u0440\\u0435\\u043a\\u043e\\u043c\\u0435\\u043d\\u0434\\u0430\\u0446\\u0438\\u0439 \\u043f\\u043e&nbsp;\\u0431\\u0435\\u0437\\u043e\\u043f\\u0430\\u0441\\u043d\\u043e\\u0441\\u0442\\u0438 \\u0434\\u0430\\u043d\\u043d\\u044b\\u0445, \\u0438\\u0441\\u043a\\u043b\\u044e\\u0447\\u0430\\u044e\\u0449\\u0430\\u044f \\n\\u043d\\u0435\\u0441\\u0430\\u043d\\u043a\\u0446\\u0438\\u043e\\u043d\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u043d\\u044b\\u0439 \\u0434\\u043e\\u0441\\u0442\\u0443\\u043f \\u043a&nbsp;\\u0432\\u0430\\u0448\\u0438\\u043c \\u0441\\u0447\\u0435\\u0442\\u0430\\u043c","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}},{"id":"5dX1DwuTSB","type":"paragraph","data":{"text":"\\u041a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0430\\u043c \\u0441\\u0435\\u0433\\u043c\\u0435\\u043d\\u0442\\u0430 \\u043c\\u0430\\u043b\\u043e\\u0433\\u043e \\u0438&nbsp;\\u0441\\u0440\\u0435\\u0434\\u043d\\u0435\\u0433\\u043e \\u0431\\u0438\\u0437\\u043d\\u0435\\u0441\\u0430 \\u043c\\u044b&nbsp;\\u0440\\u0430\\u0434\\u044b \\u043f\\u0440\\u0435\\u0434\\u043b\\u043e\\u0436\\u0438\\u0442\\u044c \\n\\u0441\\u043e\\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u044b\\u0439 \\u0438&nbsp;\\u0431\\u0435\\u0437\\u043e\\u043f\\u0430\\u0441\\u043d\\u044b\\u0439 \\u043a\\u0430\\u043d\\u0430\\u043b \\u0443\\u043f\\u0440\\u0430\\u0432\\u043b\\u0435\\u043d\\u0438\\u044f \\u0432\\u0430\\u0448\\u0438\\u043c \\u0441\\u0447\\u0435\\u0442\\u043e\\u043c&nbsp;\\u2014 \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u0443 \\n\\u0418\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442-\\u0431\\u0430\\u043d\\u043a-\\u043a\\u043b\\u0438\\u0435\\u043d\\u0442 <a href=\\"https:\\/\\/gws.unicredit.ru\\" target=\\"_blank\\">Business.Online<\\/a>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"hiA-Tnlgog","type":"paragraph","data":{"text":"\\u0420\\u0435\\u043a\\u043e\\u043c\\u0435\\u043d\\u0434\\u0443\\u0435\\u043c \\u0442\\u0430\\u043a\\u0436\\u0435 \\u0432\\u043e\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u0442\\u044c\\u0441\\u044f \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u043e\\u0439 <a href=\\"\\/onlayn-bank\\/distantsionnoe-obsluzhivanie?tab=a80709bb\\" target=\\"_self\\">SMS.UniCredit<\\/a>,\\n \\u043a\\u043e\\u0442\\u043e\\u0440\\u0430\\u044f \\u043f\\u043e\\u0437\\u0432\\u043e\\u043b\\u0438\\u0442 \\u0432\\u0430\\u043c \\u043e\\u043f\\u0435\\u0440\\u0430\\u0442\\u0438\\u0432\\u043d\\u043e \\u043f\\u043e\\u043b\\u0443\\u0447\\u0430\\u0442\\u044c \\u043d\\u0430&nbsp;\\u0432\\u0430\\u0448 \\u043c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d \\nSMS-\\u0441\\u043e\\u043e\\u0431\\u0449\\u0435\\u043d\\u0438\\u044f \\u043e\\u0431&nbsp;\\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u044f\\u0445, \\u043f\\u0440\\u043e\\u0432\\u0435\\u0434\\u0435\\u043d\\u043d\\u044b\\u0445 \\u043f\\u043e&nbsp;\\u0432\\u0430\\u0448\\u0435\\u0439 \\u043b\\u0438\\u0447\\u043d\\u043e\\u0439 \\u0438\\u043b\\u0438 \\n\\u043a\\u043e\\u0440\\u043f\\u043e\\u0440\\u0430\\u0442\\u0438\\u0432\\u043d\\u043e\\u0439 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u043e\\u0439 \\u043a\\u0430\\u0440\\u0442\\u0435, \\u0430&nbsp;\\u0442\\u0430\\u043a\\u0436\\u0435 \\u043e&nbsp;\\u0434\\u043e\\u0441\\u0442\\u0443\\u043f\\u043d\\u043e\\u043c \\u043e\\u0441\\u0442\\u0430\\u0442\\u043a\\u0435 \\u043d\\u0430&nbsp;\\u043a\\u0430\\u0440\\u0442\\u0435."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199fe53-620c-714e-bae0-4126972cb598',
                ],
                2 => [
                    'id' => 1759,
                    'title' => 'Интернет-банк Business.Online',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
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
                        'content' => '{"time":1768464985130,"blocks":[{"id":"7Nscen0nx-","type":"paragraph","data":{"text":"<a href=\\"https:\\/\\/gws.unicredit.ru\\/\\" target=\\"_blank\\">Business.Online<\\/a>&nbsp;\\u2014&nbsp;\\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u0430 \\u0434\\u0438\\u0441\\u0442\\u0430\\u043d\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u0433\\u043e \\u043e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u044f, \\u043e\\u0441\\u043d\\u043e\\u0432\\u0430\\u043d\\u043d\\u0430\\u044f \\u043d\\u0430&nbsp;web-\\u0442\\u0435\\u0445\\u043d\\u043e\\u043b\\u043e\\u0433\\u0438\\u044f\\u0445."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"2-1pIEO8qA","type":"paragraph","data":{"text":"\\u0413\\u043b\\u0430\\u0432\\u043d\\u044b\\u043c\\u0438 \\u043f\\u0440\\u0435\\u0438\\u043c\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u0430\\u043c\\u0438 \\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u044b \\u044f\\u0432\\u043b\\u044f\\u044e\\u0442\\u0441\\u044f \\u043c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u044c \\u0438&nbsp;\\u0432\\u043e\\u0437\\u043c\\u043e\\u0436\\u043d\\u043e\\u0441\\u0442\\u044c \\u043e\\u0442\\u0441\\u043b\\u0435\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u044f \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0439 \\u0432&nbsp;\\u0440\\u0435\\u0430\\u043b\\u044c\\u043d\\u043e\\u043c \\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u0438. \\u0414\\u043b\\u044f \\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f \\u044d\\u0442\\u043e\\u0439 \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u044b \\u043d\\u0443\\u0436\\u0435\\u043d \\u0434\\u043e\\u0441\\u0442\\u0443\\u043f \\u0432&nbsp;\\u0438\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442, \\u0430&nbsp;\\u0440\\u0430\\u0431\\u043e\\u0442\\u0430\\u0442\\u044c \\u0441&nbsp;\\u043d\\u0435\\u044e \\u0442\\u0430\\u043a&nbsp;\\u0436\\u0435 \\u043b\\u0435\\u0433\\u043a\\u043e, \\u043a\\u0430\\u043a \\u0438&nbsp;\\u0441&nbsp;\\u043b\\u044e\\u0431\\u044b\\u043c \\u0438\\u043d\\u0442\\u0435\\u0440\\u0430\\u043a\\u0442\\u0438\\u0432\\u043d\\u044b\\u043c \\u0441\\u0430\\u0439\\u0442\\u043e\\u043c \\u0432&nbsp;\\u0438\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442\\u0435."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"Wx-XEXhxTZ","type":"paragraph","data":{"text":"\\u0421\\u0438\\u0441\\u0442\\u0435\\u043c\\u0430 \\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u0443\\u0435\\u0442\\u0441\\u044f UniCredit Group \\u0432\\u043e&nbsp;\\u0432\\u0441\\u0435\\u0445 \\u0441\\u0442\\u0440\\u0430\\u043d\\u0430\\u0445 \\u0426\\u0435\\u043d\\u0442\\u0440\\u0430\\u043b\\u044c\\u043d\\u043e\\u0439 \\u0438&nbsp;\\u0412\\u043e\\u0441\\u0442\\u043e\\u0447\\u043d\\u043e\\u0439 \\u0415\\u0432\\u0440\\u043e\\u043f\\u044b."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"teX14RgiDs","type":"paragraph","data":{"text":"\\u0415\\u0441\\u043b\\u0438 \\u0432\\u044b&nbsp;\\u043f\\u0435\\u0440\\u0432\\u044b\\u0439 \\u0440\\u0430\\u0437 \\u043d\\u0430\\u0447\\u0438\\u043d\\u0430\\u0435\\u0442\\u0435 \\u0440\\u0430\\u0431\\u043e\\u0442\\u0430\\u0442\\u044c \\u0441&nbsp;\\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u043e\\u0439 \\u0414\\u0411\\u041e \\u0438\\u043b\\u0438 \\u0432\\u0430\\u043c \\u043d\\u0443\\u0436\\u043d\\u044b \\u0434\\u043e\\u043f\\u043e\\u043b\\u043d\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0435 \\u0434\\u0435\\u0442\\u0430\\u043b\\u0438 \\u043f\\u043e&nbsp;\\u0440\\u0430\\u0431\\u043e\\u0442\\u0435 \\u0441&nbsp;Business.Online, \\u0440\\u0435\\u043a\\u043e\\u043c\\u0435\\u043d\\u0434\\u0443\\u0435\\u043c \\u043e\\u0437\\u043d\\u0430\\u043a\\u043e\\u043c\\u0438\\u0442\\u044c\\u0441\\u044f \\u0441&nbsp;<a href=\\"\\/documents\\/Business.Online.pdf\\" target=\\"_blank\\">\\u041f\\u043e\\u043b\\u043d\\u044b\\u043c \\u0440\\u0443\\u043a\\u043e\\u0432\\u043e\\u0434\\u0441\\u0442\\u0432\\u043e\\u043c \\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u0442\\u0435\\u043b\\u044f<\\/a>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '01999f72-82f0-7119-a5c2-919c69c45303',
                ],
                3 => [
                    'id' => 1696,
                    'title' => 'Полезные сервисы',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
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
                        'tab_mobile_type' => 'column',
                        'currency_rates' => [
                            1 => [
                                'title' => 'Счета физ/юрлиц',
                            ],
                            2 => [
                                'title' => 'Обменные пункты',
                                'groups' => [
                                    0 => 'GBP/RUR/cash',
                                    1 => 'JPY/RUR/cash',
                                ],
                            ],
                            3 => [
                                'title' => 'Карточные операции',
                                'groups' => [
                                    0 => 'USD/CNY/atm',
                                    1 => 'USD/RUR/atm',
                                ],
                            ],
                        ],
                        'info_text' => 'Курсы обмена валют могут изменяться в течение дня. При их изменении информация на сайте может обновляться с временными задержками. В праздничные и выходные дни курсы валют на сайте банка не обновляются.<br><br>
Уточнить актуальный курс и условия обмена иностранной валюты вы можете в <a href="/ofisy-i-bankomaty">любом отделении</a> ЮниКредит Банка или по телефону Информационного центра: 8 800 700 10 20 (бесплатно по России).',
                        'buttons' => [
                            0 => [
                                'name' => 'Все курсы',
                                'link' => '/servisy/kursy-valyut',
                            ],
                        ],
                        'links' => [
                            0 => [
                                'name' => 'Найти отделения и банкоматы',
                                'text' => 'Адреса на карте, режим работы офисов',
                                'link' => '/ofisy-i-bankomaty',
                            ],
                            1 => [
                                'name' => 'Перевести деньги',
                                'text' => 'Моментальные переводы с карты на карту',
                                'link' => '/servisy/perevod-s-karty-na-kartu',
                            ],
                            2 => [
                                'name' => 'Погасить кредит',
                                'text' => 'Оплата с карты любого российского банка',
                                'link' => '/zaemschikam/kak-pogashat-kredit',
                            ],
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b94c-a58c-72e2-ad63-ad0d8612d873',
                ],
            ],
        ];
    }
};
