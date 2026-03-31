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
                    'id' => '0199b98a-6776-719d-84ba-dfee404d6c73',
                    'active' => true,
                    'type' => 'text_list',
                    'sort' => 3,
                    'information_id' => '0199b98a-654f-7198-b706-7aaf2cd6c1d6',
                    'information_tab_id' => '9e3bc822-e303-4101-b92f-68f0fd878256',
                    'template' => 'main',
                ],
            ],
            'translations' => [
                0 => [
                    'data' => [
                        'title' => null,
                        'classes' => null,
                        'list' => '1',
                        'list_tag' => 'ul',
                        'line' => '0',
                    ],
                    'information_item_id' => '0199b98a-6776-719d-84ba-dfee404d6c73',
                    'locale' => 'en',
                    'settings' => null,
                    'content' => null,
                ],
                1 => [
                    'data' => [
                        'title' => 'Паспорт и один из документов, подтверждающих доход:',
                        'text' => [
                            1 => [
                                'text' => 'Копия 3НДФЛ за последний налоговый период с отметками налогового органа о принятии',
                            ],
                            2 => [
                                'text' => 'Справка о доходах, содержащая данные по статьям доходы, расходы и чистая прибыль, заверенная печатью (при наличии) и подписью с расшифровкой клиента',
                            ],
                            3 => [
                                'text' => 'Документ, подтверждающий занятость #TIP position="top-start" theme="info-theme" expanded="false" trigger="click" max-width="339"# Необходим только в случае, если в системе СПАРК нет данных по действию компании#/TIP#',
                            ],
                            4 => [
                                'text' => 'Копия свидетельства о регистрации ИП / Лист записи из ЕГРИП',
                            ],
                        ],
                        'classes' => null,
                        'list' => '1',
                        'list_tag' => 'ul',
                        'line' => '0',
                    ],
                    'information_item_id' => '0199b98a-6776-719d-84ba-dfee404d6c73',
                    'locale' => 'ru',
                    'settings' => null,
                    'content' => null,
                ],
            ],
        ];
    }
};
