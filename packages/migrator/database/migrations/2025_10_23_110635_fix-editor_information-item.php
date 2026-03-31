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
                    'id' => '0199bdc5-6743-735e-8987-a0288f8c2833',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 3,
                    'information_id' => '0199bdc5-66d1-72ac-8a58-4b774314a564',
                    'information_tab_id' => '01997bc7-3127-7271-b59b-e209648a9bf4',
                    'template' => null,
                ],
                1 => [
                    'id' => '0199bdc5-6796-73f8-9228-fd7ee3edfc33',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 1,
                    'information_id' => '0199bdc5-66d1-72ac-8a58-4b774314a564',
                    'information_tab_id' => '01997bc7-6d9b-7125-aafd-354f0b908816',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => 'Трансферы в аэропорт и обратно',
                        'description' => null,
                        'content' => '{"time":1761206751383,"blocks":[{"id":"zXwfpyjI3u","type":"header","data":{"text":"\\u041a\\u0443\\u0434\\u0430 \\u043c\\u043e\\u0436\\u043d\\u043e \\u043f\\u043e\\u0435\\u0445\\u0430\\u0442\\u044c:","level":3},"tunes":{"anchorTune":{"id":null}}},{"id":"ICYT8zNfGq","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u0432&nbsp;\\u0430\\u044d\\u0440\\u043e\\u043f\\u043e\\u0440\\u0442 \\u0438&nbsp;\\u043e\\u0431\\u0440\\u0430\\u0442\\u043d\\u043e \\u0432 \\u043f\\u0440\\u0435\\u0434\\u0435\\u043b\\u0430\\u0445 \\u0433\\u043e\\u0440\\u043e\\u0434\\u0430","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}},{"id":"nJDfR_lRke","type":"delimiter","data":[],"tunes":{"anchorTune":{"id":null}}},{"id":"jlm5BIlHkw","type":"paragraph","data":{"text":"\\u0414\\u043b\\u044f \\u044d\\u0442\\u043e\\u0433\\u043e \\u043f\\u043e\\u0434\\u043e\\u0439\\u0434\\u0435\\u0442 \\u043b\\u044e\\u0431\\u043e\\u0435 \\u0438\\u0437&nbsp;\\u0443\\u0441\\u043b\\u043e\\u0432\\u0438\\u0439 \\u043f\\u043e&nbsp;\\u0438\\u0442\\u043e\\u0433\\u0430\\u043c \\u043f\\u0440\\u0435\\u0434\\u044b\\u0434\\u0443\\u0449\\u0435\\u0433\\u043e \\u043c\\u0435\\u0441\\u044f\\u0446\\u0430:"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"YtY6dEvCiZ","type":"list","data":{"style":"unordered","meta":[],"items":[{"content":"\\u0443&nbsp;\\u0432\\u0430\\u0441 \\u043d\\u0430&nbsp;\\u0441\\u0447\\u0435\\u0442\\u0430\\u0445 \\u043e\\u0442&nbsp;6&nbsp;000&nbsp;000&nbsp;\\u20bd, \\u0438 \\u0432\\u044b \\u0441\\u043e\\u0432\\u0435\\u0440\\u0448\\u0438\\u043b\\u0438 \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438* \\u043e\\u0442 10&nbsp;000&nbsp;\\u20bd","meta":[],"items":[]},{"content":"\\u0443&nbsp;\\u0432\\u0430\\u0441 \\u043d\\u0430&nbsp;\\u0441\\u0447\\u0435\\u0442\\u0430\\u0445 \\u043e\\u0442&nbsp;3&nbsp;000&nbsp;000&nbsp;\\u20bd, \\u0438 \\u0432\\u044b \\u0441\\u043e\\u0432\\u0435\\u0440\\u0448\\u0438\\u043b\\u0438 \\u043f\\u043e\\u043a\\u0443\\u043f\\u043a\\u0438* \\u043e\\u0442 100&nbsp;000&nbsp;\\u20bd","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}},{"id":"4smcGi-db7","type":"paragraph","data":{"text":"* \\u043f\\u043e \\u0432\\u0441\\u0435\\u043c \\u043a\\u0430\\u0440\\u0442\\u0430\\u043c PRIME, \\u0432\\u044b\\u043f\\u0443\\u0449\\u0435\\u043d\\u043d\\u044b\\u043c \\u043a \\u043e\\u0434\\u043d\\u043e\\u043c\\u0443 \\u0441\\u0447\\u0435\\u0442\\u0443"},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"9oKD2bv9zL","type":"paragraph","data":{"text":"\\u041c\\u0430\\u043a\\u0441\\u0438\\u043c\\u0430\\u043b\\u044c\\u043d\\u0430\\u044f \\u0441\\u0443\\u043c\\u043c\\u0430, \\u043a\\u043e\\u0442\\u043e\\u0440\\u0443\\u044e \\u043f\\u043e\\u043a\\u0440\\u043e\\u0435\\u0442 \\u043f\\u0440\\u043e\\u043c\\u043e\\u043a\\u043e\\u0434<sup>2<\\/sup>\\u2014 2&nbsp;500&nbsp;\\u20bd. \\u0415\\u0441\\u043b\\u0438 \\u043f\\u043e\\u0435\\u0437\\u0434\\u043a\\u0430 \\u0432\\u044b\\u0439\\u0434\\u0435\\u0442 \\u0434\\u043e\\u0440\\u043e\\u0436\\u0435, \\u0440\\u0430\\u0437\\u043d\\u0438\\u0446\\u0443 \\u043d\\u0443\\u0436\\u043d\\u043e \\u0431\\u0443\\u0434\\u0435\\u0442 \\u0434\\u043e\\u043f\\u043b\\u0430\\u0442\\u0438\\u0442\\u044c."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"PJT9e24Y7h","type":"delimiter","data":[],"tunes":{"anchorTune":{"id":null}}},{"id":"tswa8EzTft","type":"header","data":{"text":"\\u0414\\u043b\\u044f \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u0438\\u0437 \\u041c\\u043e\\u0441\\u043a\\u0432\\u044b, \\u0421\\u0430\\u043d\\u043a\\u0442-\\u041f\\u0435\\u0442\\u0435\\u0440\\u0431\\u0443\\u0440\\u0433\\u0430&nbsp;\\u0438 \\u0438\\u0445 \\u043e\\u0431\\u043b\\u0430\\u0441\\u0442\\u0435\\u0439","level":3},"tunes":{"anchorTune":{"id":null}}},{"id":"1OJ44EL8El","type":"paragraph","data":{"text":"\\u0423\\u0441\\u043b\\u0443\\u0433\\u0443 \\u043f\\u0440\\u0435\\u0434\\u043e\\u0441\\u0442\\u0430\\u0432\\u043b\\u044f\\u0435\\u0442 \\u043d\\u0430\\u0448 \\u043f\\u0430\\u0440\\u0442\\u043d\\u0435\\u0440&nbsp;\\u2014 \\u0441\\u0435\\u0440\\u0432\\u0438\\u0441 \\u043f\\u043e&nbsp;\\u0437\\u0430\\u043a\\u0430\\u0437\\u0443 \\u043f\\u0440\\u0435\\u043c\\u0438\\u0430\\u043b\\u044c\\u043d\\u043e\\u0433\\u043e \\u0430\\u0432\\u0442\\u043e\\u043c\\u043e\\u0431\\u0438\\u043b\\u044f \\u0441&nbsp;\\u043f\\u0435\\u0440\\u0441\\u043e\\u043d\\u0430\\u043b\\u044c\\u043d\\u044b\\u043c \\u0432\\u043e\\u0434\\u0438\\u0442\\u0435\\u043b\\u0435\\u043c&nbsp;<b>Wheely<\\/b>&nbsp;(Wheely Technologies LTD)."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"TBB3vRI0Fu","type":"paragraph","data":{"text":"C&nbsp;Wheely \\u0440\\u0430\\u0431\\u043e\\u0442\\u0430\\u044e\\u0442 \\u0442\\u043e\\u043b\\u044c\\u043a\\u043e \\u043f\\u0440\\u043e\\u0444\\u0435\\u0441\\u0441\\u0438\\u043e\\u043d\\u0430\\u043b\\u044c\\u043d\\u044b\\u0435 \\u0432\\u043e\\u0434\\u0438\\u0442\\u0435\\u043b\\u0438, \\u043f\\u0440\\u043e\\u0448\\u0435\\u0434\\u0448\\u0438\\u0435 \\u0441\\u0442\\u0440\\u043e\\u0433\\u0438\\u0439 \\u043e\\u0442\\u0431\\u043e\\u0440. \\u0422\\u0440\\u0430\\u043d\\u0441\\u0444\\u0435\\u0440\\u044b \\u043e\\u0441\\u0443\\u0449\\u0435\\u0441\\u0442\\u0432\\u043b\\u044f\\u044e\\u0442\\u0441\\u044f \\u043d\\u0430&nbsp;\\u0430\\u0432\\u0442\\u043e\\u043c\\u043e\\u0431\\u0438\\u043b\\u044f\\u0445 Mercedes-Benz \\u0431\\u0438\\u0437\\u043d\\u0435\\u0441-\\u043a\\u043b\\u0430\\u0441\\u0441\\u0430 \\u043d\\u0435&nbsp;\\u0441\\u0442\\u0430\\u0440\\u0448\\u0435 \\u0442\\u0440\\u0435\\u0445 \\u043b\\u0435\\u0442. \\u041f\\u0440\\u0438 \\u043f\\u0440\\u0435\\u0434\\u0437\\u0430\\u043a\\u0430\\u0437\\u0435 \\u0432\\u043e\\u0434\\u0438\\u0442\\u0435\\u043b\\u044c \\u0432\\u0441\\u0442\\u0440\\u0435\\u0442\\u0438\\u0442 \\u0432\\u0430\\u0441 \\u0441&nbsp;\\u0442\\u0430\\u0431\\u043b\\u0438\\u0447\\u043a\\u043e\\u0439 \\u0432&nbsp;\\u0437\\u043e\\u043d\\u0435 \\u043f\\u0440\\u0438\\u043b\\u0435\\u0442\\u0430, \\u043f\\u043e\\u043c\\u043e\\u0436\\u0435\\u0442 \\u0441&nbsp;\\u0431\\u0430\\u0433\\u0430\\u0436\\u043e\\u043c \\u0438&nbsp;\\u043f\\u043e\\u0437\\u0430\\u0431\\u043e\\u0442\\u0438\\u0442\\u0441\\u044f \\u043e&nbsp;\\u0432\\u0430\\u0448\\u0435\\u043c \\u043a\\u043e\\u043c\\u0444\\u043e\\u0440\\u0442\\u0435 \\u0432&nbsp;\\u043f\\u043e\\u0435\\u0437\\u0434\\u043a\\u0435.&nbsp;"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"b9Tvbh2j7S","type":"paragraph","data":{"text":"\\u041f\\u043e\\u0435\\u0437\\u0434\\u043a\\u0438 \\u0432\\u043e\\u0437\\u043c\\u043e\\u0436\\u043d\\u044b \\u043f\\u043e&nbsp;\\u0442\\u0430\\u0440\\u0438\\u0444\\u0430\\u043c Business \\u0438&nbsp;Business Light."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"-JkBXF-KO3","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"34eebd517f0953dacf01751b38a5976f9dee566c"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}},{"id":"hRJFHzqgDf","type":"delimiter","data":[],"tunes":{"anchorTune":{"id":null}}},{"id":"ZmynCTWifR","type":"paragraph","data":{"text":"<b>\\u041a\\u0430\\u043a \\u0432\\u043e\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u0442\\u044c\\u0441\\u044f<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"SQO4bqQbPk","type":"list","data":{"style":"ordered","meta":{"counterType":"numeric"},"items":[{"content":"\\u041f\\u0440\\u0438 \\u0432\\u044b\\u043f\\u043e\\u043b\\u043d\\u0435\\u043d\\u0438\\u0438 \\u0443\\u0441\\u043b\\u043e\\u0432\\u0438\\u0439, \\u0432&nbsp;\\u0441\\u043b\\u0435\\u0434\\u0443\\u044e\\u0449\\u0435\\u043c \\u043c\\u0435\\u0441\\u044f\\u0446\\u0435 \\u0432&nbsp;\\u043c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u043e\\u043c \\u043f\\u0440\\u0438\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0438 \\u0438&nbsp;\\u0438\\u043d\\u0442\\u0435\\u0440\\u043d\\u0435\\u0442-\\u0431\\u0430\\u043d\\u043a\\u0435 \\u0432\\u0430\\u043c \\u0431\\u0443\\u0434\\u0435\\u0442 \\u043d\\u0430\\u043f\\u0440\\u0430\\u0432\\u043b\\u0435\\u043d\\u0430 \\u0441\\u0441\\u044b\\u043b\\u043a\\u0430 \\u0441&nbsp;\\u043f\\u0440\\u043e\\u043c\\u043e-\\u043a\\u043e\\u0434\\u043e\\u043c&nbsp;\\u043d\\u0430&nbsp;2&nbsp;\\u0442\\u0440\\u0430\\u043d\\u0441\\u0444\\u0435\\u0440\\u0430 \\u0441&nbsp;Wheely.","meta":[],"items":[]},{"content":"\\u0414\\u043b\\u044f \\u0437\\u0430\\u043a\\u0430\\u0437\\u0430 \\u0442\\u0440\\u0430\\u043d\\u0441\\u0444\\u0435\\u0440\\u0430&nbsp;\\u043e\\u0441\\u0442\\u0430\\u0435\\u0442\\u0441\\u044f \\u043f\\u0435\\u0440\\u0435\\u0439\\u0442\\u0438 \\u043f\\u043e&nbsp;\\u0441\\u0441\\u044b\\u043b\\u043a\\u0435 \\u0438&nbsp;\\u0437\\u0430\\u0440\\u0435\\u0433\\u0438\\u0441\\u0442\\u0440\\u0438\\u0440\\u043e\\u0432\\u0430\\u0442\\u044c\\u0441\\u044f.","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}},{"id":"0AaUKXK5nM","type":"paragraph","data":{"text":"\\u041f\\u043e\\u0434\\u0440\\u043e\\u0431\\u043d\\u0435\\u0435 \\u043e&nbsp;\\u0442\\u0430\\u0440\\u0438\\u0444\\u0430\\u0445, \\u043a\\u043b\\u0430\\u0441\\u0441\\u0430\\u0445 \\u043e\\u0431\\u0441\\u043b\\u0443\\u0436\\u0438\\u0432\\u0430\\u043d\\u0438\\u044f \\u0438&nbsp;\\u0433\\u0435\\u043e\\u0433\\u0440\\u0430\\u0444\\u0438\\u0438 \\u043f\\u0440\\u0438\\u0441\\u0443\\u0442\\u0441\\u0442\\u0432\\u0438\\u044f Wheely \\u0432\\u044b&nbsp;\\u043c\\u043e\\u0436\\u0435\\u0442\\u0435 \\u0443\\u0437\\u043d\\u0430\\u0442\\u044c&nbsp;<a href=\\"https:\\/\\/wheely.com.br\\/ru\\/cities-and-classes\\" target=\\"_blank\\">\\u043d\\u0430&nbsp;\\u0441\\u0430\\u0439\\u0442\\u0435 wheely<\\/a>."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"z4m7Yc3NHt","type":"delimiter","data":[],"tunes":{"anchorTune":{"id":null}}},{"id":"AQqQI9V6vn","type":"header","data":{"text":"\\u0414\\u043b\\u044f \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u043e\\u0432 \\u0434\\u0440\\u0443\\u0433\\u0438\\u0445 \\u0433\\u043e\\u0440\\u043e\\u0434\\u043e\\u0432","level":3},"tunes":{"anchorTune":{"id":null}}},{"id":"E43mmmR8ti","type":"paragraph","data":{"text":"\\u0412\\u043e\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u0443\\u0439\\u0442\\u0435\\u0441\\u044c \\u0442\\u0440\\u0430\\u043d\\u0441\\u0444\\u0435\\u0440\\u043e\\u043c \\u0432&nbsp;\\u0430\\u044d\\u0440\\u043e\\u043f\\u043e\\u0440\\u0442 \\u0438&nbsp;\\u043e\\u0431\\u0440\\u0430\\u0442\\u043d\\u043e \\u0441&nbsp;\\u0441\\u0435\\u0440\\u0432\\u0438\\u0441\\u043e\\u043c&nbsp;<b>\\u042f\\u043d\\u0434\\u0435\\u043a\\u0441 Go<\\/b>.&nbsp;\\u042d\\u0442\\u043e \\u043a\\u0440\\u0443\\u043f\\u043d\\u0435\\u0439\\u0448\\u0438\\u0439 \\u0432&nbsp;\\u0420\\u043e\\u0441\\u0441\\u0438\\u0438 \\u0442\\u0435\\u0445\\u043d\\u043e\\u043b\\u043e\\u0433\\u0438\\u0447\\u0435\\u0441\\u043a\\u0438\\u0439 \\u0441\\u0435\\u0440\\u0432\\u0438\\u0441 \\u043f\\u043e&nbsp;\\u0437\\u0430\\u043a\\u0430\\u0437\\u0443 \\u043f\\u043e\\u0435\\u0437\\u0434\\u043e\\u043a, \\u043a\\u043e\\u0442\\u043e\\u0440\\u044b\\u0439 \\u0440\\u0430\\u0431\\u043e\\u0442\\u0430\\u0435\\u0442 \\u0432\\u043e&nbsp;\\u0432\\u0441\\u0435\\u0445 \\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u0438\\u0445 \\u0433\\u043e\\u0440\\u043e\\u0434\\u0430\\u0445-\\u043c\\u0438\\u043b\\u043b\\u0438\\u043e\\u043d\\u043d\\u0438\\u043a\\u0430\\u0445 \\u0438&nbsp;\\u043f\\u043e\\u0441\\u0442\\u043e\\u044f\\u043d\\u043d\\u043e \\u0440\\u0430\\u0441\\u0448\\u0438\\u0440\\u044f\\u0435\\u0442 \\u0433\\u0435\\u043e\\u0433\\u0440\\u0430\\u0444\\u0438\\u044e \\u043f\\u0440\\u0438\\u0441\\u0443\\u0442\\u0441\\u0442\\u0432\\u0438\\u044f."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"fpRQGT77ST","type":"paragraph","data":{"text":"&nbsp; \\u0421\\u043f\\u0438\\u0441\\u043e\\u043a \\u0433\\u043e\\u0440\\u043e\\u0434\\u043e\\u0432, \\u0433\\u0434\\u0435 \\u043f\\u0440\\u0435\\u0434\\u0441\\u0442\\u0430\\u0432\\u043b\\u0435\\u043d \\u042f\\u043d\\u0434\\u0435\\u043a\\u0441&nbsp;Go, \\u0434\\u043e\\u0441\\u0442\\u0443\\u043f\\u0435\\u043d \\u043f\\u043e&nbsp;<a href=\\"https:\\/\\/go.yandex\\/ru_ru\\/lp\\/intercity\\/all\\" target=\\"_blank\\">\\u0441\\u0441\\u044b\\u043b\\u043a\\u0435<\\/a>.&nbsp;&nbsp;"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"9aLab4Aki9","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"706bd4526617fa3f77fd8cd0ad0ddbbb1c33bcd1"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}},{"id":"7YfBln52Su","type":"delimiter","data":[],"tunes":{"anchorTune":{"id":null}}},{"id":"996ILOV0Og","type":"paragraph","data":{"text":"<b>\\u041a\\u0430\\u043a \\u0432\\u043e\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u0442\\u044c\\u0441\\u044f<\\/b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"6M6c_9eml0","type":"list","data":{"style":"ordered","meta":{"counterType":"numeric"},"items":[{"content":"\\u041e\\u0442\\u043a\\u0440\\u043e\\u0439\\u0442\\u0435 \\u043f\\u0440\\u0438\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0435&nbsp;<a href=\\"https:\\/\\/go.yandex\\/\\" target=\\"_blank\\">\\u042f\\u043d\\u0434\\u0435\\u043a\\u0441&nbsp;Go<\\/a>, \\u043d\\u0430&nbsp;\\u0433\\u043b\\u0430\\u0432\\u043d\\u043e\\u043c \\u044d\\u043a\\u0440\\u0430\\u043d\\u0435 \\u043d\\u0430\\u0436\\u043c\\u0438\\u0442\\u0435 \\u043d\\u0430&nbsp;\\u0442\\u0440\\u0438 \\u043f\\u043e\\u043b\\u043e\\u0441\\u043a\\u0438 \\u0432&nbsp;\\u043b\\u0435\\u0432\\u043e\\u043c \\u0432\\u0435\\u0440\\u0445\\u043d\\u0435\\u043c \\u0443\\u0433\\u043b\\u0443.","meta":[],"items":[]},{"content":"\\u041f\\u0435\\u0440\\u0435\\u0439\\u0434\\u0438\\u0442\\u0435 \\u0432&nbsp;\\u0440\\u0430\\u0437\\u0434\\u0435\\u043b \\u00ab\\u0421\\u043a\\u0438\\u0434\\u043a\\u0438\\u00bb \\u0438&nbsp;\\u0432\\u0432\\u0435\\u0434\\u0438\\u0442\\u0435 \\u043f\\u0440\\u043e\\u043c\\u043e\\u043a\\u043e\\u0434 \\u043d\\u0430&nbsp;\\u043f\\u043e\\u0435\\u0437\\u0434\\u043a\\u0443.","meta":[],"items":[{"content":"\\u041f\\u043e\\u0436\\u0430\\u043b\\u0443\\u0439\\u0441\\u0442\\u0430, \\u043e\\u0431\\u0440\\u0430\\u0442\\u0438\\u0442\\u0435 \\u0432\\u043d\\u0438\\u043c\\u0430\\u043d\\u0438\\u0435, \\u0447\\u0442\\u043e \\u0434\\u043b\\u044f \\u043a\\u0430\\u0436\\u0434\\u043e\\u0439 \\u043f\\u043e\\u0435\\u0437\\u0434\\u043a\\u0438 \\u043f\\u043e\\u043d\\u0430\\u0434\\u043e\\u0431\\u0438\\u0442\\u0441\\u044f \\u0443\\u043d\\u0438\\u043a\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439 \\u043f\\u0440\\u043e\\u043c\\u043e\\u043a\\u043e\\u0434. \\u041f\\u0440\\u043e\\u043c\\u043e\\u043a\\u043e\\u0434\\u044b \\u043d\\u0430&nbsp;\\u043f\\u043e\\u0435\\u0437\\u0434\\u043a\\u0438 \\u043c\\u044b&nbsp;\\u043e\\u0442\\u043f\\u0440\\u0430\\u0432\\u043b\\u044f\\u0435\\u043c \\u043a\\u0430\\u0436\\u0434\\u044b\\u0439 \\u043c\\u0435\\u0441\\u044f\\u0446 \\u0447\\u0435\\u0440\\u0435\\u0437 \\u0440\\u0430\\u0437\\u0434\\u0435\\u043b \\u00ab\\u041f\\u0435\\u0440\\u0435\\u043f\\u0438\\u0441\\u043a\\u0430 \\u0441&nbsp;\\u0431\\u0430\\u043d\\u043a\\u043e\\u043c\\u00bb \\u0432&nbsp;\\u043c\\u043e\\u0431\\u0438\\u043b\\u044c\\u043d\\u043e\\u043c \\u043f\\u0440\\u0438\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0438&nbsp;<a href=\\"https:\\/\\/app.unicredit.ru\\/\\" target=\\"_blank\\">Mobile.UniCredit<\\/a>, \\u0442\\u0435\\u043c\\u0430 \\u043f\\u0438\\u0441\\u044c\\u043c\\u0430&nbsp;\\u2014 \\u00ab\\u0412\\u0430\\u0448\\u0435 \\u0438\\u0441\\u043f\\u043e\\u043b\\u044c\\u0437\\u043e\\u0432\\u0430\\u043d\\u0438\\u0435 \\u043a\\u0430\\u0440\\u0442\\u044b PRIME\\u00bb. \\u041f\\u0440\\u043e\\u043c\\u043e\\u043a\\u043e\\u0434 \\u0434\\u0435\\u0439\\u0441\\u0442\\u0432\\u0443\\u0435\\u0442 \\u0434\\u043e&nbsp;10&nbsp;\\u0447\\u0438\\u0441\\u043b\\u0430 \\u0441\\u043b\\u0435\\u0434\\u0443\\u044e\\u0449\\u0435\\u0433\\u043e \\u043c\\u0435\\u0441\\u044f\\u0446\\u0430.","meta":[],"items":[]}]},{"content":"\\u0412\\u044b\\u0431\\u0435\\u0440\\u0438\\u0442\\u0435 \\u043c\\u0435\\u0441\\u0442\\u043e \\u043f\\u043e\\u0434\\u0430\\u0447\\u0438 \\u0438&nbsp;\\u043d\\u0430\\u0437\\u043d\\u0430\\u0447\\u0435\\u043d\\u0438\\u0435 \\u043f\\u043e\\u0435\\u0437\\u0434\\u043a\\u0438. \\u041e\\u043f\\u043b\\u0430\\u0442\\u0438\\u0442\\u0435 \\u043f\\u043e\\u0435\\u0437\\u0434\\u043a\\u0443 \\u043f\\u0440\\u043e\\u043c\\u043e\\u043a\\u043e\\u0434\\u043e\\u043c.","meta":[],"items":[]}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199bdc5-6743-735e-8987-a0288f8c2833',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'title' => 'Расчет комиссии за обслуживание',
                        'description' => null,
                        'content' => '{"time":1761206758697,"blocks":[{"id":"aAXCJPc2GC","type":"header","data":{"text":"\\u041a\\u043e\\u0433\\u0434\\u0430 \\u0440\\u0430\\u0441\\u0441\\u0447\\u0438\\u0442\\u044b\\u0432\\u0430\\u0435\\u0442\\u0441\\u044f \\u043f\\u0435\\u0440\\u0432\\u0430\\u044f \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u044f?","level":3},"tunes":{"anchorTune":{"id":null}}},{"id":"P7nfPLL-H-","type":"paragraph","data":{"text":"\\u041f\\u0435\\u0440\\u0432\\u044b\\u0439 \\u0440\\u0430\\u0441\\u0447\\u0435\\u0442 \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u0438 \\u043f\\u0440\\u043e\\u0438\\u0437\\u0432\\u043e\\u0434\\u0438\\u0442\\u0441\\u044f \\u043d\\u0430\\u0447\\u0438\\u043d\\u0430\\u044f \\u0441\\u043e&nbsp;\\u0432\\u0442\\u043e\\u0440\\u043e\\u0433\\u043e \\u043a\\u0430\\u043b\\u0435\\u043d\\u0434\\u0430\\u0440\\u043d\\u043e\\u0433\\u043e \\u043c\\u0435\\u0441\\u044f\\u0446\\u0430, \\u0441\\u043b\\u0435\\u0434\\u0443\\u044e\\u0449\\u0435\\u0433\\u043e \\u0437\\u0430&nbsp;\\u043c\\u0435\\u0441\\u044f\\u0446\\u0435\\u043c \\u0430\\u043a\\u0442\\u0438\\u0432\\u0430\\u0446\\u0438\\u0438 \\u043a\\u0430\\u0440\\u0442\\u044b."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"SJ2VpmIyil","type":"header","data":{"text":"&nbsp;","level":3},"tunes":{"anchorTune":{"id":null}}},{"id":"fMskgg1tsi","type":"header","data":{"text":"\\u0412&nbsp;\\u043a\\u0430\\u043a\\u0438\\u0445 \\u0447\\u0438\\u0441\\u043b\\u0430\\u0445 \\u0440\\u0430\\u0441\\u0441\\u0447\\u0438\\u0442\\u044b\\u0432\\u0430\\u0435\\u0442\\u0441\\u044f \\u0435\\u0436\\u0435\\u043c\\u0435\\u0441\\u044f\\u0447\\u043d\\u0430\\u044f \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u044f?","level":3},"tunes":{"anchorTune":{"id":null}}},{"id":"WDOhvKuK-q","type":"paragraph","data":{"text":"\\u041a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u044f \\u0440\\u0430\\u0441\\u0441\\u0447\\u0438\\u0442\\u044b\\u0432\\u0430\\u0435\\u0442\\u0441\\u044f \\u043d\\u0435&nbsp;\\u043f\\u043e\\u0437\\u0434\\u043d\\u0435\\u0435 \\u043f\\u043e\\u0441\\u043b\\u0435\\u0434\\u043d\\u0435\\u0433\\u043e \\u0440\\u0430\\u0431\\u043e\\u0447\\u0435\\u0433\\u043e \\u0434\\u043d\\u044f \\u043c\\u0435\\u0441\\u044f\\u0446\\u0430."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"GXsp6a631C","type":"header","data":{"text":"&nbsp;","level":3},"tunes":{"anchorTune":{"id":null}}},{"id":"Zmv38A6Gbj","type":"header","data":{"text":"\\u0417\\u0430&nbsp;\\u043a\\u0430\\u043a\\u043e\\u0439 \\u043f\\u0435\\u0440\\u0438\\u043e\\u0434 \\u0430\\u043d\\u0430\\u043b\\u0438\\u0437\\u0438\\u0440\\u0443\\u044e\\u0442\\u0441\\u044f \\u043e\\u0441\\u0442\\u0430\\u0442\\u043a\\u0438 \\u0438&nbsp;\\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0438?","level":3},"tunes":{"anchorTune":{"id":null}}},{"id":"D4KFgwlQ1f","type":"paragraph","data":{"text":"\\u041f\\u0440\\u0438 \\u0440\\u0430\\u0441\\u0447\\u0435\\u0442\\u0435 \\u043a\\u043e\\u043c\\u0438\\u0441\\u0441\\u0438\\u0438 \\u0430\\u043d\\u0430\\u043b\\u0438\\u0437\\u0438\\u0440\\u0443\\u044e\\u0442\\u0441\\u044f \\u043e\\u0441\\u0442\\u0430\\u0442\\u043a\\u0438 \\u043d\\u0430&nbsp;\\u043a\\u043e\\u043d\\u0435\\u0446 \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u043e\\u043d\\u043d\\u043e\\u0433\\u043e \\u0434\\u043b\\u044f \\u043f\\u043e\\u0441\\u043b\\u0435\\u0434\\u043d\\u0435\\u0433\\u043e \\u0440\\u0430\\u0431\\u043e\\u0447\\u0435\\u0433\\u043e \\u0434\\u043d\\u044f \\u043c\\u0435\\u0441\\u044f\\u0446\\u0430, \\u043e\\u043f\\u0435\\u0440\\u0430\\u0446\\u0438\\u0438 \\u0437\\u0430&nbsp;\\u043f\\u0440\\u0435\\u0434\\u044b\\u0434\\u0443\\u0449\\u0438\\u0439 \\u043f\\u043e\\u043b\\u043d\\u044b\\u0439 \\u043c\\u0435\\u0441\\u044f\\u0446 \\u043f\\u043e&nbsp;\\u0440\\u0443\\u0431\\u043b\\u0435\\u0432\\u044b\\u043c \\u0438&nbsp;\\u0432\\u0430\\u043b\\u044e\\u0442\\u043d\\u044b\\u043c \\u043a\\u0430\\u0440\\u0442\\u0430\\u043c \\u043e\\u0434\\u043d\\u043e\\u0433\\u043e \\u0442\\u0438\\u043f\\u0430, \\u043f\\u043e\\u0441\\u0442\\u0443\\u043f\\u043b\\u0435\\u043d\\u0438\\u044f \\u043d\\u0430&nbsp;\\u0440\\u0443\\u0431\\u043b\\u0435\\u0432\\u044b\\u0435 \\u0441\\u0447\\u0435\\u0442\\u0430 \\u0437\\u0430&nbsp;\\u043f\\u0440\\u0435\\u0434\\u044b\\u0434\\u0443\\u0449\\u0438\\u0439 \\u043f\\u043e\\u043b\\u043d\\u044b\\u0439 \\u043c\\u0435\\u0441\\u044f\\u0446."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"NFYy_r7048","type":"header","data":{"text":"\\u041f\\u0440\\u0438\\u043c\\u0435\\u0440","level":3},"tunes":{"anchorTune":{"id":null}}},{"id":"oEBpZVNGlX","type":"responsive_image","data":{"images":[{"group":"editor_section_xs","hash":"849c34918de98e756a0847019a1314e6faf9830a"}],"width":"","height":""},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0199bdc5-6796-73f8-9228-fd7ee3edfc33',
                    'locale' => 'ru',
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
                    'content' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/10/23/fcbc74f56776f9c91bddb59b97b72bf5e55971b9.jpg',
                    'key' => 'translation|ru|0199bdc5-6743-735e-8987-a0288f8c2833',
                    'original_name' => '3c4308a1b59fac1e23bcc79b7a54c83aad1244a8.jpg',
                    'group' => 'editor_section_xs',
                ],
                1 => [
                    'path' => '2025/10/23/e8110bae5cbff738806b3bb4284bb14c64cf91f5.jpg',
                    'key' => 'translation|ru|0199bdc5-6743-735e-8987-a0288f8c2833',
                    'original_name' => '777067222d777f03d0249acc467214023e78d6a8.jpg',
                    'group' => 'editor_section_xs',
                ],
                2 => [
                    'path' => '2025/10/23/3b95e204bc0acc0e6371a67f132b91efddbc0f99.png',
                    'key' => 'translation|ru|0199bdc5-6796-73f8-9228-fd7ee3edfc33',
                    'original_name' => '76c3340bff5ab3a4a5a2839fb3fc2deeff45a24e.png',
                    'group' => 'editor_section_xs',
                ],
            ],
        ];
    }
};
