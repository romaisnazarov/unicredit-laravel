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
                    'id' => '0199b99f-faf1-72b6-a7f6-acf73c8ed257',
                    'active' => true,
                    'sort' => 80,
                    'page_builder_id' => '494f1cb2-692a-4d12-84de-aae8d9bdc00a',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1360,
                    'title' => 'Управление финансами',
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
                        'content' => '{"time":1766405800040,"blocks":[{"id":"7k71Tdayff","type":"paragraph","data":{"text":"<b>\\u041c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0438 \\u0438\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442-\\u0431\\u0430\\u043d\\u043a<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"3QTpnnElH_","type":"paragraph","data":{"text":"\\u041f\\u0440\\u043e\\u0432\\u0435\\u0440\\u044f\\u0439\\u0442\\u0435 \\u0432\\u0430\\u0448\\u0438 \\u0441\\u0447\\u0435\\u0442\\u0430, \\u043e\\u043f\\u043b\\u0430\\u0447\\u0438\\u0432\\u0430\\u0439\\u0442\\u0435 \\u0416\\u041a\\u0423, \\u0438\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442, \\u043c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u0443\\u044e \\u0441\\u0432\\u044f\\u0437\\u044c \\u0438 \\u0434\\u0440\\u0443\\u0433\\u0438\\u0435 \\u0443\\u0441\\u043b\\u0443\\u0433\\u0438 \\u0431\\u0435\\u0437 \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u0438."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"US3Q7tM_OK","type":"paragraph","data":{"text":"\\u0421\\u043f\\u043e\\u0441\\u043e\\u0431\\u044b \\u043f\\u043e\\u043f\\u043e\\u043b\\u043d\\u0435\\u043d\\u0438\\u044f \\u043a\\u0430\\u0440\\u0442\\u044b \\u0432 \\u043c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u043e\\u043c \\u043f\\u0440\\u0438\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0438 Mobile.UniCredit<sup>3<\\/sup>:"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"F8ieUYyVRi","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u0441 \\u043a\\u0430\\u0440\\u0442\\u044b \\u043d\\u0430 \\u043a\\u0430\\u0440\\u0442\\u0443 \\u0438 \\u0441 \\u043a\\u0430\\u0440\\u0442\\u044b \\u043d\\u0430 \\u0441\\u0447\\u0435\\u0442","meta":[],"items":[]},{"content":"\\u043f\\u043e \\u043d\\u043e\\u043c\\u0435\\u0440\\u0443 \\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d\\u0430 \\u0441 \\u043f\\u043e\\u043c\\u043e\\u0449\\u044c\\u044e&nbsp;<a href=\\"\\/onlayn-bank\\/distantsionnoe-obsluzhivanie?tab=a2c108f7\\" target=\\"_self\\">\\u0421\\u0438\\u0441\\u0442\\u0435\\u043c\\u044b \\u0431\\u044b\\u0441\\u0442\\u0440\\u044b\\u0445 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0435\\u0439 (\\u0421\\u0411\\u041f)<\\/a>","meta":[],"items":[]},{"content":"\\u043f\\u0435\\u0440\\u0435\\u0432\\u043e\\u0434 \\u0441\\u043e \\u0441\\u0447\\u0435\\u0442\\u0430 \\u0432 \\u0434\\u0440\\u0443\\u0433\\u043e\\u043c \\u0431\\u0430\\u043d\\u043a\\u0435","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}},{"id":"O1_ASpv4KI","type":"paragraph","data":{"text":"&nbsp;"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"8O-Kp2zgCy","type":"paragraph","data":{"text":"<b>\\u0420\\u0430\\u0441\\u0445\\u043e\\u0434\\u044b \\u043f\\u043e\\u0434 \\u043a\\u043e\\u043d\\u0442\\u0440\\u043e\\u043b\\u0435\\u043c<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"eQuCSEiZHq","type":"paragraph","data":{"text":"\\u0411\\u043b\\u0430\\u0433\\u043e\\u0434\\u0430\\u0440\\u044f \\u0441\\u0435\\u0440\\u0432\\u0438\\u0441\\u0443 SMS.UniCredit<sup>4<\\/sup> \\u0432\\u044b \\u0431\\u0443\\u0434\\u0435\\u0442\\u0435 \\u043f\\u043e\\u043b\\u0443\\u0447\\u0430\\u0442\\u044c \\u0421\\u041c\\u0421 \\u043f\\u0440\\u0438 \\u043b\\u044e\\u0431\\u044b\\u0445 \\u0441\\u043f\\u0438\\u0441\\u0430\\u043d\\u0438\\u044f\\u0445 \\u0438 \\u043f\\u043e\\u0441\\u0442\\u0443\\u043f\\u043b\\u0435\\u043d\\u0438\\u044f\\u0445 \\u0434\\u0435\\u043d\\u0435\\u0433 \\u043d\\u0430 \\u0441\\u0447\\u0435\\u0442 \\u0434\\u0435\\u0431\\u0435\\u0442\\u043e\\u0432\\u043e\\u0439 \\u043a\\u0430\\u0440\\u0442\\u044b. \\u041a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u044f \\u0441\\u043e\\u0441\\u0442\\u0430\\u0432\\u0438\\u0442 89&nbsp;\\u20bd \\u0432 \\u043c\\u0435\\u0441\\u044f\\u0446<sup>5<\\/sup>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b99f-faf1-72b6-a7f6-acf73c8ed257',
                ],
            ],
        ];
    }
};
