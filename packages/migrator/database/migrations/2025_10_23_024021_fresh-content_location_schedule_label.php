<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Atm\Office\ContentMigrations\LocationScheduleLabelMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Atm\Office\ContentMigrations\LocationScheduleLabelMigration::class)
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
                    'id' => '019864d3-3b8b-7032-a7f3-c2c8411c1898',
                    'created_at' => '2025-08-29T17:26:12.000000Z',
                    'updated_at' => '2025-08-29T17:26:12.000000Z',
                ],
                1 => [
                    'id' => '019864d3-82fb-729f-a4d5-dfc7b91491b2',
                    'created_at' => '2025-08-29T17:26:12.000000Z',
                    'updated_at' => '2025-08-29T17:26:12.000000Z',
                ],
                2 => [
                    'id' => '019864d3-c076-7120-8dab-bfb04b0d8c0b',
                    'created_at' => '2025-08-29T17:26:12.000000Z',
                    'updated_at' => '2025-08-29T17:26:12.000000Z',
                ],
                3 => [
                    'id' => '019864d4-3c50-7228-8e12-d6c618b10737',
                    'created_at' => '2025-08-29T17:26:12.000000Z',
                    'updated_at' => '2025-08-29T17:26:12.000000Z',
                ],
                4 => [
                    'id' => '019864d4-cf78-7131-8b5a-ae82cb2d20c5',
                    'created_at' => '2025-08-29T17:26:12.000000Z',
                    'updated_at' => '2025-08-29T17:26:12.000000Z',
                ],
            ],
            'translations' => [
                0 => [
                    'name' => 'Касса для юридических лиц',
                    'location_schedule_label_id' => '019864d3-3b8b-7032-a7f3-c2c8411c1898',
                    'locale' => 'ru',
                ],
                1 => [
                    'name' => 'Sales register for legal entities',
                    'location_schedule_label_id' => '019864d3-3b8b-7032-a7f3-c2c8411c1898',
                    'locale' => 'en',
                ],
                2 => [
                    'name' => 'Касса',
                    'location_schedule_label_id' => '019864d3-82fb-729f-a4d5-dfc7b91491b2',
                    'locale' => 'ru',
                ],
                3 => [
                    'name' => 'Cash',
                    'location_schedule_label_id' => '019864d3-82fb-729f-a4d5-dfc7b91491b2',
                    'locale' => 'en',
                ],
                4 => [
                    'name' => 'Обслуживание юридических лиц',
                    'location_schedule_label_id' => '019864d3-c076-7120-8dab-bfb04b0d8c0b',
                    'locale' => 'ru',
                ],
                5 => [
                    'name' => 'Servicing of legal entities',
                    'location_schedule_label_id' => '019864d3-c076-7120-8dab-bfb04b0d8c0b',
                    'locale' => 'en',
                ],
                6 => [
                    'name' => 'Обслуживание физических лиц',
                    'location_schedule_label_id' => '019864d4-3c50-7228-8e12-d6c618b10737',
                    'locale' => 'ru',
                ],
                7 => [
                    'name' => 'Service for individuals',
                    'location_schedule_label_id' => '019864d4-3c50-7228-8e12-d6c618b10737',
                    'locale' => 'en',
                ],
                8 => [
                    'name' => 'Депозитарий',
                    'location_schedule_label_id' => '019864d4-cf78-7131-8b5a-ae82cb2d20c5',
                    'locale' => 'ru',
                ],
                9 => [
                    'name' => 'The Depository',
                    'location_schedule_label_id' => '019864d4-cf78-7131-8b5a-ae82cb2d20c5',
                    'locale' => 'en',
                ],
            ],
        ];
    }
};
