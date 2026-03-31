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
                    'id' => '0199995f-0f73-7041-9652-7f79beac9737',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 1,
                    'information_id' => '0197f85d-069a-70b5-9d2b-671541f16058',
                    'information_tab_id' => '0197f861-63d7-71d7-a2a0-c173d5bd9ad4',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Индивидуальный предприниматель предоставляет',
                        'description' => null,
                        'content' => '{"time":1759214905497,"blocks":[{"id":"X4tgwoQQis","type":"paragraph","data":{"text":"\\u0418\\u043d\\u0434\\u0438\\u0432\\u0438\\u0434\\u0443\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439 \\u043f\\u0440\\u0435\\u0434\\u043f\\u0440\\u0438\\u043d\\u0438\\u043c\\u0430\\u0442\\u0435\\u043b\\u044c \\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u044f\\u0435\\u0442"},"tunes":{"paragraphType":{"typeClassName":"text-hero"},"opacityTune":{"opacityClass":""}}},{"id":"JTXn1NeeIm","type":"list","data":{"style":"ordered","meta":{"counterType":"numeric"},"items":[{"content":"\\u0434\\u043e\\u043a\\u0443\\u043c\\u0435\\u043d\\u0442, \\u0443\\u0434\\u043e\\u0441\\u0442\\u043e\\u0432\\u0435\\u0440\\u044f\\u044e\\u0449\\u0438\\u0439 \\u043b\\u0438\\u0447\\u043d\\u043e\\u0441\\u0442\\u044c","meta":[],"items":[]},{"content":"\\u0434\\u043e\\u0433\\u043e\\u0432\\u043e\\u0440 \\u0430\\u0440\\u0435\\u043d\\u0434\\u044b \\u0438\\u043b\\u0438 \\u0441\\u0432\\u0438\\u0434\\u0435\\u0442\\u0435\\u043b\\u044c\\u0441\\u0442\\u0432\\u043e \\u043e&nbsp;\\u0441\\u043e\\u0431\\u0441\\u0442\\u0432\\u0435\\u043d\\u043d\\u043e\\u0441\\u0442\\u0438\\/\\u0432\\u044b\\u043f\\u0438\\u0441\\u043a\\u0430 \\u0415\\u0413\\u0420\\u041d","meta":[],"items":[]},{"content":"\\u043b\\u0438\\u0446\\u0435\\u043d\\u0437\\u0438\\u0438 (\\u0440\\u0430\\u0437\\u0440\\u0435\\u0448\\u0435\\u043d\\u0438\\u044f), \\u0432\\u044b\\u0434\\u0430\\u043d\\u043d\\u044b\\u0435 \\u044e\\u0440\\u0438\\u0434\\u0438\\u0447\\u0435\\u0441\\u043a\\u043e\\u043c\\u0443 \\u043b\\u0438\\u0446\\u0443 \\u0432&nbsp;\\u0443\\u0441\\u0442\\u0430\\u043d\\u043e\\u0432\\u043b\\u0435\\u043d\\u043d\\u043e\\u043c \\u043f\\u043e\\u0440\\u044f\\u0434\\u043a\\u0435 \\u043d\\u0430&nbsp;\\u043f\\u0440\\u0430\\u0432\\u043e \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u0435\\u043d\\u0438\\u044f \\u0434\\u0435\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u0438, \\u043f\\u043e\\u0434\\u043b\\u0435\\u0436\\u0430\\u0449\\u0435\\u0439 \\u043b\\u0438\\u0446\\u0435\\u043d\\u0437\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u0438\\u044e","meta":[],"items":[]},{"content":"\\u043e\\u0434\\u0438\\u043d \\u0438\\u0437&nbsp;\\u0434\\u043e\\u043a\\u0443\\u043c\\u0435\\u043d\\u0442\\u043e\\u0432 \\u043e&nbsp;\\u0444\\u0438\\u043d\\u0430\\u043d\\u0441\\u043e\\u0432\\u043e\\u043c \\u043f\\u043e\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0438&nbsp;\\u0418\\u041f\\n\\n","meta":[],"items":[]}]}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199995f-0f73-7041-9652-7f79beac9737',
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
        ];
    }
};
