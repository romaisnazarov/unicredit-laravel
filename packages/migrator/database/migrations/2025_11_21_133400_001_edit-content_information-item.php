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
                    'id' => '0198eaa5-02e3-7365-805b-cc6163e7c06a',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 1,
                    'information_id' => '0198eaa1-944e-71bf-a673-11eb5d72a56a',
                    'information_tab_id' => '0198eaa2-7b54-72cc-89ab-f504d1a30147',
                    'template' => null,
                ],
                1 => [
                    'id' => '0198eb3b-e519-71e8-8596-2c894910fe01',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 3,
                    'information_id' => '0198eaa1-944e-71bf-a673-11eb5d72a56a',
                    'information_tab_id' => '01989e62-b92c-72b1-ab5d-b4c7754504e4',
                    'template' => null,
                ],
                2 => [
                    'id' => '0198eaa3-bab1-700e-8025-81165a182c6e',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 0,
                    'information_id' => '0198eaa1-944e-71bf-a673-11eb5d72a56a',
                    'information_tab_id' => '0198eaa2-2b4c-71f5-b722-a17f29be3d5b',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Депозитарий',
                        'description' => null,
                        'content' => '{"time":1763720780874,"blocks":[{"id":"Vfm4iwDWtS","type":"paragraph","data":{"text":"\\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u0438\\u0439 \\u0410\\u041e&nbsp;\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430 (\\u0434\\u0430\\u043b\\u0435\\u0435&nbsp;\\u2014 \\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u0438\\u0439) \\u0443\\u0441\\u043f\\u0435\\u0448\\u043d\\u043e \\u043e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u0435\\u0442 \\u0441\\u0432\\u043e\\u0438\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u0441&nbsp;1996&nbsp;\\u0433."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"GlE3BDIfGW","type":"paragraph","data":{"text":"25&nbsp;\\u0430\\u043f\\u0440\\u0435\\u043b\\u044f 2003&nbsp;\\u0433.&nbsp;\\u0424\\u0435\\u0434\\u0435\\u0440\\u0430\\u043b\\u044c\\u043d\\u043e\\u0439 \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u0435\\u0439 \\u043f\\u043e&nbsp;\\u0440\\u044b\\u043d\\u043a\\u0443 \\u0446\\u0435\\u043d\\u043d\\u044b\\u0445 \\u0431\\u0443\\u043c\\u0430\\u0433 \\u0431\\u044b\\u043b\\u0430 \\u0432\\u044b\\u0434\\u0430\\u043d\\u0430 \\u043b\\u0438\\u0446\\u0435\\u043d\\u0437\\u0438\\u044f \\u043d\\u0430&nbsp;\\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u0435\\u043d\\u0438\\u0435 \\u0434\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u043d\\u043e\\u0439 \\u0434\\u0435\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u0438 \\u0431\\u0435\\u0437&nbsp;\\u043e\\u0433\\u0440\\u0430\\u043d\\u0438\\u0447\\u0435\\u043d\\u0438\\u044f \\u0441\\u0440\\u043e\\u043a\\u0430 \\u0434\\u0435\\u0439\\u0441\\u0442\\u0432\\u0438\\u044f."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"WPdTHb3QK-","type":"paragraph","data":{"text":"\\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u0438\\u0439 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u0435\\u0442 \\u0441\\u0432\\u043e\\u044e \\u0434\\u0435\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u044c \\u0432&nbsp;\\u0441\\u043e\\u043e\\u0442\\u0432\\u0435\\u0442\\u0441\\u0442\\u0432\\u0438\\u0438 \\u0441&nbsp;<a href=\\"\\/o-nas\\/raskrytie-informatsii\\/raskrytie-informatsii-professionalnym-uchastnikom-rynka-tsennyh-bumag\\">\\u0423\\u0441\\u043b\\u043e\\u0432\\u0438\\u044f\\u043c\\u0438 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u0435\\u043d\\u0438\\u044f \\u0434\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u043d\\u043e\\u0439 \\u0434\\u0435\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u0438<\\/a>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"EsMKPYFz_K","type":"paragraph","data":{"text":"\\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u0438\\u0439 \\u0410\\u041e&nbsp;\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430&nbsp;\\u2014 \\u044d\\u0442\\u043e&nbsp;\\u0443\\u043d\\u0438\\u043a\\u0430\\u043b\\u044c\\u043d\\u043e\\u0435 \\u0441\\u043e\\u0447\\u0435\\u0442\\u0430\\u043d\\u0438\\u0435 \\u043e\\u043f\\u044b\\u0442\\u0430 \\u0441\\u0442\\u0430\\u0440\\u0435\\u0439\\u0448\\u0435\\u0433\\u043e \\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u043e\\u0433\\u043e \\u0431\\u0430\\u043d\\u043a\\u0430 (\\u0431\\u044b\\u0432\\u0448\\u0435\\u0433\\u043e \\u041c\\u0435\\u0436\\u0434\\u0443\\u043d\\u0430\\u0440\\u043e\\u0434\\u043d\\u043e\\u0433\\u043e \\u041c\\u043e\\u0441\\u043a\\u043e\\u0432\\u0441\\u043a\\u043e\\u0433\\u043e \\u0431\\u0430\\u043d\\u043a\\u0430) \\u0441&nbsp;\\u0438\\u043d\\u043e\\u0441\\u0442\\u0440\\u0430\\u043d\\u043d\\u044b\\u043c \\u0443\\u0447\\u0430\\u0441\\u0442\\u0438\\u0435\\u043c \\u0438&nbsp;\\u0441\\u043e\\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u043e\\u0433\\u043e \\u0435\\u0432\\u0440\\u043e\\u043f\\u0435\\u0439\\u0441\\u043a\\u043e\\u0433\\u043e \\u0443\\u0440\\u043e\\u0432\\u043d\\u044f \\u043e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u044f \\u0413\\u0440\\u0443\\u043f\\u043f\\u044b \\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442. \\u0412\\u044b\\u0441\\u043e\\u043a\\u043e\\u043a\\u0432\\u0430\\u043b\\u0438\\u0444\\u0438\\u0446\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u043d\\u044b\\u0435 \\u0441\\u043e\\u0442\\u0440\\u0443\\u0434\\u043d\\u0438\\u043a\\u0438, \\u0441\\u043e\\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u043e\\u0435 \\u0438&nbsp;\\u043d\\u0430\\u0434\\u0451\\u0436\\u043d\\u043e\\u0435 \\u043f\\u0440\\u043e\\u0433\\u0440\\u0430\\u043c\\u043c\\u043d\\u043e\\u0435 \\u043e\\u0431\\u0435\\u0441\\u043f\\u0435\\u0447\\u0435\\u043d\\u0438\\u0435, \\u0448\\u0438\\u0440\\u043e\\u043a\\u0438\\u0439 \\u043f\\u0440\\u043e\\u0434\\u0443\\u043a\\u0442\\u043e\\u0432\\u044b\\u0439 \\u0440\\u044f\\u0434&nbsp;\\u0438&nbsp;\\u0433\\u0438\\u0431\\u043a\\u0438\\u0439 \\u043f\\u043e\\u0434\\u0445\\u043e\\u0434 \\u043a&nbsp;\\u043a\\u0430\\u0436\\u0434\\u043e\\u043c\\u0443 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0443 \\u043f\\u043e\\u0437\\u0432\\u043e\\u043b\\u044f\\u044e\\u0442 \\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u0438\\u044e \\u0437\\u0430\\u043d\\u0438\\u043c\\u0430\\u0442\\u044c \\u043b\\u0438\\u0434\\u0438\\u0440\\u0443\\u044e\\u0449\\u0438\\u0435 \\u043f\\u043e\\u0437\\u0438\\u0446\\u0438\\u0438 \\u043d\\u0430&nbsp;\\u0440\\u044b\\u043d\\u043a\\u0435. \\u041d\\u0430\\u0434\\u0451\\u0436\\u043d\\u043e\\u0441\\u0442\\u044c, \\u0432\\u044b\\u0441\\u043e\\u043a\\u0438\\u0439 \\u0443\\u0440\\u043e\\u0432\\u0435\\u043d\\u044c \\u043e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u044f, \\u0437\\u043d\\u0430\\u043d\\u0438\\u0435 \\u043c\\u0435\\u0436\\u0434\\u0443\\u043d\\u0430\\u0440\\u043e\\u0434\\u043d\\u044b\\u0445 \\u043c\\u0438\\u0440\\u043e\\u0432\\u044b\\u0445 \\u043f\\u0440\\u0430\\u043a\\u0442\\u0438\\u043a \\u0438&nbsp;\\u043f\\u0440\\u043e\\u0444\\u0435\\u0441\\u0441\\u0438\\u043e\\u043d\\u0430\\u043b\\u0438\\u0437\\u043c \\u043d\\u0430\\u0448\\u0435\\u0439 \\u043a\\u043e\\u043c\\u0430\\u043d\\u0434\\u044b&nbsp;\\u2014 \\u0432\\u043e\\u0442&nbsp;\\u0442\\u043e, \\u0447\\u0442\\u043e&nbsp;\\u043e\\u0442\\u043b\\u0438\\u0447\\u0430\\u0435\\u0442 \\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u0438\\u0439 \\u0410\\u041e&nbsp;\\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0411\\u0430\\u043d\\u043a\\u0430."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"wUcorXFURC","type":"paragraph","data":{"text":"\\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u0438\\u0439 \\u0433\\u0430\\u0440\\u0430\\u043d\\u0442\\u0438\\u0440\\u0443\\u0435\\u0442 \\u0441\\u0430\\u043c\\u043e\\u0435 \\u0432\\u043d\\u0438\\u043c\\u0430\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0435 \\u043e\\u0442\\u043d\\u043e\\u0448\\u0435\\u043d\\u0438\\u0435 \\u043f\\u0440\\u0438&nbsp;\\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u0435\\u043d\\u0438\\u0438 \\u0443\\u0441\\u043b\\u0443\\u0433 \\u0441\\u0432\\u043e\\u0438\\u043c \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0430\\u043c. \\u041d\\u0430\\u0448\\u0438 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u044b \\u043e\\u043f\\u0435\\u0440\\u0430\\u0442\\u0438\\u0432\\u043d\\u043e \\u0443\\u0437\\u043d\\u0430\\u044e\\u0442 \\u043e\\u0431\\u043e&nbsp;\\u0432\\u0441\\u0435\\u0445 \\u0438\\u0437\\u043c\\u0435\\u043d\\u0435\\u043d\\u0438\\u044f\\u0445 \\u043d\\u0430&nbsp;\\u0440\\u044b\\u043d\\u043a\\u0435, \\u0430&nbsp;\\u0447\\u043b\\u0435\\u043d\\u0441\\u0442\\u0432\\u043e \\u0432&nbsp;\\u0440\\u0430\\u0437\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 \\u043f\\u0440\\u043e\\u0444\\u0438\\u043b\\u044c\\u043d\\u044b\\u0445 \\u043e\\u0440\\u0433\\u0430\\u043d\\u0438\\u0437\\u0430\\u0446\\u0438\\u044f\\u0445, \\u0430\\u0441\\u0441\\u043e\\u0446\\u0438\\u0430\\u0446\\u0438\\u044f\\u0445 \\u0438&nbsp;\\u0440\\u0430\\u0431\\u043e\\u0447\\u0438\\u0445 \\u0433\\u0440\\u0443\\u043f\\u043f\\u0430\\u0445 \\u043f\\u043e\\u0437\\u0432\\u043e\\u043b\\u044f\\u0435\\u0442 \\u043d\\u0430\\u043c&nbsp;\\u0432&nbsp;\\u043a\\u0440\\u0430\\u0442\\u0447\\u0430\\u0439\\u0448\\u0438\\u0435 \\u0441\\u0440\\u043e\\u043a\\u0438 \\u0430\\u0434\\u0430\\u043f\\u0442\\u0438\\u0440\\u043e\\u0432\\u0430\\u0442\\u044c\\u0441\\u044f \\u043a&nbsp;\\u043d\\u043e\\u0432\\u044b\\u043c \\u0437\\u0430\\u043a\\u043e\\u043d\\u043e\\u0434\\u0430\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u043c \\u0442\\u0440\\u0435\\u0431\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f\\u043c \\u0432&nbsp;\\u043f\\u043e\\u0441\\u0442\\u043e\\u044f\\u043d\\u043d\\u043e \\u043c\\u0435\\u043d\\u044f\\u044e\\u0449\\u0435\\u0439\\u0441\\u044f \\u0441\\u0440\\u0435\\u0434\\u0435."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"Ftf0D-Dbnh","type":"paragraph","data":{"text":"\\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u0438\\u0439 \\u0438\\u043c\\u0435\\u0435\\u0442 \\u043e\\u0442\\u043a\\u0440\\u044b\\u0442\\u044b\\u0435 \\u0441\\u0447\\u0435\\u0442\\u0430 \\u0432&nbsp;\\u041d\\u0420\\u0414&nbsp;\\u0438&nbsp;Euroclear."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0198eaa3-bab1-700e-8025-81165a182c6e',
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
                1 => [
                    'data' => [
                        'title' => 'Услуги',
                        'description' => null,
                        'content' => '{"time":1763720810940,"blocks":[{"id":"uVp1cC4cVk","type":"paragraph","data":{"text":"\\u041f\\u043e\\u0440\\u044f\\u0434\\u043e\\u043a \\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u0435\\u043d\\u0438\\u044f \\u0443\\u0441\\u043b\\u0443\\u0433 \\u0438&amp;nbsp;\\u0435\\u0434\\u0438\\u043d\\u0430\\u044f \\u0434\\u043b\\u044f&amp;nbsp;\\u0432\\u0441\\u0435\\u0445 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u043f\\u0440\\u043e\\u0434\\u043e\\u043b\\u0436\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u044c \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u0433\\u043e &lt;br class=\\"d-none@xs\\"&gt;\\u0434\\u043d\\u044f&amp;nbsp;\\u0441\\u043e\\u0433\\u043b\\u0430\\u0441\\u043d\\u043e \\u0423\\u043a\\u0430\\u0437\\u0430\\u043d\\u0438\\u044e \\u0431\\u0430\\u043d\\u043a\\u0430 \\u0420\\u043e\\u0441\\u0441\\u0438\\u0438 \\u043e\\u0442&amp;nbsp;14.03.2016 \\u2116&amp;nbsp;3980-\\u0423 \\u043e\\u043f\\u0438\\u0441\\u0430\\u043d\\u044b \\u0432&amp;nbsp;&lt;a href=\\"\\/o-nas\\/raskrytie-informatsii\\/raskrytie-informatsii-professionalnym-uchastnikom-rynka-tsennyh-bumag\\"&gt;\\u0423\\u0441\\u043b\\u043e\\u0432\\u0438\\u044f\\u0445 \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u0435\\u043d\\u0438\\u044f &lt;br class=\\"d-none@xs\\"&gt;\\u0434\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u043d\\u043e\\u0439 \\u0434\\u0435\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u0438&lt;\\/a&gt;."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0198eb3b-e519-71e8-8596-2c894910fe01',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '1',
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
                    'content' => null,
                ],
                2 => [
                    'data' => [
                        'title' => 'Интернет Банк-клиент',
                        'description' => null,
                        'content' => '{"time":1763721204811,"blocks":[{"id":"h3UjT9F_m8","type":"paragraph","data":{"text":"\\u0421\\u0438\\u0441\\u0442\\u0435\\u043c\\u0430 \\u0418\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442 \\u0411\\u0430\\u043d\\u043a-\\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u0430 \\u043f\\u043e\\u0437\\u0432\\u043e\\u043b\\u044f\\u0435\\u0442 \\u043d\\u0430\\u043f\\u0440\\u0430\\u0432\\u043b\\u044f\\u0442\\u044c \\u0438&nbsp;\\u043f\\u0440\\u0438\\u043d\\u0438\\u043c\\u0430\\u0442\\u044c \\u043e\\u0442&nbsp;\\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u043a\\u0430\\u043a&nbsp;\\u043f\\u043e\\u0440\\u0443\\u0447\\u0435\\u043d\\u0438\\u044f \\u0414\\u0435\\u043f\\u043e, \\u0442\\u0430\\u043a&nbsp;\\u0438&nbsp;\\u043b\\u044e\\u0431\\u044b\\u0435 \\u0434\\u0440\\u0443\\u0433\\u0438\\u0435 \\u043f\\u043e\\u0440\\u0443\\u0447\\u0435\\u043d\\u0438\\u044f \\u0438&nbsp;\\u0437\\u0430\\u043f\\u0440\\u043e\\u0441\\u044b \\u043d\\u0430&nbsp;\\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u0435\\u043d\\u0438\\u0435 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0439 \\u0438&nbsp;\\u043d\\u0430&nbsp;\\u043f\\u043e\\u043b\\u0443\\u0447\\u0435\\u043d\\u0438\\u0435 \\u0438\\u043d\\u0444\\u043e\\u0440\\u043c\\u0430\\u0446\\u0438\\u0438 \\u043e\\u0442&nbsp;\\u0414\\u0435\\u043f\\u043e\\u0437\\u0438\\u0442\\u0430\\u0440\\u0438\\u044f."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"huSn8ilI8O","type":"paragraph","data":{"text":"\\u041e\\u0437\\u043d\\u0430\\u043a\\u043e\\u043c\\u0438\\u0442\\u044c\\u0441\\u044f \\u0441&nbsp;\\u043f\\u043e\\u0440\\u044f\\u0434\\u043a\\u043e\\u043c \\u0438&nbsp;\\u0443\\u0441\\u043b\\u043e\\u0432\\u0438\\u044f\\u043c\\u0438 \\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f \\u0441\\u0438\\u0441\\u0442\\u0435\\u043c \\u00ab\\u0411\\u0430\\u043d\\u043a-\\u041a\\u043b\\u0438\\u0435\\u043d\\u0442\\u00bb \\u043c\\u043e\\u0436\\u043d\\u043e&nbsp;<a href=\\"\\/korporativnym-klientam\\/onlayn-obsluzhivanie\\/distantsionnoe-obsluzhivanie\\/business-online\\">\\u0432&nbsp;\\u0441\\u043f\\u0435\\u0446\\u0438\\u0430\\u043b\\u044c\\u043d\\u043e\\u043c \\u0440\\u0430\\u0437\\u0434\\u0435\\u043b\\u0435<\\/a>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0198eaa5-02e3-7365-805b-cc6163e7c06a',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-80',
                                    'xs' => 'mt-20',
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
