<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemBannerMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemBannerMigration::class)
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
                    'information_item_id' => '9e6db034-7b47-4584-be9c-05e18628ce34',
                    'banner_id' => '9e13cb28-58ad-4938-abba-ba0541d43ac3',
                    'sort' => 0,
                    'template' => null,
                ],
                1 => [
                    'information_item_id' => '9e67feb0-b71d-4f8e-9b61-a41814532291',
                    'banner_id' => '9e13ca92-7e36-41c2-af3c-e48f20cfc2e3',
                    'sort' => 0,
                    'template' => null,
                ],
                2 => [
                    'information_item_id' => '0198c7ad-ed36-722a-bf4c-42ef0671ac31',
                    'banner_id' => '0198c7b0-8a8a-7370-9857-a7ed6d6c9731',
                    'sort' => 0,
                    'template' => null,
                ],
                3 => [
                    'information_item_id' => '0198eaa4-e2f8-72cd-a8a8-98e62f4c437b',
                    'banner_id' => '0198c7b0-8a8a-7370-9857-a7ed6d6c9731',
                    'sort' => 0,
                    'template' => null,
                ],
                4 => [
                    'information_item_id' => '0198ebc9-af52-7234-b43c-60ca1f8d928a',
                    'banner_id' => '0198ebcb-3d00-71c2-81c1-b2c8e7d7114d',
                    'sort' => 0,
                    'template' => null,
                ],
                5 => [
                    'information_item_id' => '0199b9af-7047-71bd-ac58-75f586092ac2',
                    'banner_id' => '0199b9af-705f-7095-800c-d5f9d51f1a58',
                    'sort' => 0,
                    'template' => null,
                ],
                6 => [
                    'information_item_id' => '0199b9af-709d-708f-81e4-d7878b827c5b',
                    'banner_id' => '0199b9af-70b6-73bc-946d-6074acce1228',
                    'sort' => 0,
                    'template' => null,
                ],
                7 => [
                    'information_item_id' => '0199b9b1-fdd9-73f1-86d8-6caa28d62b1c',
                    'banner_id' => '0199b9b1-fdee-70a7-9048-3c0ea26f515c',
                    'sort' => 0,
                    'template' => null,
                ],
                8 => [
                    'information_item_id' => '0199b9b1-fe2f-71bb-a3ce-76555f6737b8',
                    'banner_id' => '0199b9b1-fe46-70b8-97a5-9e7751ce8df2',
                    'sort' => 0,
                    'template' => null,
                ],
                9 => [
                    'information_item_id' => '0199b9b3-0668-7218-bd9b-aa20f20f0ba7',
                    'banner_id' => '0199b9b3-067e-714c-b32b-4bf93379460c',
                    'sort' => 0,
                    'template' => null,
                ],
                10 => [
                    'information_item_id' => '0199b9b3-06c9-7327-b2bb-373108449c72',
                    'banner_id' => '0199b9b3-06df-7353-90d5-f4db890b2e59',
                    'sort' => 0,
                    'template' => null,
                ],
                11 => [
                    'information_item_id' => '0199beff-e680-72c5-a376-8ea14c485a51',
                    'banner_id' => '0199beff-e696-70b2-b5c2-dcadad820b08',
                    'sort' => 0,
                    'template' => null,
                ],
                12 => [
                    'information_item_id' => '0199bf00-f0ec-737b-965b-82ee42332b57',
                    'banner_id' => '0199bf00-f107-7235-abfd-abb1da7d0a1e',
                    'sort' => 0,
                    'template' => null,
                ],
                13 => [
                    'information_item_id' => '0199bf01-cd0e-7321-a523-da5cae2569ff',
                    'banner_id' => '0199bf01-cd26-734f-ad58-adc9ca1c3b05',
                    'sort' => 0,
                    'template' => null,
                ],
                14 => [
                    'information_item_id' => '0199bf02-357a-7080-9744-32480c06b581',
                    'banner_id' => '0199bf02-3590-72b7-a182-c475d5c1af85',
                    'sort' => 0,
                    'template' => null,
                ],
                15 => [
                    'information_item_id' => '0199bf05-44fb-7065-958f-8b91a4ff8574',
                    'banner_id' => '0199bf05-4511-7004-9668-ce79669c86f0',
                    'sort' => 0,
                    'template' => null,
                ],
            ],
        ];
    }
};
