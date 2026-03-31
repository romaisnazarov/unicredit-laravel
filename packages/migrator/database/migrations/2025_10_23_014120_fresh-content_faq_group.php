<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\FaqGroupMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\FaqGroupMigration::class)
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
                    'id' => '019661de-6d8c-7326-a15d-bc4455eb0f19',
                    'title' => 'История монет из календаря',
                    'created_at' => '2025-08-29T17:25:03.000000Z',
                    'updated_at' => '2025-08-29T17:25:03.000000Z',
                ],
                1 => [
                    'id' => '0199295d-8e8b-7313-b7ba-ba3db6065f52',
                    'title' => 'Автокредит',
                    'created_at' => '2025-09-12T08:23:54.000000Z',
                    'updated_at' => '2025-09-12T08:23:54.000000Z',
                ],
                2 => [
                    'id' => '01993e6b-e8b7-7399-b948-f447a62f0713',
                    'title' => '* Перечень трудных жизненных ситуаций',
                    'created_at' => '2025-09-12T15:25:30.000000Z',
                    'updated_at' => '2025-09-12T15:25:30.000000Z',
                ],
                3 => [
                    'id' => '0199516c-6b84-719b-828e-740dc67f8659',
                    'title' => 'Как защитить свои деньги от мошенников',
                    'created_at' => '2025-09-16T04:28:03.000000Z',
                    'updated_at' => '2025-09-16T04:28:03.000000Z',
                ],
                4 => [
                    'id' => '01995c4f-9d46-7148-ae40-b9a3a5554e36',
                    'title' => 'Реквизиты Агентства по страхованию вкладов',
                    'created_at' => '2025-09-18T11:13:52.000000Z',
                    'updated_at' => '2025-09-18T11:13:52.000000Z',
                ],
                5 => [
                    'id' => '01995835-7a2e-722f-9c37-0a4885177f05',
                    'title' => 'Аккардеоны О дебетовых картах',
                    'created_at' => '2025-09-17T12:05:23.000000Z',
                    'updated_at' => '2025-09-17T12:10:25.000000Z',
                ],
                6 => [
                    'id' => '01995848-00d3-7101-894e-f8a37710ab58',
                    'title' => 'Аккардеоны О вкладах и счетах',
                    'created_at' => '2025-09-17T12:25:37.000000Z',
                    'updated_at' => '2025-09-17T12:25:37.000000Z',
                ],
                7 => [
                    'id' => '0199621f-d078-72c5-beee-d3b8bad7a4e4',
                    'title' => 'Аккардеон ДВО',
                    'created_at' => '2025-09-19T10:17:56.000000Z',
                    'updated_at' => '2025-09-19T10:17:56.000000Z',
                ],
                8 => [
                    'id' => '0199858e-0a95-72a9-9fa8-94818c9c8d3a',
                    'title' => 'Перечень трудных жизненных ситуаций',
                    'created_at' => '2025-09-26T07:25:02.000000Z',
                    'updated_at' => '2025-09-26T07:25:02.000000Z',
                ],
                9 => [
                    'id' => '01998616-0997-7164-bba8-e2f9425a90c1',
                    'title' => 'Перечень трудных жизненных ситуаций. Ипотека',
                    'created_at' => '2025-09-26T09:53:35.000000Z',
                    'updated_at' => '2025-09-26T09:53:35.000000Z',
                ],
                10 => [
                    'id' => '0199beca-d6ec-7126-a075-ce6e659e9bb9',
                    'title' => 'Дополнительная информация',
                    'created_at' => '2025-10-07T10:09:48.000000Z',
                    'updated_at' => '2025-10-07T10:09:48.000000Z',
                ],
                11 => [
                    'id' => '0199f283-c5b7-738c-8873-3b794c54e079',
                    'title' => 'Вступиельные слова',
                    'created_at' => '2025-10-17T11:12:26.000000Z',
                    'updated_at' => '2025-10-17T11:12:26.000000Z',
                ],
                12 => [
                    'id' => '019a09f1-e2e7-7145-85dd-2fc9ff37e770',
                    'title' => 'Интернет-банк Business.Online',
                    'created_at' => '2025-10-22T21:40:39.000000Z',
                    'updated_at' => '2025-10-22T21:40:39.000000Z',
                ],
            ],
            'translations' => [
            ],
        ];
    }
};
