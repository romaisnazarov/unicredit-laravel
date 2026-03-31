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
                    'id' => '01997709-0e67-7221-b0ef-fd945f2207c5',
                    'active' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Mir Supreme',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => [
                    ],
                    'benefit_id' => '01997709-0e67-7221-b0ef-fd945f2207c5',
                    'locale' => 'ru',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => '{"time":1758641223573,"blocks":[{"id":"-gn8PQ4yl9","type":"paragraph","data":{"text":"ЮниКредит Банк представляет дебетовую карту для привилегированных клиентов в&nbsp;сотрудничестве с&nbsp;платежной системой «Мир», ГМИИ им.&nbsp;А.С.&nbsp;Пушкина&nbsp;—&nbsp;<b>карту Mir Supreme.</b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"p0VHps0iPA","type":"paragraph","data":{"text":"Для Банка это замечательная возможность соединить интерес к&nbsp;искусству и&nbsp;культуре, который разделяют наши клиенты, с&nbsp;банковскими услугами высокого уровня."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"1r3_9PDyLn","type":"paragraph","data":{"text":"Карта призвана подчеркнуть особенный статус владельца и&nbsp;привнести в&nbsp;его жизнь дополнительные привилегии. Клиент UniCredit Private Banking получает не&nbsp;только индивидуальный подход, высокий уровень компетентности и&nbsp;оперативность при решении финансовых вопросов, но&nbsp;также&nbsp;<b>возможность посещать на&nbsp;особых условиях один из&nbsp;крупнейших мировых музеев&nbsp;— ГМИИ им. А.С. Пушкина в&nbsp;Москве.</b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                ],
                1 => [
                    'title' => 'Mir Supreme',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => null,
                    'benefit_id' => '01997709-0e67-7221-b0ef-fd945f2207c5',
                    'locale' => 'en',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => '{"time":1758641224584,"blocks":[{"id":"Vs8KgIKpPP","type":"paragraph","data":{"text":"ЮниКредит Банк представляет дебетовую карту для привилегированных клиентов в&nbsp;сотрудничестве с&nbsp;платежной системой «Мир», ГМИИ им.&nbsp;А.С.&nbsp;Пушкина&nbsp;—&nbsp;<b>карту Mir Supreme.</b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"teIEM1MaNJ","type":"paragraph","data":{"text":"Для Банка это замечательная возможность соединить интерес к&nbsp;искусству и&nbsp;культуре, который разделяют наши клиенты, с&nbsp;банковскими услугами высокого уровня."},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}},{"id":"A7u5ACIz7x","type":"paragraph","data":{"text":"Карта призвана подчеркнуть особенный статус владельца и&nbsp;привнести в&nbsp;его жизнь дополнительные привилегии. Клиент UniCredit Private Banking получает не&nbsp;только индивидуальный подход, высокий уровень компетентности и&nbsp;оперативность при решении финансовых вопросов, но&nbsp;также&nbsp;<b>возможность посещать на&nbsp;особых условиях один из&nbsp;крупнейших мировых музеев&nbsp;— ГМИИ им. А.С. Пушкина в&nbsp;Москве.</b>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/05/56480b9dcaa0c5834371ce304af9d778c6c2c9d8.webp',
                    'key' => 'translation|ru|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => '56480b9dcaa0c5834371ce304af9d778c6c2c9d8 (2).webp',
                    'group' => 'benefit_xs',
                ],
                1 => [
                    'path' => '2025/12/05/db37270a490fe9b07e31a9b793a889fa64992d9a.webp',
                    'key' => 'translation|ru|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => 'db37270a490fe9b07e31a9b793a889fa64992d9a (1).webp',
                    'group' => 'benefit_lg',
                ],
                2 => [
                    'path' => '2025/12/05/70fef6b8b385e7a2cf7658d3520ad9b70757b233.webp',
                    'key' => 'translation|ru|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => '70fef6b8b385e7a2cf7658d3520ad9b70757b233 (5).webp',
                    'group' => 'benefit_xxl',
                ],
                3 => [
                    'path' => '2025/12/05/56480b9dcaa0c5834371ce304af9d778c6c2c9d8.webp',
                    'key' => 'translation|en|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => '56480b9dcaa0c5834371ce304af9d778c6c2c9d8.webp',
                    'group' => 'benefit_xs',
                ],
                4 => [
                    'path' => '2025/12/05/db37270a490fe9b07e31a9b793a889fa64992d9a.webp',
                    'key' => 'translation|en|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => 'db37270a490fe9b07e31a9b793a889fa64992d9a.webp',
                    'group' => 'benefit_lg',
                ],
                5 => [
                    'path' => '2025/12/05/70fef6b8b385e7a2cf7658d3520ad9b70757b233.webp',
                    'key' => 'translation|en|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => '70fef6b8b385e7a2cf7658d3520ad9b70757b233.webp',
                    'group' => 'benefit_xxl',
                ],
            ],
        ];
    }
};
