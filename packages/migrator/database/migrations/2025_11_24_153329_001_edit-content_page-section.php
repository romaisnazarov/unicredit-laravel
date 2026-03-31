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
                    'id' => '0199b917-cf4e-702c-b374-80087cddc114',
                    'active' => true,
                    'sort' => 80,
                    'page_builder_id' => '62e20d4e-f7df-4755-8f56-f6ad356df4ce',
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
                    'id' => 1202,
                    'title' => 'Возмещение',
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
                        'content' => '{"time":1763986195558,"blocks":[{"id":"lNqKBpGzPQ","type":"paragraph","data":{"text":"\\u0414\\u043b\\u044f&nbsp;<a href=\\"\\/poryadok-i-razmer-polucheniya-vozmescheniya-po-vkladam-v-sootvetstvii-s-federal-nym-zakonom-o-strahovanii-vkladov-fizicheskih-lits-v-bankah-rossiyskoy-federatsii\\">\\u043f\\u043e\\u043b\\u0443\\u0447\\u0435\\u043d\\u0438\\u044f \\u0432\\u043e\\u0437\\u043c\\u0435\\u0449\\u0435\\u043d\\u0438\\u044f<\\/a>&nbsp;\\u043f\\u043e&nbsp;\\u0432\\u043a\\u043b\\u0430\\u0434\\u0430\\u043c \\u0432\\u043a\\u043b\\u0430\\u0434\\u0447\\u0438\\u043a \\u0434\\u043e\\u043b\\u0436\\u0435\\u043d \\u043f\\u0440\\u0435\\u0434\\u0441\\u0442\\u0430\\u0432\\u0438\\u0442\\u044c \\u0432&nbsp;\\u0410\\u0433\\u0435\\u043d\\u0442\\u0441\\u0442\\u0432\\u043e \\u043f\\u043e&nbsp;\\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u0438\\u044e \\u0432\\u043a\\u043b\\u0430\\u0434\\u043e\\u0432 (\\u0435\\u0433\\u043e \\u0443\\u043f\\u043e\\u043b\\u043d\\u043e\\u043c\\u043e\\u0447\\u0435\\u043d\\u043d\\u043e\\u043c\\u0443 \\u0431\\u0430\\u043d\\u043a\\u0443-\\u0430\\u0433\\u0435\\u043d\\u0442\\u0443) \\u0437\\u0430\\u044f\\u0432\\u043b\\u0435\\u043d\\u0438\\u0435 \\u0438&nbsp;\\u0434\\u043e\\u043a\\u0443\\u043c\\u0435\\u043d\\u0442\\u044b, \\u0443\\u0434\\u043e\\u0441\\u0442\\u043e\\u0432\\u0435\\u0440\\u044f\\u044e\\u0449\\u0438\\u0435 \\u0435\\u0433\\u043e \\u043b\\u0438\\u0447\\u043d\\u043e\\u0441\\u0442\\u044c. \\u0421\\u0434\\u0435\\u043b\\u0430\\u0442\\u044c \\u044d\\u0442\\u043e \\u043c\\u043e\\u0436\\u043d\\u043e \\u0432&nbsp;\\u043b\\u044e\\u0431\\u043e\\u0435 \\u0432\\u0440\\u0435\\u043c\\u044f \\u0441\\u043e&nbsp;\\u0434\\u043d\\u044f \\u043d\\u0430\\u0441\\u0442\\u0443\\u043f\\u043b\\u0435\\u043d\\u0438\\u044f \\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u043e\\u0433\\u043e \\u0441\\u043b\\u0443\\u0447\\u0430\\u044f \\u0434\\u043e&nbsp;\\u0437\\u0430\\u0432\\u0435\\u0440\\u0448\\u0435\\u043d\\u0438\\u044f \\u0432&nbsp;\\u0431\\u0430\\u043d\\u043a\\u0435 \\u043a\\u043e\\u043d\\u043a\\u0443\\u0440\\u0441\\u043d\\u043e\\u0433\\u043e \\u043f\\u0440\\u043e\\u0438\\u0437\\u0432\\u043e\\u0434\\u0441\\u0442\\u0432\\u0430, \\u043a\\u043e\\u0442\\u043e\\u0440\\u043e\\u0435 \\u0434\\u043b\\u0438\\u0442\\u0441\\u044f, \\u043a\\u0430\\u043a \\u043f\\u0440\\u0430\\u0432\\u0438\\u043b\\u043e, \\u0434\\u043e&nbsp;2&nbsp;\\u043b\\u0435\\u0442. \\u0422\\u0440\\u0435\\u0431\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f \\u00ab\\u043e\\u043f\\u043e\\u0437\\u0434\\u0430\\u0432\\u0448\\u0438\\u0445\\u00bb \\u0431\\u0443\\u0434\\u0443\\u0442 \\u0443\\u0434\\u043e\\u0432\\u043b\\u0435\\u0442\\u0432\\u043e\\u0440\\u044f\\u0442\\u044c\\u0441\\u044f \\u0432&nbsp;\\u0438\\u0441\\u043a\\u043b\\u044e\\u0447\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0445 \\u0441\\u043b\\u0443\\u0447\\u0430\\u044f\\u0445, \\u043d\\u0430\\u043f\\u0440\\u0438\\u043c\\u0435\\u0440, \\u043f\\u0440\\u0438 \\u0442\\u044f\\u0436\\u0435\\u043b\\u043e\\u0439 \\u0431\\u043e\\u043b\\u0435\\u0437\\u043d\\u0438, \\u0434\\u043b\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0439 \\u0437\\u0430\\u0433\\u0440\\u0430\\u043d\\u0438\\u0447\\u043d\\u043e\\u0439 \\u043a\\u043e\\u043c\\u0430\\u043d\\u0434\\u0438\\u0440\\u043e\\u0432\\u043a\\u0435."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"vKtAmhn6x1","type":"paragraph","data":{"text":"\\u0412\\u044b\\u043f\\u043b\\u0430\\u0442\\u0430 \\u0432\\u043e\\u0437\\u043c\\u0435\\u0449\\u0435\\u043d\\u0438\\u044f \\u043f\\u043e&nbsp;\\u0432\\u043a\\u043b\\u0430\\u0434\\u0430\\u043c \\u043f\\u0440\\u043e\\u0438\\u0437\\u0432\\u043e\\u0434\\u0438\\u0442\\u0441\\u044f \\u0410\\u0433\\u0435\\u043d\\u0442\\u0441\\u0442\\u0432\\u043e\\u043c \\u0432&nbsp;\\u0441\\u043e\\u043e\\u0442\\u0432\\u0435\\u0442\\u0441\\u0442\\u0432\\u0438\\u0438 \\u0441&nbsp;\\u0440\\u0435\\u0435\\u0441\\u0442\\u0440\\u043e\\u043c \\u043e\\u0431\\u044f\\u0437\\u0430\\u0442\\u0435\\u043b\\u044c\\u0441\\u0442\\u0432 \\u0431\\u0430\\u043d\\u043a\\u0430 \\u043f\\u0435\\u0440\\u0435\\u0434 \\u0432\\u043a\\u043b\\u0430\\u0434\\u0447\\u0438\\u043a\\u0430\\u043c\\u0438, \\u0444\\u043e\\u0440\\u043c\\u0438\\u0440\\u0443\\u0435\\u043c\\u044b\\u043c \\u0431\\u0430\\u043d\\u043a\\u043e\\u043c, \\u0432&nbsp;\\u043e\\u0442\\u043d\\u043e\\u0448\\u0435\\u043d\\u0438\\u0438 \\u043a\\u043e\\u0442\\u043e\\u0440\\u043e\\u0433\\u043e \\u043d\\u0430\\u0441\\u0442\\u0443\\u043f\\u0438\\u043b \\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u043e\\u0439 \\u0441\\u043b\\u0443\\u0447\\u0430\\u0439, \\u0432&nbsp;\\u0442\\u0435\\u0447\\u0435\\u043d\\u0438\\u0435 \\u0442\\u0440\\u0435\\u0445 \\u0434\\u043d\\u0435\\u0439 \\u0441\\u043e&nbsp;\\u0434\\u043d\\u044f \\u043f\\u0440\\u0435\\u0434\\u0441\\u0442\\u0430\\u0432\\u043b\\u0435\\u043d\\u0438\\u044f \\u0432\\u043a\\u043b\\u0430\\u0434\\u0447\\u0438\\u043a\\u043e\\u043c \\u0432&nbsp;\\u0410\\u0433\\u0435\\u043d\\u0442\\u0441\\u0442\\u0432\\u043e \\u0434\\u043e\\u043a\\u0443\\u043c\\u0435\\u043d\\u0442\\u043e\\u0432, \\u043d\\u043e&nbsp;\\u043d\\u0435&nbsp;\\u0440\\u0430\\u043d\\u0435\\u0435 14&nbsp;\\u0434\\u043d\\u0435\\u0439 \\u0441\\u043e&nbsp;\\u0434\\u043d\\u044f \\u043d\\u0430\\u0441\\u0442\\u0443\\u043f\\u043b\\u0435\\u043d\\u0438\\u044f \\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u043e\\u0433\\u043e \\u0441\\u043b\\u0443\\u0447\\u0430\\u044f (\\u044d\\u0442\\u043e\\u0442 \\u043f\\u0435\\u0440\\u0438\\u043e\\u0434 \\u043d\\u0435\\u043e\\u0431\\u0445\\u043e\\u0434\\u0438\\u043c \\u0434\\u043b\\u044f \\u043f\\u043e\\u043b\\u0443\\u0447\\u0435\\u043d\\u0438\\u044f \\u043e\\u0442&nbsp;\\u0431\\u0430\\u043d\\u043a\\u0430 \\u0438\\u043d\\u0444\\u043e\\u0440\\u043c\\u0430\\u0446\\u0438\\u0438 \\u043e&nbsp;\\u0432\\u043a\\u043b\\u0430\\u0434\\u0430\\u0445 \\u0438&nbsp;\\u043e\\u0440\\u0433\\u0430\\u043d\\u0438\\u0437\\u0430\\u0446\\u0438\\u0438 \\u0440\\u0430\\u0441\\u0447\\u0435\\u0442\\u043e\\u0432). \\u0412\\u043e\\u0437\\u043c\\u0435\\u0449\\u0435\\u043d\\u0438\\u0435 \\u043f\\u043e&nbsp;\\u0432\\u043a\\u043b\\u0430\\u0434\\u0430\\u043c \\u0432\\u044b\\u043f\\u043b\\u0430\\u0447\\u0438\\u0432\\u0430\\u0435\\u0442\\u0441\\u044f \\u0432&nbsp;\\u0442\\u0435\\u0447\\u0435\\u043d\\u0438\\u0435 \\u0442\\u0440\\u0435\\u0445 \\u0434\\u043d\\u0435\\u0439 \\u043f\\u043e\\u0441\\u043b\\u0435 \\u043f\\u043e\\u043b\\u0443\\u0447\\u0435\\u043d\\u0438\\u044f \\u043e\\u0442&nbsp;\\u0432\\u043a\\u043b\\u0430\\u0434\\u0447\\u0438\\u043a\\u0430 \\u0441\\u043e\\u0433\\u043b\\u0430\\u0441\\u0438\\u044f \\u043d\\u0430&nbsp;\\u043f\\u0435\\u0440\\u0435\\u0447\\u0438\\u0441\\u043b\\u0435\\u043d\\u0438\\u0435 \\u0435\\u043c\\u0443 \\u043a\\u043e\\u043d\\u043a\\u0440\\u0435\\u0442\\u043d\\u043e\\u0439 \\u0441\\u0443\\u043c\\u043c\\u044b \\u0432\\u043e\\u0437\\u043c\\u0435\\u0449\\u0435\\u043d\\u0438\\u044f \\u043f\\u043e&nbsp;\\u0435\\u0433\\u043e \\u0432\\u043a\\u043b\\u0430\\u0434\\u0430\\u043c."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"gpk_eIphZF","type":"paragraph","data":{"text":"\\u0423\\u0447\\u0430\\u0441\\u0442\\u0438\\u0435 \\u0432&nbsp;\\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u0435 \\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f \\u043e\\u0431\\u044f\\u0437\\u0430\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e \\u0434\\u043b\\u044f \\u0432\\u0441\\u0435\\u0445 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432, \\u0438\\u043c\\u0435\\u044e\\u0449\\u0438\\u0445 \\u043f\\u0440\\u0430\\u0432\\u043e \\u043d\\u0430&nbsp;\\u0440\\u0430\\u0431\\u043e\\u0442\\u0443 \\u0441&nbsp;\\u0447\\u0430\\u0441\\u0442\\u043d\\u044b\\u043c\\u0438 \\u0432\\u043a\\u043b\\u0430\\u0434\\u0430\\u043c\\u0438. \\u0412\\u043a\\u043b\\u0430\\u0434\\u044b \\u0441\\u0447\\u0438\\u0442\\u0430\\u044e\\u0442\\u0441\\u044f \\u0437\\u0430\\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u043d\\u044b\\u043c\\u0438 \\u0441\\u043e&nbsp;\\u0434\\u043d\\u044f \\u0432\\u043a\\u043b\\u044e\\u0447\\u0435\\u043d\\u0438\\u044f \\u0431\\u0430\\u043d\\u043a\\u0430 \\u0432&nbsp;\\u0440\\u0435\\u0435\\u0441\\u0442\\u0440 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432&nbsp;\\u2014 \\u0443\\u0447\\u0430\\u0441\\u0442\\u043d\\u0438\\u043a\\u043e\\u0432 \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u044b."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"b4TQpOgzzn","type":"paragraph","data":{"text":"<b>\\u041f\\u043e&nbsp;\\u0432\\u043e\\u043f\\u0440\\u043e\\u0441\\u0430\\u043c, \\u0432\\u043e\\u0437\\u043d\\u0438\\u043a\\u0430\\u044e\\u0449\\u0438\\u043c \\u0443&nbsp;\\u0432\\u043a\\u043b\\u0430\\u0434\\u0447\\u0438\\u043a\\u043e\\u0432 \\u0432&nbsp;\\u0441\\u0432\\u044f\\u0437\\u0438 \\u0441&nbsp;\\u0434\\u0435\\u0439\\u0441\\u0442\\u0432\\u0438\\u0435\\u043c \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c\\u044b \\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f \\u0432\\u043a\\u043b\\u0430\\u0434\\u043e\\u0432 \\u043e\\u0431\\u0440\\u0430\\u0449\\u0430\\u0439\\u0442\\u0435\\u0441\\u044c \\u0432&nbsp;<\\/b><a href=\\"http:\\/\\/www.asv.org.ru\\/\\" target=\\"_blank\\"><b>\\u00ab\\u0410\\u0433\\u0435\\u043d\\u0442\\u0441\\u0442\\u0432\\u043e \\u043f\\u043e&nbsp;\\u0441\\u0442\\u0440\\u0430\\u0445\\u043e\\u0432\\u0430\\u043d\\u0438\\u044e \\u0432\\u043a\\u043b\\u0430\\u0434\\u043e\\u0432\\u00bb<\\/b><\\/a>&nbsp;<b>\\u043f\\u043e&nbsp;\\u0442\\u0435\\u043b\\u0435\\u0444\\u043e\\u043d\\u0443 \\u00ab\\u0433\\u043e\\u0440\\u044f\\u0447\\u0435\\u0439 \\u043b\\u0438\\u043d\\u0438\\u0438\\u00bb: 8-800-200-08-05<\\/b>&nbsp;(\\u0431\\u0435\\u0441\\u043f\\u043b\\u0430\\u0442\\u043d\\u044b\\u0439 \\u0437\\u0432\\u043e\\u043d\\u043e\\u043a \\u043f\\u043e&nbsp;\\u0420\\u043e\\u0441\\u0441\\u0438\\u0438)."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b917-cf4e-702c-b374-80087cddc114',
                ],
            ],
        ];
    }
};
