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
                    'path' => '2025/11/26/15e90225fa0a79ea1eb87d78f27d123c500895ba.webp',
                    'key' => 'translation|ru|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => '314bc9d4aca134fd871c87698fd6facb26ef0fed.webp',
                    'group' => 'benefit_xs',
                ],
                1 => [
                    'path' => '2025/11/26/ae0f89afacbc09ec4957130beaf34bc24d2f4238.webp',
                    'key' => 'translation|ru|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => '6fa90f1ac4310262caca136c0f8efb2a22c1e779.webp',
                    'group' => 'benefit_lg',
                ],
                2 => [
                    'path' => '2025/11/26/a938f45fbe5516099949286765d04f13bbda53fd.webp',
                    'key' => 'translation|ru|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => '3eb76d26ef348de58e17b71ecc4c1b0b6748ee46.webp',
                    'group' => 'benefit_xxl',
                ],
                3 => [
                    'path' => '2025/11/26/ae09cc48a1ad2702e0066b0ea90e53e13eed65ed.jpg',
                    'key' => 'translation|en|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => 'ba238043a91bbebf44956a6152f6cc5c49964f2c.jpg',
                    'group' => 'benefit_xs',
                ],
                4 => [
                    'path' => '2025/11/26/ae09cc48a1ad2702e0066b0ea90e53e13eed65ed.jpg',
                    'key' => 'translation|en|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => 'ba238043a91bbebf44956a6152f6cc5c49964f2c.jpg',
                    'group' => 'benefit_lg',
                ],
                5 => [
                    'path' => '2025/11/26/ae09cc48a1ad2702e0066b0ea90e53e13eed65ed.jpg',
                    'key' => 'translation|en|01997709-0e67-7221-b0ef-fd945f2207c5',
                    'original_name' => 'ba238043a91bbebf44956a6152f6cc5c49964f2c.jpg',
                    'group' => 'benefit_xxl',
                ],
            ],
        ];
    }
};
