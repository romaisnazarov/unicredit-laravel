<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\BenefitMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\BenefitMigration::class)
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
                    'id' => '9e596ed1-543b-44fd-8d58-285ae198f0b5',
                    'active' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Dynamic control model',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => null,
                    'benefit_id' => '9e596ed1-543b-44fd-8d58-285ae198f0b5',
                    'locale' => 'en',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
                1 => [
                    'title' => 'Динамическая модель управления',
                    'description' => '<p class="text-body primary-k10 mb-40 mb-20@xs">Портфель формируется из принципа поиска абсолютной доходности</p>
<p class="text-body primary-k10 mb-5 mb-10@xs"><b>до 50%</b><br class="d-none d-block@sm"> занимают акции с высоким рыночным риском</p>
<p class="text-body primary-k10 mb-40"><b>до 100%</b><br class="d-none d-block@sm"> занимают облигации российских эмитентов, денежные средства</p>
<p class="text-disclaimer primary-k7">Структура портфеля представлена по состоянию на 31.10.2022. Не является индивидуальной инвестиционной рекомендацией. Полный перечень активов шире и доступен в личном кабинете клиента на сайте www.renlife.ru.</p>',
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => [
                    ],
                    'benefit_id' => '9e596ed1-543b-44fd-8d58-285ae198f0b5',
                    'locale' => 'ru',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => '{"time":1763102504027,"blocks":[{"id":"pNSY8Uhb7Z","type":"paragraph","data":{"text":"Портфель формируется из принципа поиска абсолютной доходности&lt;br&gt;&lt;br&gt;"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"MiHCKi0C74","type":"paragraph","data":{"text":"<b>до 50%</b>&nbsp;занимают акции с высоким рыночным риском"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"F9P3MYJq4y","type":"paragraph","data":{"text":"<b>до 100%</b>&nbsp;занимают облигации российских эмитентов, денежные средства&lt;br&gt;&lt;br&gt;"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"fi3zQOKRfw","type":"paragraph","data":{"text":"Структура портфеля представлена по состоянию на 31.10.2022. Не является индивидуальной инвестиционной рекомендацией. Полный перечень активов шире и доступен в личном кабинете клиента на сайте <a href=\\"http://www.renlife.ru/\\">www.renlife.ru</a>."},"tunes":{"paragraphType":{"typeClassName":"text-body-disclaimer"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/13/472c7e42e4c1322cb01405d44a1201b220e5dfb2.webp',
                    'key' => 'translation|ru|9e596ed1-543b-44fd-8d58-285ae198f0b5',
                    'original_name' => 'bar.webp',
                    'group' => 'benefit_xxl',
                ],
                1 => [
                    'path' => '2025/11/13/faeba4d0db681979bf7ac628dacac44267062689.webp',
                    'key' => 'translation|ru|9e596ed1-543b-44fd-8d58-285ae198f0b5',
                    'original_name' => 'bar-lg.webp',
                    'group' => 'benefit_lg',
                ],
                2 => [
                    'path' => '2025/11/13/69e3145fbfd0fa1e91a54cd7c8923915da17e235.webp',
                    'key' => 'translation|ru|9e596ed1-543b-44fd-8d58-285ae198f0b5',
                    'original_name' => 'bar-xs.webp',
                    'group' => 'benefit_xs',
                ],
            ],
        ];
    }
};
