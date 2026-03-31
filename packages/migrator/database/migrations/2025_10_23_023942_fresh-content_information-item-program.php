<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemProgramMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemProgramMigration::class)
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
                    'information_item_id' => '9e4b6012-ce6e-44ef-9ab6-203778b5e373',
                    'program_id' => '9e4b63e2-8592-4456-8a12-822e8b8bb168',
                    'sort' => 0,
                    'template' => null,
                ],
                1 => [
                    'information_item_id' => '9e4b6012-ce6e-44ef-9ab6-203778b5e373',
                    'program_id' => '9e4b672a-a246-42c1-9cc9-38c18924c1b3',
                    'sort' => 0,
                    'template' => null,
                ],
                2 => [
                    'information_item_id' => '9e4b6012-ce6e-44ef-9ab6-203778b5e373',
                    'program_id' => '9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'sort' => 1,
                    'template' => null,
                ],
                3 => [
                    'information_item_id' => '9e4b6039-c15d-414c-8af6-6d105a83ba36',
                    'program_id' => '9e4b6a0d-9191-49fc-9954-2c137ca85b17',
                    'sort' => 0,
                    'template' => 'transparent_image_right_content_left',
                ],
                4 => [
                    'information_item_id' => '9e4b6039-c15d-414c-8af6-6d105a83ba36',
                    'program_id' => '9e4b9454-bf8b-496a-bdae-e860927b1661',
                    'sort' => 0,
                    'template' => null,
                ],
                5 => [
                    'information_item_id' => '9e4b6039-c15d-414c-8af6-6d105a83ba36',
                    'program_id' => '9e4b94bd-21fb-419d-bc88-b03bd1057ce5',
                    'sort' => 1,
                    'template' => null,
                ],
                6 => [
                    'information_item_id' => '9e4b6039-c15d-414c-8af6-6d105a83ba36',
                    'program_id' => '9e4b9506-9dae-43a6-b1ce-6c3b5160bfda',
                    'sort' => 2,
                    'template' => null,
                ],
                7 => [
                    'information_item_id' => '9e4b602b-f20b-49b5-aa9d-577ce726d9cb',
                    'program_id' => '9e4b9614-1a04-4e10-a0a3-aa2166132b2e',
                    'sort' => 0,
                    'template' => 'transparent_image_right_content_left',
                ],
                8 => [
                    'information_item_id' => '9e4b96fd-4450-4e43-9f0e-f82e67a8eaa7',
                    'program_id' => '9e4b96b0-1f43-4f89-b840-446eb1567f80',
                    'sort' => 0,
                    'template' => 'transparent_image_left_content_right',
                ],
                9 => [
                    'information_item_id' => '9e4bcfa0-5b22-4105-825b-42f172885b71',
                    'program_id' => '9e4bcba8-0cef-412a-bcc3-96bf22c3feda',
                    'sort' => 0,
                    'template' => 'image_left_content_right',
                ],
                10 => [
                    'information_item_id' => '9e4bcfa0-5b22-4105-825b-42f172885b71',
                    'program_id' => '9e4bcc32-d68f-409a-a947-2bac6911d1bf',
                    'sort' => 1,
                    'template' => 'image_left_content_right',
                ],
                11 => [
                    'information_item_id' => '9e4bcfdb-f03e-46c9-8938-fcea92e9fbb2',
                    'program_id' => '9e4bcce4-48ff-4586-8ec6-c319d56b4a1f',
                    'sort' => 0,
                    'template' => 'image_left_content_right',
                ],
                12 => [
                    'information_item_id' => '9e4bcfdb-f03e-46c9-8938-fcea92e9fbb2',
                    'program_id' => '9e4bcd95-1a73-4a55-aee1-189964ff7f4c',
                    'sort' => 1,
                    'template' => 'image_left_content_right',
                ],
                13 => [
                    'information_item_id' => '9e4bd004-0aa5-4157-b240-95e0895ec90a',
                    'program_id' => '9e4bce5c-b04b-4396-aa87-de29b9669d5f',
                    'sort' => 0,
                    'template' => 'image_left_content_right',
                ],
                14 => [
                    'information_item_id' => '9e4bd004-0aa5-4157-b240-95e0895ec90a',
                    'program_id' => '9e4bceeb-60b2-443e-97d5-0b2fa4f0da8c',
                    'sort' => 1,
                    'template' => 'image_left_content_right',
                ],
                15 => [
                    'information_item_id' => '9e4bd03e-7cb3-4bc8-8717-09349c158293',
                    'program_id' => '9e4bcf59-c6a7-4d89-8516-0782c662e481',
                    'sort' => 0,
                    'template' => 'image_left_content_right',
                ],
                16 => [
                    'information_item_id' => '01963451-e31b-7198-91d0-c32d8d15c015',
                    'program_id' => '01963453-7006-7373-b97a-7b49f682a5cf',
                    'sort' => 0,
                    'template' => 'white_content_right',
                ],
                17 => [
                    'information_item_id' => '01963457-e77e-7019-add5-3d7f07d50b47',
                    'program_id' => '01963457-a825-7019-8c83-9846c37580a5',
                    'sort' => 0,
                    'template' => 'white_content_right',
                ],
                18 => [
                    'information_item_id' => '0196345c-f859-7015-bec8-30a3c1d9cf2e',
                    'program_id' => '0196345b-8cca-718f-af98-e01c82a299a3',
                    'sort' => 0,
                    'template' => 'white_content_right',
                ],
                19 => [
                    'information_item_id' => '0199701d-0fc4-72b9-9545-be979f8e7245',
                    'program_id' => '01997021-543b-72b2-8b37-9d3a9e6087db',
                    'sort' => 0,
                    'template' => 'image_left_content_right',
                ],
                20 => [
                    'information_item_id' => '0199b99a-b7fb-72de-aac9-a7bb9f7c3efd',
                    'program_id' => '0199b99a-b80e-7159-a1c9-7b31757139c4',
                    'sort' => 0,
                    'template' => null,
                ],
                21 => [
                    'information_item_id' => '0199b99a-b7fb-72de-aac9-a7bb9f7c3efd',
                    'program_id' => '0199b99a-b824-706a-b619-f98a351c1933',
                    'sort' => 0,
                    'template' => null,
                ],
                22 => [
                    'information_item_id' => '0199b99a-b857-70d3-b3ae-47155d739f57',
                    'program_id' => '0199b99a-b863-7016-9e1b-6730753e3a9c',
                    'sort' => 0,
                    'template' => null,
                ],
                23 => [
                    'information_item_id' => '0199b99a-b857-70d3-b3ae-47155d739f57',
                    'program_id' => '0199b99a-b877-717f-99d9-4a65f866b4ec',
                    'sort' => 0,
                    'template' => null,
                ],
                24 => [
                    'information_item_id' => '0199b99a-b8a1-71c3-a29f-8e3619b5620b',
                    'program_id' => '0199b99a-b8ae-71e1-a778-90f9375dd55e',
                    'sort' => 0,
                    'template' => null,
                ],
                25 => [
                    'information_item_id' => '0199b99a-b8a1-71c3-a29f-8e3619b5620b',
                    'program_id' => '0199b99a-b8c3-722e-9dd1-979c6f30800b',
                    'sort' => 0,
                    'template' => null,
                ],
                26 => [
                    'information_item_id' => '0199bdc3-935a-70cb-9abd-24a47d8e70cd',
                    'program_id' => '0199bdc3-936a-72f5-884f-5ad85967a2d9',
                    'sort' => 0,
                    'template' => null,
                ],
                27 => [
                    'information_item_id' => '0199bdc3-935a-70cb-9abd-24a47d8e70cd',
                    'program_id' => '0199bdc3-938a-7123-a863-e1dad46d3358',
                    'sort' => 0,
                    'template' => null,
                ],
                28 => [
                    'information_item_id' => '0199bdc3-935a-70cb-9abd-24a47d8e70cd',
                    'program_id' => '0199bdc3-93a1-72ab-bb8f-9d0bb2f54ec7',
                    'sort' => 0,
                    'template' => null,
                ],
                29 => [
                    'information_item_id' => '0199bdc3-93d2-727d-ad7d-41f134db3c3e',
                    'program_id' => '0199bdc3-93df-731b-ad30-f5efaae7d02b',
                    'sort' => 0,
                    'template' => null,
                ],
                30 => [
                    'information_item_id' => '0199bdc3-93d2-727d-ad7d-41f134db3c3e',
                    'program_id' => '0199bdc3-93f2-70f9-b0b3-0eb5d8488734',
                    'sort' => 0,
                    'template' => null,
                ],
                31 => [
                    'information_item_id' => '0199bdc3-93d2-727d-ad7d-41f134db3c3e',
                    'program_id' => '0199bdc3-9405-71b5-947b-3bb68a6721cc',
                    'sort' => 0,
                    'template' => null,
                ],
                32 => [
                    'information_item_id' => '0199bdc3-93d2-727d-ad7d-41f134db3c3e',
                    'program_id' => '0199bdc3-9418-738d-93fb-cc2512dd82e8',
                    'sort' => 0,
                    'template' => null,
                ],
                33 => [
                    'information_item_id' => '0199bdc3-9442-73ef-b578-e7d86eb3f2b1',
                    'program_id' => '0199bdc3-944e-7025-b97e-7ba4f996b0d7',
                    'sort' => 0,
                    'template' => null,
                ],
                34 => [
                    'information_item_id' => '0199bdc3-946e-72ab-b5fe-4070c18931df',
                    'program_id' => '0199bdc3-947a-7197-b1e1-948254f8386b',
                    'sort' => 0,
                    'template' => null,
                ],
                35 => [
                    'information_item_id' => '0199b99a-b8ea-7007-a1af-fa01f837b5a8',
                    'program_id' => '0199b99a-b8f6-73a6-a2ae-4d6eaa7e7be2',
                    'sort' => 0,
                    'template' => 'image_left_content_right',
                ],
                36 => [
                    'information_item_id' => '0199c2f3-5db7-7274-870d-a8c879eb7102',
                    'program_id' => '0199c2f3-5dc7-72b4-948d-037e8465a9c4',
                    'sort' => 0,
                    'template' => null,
                ],
                37 => [
                    'information_item_id' => '0199c2f3-60a9-7188-be2c-3c495293ce88',
                    'program_id' => '0199c2f3-60b9-721a-9729-463c1973aa48',
                    'sort' => 0,
                    'template' => null,
                ],
                38 => [
                    'information_item_id' => '0199c2f3-6185-712d-bd42-3a69dade7e8b',
                    'program_id' => '0199c2f3-6198-7367-a046-d28bb4a0fc65',
                    'sort' => 0,
                    'template' => null,
                ],
            ],
        ];
    }
};
