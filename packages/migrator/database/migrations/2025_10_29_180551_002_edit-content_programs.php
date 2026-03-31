<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\ProgramsMigration::class)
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
                    'id' => '9e4b96b0-1f43-4f89-b840-446eb1567f80',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Выделенная телефонная линия',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b96b0-1f43-4f89-b840-446eb1567f80',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Для привилегированных клиентов Банка работает выделенная телефонная линия, которая позволит вам оперативно получать необходимую информацию, при необходимости узнать об операциях, совершенных с использованием карты, активировать или заблокировать карту #date#',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Номер телефона для вас: <a href="tel:88007008303">8 800 700 83 03</a>.',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
            ],
        ];
    }
};
