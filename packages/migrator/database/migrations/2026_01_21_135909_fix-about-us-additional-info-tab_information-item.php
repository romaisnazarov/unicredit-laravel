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
                    'id' => '0199c2f3-61b2-7129-bca3-f24e8e4e7b4d',
                    'active' => true,
                    'type' => 'poster',
                    'sort' => 5,
                    'information_id' => '0199c2f3-5c5d-7160-b72e-5487626d9224',
                    'information_tab_id' => '0196343d-b429-72c2-b3c1-2ba267d01585',
                    'template' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'items' => [
                            1 => [
                                'text' => 'Федерико Гиццони (Председатель Правления UniCredit)',
                                'format' => 'title',
                            ],
                            2 => [
                                'text' => '«Практика устойчивого развития в настоящее время играет все большую роль в успехе банка. В рамках UniCredit мы рассматриваем осуществление банковских операций и устойчивое развитие как два аспекта единой дисциплины».',
                                'format' => 'text',
                            ],
                            3 => [
                                'text' => 'Михаил Алексеев (Председатель Правления ЮниКредит Банка)',
                                'format' => 'title',
                            ],
                            4 => [
                                'text' => '«Прошедший год стал ключевым с точки зрения вовлеченности сотрудников в различные мероприятия — от непосредственной помощи детским и оздоровительным учреждениям до предложения идеи лучшего благотворительного проекта».',
                                'format' => 'text',
                            ],
                        ],
                    ],
                    'information_item_id' => '0199c2f3-61b2-7129-bca3-f24e8e4e7b4d',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
            ],
        ];
    }
};
