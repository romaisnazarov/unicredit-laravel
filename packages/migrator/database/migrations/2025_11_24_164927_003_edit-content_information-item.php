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
                    'id' => '0199b988-f858-728e-b0fe-67ce068f096a',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 50,
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                    'information_tab_id' => '01994c0c-2682-72f8-bbbc-a5f34005bc0e',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Банкоматы<br> ЮниКредит Банка',
                        'description' => null,
                        'content' => '{"time":1763989323989,"blocks":[{"id":"FFjellEFdU","type":"paragraph","data":{"text":"\\u0412\\u043d\\u0435\\u0441\\u0435\\u043d\\u0438\\u0435 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432 \\u0441&nbsp;\\u043f\\u043e\\u043c\\u043e\\u0449\\u044c\\u044e \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u043e\\u0439 \\u043a\\u0430\\u0440\\u0442\\u044b \\u0447\\u0435\\u0440\\u0435\\u0437 \\u0431\\u0430\\u043d\\u043a\\u043e\\u043c\\u0430\\u0442\\u044b \\u0441&nbsp;\\u0444\\u0443\\u043d\\u043a\\u0446\\u0438\\u0435\\u0439 \\u043f\\u0440\\u0438\\u0435\\u043c\\u0430 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 (cash-in) \\u0438&nbsp;\\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0442\\u0435\\u0440\\u043c\\u0438\\u043d\\u0430\\u043b\\u044b \\u0411\\u0430\\u043d\\u043a\\u0430&nbsp;\\u2014&nbsp;<b>\\u0431\\u0435\\u0437 \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u0438<\\/b>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"p3dm3g-9dk","type":"paragraph","data":{"text":"<b>\\u041f\\u043e\\u0447\\u0435\\u043c\\u0443 \\u044d\\u0442\\u043e \\u0443\\u0434\\u043e\\u0431\\u043d\\u043e?<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"LBmrpTzFfZ","type":"paragraph","data":{"text":"&lt;ul class=\\"list\\"&gt;&lt;li&gt;&lt;a href=\\"\\/ofisy-i-bankomaty\\"&gt;\\u0428\\u0438\\u0440\\u043e\\u043a\\u0430\\u044f \\u0441\\u0435\\u0442\\u044c&amp;nbsp;\\u0431\\u0430\\u043d\\u043a\\u043e\\u043c\\u0430\\u0442\\u043e\\u0432 \\u0438 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0442\\u0435\\u0440\\u043c\\u0438\\u043d\\u0430\\u043b\\u043e\\u0432&lt;\\/a&gt;&lt;\\/li&gt;&lt;li&gt;\\u0411\\u043e\\u043b\\u044c\\u0448\\u0438\\u043d\\u0441\\u0442\\u0432\\u043e \\u0431\\u0430\\u043d\\u043a\\u043e\\u043c\\u0430\\u0442\\u043e\\u0432 \\u0441 \\u0444\\u0443\\u043d\\u043a\\u0446\\u0438\\u0435\\u0439 \\u043f\\u0440\\u0438\\u0435\\u043c\\u0430 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 \\u0438 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0442\\u0435\\u0440\\u043c\\u0438\\u043d\\u0430\\u043b\\u043e\\u0432 \\u0411\\u0430\\u043d\\u043a\\u0430 \\u0440\\u0430\\u0431\\u043e\\u0442\\u0430\\u044e\\u0442 \\u043a\\u0440\\u0443\\u0433\\u043b\\u043e\\u0441\\u0443\\u0442\\u043e\\u0447\\u043d\\u043e, \\u0432\\u043d\\u0435\\u0441\\u0442\\u0438 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436 \\u043c\\u043e\\u0436\\u043d\\u043e \\u0432 \\u043b\\u044e\\u0431\\u043e\\u0435 \\u0432\\u0440\\u0435\\u043c\\u044f&lt;\\/li&gt;&lt;li&gt;&lt;a href=\\"\\/onlayn-bank\\/distantsionnoe-obsluzhivanie\\"&gt;\\u041a\\u0440\\u0430\\u0442\\u0447\\u0430\\u0439\\u0448\\u0438\\u0435 \\u0441\\u0440\\u043e\\u043a\\u0438&lt;\\/a&gt; \\u0437\\u0430\\u0447\\u0438\\u0441\\u043b\\u0435\\u043d\\u0438\\u044f \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0435\\u0439&lt;\\/li&gt;&lt;\\/ul&gt;"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199b988-f858-728e-b0fe-67ce068f096a',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '0',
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
        ];
    }
};
