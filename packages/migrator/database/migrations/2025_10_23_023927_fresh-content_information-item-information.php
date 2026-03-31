<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemInformationMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemInformationMigration::class)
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
                    'information_item_id' => '9e6a11c0-fdad-48dd-a6e8-132aa87a82a3',
                    'information_id' => '9e67e677-b406-45e6-8614-dd4a01191c02',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                1 => [
                    'information_item_id' => '9e6c10b1-f1b2-4504-b930-f94d0e57c4cb',
                    'information_id' => '9e6c0d57-d611-4ce5-a137-facc2d7ceeaa',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                2 => [
                    'information_item_id' => '9e6de361-5be9-44a7-a3a2-aac80c70e3d1',
                    'information_id' => '9e6ddee1-c48c-47c2-9327-efaa9b462876',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                3 => [
                    'information_item_id' => '9e6e0b2b-608d-43a6-a866-9ee6575f6720',
                    'information_id' => '9e6e112a-da08-40d8-8a13-1f6eef4dfcb3',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                4 => [
                    'information_item_id' => '9e6e1ada-7465-4de3-83df-8e86f0ae4a93',
                    'information_id' => '9e6e2172-9590-4a11-bbb1-1412bb5ceb7c',
                    'sort' => 0,
                    'template' => 'information_two_columns',
                ],
                5 => [
                    'information_item_id' => '9e73935d-396f-4e7b-bd1e-169081badab5',
                    'information_id' => '9e7391c0-7576-4747-9ce8-684dfd627ef2',
                    'sort' => 0,
                    'template' => 'information_two_columns',
                ],
                6 => [
                    'information_item_id' => '0197c523-0df9-7358-be2e-2553421d299a',
                    'information_id' => '0197c534-1cfa-7261-8bae-41085fcd5879',
                    'sort' => 0,
                    'template' => 'information_two_columns',
                ],
                7 => [
                    'information_item_id' => '0198d1aa-137d-7143-ac83-564da7945760',
                    'information_id' => '0198d1ab-e904-733e-a92b-761bbd135030',
                    'sort' => 0,
                    'template' => 'information_two_columns_top',
                ],
                8 => [
                    'information_item_id' => '0198d1c0-472d-7180-9fd3-df77a0c14bac',
                    'information_id' => '0198d1c1-21f5-7180-a5f1-edc4a925bdf8',
                    'sort' => 0,
                    'template' => 'information_two_columns_top',
                ],
                9 => [
                    'information_item_id' => '0198d1f5-87dd-7393-8c29-7dea35a5c350',
                    'information_id' => '0198d1f5-ff8d-735f-b588-7840ce786e90',
                    'sort' => 0,
                    'template' => 'information_two_columns',
                ],
                10 => [
                    'information_item_id' => '0198e4f9-76cb-7338-8009-333699463b06',
                    'information_id' => '0198e4fa-1d23-732f-81af-5cad37c3ac27',
                    'sort' => 0,
                    'template' => 'information_two_columns',
                ],
                11 => [
                    'information_item_id' => '019938a9-dd00-7263-a6b7-b717132d5a5f',
                    'information_id' => '019938a9-ad1d-73f1-ba66-93a2e7c79ca5',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                12 => [
                    'information_item_id' => '01995198-57aa-723e-b112-415e9dd2ef6b',
                    'information_id' => '01995199-d5ee-717a-b9c4-600c0c44cbfc',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                13 => [
                    'information_item_id' => '01995198-57aa-723e-b112-415e9dd2ef6b',
                    'information_id' => '019951b7-5a41-73e4-9e9a-eb5788ea2b95',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                14 => [
                    'information_item_id' => '0198dff6-536a-7022-a495-2e2f6dda9f8f',
                    'information_id' => '0198dff7-6bfb-72c2-9137-75b26d5c76ba',
                    'sort' => 0,
                    'template' => 'information_two_columns_top',
                ],
                15 => [
                    'information_item_id' => '0199b9b3-06ae-73f6-8112-ab8ef16e51c3',
                    'information_id' => '9e6ddee1-c48c-47c2-9327-efaa9b462876',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                16 => [
                    'information_item_id' => '0199b9a5-ce81-7289-be2e-7360bfbc72fc',
                    'information_id' => '019938a9-ad1d-73f1-ba66-93a2e7c79ca5',
                    'sort' => 0,
                    'template' => 'information_base',
                ],
                17 => [
                    'information_item_id' => '0199b9b3-064a-707b-a1ef-8ca21cf37787',
                    'information_id' => '9e67e677-b406-45e6-8614-dd4a01191c02',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                18 => [
                    'information_item_id' => '0199b9b3-062d-71a8-84c4-c9174ff68a93',
                    'information_id' => '9e6c0d57-d611-4ce5-a137-facc2d7ceeaa',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
                19 => [
                    'information_item_id' => '0199b9b3-07b7-73ae-b5a1-946b9206e4a2',
                    'information_id' => '9e6ddee1-c48c-47c2-9327-efaa9b462876',
                    'sort' => 0,
                    'template' => 'information_accordion',
                ],
            ],
        ];
    }
};
