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
                    'id' => '019adf62-c5e6-7227-8b9b-2d3baaacacc1',
                    'active' => true,
                    'type' => 'document',
                    'sort' => 50,
                    'information_id' => '0198a85e-7571-7271-a8ce-d41915f5b88d',
                    'information_tab_id' => '0198a85f-cc50-72a0-9a5f-cd8072eb177f',
                    'template' => 'document_base',
                ],
                1 => [
                    'id' => '0198a862-fff8-72ac-ac8c-b6885d4858eb',
                    'active' => true,
                    'type' => 'editor',
                    'sort' => 5,
                    'information_id' => '0198a85e-7571-7271-a8ce-d41915f5b88d',
                    'information_tab_id' => '0198a85f-cc50-72a0-9a5f-cd8072eb177f',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => null,
                    'information_item_id' => '019adf62-c5e6-7227-8b9b-2d3baaacacc1',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'title' => '2. Договор банковского сопровождения контракта',
                        'description' => null,
                        'content' => '{"time":1755171730731,"blocks":[{"id":"el67CrOG41","type":"paragraph","data":{"text":"2. \\u0414\\u043e\\u0433\\u043e\\u0432\\u043e\\u0440 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432\\u0441\\u043a\\u043e\\u0433\\u043e \\u0441\\u043e\\u043f\\u0440\\u043e\\u0432\\u043e\\u0436\\u0434\\u0435\\u043d\\u0438\\u044f \\u043a\\u043e\\u043d\\u0442\\u0440\\u0430\\u043a\\u0442\\u0430"},"tunes":{"paragraphType":{"typeClassName":"text-subtitle"},"opacityTune":{"opacityClass":""}}}],"version":"2.31.0-rc.7"}',
                    ],
                    'information_item_id' => '0198a862-fff8-72ac-ac8c-b6885d4858eb',
                    'locale' => 'ru',
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-40',
                                    'xs' => 'mt-20',
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => 'pb-40',
                                    'xs' => 'pb-20',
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
