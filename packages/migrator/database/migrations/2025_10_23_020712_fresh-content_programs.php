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
                    'id' => '9e438727-6711-42e5-9cbe-fa891e333b88',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                ],
                1 => [
                    'id' => '9e4b672a-a246-42c1-9cc9-38c18924c1b3',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                2 => [
                    'id' => '9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                3 => [
                    'id' => '9e4b96b0-1f43-4f89-b840-446eb1567f80',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                4 => [
                    'id' => '9e4bce5c-b04b-4396-aa87-de29b9669d5f',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                5 => [
                    'id' => '9e4bceeb-60b2-443e-97d5-0b2fa4f0da8c',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                6 => [
                    'id' => '9e4bcf59-c6a7-4d89-8516-0782c662e481',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                7 => [
                    'id' => '9e4bd9b2-a33c-4b86-a6f9-bd95c5499696',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bd8ce-67ed-4868-bff3-e267f75ee237',
                ],
                8 => [
                    'id' => '9e4f9fd7-ea30-4e22-b267-a2e9e5831b6b',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '9e4e161b-6a03-4012-8ef0-df582e88ab13',
                ],
                9 => [
                    'id' => '9e4fa065-fbc7-4e5b-8a80-9f70e4b4b38c',
                    'active' => true,
                    'sort' => 450,
                    'program_category_id' => '9e4e161b-6a03-4012-8ef0-df582e88ab13',
                ],
                10 => [
                    'id' => '9e4fa361-3238-4677-a19e-664295d9b3d8',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4e161b-6a03-4012-8ef0-df582e88ab13',
                ],
                11 => [
                    'id' => '9e5008c3-eb53-4120-adba-5f98403142f5',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '9e5006d4-7e36-4635-86ae-1f97494d566b',
                ],
                12 => [
                    'id' => '9e500a28-d679-4e12-91ec-53e7e39f6a29',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e5006d4-7e36-4635-86ae-1f97494d566b',
                ],
                13 => [
                    'id' => '9e6c23b5-f366-4c73-96bc-d43492502035',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                14 => [
                    'id' => '9e6e0e3a-93eb-450d-b85c-aff9dd51e4e4',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                15 => [
                    'id' => '9e6e19a2-7d83-4e64-9d10-4a5646794c26',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                16 => [
                    'id' => '9e6810b0-c9a2-4790-a93b-530186f2af14',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e681008-3183-4ced-979d-00e07759c07d',
                ],
                17 => [
                    'id' => '9e6811c5-e25e-4ff7-bb00-4a25d83df5d5',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                18 => [
                    'id' => '9e521cc0-54df-4e8c-a06f-6e3f9303e04e',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e521c1a-7beb-4781-b593-1eee694046d3',
                ],
                19 => [
                    'id' => '9e4b9614-1a04-4e10-a0a3-aa2166132b2e',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                20 => [
                    'id' => '9e520492-d9d0-45ea-825d-253ea013aad9',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e51fde5-e33f-44f6-8515-46d1054b7db7',
                ],
                21 => [
                    'id' => '9e2da047-e78d-442b-9c24-326b36e55a9a',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '9e2d8df4-07f0-453c-b117-34c8d2bc0211',
                ],
                22 => [
                    'id' => '9e313aa7-d2cd-49ac-baeb-77f8eabd76c5',
                    'active' => true,
                    'sort' => 200,
                    'program_category_id' => '9e2d8df4-07f0-453c-b117-34c8d2bc0211',
                ],
                23 => [
                    'id' => '9e313c12-1497-4e56-93fb-f3144032e9a8',
                    'active' => true,
                    'sort' => 300,
                    'program_category_id' => '9e2d8df4-07f0-453c-b117-34c8d2bc0211',
                ],
                24 => [
                    'id' => '9e3163ca-9eda-4c6a-bf0c-7c07bdc280ea',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '9e2d8df4-07f0-453c-b117-34c8d2bc0211',
                ],
                25 => [
                    'id' => '9e31642b-01fe-4975-a53f-b17e25e62d46',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e2d8df4-07f0-453c-b117-34c8d2bc0211',
                ],
                26 => [
                    'id' => '9e51ec61-88fc-4015-b126-3ecad87ce20d',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e51eae8-c8bf-4963-881f-805448a654b8',
                ],
                27 => [
                    'id' => '9e4bcce4-48ff-4586-8ec6-c319d56b4a1f',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                28 => [
                    'id' => '9e4bcd95-1a73-4a55-aee1-189964ff7f4c',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                29 => [
                    'id' => '9e438006-03dd-4ce1-9e3d-2f79dee2334e',
                    'active' => true,
                    'sort' => 490,
                    'program_category_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                ],
                30 => [
                    'id' => '9e336a0d-3058-48d5-b7b0-4bae13b3573a',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '9e3367f2-f56d-4d24-a174-7d7c2492917f',
                ],
                31 => [
                    'id' => '9e337246-e385-49a8-ae00-7f1cc6cea9f8',
                    'active' => true,
                    'sort' => 200,
                    'program_category_id' => '9e3367f2-f56d-4d24-a174-7d7c2492917f',
                ],
                32 => [
                    'id' => '9e4c06de-efea-4ed3-80c6-32b2d8405c46',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4c0624-e77f-42ef-aa58-8f30463b2bfd',
                ],
                33 => [
                    'id' => '9e2d9f4a-b4b1-4947-8f5a-3765320adfe9',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e2d8d8b-0dc3-4612-9bf4-91cdf77314c4',
                ],
                34 => [
                    'id' => '9e2d9009-648a-461b-9878-2fa21d27afe2',
                    'active' => true,
                    'sort' => 499,
                    'program_category_id' => '9e2d8d8b-0dc3-4612-9bf4-91cdf77314c4',
                ],
                35 => [
                    'id' => '01981d36-301b-728c-92d2-244e1e2a4614',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '01981d29-fc5a-73ff-a220-7f3b9643f124',
                ],
                36 => [
                    'id' => '019898fd-eeb4-7199-862b-737dd603389b',
                    'active' => true,
                    'sort' => 200,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                37 => [
                    'id' => '9e51727d-88c3-476e-ba52-261f21d65b58',
                    'active' => true,
                    'sort' => 440,
                    'program_category_id' => '9e5171c5-05bd-4bda-b9bc-3b49557bf73c',
                ],
                38 => [
                    'id' => '9e5172d3-f6b6-4f11-8631-b8c9251ee690',
                    'active' => true,
                    'sort' => 450,
                    'program_category_id' => '9e5171c5-05bd-4bda-b9bc-3b49557bf73c',
                ],
                39 => [
                    'id' => '9e52053c-0e70-4db1-ad72-edc785bbcd45',
                    'active' => true,
                    'sort' => 510,
                    'program_category_id' => '9e51fde5-e33f-44f6-8515-46d1054b7db7',
                ],
                40 => [
                    'id' => '9e4b63e2-8592-4456-8a12-822e8b8bb168',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                41 => [
                    'id' => '9e52062b-7051-4e4d-bf83-07e0cef88443',
                    'active' => true,
                    'sort' => 520,
                    'program_category_id' => '9e51fde5-e33f-44f6-8515-46d1054b7db7',
                ],
                42 => [
                    'id' => '019898f9-53cf-714b-93cf-07bf7b40e910',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                43 => [
                    'id' => '9e3372d9-096f-448e-bcef-1fb00849297e',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '9e3367f2-f56d-4d24-a174-7d7c2492917f',
                ],
                44 => [
                    'id' => '9e337286-afa2-440d-bf9a-63d3fbb883c5',
                    'active' => true,
                    'sort' => 300,
                    'program_category_id' => '9e3367f2-f56d-4d24-a174-7d7c2492917f',
                ],
                45 => [
                    'id' => '01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                ],
                46 => [
                    'id' => '01980a4d-ea16-7183-8681-227e485d2d7f',
                    'active' => true,
                    'sort' => 200,
                    'program_category_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                ],
                47 => [
                    'id' => '01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'active' => true,
                    'sort' => 300,
                    'program_category_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                ],
                48 => [
                    'id' => '01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                ],
                49 => [
                    'id' => '9e4b6a0d-9191-49fc-9954-2c137ca85b17',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                50 => [
                    'id' => '01997b7f-2acf-73af-8c4b-85149cf66bce',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                51 => [
                    'id' => '019980bd-a03c-706a-afc9-69dd6a164eeb',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '019980b8-65df-71a8-95dd-ed3e3afcba49',
                ],
                52 => [
                    'id' => '9e4bcc32-d68f-409a-a947-2bac6911d1bf',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                53 => [
                    'id' => '9e57c57b-04e5-4a46-9465-b501028c957a',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                54 => [
                    'id' => '01999a72-1196-726f-9580-299c5a6c85e3',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                55 => [
                    'id' => '01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'active' => true,
                    'sort' => 10,
                    'program_category_id' => '01981d29-fc5a-73ff-a220-7f3b9643f124',
                ],
                56 => [
                    'id' => '01997021-543b-72b2-8b37-9d3a9e6087db',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                57 => [
                    'id' => '0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'active' => true,
                    'sort' => 490,
                    'program_category_id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                ],
                58 => [
                    'id' => '9e4b94bd-21fb-419d-bc88-b03bd1057ce5',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                59 => [
                    'id' => '01989901-b29a-720c-914f-20c935c4968f',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                60 => [
                    'id' => '01997a87-6a87-739f-8bde-aa0fd1e7ba6a',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                61 => [
                    'id' => '0199b98b-c40f-7048-a025-0e3a418880fa',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                ],
                62 => [
                    'id' => '01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                ],
                63 => [
                    'id' => '01963453-7006-7373-b97a-7b49f682a5cf',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                64 => [
                    'id' => '9e59a50b-017d-4ddf-b052-1d5c0377f710',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                65 => [
                    'id' => '01963457-a825-7019-8c83-9846c37580a5',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                66 => [
                    'id' => '019898ff-5837-72bf-b012-79167bece4b7',
                    'active' => true,
                    'sort' => 300,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                67 => [
                    'id' => '9e4b9454-bf8b-496a-bdae-e860927b1661',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                68 => [
                    'id' => '01989903-2750-716c-aac6-92be51b050ea',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                69 => [
                    'id' => '0196345b-8cca-718f-af98-e01c82a299a3',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                70 => [
                    'id' => '0199be87-781f-7091-96aa-be5b5dbfcd61',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199be85-90a3-7042-80b7-9bab7afc72b1',
                ],
                71 => [
                    'id' => '0199be8f-360e-7043-a61a-12b6030a57fa',
                    'active' => true,
                    'sort' => 600,
                    'program_category_id' => '0199be85-90a3-7042-80b7-9bab7afc72b1',
                ],
                72 => [
                    'id' => '9e4b9506-9dae-43a6-b1ce-6c3b5160bfda',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                73 => [
                    'id' => '9e4bcba8-0cef-412a-bcc3-96bf22c3feda',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                74 => [
                    'id' => '0199b913-0baa-7014-b0b0-96921ae8e935',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                75 => [
                    'id' => '0199b950-356b-73f0-8482-ff41ff70ad56',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '0199b950-354a-71e3-984d-dd4cc3afc454',
                ],
                76 => [
                    'id' => '0199b950-3581-725a-a690-270b77ea7e68',
                    'active' => true,
                    'sort' => 200,
                    'program_category_id' => '0199b950-354a-71e3-984d-dd4cc3afc454',
                ],
                77 => [
                    'id' => '0199b950-3597-7377-be85-ce34d348774b',
                    'active' => true,
                    'sort' => 300,
                    'program_category_id' => '0199b950-354a-71e3-984d-dd4cc3afc454',
                ],
                78 => [
                    'id' => '0199b950-35af-7296-a706-1a2febf67945',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '0199b950-354a-71e3-984d-dd4cc3afc454',
                ],
                79 => [
                    'id' => '0199b950-35c5-730d-91cb-2c380543191f',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b950-354a-71e3-984d-dd4cc3afc454',
                ],
                80 => [
                    'id' => '0199b95a-537f-710f-9f57-1d7faeeba092',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b95a-536f-7055-b0fd-b76f58ce3d6d',
                ],
                81 => [
                    'id' => '0199b95e-fa3c-7313-b5a6-91550f9f130f',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b95e-fa2a-7027-a3bb-2961d473d462',
                ],
                82 => [
                    'id' => '0199b95e-fadf-7044-8b78-91281a89d855',
                    'active' => true,
                    'sort' => 440,
                    'program_category_id' => '0199b95e-facd-7311-b52a-6b32f20b1737',
                ],
                83 => [
                    'id' => '0199b95e-fafa-709c-9299-75510107fdbf',
                    'active' => true,
                    'sort' => 450,
                    'program_category_id' => '0199b95e-facd-7311-b52a-6b32f20b1737',
                ],
                84 => [
                    'id' => '0199b99a-b8ae-71e1-a778-90f9375dd55e',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                85 => [
                    'id' => '0199b960-b45a-705d-8fce-9be826995977',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b960-b448-72df-a55f-28976104843f',
                ],
                86 => [
                    'id' => '0199b962-c280-7391-a2e5-9818e5a06132',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b962-c271-71b7-a128-8351def4e37a',
                ],
                87 => [
                    'id' => '0199b96f-caa3-70ca-a185-57132d9079e5',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b96f-ca95-7062-8663-ef09bcff20a7',
                ],
                88 => [
                    'id' => '0199b96f-cab9-7034-a391-e984da55f055',
                    'active' => true,
                    'sort' => 499,
                    'program_category_id' => '0199b96f-ca95-7062-8663-ef09bcff20a7',
                ],
                89 => [
                    'id' => '0199b982-9f7a-727e-a82e-36ec8934769e',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '0199b982-9f6a-73d4-8145-13b7b3b9e62b',
                ],
                90 => [
                    'id' => '0199b982-9f93-737d-a581-74167a1a0915',
                    'active' => true,
                    'sort' => 200,
                    'program_category_id' => '0199b982-9f6a-73d4-8145-13b7b3b9e62b',
                ],
                91 => [
                    'id' => '0199b982-9faa-7320-a566-acd8ffdf4fa1',
                    'active' => true,
                    'sort' => 400,
                    'program_category_id' => '0199b982-9f6a-73d4-8145-13b7b3b9e62b',
                ],
                92 => [
                    'id' => '0199b982-9fc1-7319-aebb-310731e74820',
                    'active' => true,
                    'sort' => 300,
                    'program_category_id' => '0199b982-9f6a-73d4-8145-13b7b3b9e62b',
                ],
                93 => [
                    'id' => '0199b98b-c3be-72c0-89d1-efffff90b431',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                ],
                94 => [
                    'id' => '9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                ],
                95 => [
                    'id' => '0199b98b-c42a-7147-b395-2cbd60426d73',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                ],
                96 => [
                    'id' => '0199b99a-b80e-7159-a1c9-7b31757139c4',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                97 => [
                    'id' => '0199b99a-b824-706a-b619-f98a351c1933',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                98 => [
                    'id' => '0199b99a-b863-7016-9e1b-6730753e3a9c',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                99 => [
                    'id' => '0199b99a-b877-717f-99d9-4a65f866b4ec',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                100 => [
                    'id' => '0199b99a-b8f6-73a6-a2ae-4d6eaa7e7be2',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                101 => [
                    'id' => '0199ba02-23a7-72e2-b004-ffc8e4b3acc3',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199ba02-2395-72c0-acc0-66a03420af14',
                ],
                102 => [
                    'id' => '0199ba02-23bf-70d4-9dd1-e52be8ce90bd',
                    'active' => true,
                    'sort' => 510,
                    'program_category_id' => '0199ba02-2395-72c0-acc0-66a03420af14',
                ],
                103 => [
                    'id' => '0199b99a-b8c3-722e-9dd1-979c6f30800b',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4bcac5-57fb-421e-a88a-098eb3951ee0',
                ],
                104 => [
                    'id' => '0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                105 => [
                    'id' => '0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                106 => [
                    'id' => '0199ba02-23d4-73e7-a1f8-379da2c87da3',
                    'active' => true,
                    'sort' => 520,
                    'program_category_id' => '0199ba02-2395-72c0-acc0-66a03420af14',
                ],
                107 => [
                    'id' => '0199ba07-9b1b-7058-af9b-d7e09cfa0cc6',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                108 => [
                    'id' => '0199bdc3-936a-72f5-884f-5ad85967a2d9',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                109 => [
                    'id' => '0199bdc3-938a-7123-a863-e1dad46d3358',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                110 => [
                    'id' => '0199bdc3-93a1-72ab-bb8f-9d0bb2f54ec7',
                    'active' => true,
                    'sort' => 100,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                111 => [
                    'id' => '0199bdc3-93df-731b-ad30-f5efaae7d02b',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                112 => [
                    'id' => '0199bdc3-93f2-70f9-b0b3-0eb5d8488734',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                113 => [
                    'id' => '0199bdc3-9405-71b5-947b-3bb68a6721cc',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                114 => [
                    'id' => '0199bdc3-9418-738d-93fb-cc2512dd82e8',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                115 => [
                    'id' => '0199bdc3-944e-7025-b97e-7ba4f996b0d7',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                116 => [
                    'id' => '0199bdc3-947a-7197-b1e1-948254f8386b',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '9e4b6368-520d-47fc-a545-1eed9b09241c',
                ],
                117 => [
                    'id' => '0199c2f3-60b9-721a-9729-463c1973aa48',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                118 => [
                    'id' => '0199f981-f0e1-718a-9656-573ab18b5ea9',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199f981-0937-7181-ac50-3b48e8ea8269',
                ],
                119 => [
                    'id' => '0199c2f3-6198-7367-a046-d28bb4a0fc65',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                120 => [
                    'id' => '0199c2f3-5dc7-72b4-948d-037e8465a9c4',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
                121 => [
                    'id' => '0199c881-cef3-730e-8b3b-561ce02f3420',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => '0199c881-ceda-731c-844d-ce73fb23af65',
                ],
                122 => [
                    'id' => '0199c881-cf0d-71fc-b904-0b0794610ffd',
                    'active' => true,
                    'sort' => 600,
                    'program_category_id' => '0199c881-ceda-731c-844d-ce73fb23af65',
                ],
                123 => [
                    'id' => '0198082a-5a81-72e2-b621-e597821d1310',
                    'active' => true,
                    'sort' => 500,
                    'program_category_id' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Новостройка',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Это&nbsp;возможность приобретения в&nbsp;ипотеку квартиры или&nbsp;апартаментов на&nbsp;первичном рынке недвижимости на&nbsp;этапе строительства многоквартирного дома.</span></p>',
                    'short_description' => 'Это возможность приобретения в ипотеку квартиры или апартаментов на первичном рынке недвижимости на этапе строительства многоквартирного дома.',
                    'program_id' => '9e337246-e385-49a8-ae00-7f1cc6cea9f8',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                1 => [
                    'title' => 'Квартира на вторичном рынке',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Это&nbsp;возможность приобретения квартиры в&nbsp;ипотеку на&nbsp;вторичном рынке недвижимости в&nbsp;многоквартирном доме. Вы&nbsp;можете купить квартиру в&nbsp;ипотеку в&nbsp;Москве, Санкт-Петербурге или&nbsp;любом другом регионе присутствия ЮниКредит банка.</span></p>',
                    'short_description' => 'Это возможность приобретения квартиры в ипотеку на вторичном рынке недвижимости в многоквартирном доме. Вы можете купить квартиру в ипотеку в Москве, Санкт-Петербурге или любом другом регионе присутствия ЮниКредит банка.',
                    'program_id' => '9e336a0d-3058-48d5-b7b0-4bae13b3573a',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                2 => [
                    'title' => 'Поддержанные автомобили и мотоциклы',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Автомобиль с&nbsp;пробегом может стать оптимальным решением</span></p>',
                    'short_description' => 'Автомобиль с пробегом может стать оптимальным решением',
                    'program_id' => '9e2d9f4a-b4b1-4947-8f5a-3765320adfe9',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                3 => [
                    'title' => 'Новые автомобили и мотоциклы',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Нет&nbsp;ничего проще, чем&nbsp;покупка автомобиля в&nbsp;кредит с&nbsp;помощью ЮниКредит банка!</span></p>',
                    'short_description' => 'Нет ничего проще, чем покупка автомобиля в кредит с помощью ЮниКредит банка!',
                    'program_id' => '9e2d9009-648a-461b-9878-2fa21d27afe2',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                4 => [
                    'title' => 'Рефинансирование ипотеки<br>(первичный рынок жилья)',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Рефинансирование ипотечного кредита на&nbsp;первичном рынке жилья&nbsp;— это&nbsp;возможность досрочно погасить до&nbsp;4&nbsp;кредитов (ипотека, автокредит, потребительский кредит, кредитная карта) под&nbsp;залог прав требования на&nbsp;объект недвижимости и&nbsp;при&nbsp;этом снизить ежемесячный платёж за&nbsp;счёт более низкой ипотечной ставки</span></p>',
                    'short_description' => 'Рефинансирование ипотечного кредита на первичном рынке жилья — это возможность досрочно погасить до 4 кредитов (ипотека, автокредит, потребительский кредит, кредитная карта) под залог прав требования на объект недвижимости и при этом снизить ежемесячный платёж за счёт более низкой ипотечной ставки',
                    'program_id' => '9e337286-afa2-440d-bf9a-63d3fbb883c5',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                5 => [
                    'title' => 'АвтоКарта',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438727-6711-42e5-9cbe-fa891e333b88',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Специальные преимущества',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'пакет водителя,беспроцентный период,55 дней',
                            'type' => 'tags',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Кэшбэк:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>1%</b> все покупки',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>до&nbsp;10%</b> специальные категории',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                6 => [
                    'title' => 'Air',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438006-03dd-4ce1-9e3d-2f79dee2334e',
                    'locale' => 'en',
                    'buttons' => [
                        1 => [
                            'name' => 'More detailed',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1,990 ₽ per year',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Get miles for purchases on travel.unicredit.ru',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b> 30% </b> for & nbsp;bags & nbsp;In & nbsp; Duty Free stores',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '<b>7% </b> for&nbsp;hotels',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b> 2% </b> for air and air tickets',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>3% </b> for & nbsp;rental car',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        7 => [
                            'text' => '<b>3% </b> for&nbsp;tickets for&nbsp;bus',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        8 => [
                            'text' => 'Additional',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        9 => [
                            'text' => '<b> 1.5%</b> on & nbsp;local packages',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                7 => [
                    'title' => 'Auto card',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438727-6711-42e5-9cbe-fa891e333b88',
                    'locale' => 'en',
                    'buttons' => [
                        1 => [
                            'name' => 'Read more',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1,990 ₽ per year',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Special advantages',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'driver\'s package,interest-free period,55 days',
                            'type' => 'tags',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Cashback:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>1%</b> all purchases',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>up to 10%</b> special categories',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                8 => [
                    'title' => '115 days',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'locale' => 'en',
                    'buttons' => [
                        1 => [
                            'name' => 'More detailed',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '990 ₽ per year',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Basic conditions',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'withdrawal without commission,interest-free period,free replenishment',
                            'type' => 'tags',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                9 => [
                    'title' => 'Поддержанные автомобили и мотоциклы',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Автомобиль с&nbsp;пробегом может стать оптимальным решением</span></p>',
                    'short_description' => 'Автомобиль с пробегом может стать оптимальным решением',
                    'program_id' => '0199b96f-caa3-70ca-a185-57132d9079e5',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                10 => [
                    'title' => 'Кэшбэк на все',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'В зависимости от суммы трат за месяц:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => '<b>5%</b> при тратах более 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b>2%</b> при тратах от 50 000 ₽ до 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '<b>1%</b> на все остальные покупки',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                11 => [
                    'title' => 'Умный кэшбэк',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b63e2-8592-4456-8a12-822e8b8bb168',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Получайте до 7% кэшбэка в одной из категорий:',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'рестораны и кафе, развлечения и игры, одежда и обувь, авто и транспорт, красота и здоровье',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Как это работает:',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>7%</b> если траты превышают 100 000 ₽ в месяц',
                            'type' => 'text_list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>3%</b> если траты от 10 000 ₽ до 100 000 ₽',
                            'type' => 'text_list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => '<b>1%</b> на все остальные покупки',
                            'type' => 'text_list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => 'Если доля трат в выбранной категории превышает 25%, <br>на разницу начисляется 1% кэшбэка без ограничений',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                12 => [
                    'title' => 'Рефинансирование ипотеки<br>(вторичный рынок жилья)',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Рефинансирование ипотечного кредита на&nbsp;вторичном рынке жилья&nbsp;— это&nbsp;возможность досрочно погасить до&nbsp;4&nbsp;кредитов (ипотека, автокредит, потребительский кредит, кредитная карта) под&nbsp;залог объекта недвижимости и&nbsp;при&nbsp;этом снизить ежемесячный платёж за&nbsp;счёт более низкой ипотечной ставки.</span></p>',
                    'short_description' => 'Рефинансирование ипотечного кредита на вторичном рынке жилья — это возможность досрочно погасить до 4 кредитов (ипотека, автокредит, потребительский кредит, кредитная карта) под залог объекта недвижимости и при этом снизить ежемесячный платёж за счёт более низкой ипотечной ставки.',
                    'program_id' => '9e3372d9-096f-448e-bcef-1fb00849297e',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                13 => [
                    'title' => 'Мили',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b672a-a246-42c1-9cc9-38c18924c1b3',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'На&nbsp;все&nbsp;покупки:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => '<b>1%</b> при тратах от 10 000 ₽ до 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b>3%</b> при тратах свыше 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Дополнительно мили на travel.unicredit.ru',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>7%</b> за отели',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>2%</b> за&nbsp;авиа и&nbsp;ж/д билеты',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        7 => [
                            'text' => '<b>3%</b> за&nbsp;аренду автомобиля',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        8 => [
                            'text' => '<b>3%</b> за&nbsp;билеты на&nbsp;автобус',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                14 => [
                    'title' => 'Доступ в бизнес-залы Mir Pass',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b9454-bf8b-496a-bdae-e860927b1661',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'В аэропортах и на вокзалах ориентируйтесь по указателям <b>•ON•PASS.</b>  На входе в бизнес-зал сообщите сотруднику, что вы используете программу <b>•ON•PASS</b> и покажите QR-код.',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Посещение бизнес-зала с семьёй или друзьями доступно только вместе с вами. Условия пребывания определяются каждым конкретным бизнес-залом',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>3&nbsp;бесплатных прохода&nbsp;</b>карты в следующем месяце после активации карты (при условии ее активации не позднее месяца следующего  за месяцем выпуска карты) <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>Для карт EXTRA платежной системы «Мир», если ранее у клиента была карта аналогичного уровня и/или выше, приветственные проходы  не предоставляются</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span> , в иных случаях каждый проход, включая гостей, вы оплачиваете самостоятельно, без участия банка',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                15 => [
                    'title' => 'Начинайте путешествие с сервисом Mir Pass',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b6a0d-9191-49fc-9954-2c137ca85b17',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Вы можете получить доступ в бизнес-залы аэропортов и ж/д вокзалов России и зарубежья, а так же получить скидки при посещении кафе  и ресторанов в аэропортах России',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '1 000 000 ₽ в банке = 1 бесплатный проход в бизнес-зал в месяц  или скидка в ресторане',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Доступ в бизнес-залы аэропортов и ж/д вокзалов России и зарубежья,  а так же скидки при посещении кафе и ресторанов в аэропортах России',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'QR-код для посещения бизнес-зала или ресторана со скидкой после регистрации. Код можно найти в разделе Mir Pass <a href="https://vamprivet.ru/auth/" target="_blank">в личном кабинете  на сайте vamprivet.ru</a> или в разделе Бизнес-залы Mir Pass приложения <a href="https://vamprivet.ru/mobile/" target="_blank">«Привет!» </a>',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Ежемесячное информирование о доступном количестве скидок  в ресторанах аэропортов и проходов в бизнес-залы за счет банка  в отчете об использовании вашей карте',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                16 => [
                    'title' => 'Новые автомобили и мотоциклы',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Нет&nbsp;ничего проще, чем&nbsp;покупка автомобиля в&nbsp;кредит с&nbsp;помощью ЮниКредит банка!</span></p>',
                    'short_description' => 'Нет ничего проще, чем покупка автомобиля в кредит с помощью ЮниКредит банка!',
                    'program_id' => '0199b96f-cab9-7034-a391-e984da55f055',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                17 => [
                    'title' => 'Выделенная телефонная линия',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b96b0-1f43-4f89-b840-446eb1567f80',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Для привилегированных клиентов Банка работает выделенная телефонная линия, которая позволит вам оперативно получать необходимую информацию, при необходимости узнать об операциях, совершенных с использованием карты, активировать или заблокировать карту',
                            'type' => 'text',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Номер телефона для вас: <a href="tel:88007008303">8 800 700 83 03</a>.',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                18 => [
                    'title' => 'Карта «Первая»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4bce5c-b04b-4396-aa87-de29b9669d5f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '300&nbsp;₽ в&nbsp;год',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Для&nbsp;детей от&nbsp;6&nbsp;до&nbsp;13&nbsp;лет',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b>4&nbsp;категории кэшбэка</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '<b>7% годовых на&nbsp;остаток по&nbsp;карте</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>5&nbsp;уникальных дизайнов</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => 'Подписка на&nbsp;Изи&nbsp;Иви в&nbsp;подарок',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                19 => [
                    'title' => 'Карта «Моя»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4bceeb-60b2-443e-97d5-0b2fa4f0da8c',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '300&nbsp;₽ в&nbsp;год',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Для&nbsp;подростка от&nbsp;14&nbsp;до&nbsp;18&nbsp;лет',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b>4&nbsp;категории кэшбэка</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '<b>7% годовых на&nbsp;остаток по&nbsp;карте</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>5</b> уникальных дизайнов',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => 'Подписка на&nbsp;VK Музыку в&nbsp;подарок',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                20 => [
                    'title' => 'Карта PRIME',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4bcd95-1a73-4a55-aee1-189964ff7f4c',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '<s class="fw400">5000</s> 0₽ в месяц <span class="info d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>Бесплатное обслуживание  при любом из условий:<br><br>— остатки от 100 000 ₽<br> — покупки или поступления на счет от 30 000 ₽ в месяц.
</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span>',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Кэшбэк до 8% рублями или до 12% милями, +7% кэшбэк<br>  в ресторанах',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Оплата смартфоном',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Трансфер в аэропорты, страхование в поездках, бизнес-залы',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                21 => [
                    'title' => 'Цифровые дебетовые карты',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4bcf59-c6a7-4d89-8516-0782c662e481',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Оплата покупок смартфоном, кэшбэк от&nbsp;банка и&nbsp;платёжной системы «Мир»',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Платите смартфоном c Mir Pay',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'Кэшбэк от&nbsp;банка до&nbsp;12%',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Обычная банковская карта, но&nbsp;без&nbsp;пластика',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                22 => [
                    'title' => 'Ренессанс Жизнь',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4c06de-efea-4ed3-80c6-32b2d8405c46',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'https://boxes.cloud.renlife.ru/',
                            'target_blank' => '1',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Страховая компания «Ренессанс Жизнь» оказывает широкий спектр страховых услуг по различным видам страхования жизни и здоровья.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Компания основана в 2004 году и с первых лет работы демонстрирует динамично растущие показатели деятельности. За эти годы «Ренессанс Жизнь» стала одним из лидеров российского рынка страхования жизни. По итогам первого полугодия 2022 года с объемом сборов в 23,3 млрд руб. компания входит в топ-3 страховщиков жизни РФ по этому показателю.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                23 => [
                    'title' => 'Standart — 1 500 ₽',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4f9fd7-ea30-4e22-b267-a2e9e5831b6b',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Подходящая карта',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => 'дебетовые и кредитные карты <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>3Условия действительны для&nbsp;карт одной из&nbsp;международных платёжных систем или&nbsp;национальной платёжной системы «Мир», выпущенных АО&nbsp;ЮниКредит банк и&nbsp;подключённых к&nbsp;услуге пуш-уведомления или&nbsp;СМС-информирования. Для&nbsp;карт международных платёжных систем или&nbsp;национальной платёжной системы «Мир», выпущенных другими российскими банками, программа действует только на&nbsp;имя&nbsp;страхователя при&nbsp;подключении услуги СМС-информирования.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span>',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'Срок страхования',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '1 год',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => 'Общая сумма страховой выплаты',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '120 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                24 => [
                    'title' => 'Premium — 3 500 ₽',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4fa065-fbc7-4e5b-8a80-9f70e4b4b38c',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Подходящая карта',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => 'дебетовые и кредитные карты <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>3Условия действительны для&nbsp;карт одной из&nbsp;международных платёжных систем или&nbsp;национальной платёжной системы «Мир», выпущенных АО&nbsp;ЮниКредит банк и&nbsp;подключённых к&nbsp;услуге пуш-уведомления или&nbsp;СМС-информирования. Для&nbsp;карт международных платёжных систем или&nbsp;национальной платёжной системы «Мир», выпущенных другими российскими банками, программа действует только на&nbsp;имя&nbsp;страхователя при&nbsp;подключении услуги СМС-информирования.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span>',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'Срок страхования',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '1 год',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => 'Общая сумма страховой выплаты',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '350 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                25 => [
                    'title' => 'VIP — 6 000 ₽',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4fa361-3238-4677-a19e-664295d9b3d8',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Подходящая карта',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => 'дебетовые и кредитные карты <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>3Условия действительны для&nbsp;карт одной из&nbsp;международных платёжных систем или&nbsp;национальной платёжной системы «Мир», выпущенных АО&nbsp;ЮниКредит банк и&nbsp;подключённых к&nbsp;услуге пуш-уведомления или&nbsp;СМС-информирования. Для&nbsp;карт международных платёжных систем или&nbsp;национальной платёжной системы «Мир», выпущенных другими российскими банками, программа действует только на&nbsp;имя&nbsp;страхователя при&nbsp;подключении услуги СМС-информирования.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span>',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'Срок страхования',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '1 год',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => 'Общая сумма страховой выплаты',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '600 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                26 => [
                    'title' => 'Уход из жизни по любой причине',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e5008c3-eb53-4120-adba-5f98403142f5',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Общая сумма страховой выплаты',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => '1 500 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'Дополнительный сервис',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Телемедицинские консультации',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                27 => [
                    'title' => 'Диагностирование СОЗ&ensp;<span class="info d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>злокачественные опухоли (рак), инфаркт, инсульт</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span>',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e500a28-d679-4e12-91ec-53e7e39f6a29',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Общая сумма страховой выплаты',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => '750 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'Дополнительный сервис',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Телемедицинские консультации',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                28 => [
                    'title' => 'Страхование жизни с доверительным управлением «Инвестор&nbsp;4.1»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e51ec61-88fc-4015-b126-3ecad87ce20d',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'investitsionnoe-strahovanie/strahovanie-zhizni-s-doveritelnym-upravleniem-investor-41',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '<b>30%</b> за&nbsp;покупки&nbsp;в&nbsp;магазинах Duty Free',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '<b>от 30 000 ₽</b> минимальный взнос',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>3 года</b> срок действия программы',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>122%</b> гарантированная страховая сумма при взносе от&nbsp;1&nbsp;499&nbsp;999&nbsp;₽',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>124%</b> гарантированная страховая сумма при взносе от&nbsp;1&nbsp;500&nbsp;000&nbsp;₽',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                29 => [
                    'title' => 'Медицина без границ. Финансовая поддержка',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e5172d3-f6b6-4f11-8631-b8c9251ee690',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/meditsina-bez-granits/finansovaya-podderzhka',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Программа страхования «Медицина без границ. Финансовая поддержка» покроет затраты, которые могут появиться при неблагоприятных событиях, связанных со здоровьем и жизнью.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                30 => [
                    'title' => 'Что можно делать в Enter.UniCredit?',
                    'description' => null,
                    'short_description' => 'Широкая сеть и удобное расположение банкоматов и терминалов ЮниКредит банка позволит вам получить круглосуточный доступ к банковским услугам.',
                    'program_id' => '9e6810b0-c9a2-4790-a93b-530186f2af14',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => null,
                ],
                31 => [
                    'title' => 'Что можно делать в Enter.UniCredit?',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e6c23b5-f366-4c73-96bc-d43492502035',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Просматривать информацию по счетам, картам, кредитам и вкладам',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Оплачивать услуги более 1500 поставщиков',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Переводить деньги между счетами и картами внутри банка и в другие банки по специальным тарифам',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Открывать и управлять вкладами',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'Открывать накопительные счета в рублях с ежедневной выплатой процентов на остаток',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Оставить заявку на пакет банковских услуг',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => 'Погасить кредит ЮниКредит банка или других банков',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        8 => [
                            'text' => 'Обменять валюту по более выгодному, чем в отделении, курсу',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        9 => [
                            'text' => 'Изменить ПИН-код банковской карты',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        10 => [
                            'text' => 'Подтвердить актуальность или обновить персональные данные',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => null,
                ],
                32 => [
                    'title' => 'Используйте эффективные стратегии<br class="d-none@sm"> и инструменты для защиты ваших<br class="d-none@sm"> сбережений',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e57c57b-04e5-4a46-9465-b501028c957a',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Выбрать отделение',
                            'url' => '/ofisy-i-bankomaty/',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Программа гарантирует сохранность капитала и потенциально высокий доход при любом изменении рынка',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Вы выбираете сумму взноса и заключаете договор',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => 'mt-40 mt-20@xs',
                        ],
                        3 => [
                            'text' => 'Вносите регулярные взносы и получаете налоговые вычеты',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Мы выплатим страховку, как только закончится срок действия договора или наступит страховой случай',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => 'mb-5@xs',
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                33 => [
                    'title' => 'ТКБ&nbsp;Инвестмент Партнерс',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e59a50b-017d-4ddf-b052-1d5c0377f710',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'https://www.tkbip.ru/',
                            'target_blank' => true,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'ТКБ&nbsp;Инвестмент Партнерс (АО) входит в&nbsp;ТОП-10&nbsp;крупнейших управляющих компаний на&nbsp;российском рынке управления частным и&nbsp;корпоративным капиталом с&nbsp;общим объёмом чистых активов<br> под&nbsp;управлением и&nbsp;консультированием около&nbsp;480&nbsp;млрд рублей (на&nbsp;30.04.2021) и&nbsp;рейтингом максимальной надёжности от&nbsp;ведущего российского рейтингового агентства RAEX («Эксперт РА»).',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                34 => [
                    'title' => 'Информационный центр',
                    'description' => '<p><br></p>',
                    'short_description' => 'Информационный центр — это круглосуточная поддержка клиентов банка по телефону. Сотрудники Информационного центра предоставляют профессиональную консультацию по любому вопросу обслуживания в ЮниКредит банке.<br><br>
Вы можете получить информацию по телефону 8 800 700-10-20.<br><br>
Получить информацию по вашим счетам, картам, кредитам и вкладам вы можете в автоматизированном режиме, без участия сотрудника банка и доступа в Интернет — с помощью услуги Phone.UniCredit.',
                    'program_id' => '9e6e0e3a-93eb-450d-b85c-aff9dd51e4e4',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => null,
                ],
                35 => [
                    'title' => 'Что можно делать в Enter.UniCredit?( УДАЛИТЬ?)',
                    'description' => null,
                    'short_description' => 'Широкая сеть и удобное расположение банкоматов и терминалов ЮниКредит банка позволит вам получить круглосуточный доступ к банковским услугам.',
                    'program_id' => '9e6e19a2-7d83-4e64-9d10-4a5646794c26',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => null,
                ],
                36 => [
                    'title' => 'Система быстрых платежей',
                    'description' => '<p><br></p>',
                    'short_description' => 'Система быстрых платежей (СБП) позволяет мгновенно осуществлять переводы в рублях на счета клиентов других банков. <br> <br>
Для перевода вам больше не нужно знать реквизиты счёта получателя или номер банковской карты, перевести средства в другой банк можно просто по номеру телефона.  <br> <br>
Оператором и расчётным центром СБП является банк России, операционным платёжным и клиринговым центром — НСПК.  <br> <br>
Переводы доступны для банков, подключённых к Системе быстрых платежей: Альфа-Банк, ВТБ, Газпромбанк, Промсвязьбанк, Райффайзенбанк, Росбанк, Тинькофф банк и другие. Полный перечень банков доступен на сайте НСПК. <a href="http://sbp.nspk.ru/">http://sbp.nspk.ru/</a>',
                    'program_id' => '9e6811c5-e25e-4ff7-bb00-4a25d83df5d5',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => null,
                ],
                37 => [
                    'title' => 'Программа лояльности «Привет!»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b9614-1a04-4e10-a0a3-aa2166132b2e',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Правила программы',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'В рамках программы лояльности «Привет!» платежной системы вы можете получать <b>дополнительный повышенный кэшбэк до 30%, скидки и призы</b> за участие в <a href="#" target="_blank">акциях</a>, отмеченных знаками «Только с&nbsp;Mir Supreme» и&nbsp;«Выгоднее с&nbsp;Mir Supreme» в&nbsp;разделе «Все акции»',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => 'Оплачивайте счёт в ресторанах картой EXTRA платежной системы «Мир» и получайте дополнительно 7% <a href="#" target="_blank">кэшбэка</a>!',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'Скидки и кэшбэк от партнеров платежной системы <b>суммируются</b>  с дисконтными программами магазинов и с вознаграждением от банка',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Кэшбэк на карту начисляется не ранее 3 рабочих дней с момента покупки',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'after_content',
                    ],
                ],
                38 => [
                    'title' => 'Домохранитель',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Полис «Домохранитель» сведет к минимуму финансовые потери, связанные с такими рисками, и избавит от долгих и утомительных процедур возмещения причинённого ущерба. </span></p>',
                    'short_description' => 'Полис «Домохранитель» сведет к минимуму финансовые потери, связанные с такими рисками,  и избавит от долгих и утомительных процедур возмещения причинённого ущерба.',
                    'program_id' => '9e31642b-01fe-4975-a53f-b17e25e62d46',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/domohranitel',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                39 => [
                    'title' => 'Стратегия «Квантум 3.2»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e520492-d9d0-45ea-825d-253ea013aad9',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'doveritelnoe-upravlenie/strategiya-kvantum-32',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Стратегия ориентирована на&nbsp;квалифицированных инвесторов,<br> которые заинтересованы в&nbsp;получении дохода, превышающего ставки<br> по&nbsp;депозитам.',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '<b>1,5&nbsp;года</b> срок работы стратегии',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>500&nbsp;тыс.&nbsp;₽</b> минимальная сумма инвестирования',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>90%</b> купонный барьер',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>100%</b> барьер досрочного&nbsp;погашения',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                40 => [
                    'title' => 'Семейная защита',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Позаботьтесь о&nbsp;близких заранее с&nbsp;программой страхования «Семейная защита». Она&nbsp;финансово поддержит при&nbsp;несчастном случае с&nbsp;любым из&nbsp;членов вашей семьи.</span></p>',
                    'short_description' => 'Позаботьтесь о близких заранее с программой страхования «Семейная защита». Она финансово поддержит при несчастном случае с любым из членов вашей семьи.',
                    'program_id' => '9e313aa7-d2cd-49ac-baeb-77f8eabd76c5',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'ПОДРОБНЕЕ',
                            'url' => '/programmy-strahovaniya/semeynaya-zaschita',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                41 => [
                    'title' => 'Медицина без границ',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Позаботьтесь о&nbsp;себе и&nbsp;о&nbsp;будущем ваших близких. Программа позволяет организовать лечение или&nbsp;получить выплату в&nbsp;случае возникновения неблагоприятных событий, связанных со&nbsp;здоровьем и&nbsp;жизнью.</span></p>',
                    'short_description' => 'Позаботьтесь о себе и о будущем ваших близких. Программа позволяет организовать лечение или получить выплату в случае возникновения неблагоприятных событий, связанных со здоровьем и жизнью.',
                    'program_id' => '9e3163ca-9eda-4c6a-bf0c-7c07bdc280ea',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/meditsina-bez-granits',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                42 => [
                    'title' => 'Стратегии «Формула баланса»<br> и&nbsp;«Формула баланса 2.0»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e52062b-7051-4e4d-bf83-07e0cef88443',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/vklady-i-investitsii/doveritel-noe-upravlenie-strategii-formula-balansa-i-formula-balansa-2-0',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Стратегия c системой контроля безубыточности и&nbsp;ежегодной выплатой дохода.',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '<b>5&nbsp;лет&nbsp;и&nbsp;3&nbsp;года</b> срок работы стратегии',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                43 => [
                    'title' => 'Лучшее — детям!',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Программа «Лучшее&nbsp;— детям!» обеспечит финансовую поддержку в&nbsp;случае травм, в&nbsp;том&nbsp;числе при&nbsp;занятиях спортом. </span></p>',
                    'short_description' => 'Программа «Лучшее — детям!» обеспечит финансовую поддержку  в случае травм, в том числе при занятиях спортом.',
                    'program_id' => '9e2da047-e78d-442b-9c24-326b36e55a9a',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/luchshee-detyam',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                44 => [
                    'title' => 'Безопасность моей карты',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Получите финансовую поддержку по программе «Безопасность моей карты» от страховой компании Ренессанс Страхование в случае мошеннических действий с вашей картой или её компрометации. </span></p>',
                    'short_description' => 'Получите финансовую поддержку по программе «Безопасность моей карты» от страховой компании Ренессанс Страхование в случае мошеннических действий с вашей картой или её компрометации.',
                    'program_id' => '9e313c12-1497-4e56-93fb-f3144032e9a8',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/bezopasnost-moey-karty',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                45 => [
                    'title' => 'Квартира на вторичном рынке',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Это&nbsp;возможность приобретения квартиры в&nbsp;ипотеку на&nbsp;вторичном рынке недвижимости в&nbsp;многоквартирном доме. Вы&nbsp;можете купить квартиру в&nbsp;ипотеку в&nbsp;Москве, Санкт-Петербурге или&nbsp;любом другом регионе присутствия ЮниКредит банка.</span></p>',
                    'short_description' => 'Это возможность приобретения квартиры в ипотеку на вторичном рынке недвижимости в многоквартирном доме. Вы можете купить квартиру в ипотеку в Москве, Санкт-Петербурге или любом другом регионе присутствия ЮниКредит банка.',
                    'program_id' => '0199b982-9f7a-727e-a82e-36ec8934769e',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                46 => [
                    'title' => 'AIR',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438006-03dd-4ce1-9e3d-2f79dee2334e',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Получайте мили за покупки на travel.unicredit.ru',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>30%</b> за&nbsp;покупки&nbsp;в&nbsp;магазинах Duty Free',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>7%</b> за&nbsp;отели',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>2%</b> за&nbsp;авиа и&nbsp;ж/д билеты',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => '<b>3%</b> за&nbsp;аренду автомобиля',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => '<b>3%</b> за&nbsp;билеты на&nbsp;автобус',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        8 => [
                            'text' => 'Дополнительно',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        9 => [
                            'text' => '<b>1,5%</b> на&nbsp;остальные покупки',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                47 => [
                    'title' => 'Переводы в рублях и валюте',
                    'description' => null,
                    'short_description' => 'Безналичные платежи в пользу ваших контрагентов (юридических и&nbsp;физических лиц)',
                    'program_id' => '01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/perevody-v-rublyah-i-valyute',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                48 => [
                    'title' => 'Расчёты в рублях и иностранной валюте',
                    'description' => null,
                    'short_description' => 'Вы можете быстро рассчитываться со своими контрагентами при помощи услуги денежных переводов. Корпоративным клиентам также доступно кассовое обслуживание в рублях и иностранной валюте.',
                    'program_id' => '019898fd-eeb4-7199-862b-737dd603389b',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/raschety-v-rublyah-i-inostrannoy-valyute',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                49 => [
                    'title' => 'Валютный контроль',
                    'description' => null,
                    'short_description' => 'ЮниКредит Банк имеет одну из самых опытных команд валютного контроля и готов оказать вам всестороннюю поддержку в этом направлении.',
                    'program_id' => '019898ff-5837-72bf-b012-79167bece4b7',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/valyutnyy-kontrol',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                50 => [
                    'title' => 'Залоговый счёт',
                    'description' => null,
                    'short_description' => 'Возможность залога прав (требований) на денежные средства, находящиеся на данном счёте и открывается для использования в качестве обеспечения обязательств по сделкам в ЮниКредит Банке.',
                    'program_id' => '01989903-2750-716c-aac6-92be51b050ea',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/zalogovyy-schyot',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                51 => [
                    'title' => 'Специальные банковские счета для корпоративных клиентов',
                    'description' => null,
                    'short_description' => 'Открывается участнику закупки в банке для размещения средств в обеспечение заявки на участие в открытом конкурсе в электронной форме, электронном аукционе.',
                    'program_id' => '01989901-b29a-720c-914f-20c935c4968f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/spetsial-nye-bankovskie-scheta-dlya-korporativnyh-klientov',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                52 => [
                    'title' => 'Медицина без границ. ДМС',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '9e51727d-88c3-476e-ba52-261f21d65b58',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/meditsina-bez-granits/dms',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Благодаря программе «Медицина без границ. ДМС» можно получить лечение смертельно опасных заболеваний у лучших врачей как на территории РФ, так и по всему миру.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                53 => [
                    'title' => 'Открытие и ведение счета',
                    'description' => '<p><span style="background-color: rgb(245, 245, 245); color: rgb(38, 38, 38);">Полный набор услуг по обслуживанию своих счётов и управлению денежными средствами. Для получения подробной информации необходимо обратиться к вашему персональному менеджеру.</span></p>',
                    'short_description' => 'Полный набор услуг по обслуживанию своих счётов и управлению денежными средствами. Для получения подробной информации необходимо обратиться к вашему персональному менеджеру.',
                    'program_id' => '019898f9-53cf-714b-93cf-07bf7b40e910',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/korporativnym-klientam/raschyotno-kassovoe-obsluzhivanie-dlya-korporativnyh-klientov/otkrytie-i-vedenie-scheta',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                54 => [
                    'title' => 'Противодействие<br>отмыванию денег<br>и финансированию<br>терроризма',
                    'description' => null,
                    'short_description' => 'В целях реализации положений Федерального закона от 7 августа 2001 года «О противодействии легализации (отмыванию) доходов, полученных преступным путем, и финансированию терроризма» № 115-ФЗ и нормативных актов Банка России в АО ЮниКредит Банке разработаны, утверждены и введены в действие «Правила внутреннего контроля АО ЮниКредит Банка, направленные на противодействие легализации (отмыванию) доходов, полученных преступным путем, и финансированию терроризма».',
                    'program_id' => '0196345b-8cca-718f-af98-e01c82a299a3',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/o-nas/protivodeystvie-otmyvaniyu-deneg-i-finansirovaniyu-terrorizma/',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'after_content',
                        'buttons_class' => 'mt-20',
                    ],
                ],
                55 => [
                    'title' => 'FATCA/CRS',
                    'description' => null,
                    'short_description' => '<p class="text-body mb-15">Акционерное общество «ЮниКредит банк», в связи с погашением ценных бумаг, не являющихся акциями,&nbsp;в&nbsp;отношении&nbsp;которых был зарегистрирован их проспект (идентификационный номер 4B021100001B),&nbsp;прекратил исполнения обязанностей по раскрытию информации в соответствии с&nbsp;пунктом&nbsp;4 статьи&nbsp;30 Федерального закона от 22.04.1996 г № 39-ФЗ «О рынке ценных бумаг».</p>
<p class="text-body">Также в соответствии с требованиями Положения банка России от 27.03.2020 N 714-П «О раскрытии информации&nbsp;эмитентами эмиссионных ценных бумаг» АО ЮниКредит банк ранее раскрытая информация&nbsp;размещена&nbsp;на странице в сети Интернет ООО «Интерфакс-ЦРКИ» — информационного агентства,&nbsp;аккредитованного ЦБ РФ на раскрытие информации. Информация доступна по адресу</p>',
                    'program_id' => '01963453-7006-7373-b97a-7b49f682a5cf',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/o-nas/fatca-crs/',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => 'mt-20',
                    ],
                ],
                56 => [
                    'title' => 'Расчетный счет',
                    'description' => null,
                    'short_description' => 'Для компаний с годовой выручкой до&nbsp;90 млн рублей',
                    'program_id' => '01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/otkrytie-scheta',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                57 => [
                    'title' => 'Тариф PRO Бизнес',
                    'description' => null,
                    'short_description' => 'Тариф, подходящий вашему бизнесу',
                    'program_id' => '01980a4d-ea16-7183-8681-227e485d2d7f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/pro-biznes',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                58 => [
                    'title' => 'Счета 44-ФЗ, 223-ФЗ',
                    'description' => null,
                    'short_description' => 'Специальный счет участника закупок, соответствующий 44-ФЗ и 223-ФЗ',
                    'program_id' => '01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/malomy-biznesy/raschetno-kassovoe-obsluzhivanie/spetsial-nye-bankovskie-scheta-dlya-biznesa',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                59 => [
                    'title' => 'Кредитная карта',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '01981d36-301b-728c-92d2-244e1e2a4614',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'ПОДРОБНЕЕ',
                            'url' => '/private-banking/kreditnaya-karta-dlya-privilegirovannyh-klientov',
                            'target_blank' => '0',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Специальные преимущества',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'ПОЛЕЗНЫЕ ВОЗМОЖНОСТИ,ПРИВИЛЕГИИ',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                60 => [
                    'title' => 'Противодействие <br>коррупции',
                    'description' => null,
                    'short_description' => '<p class="text-body mb-15">АО&nbsp;ЮниКредит банк повсеместно внедряет программу противодействия коррупции и&nbsp;формирует внутреннюю&nbsp;культуру, в&nbsp;которой коррупционные действия неприемлемы ни&nbsp;при&nbsp;каких обстоятельствах.</p>
<p class="text-body mb-15">С&nbsp;этой целью в&nbsp;АО&nbsp;ЮниКредит банке разработаны, утверждены и&nbsp;введены в&nbsp;действие нормативные документы,&nbsp;которые отражают приверженность АО&nbsp;ЮниКредит банка и&nbsp;его&nbsp;руководства высоким этическим&nbsp;стандартам ведения открытого и&nbsp;честного бизнеса, следования лучшим практикам корпоративного&nbsp;управления и&nbsp;поддержания деловой репутации, а&nbsp;также&nbsp;определяют ключевые принципы&nbsp;и&nbsp;требования, направленные на&nbsp;предотвращение коррупции и&nbsp;соблюдение норм применимого&nbsp;антикоррупционного законодательства членами органов управления и&nbsp;сотрудниками АО&nbsp;ЮниКредит&nbsp;банка, а&nbsp;также&nbsp;третьими лицами, с&nbsp;которыми банк состоит в&nbsp;деловых отношениях.</p>
<p class="text-body mb-15">ЮниКредит банк возлагает на&nbsp;себя обязательства по&nbsp;совершенствованию культуры, основанной на&nbsp;безупречном&nbsp;поведении и&nbsp;надёжном корпоративном руководстве, и&nbsp;в&nbsp;этой связи принимает важность&nbsp;наличия&nbsp;правил обращения с&nbsp;сообщениями о&nbsp;нарушениях и&nbsp;злоупотреблениях, направляемыми&nbsp;работниками, клиентами и&nbsp;контрагентами (Whistleblowing).</p>
<p class="text-body mb-15">Для&nbsp;целей надлежащего приёма, анализа и&nbsp;рассмотрения сообщений о&nbsp;нарушениях и/или злоупотреблениях&nbsp;банком&nbsp;создан адрес электронной почты (анонимный канал) <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>*Анонимность может быть обеспечена при&nbsp;направлении сообщения о&nbsp;нарушении и/или злоупотреблении с&nbsp;адреса электронной почты заявителя в&nbsp;сети Интернет, наименование которого не&nbsp;позволяет идентифицировать заявителя.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span> <a href="mailto:whistle_blowing@unicredit.ru">whistle_blowing@unicredit.ru</a>.&nbsp;Банк&nbsp;обеспечивает заявителю конфиденциальность и&nbsp;гарантирует защиту от&nbsp;любых&nbsp;форм прямых или&nbsp;косвенных действий, направленных против заявителя в&nbsp;связи с&nbsp;получением банком&nbsp;информации, изложенной в&nbsp;сообщении о&nbsp;нарушении и/или злоупотреблении.</p>',
                    'program_id' => '01963457-a825-7019-8c83-9846c37580a5',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => 'mb-40 mb-20@xs mt-20',
                    ],
                ],
                61 => [
                    'title' => 'Страховой полис',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '0198082a-5a81-72e2-b621-e597821d1310',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Держатели карты имеют возможность за дополнительную плату приобрести полис страховой компании АО СК «Альянс» <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>С 6 августа 2020 года Услуга предоставляется АО СК «Альянс» в соответствии с условиями договоров страхования между АО СК «Альянс» и АО ЮниКредит Банк. Лицензия на осуществление страхования — СИ № 0290, СЛ № 0290. <a href=\'https://www.allianz.ru/ru_RU/shared/about-us.html\' target=\'_blank\' style=\'text-decoration: none;\'>www.allianz.ru</a></p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span> для владельца карты.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                62 => [
                    'title' => 'Карта EXTRA Mir Supreme',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4bcce4-48ff-4586-8ec6-c319d56b4a1f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '<s class="fw400">1500</s> 0₽ <nobr>в месяц <span class="info d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body mr-30&quot;&gt;Бесплатное обслуживание  при любом из условий:&lt;br&gt;&lt;br&gt;— остатки от 100 000 ₽&lt;br&gt; — покупки или поступления на счет от 30 000 ₽ в месяц.
&lt;/p&gt;&lt;button class=&quot;info__button-close&quot;&gt;&lt;svg&gt;&lt;use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;&gt;&lt;/use&gt;&lt;/svg&gt;&lt;/button&gt;" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span></nobr>',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '<b>Кэшбэк до 7%</b> рублями или до 10% милями',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>+7%</b> кэшбэк в ресторанах',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Оплата смартфоном',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'Бесплатное снятие наличных в России в рублях',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Страхование в поездках и бизнес-залы',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                63 => [
                    'title' => 'Business.Online — видеоинструкции. Знакомство',
                    'description' => '<iframe class="ql-video" frameborder="0" allowfullscreen="true" src="https://www.youtube.com/embed/Po8XpmmOGlA?showinfo=0"></iframe><p><br></p>',
                    'short_description' => null,
                    'program_id' => '019980bd-a03c-706a-afc9-69dd6a164eeb',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => null,
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                64 => [
                    'title' => 'Карта CASH&BACK',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4bcba8-0cef-412a-bcc3-96bf22c3feda',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/karty/debetovye-karty/cashback',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '<s class="fw400">249</s> 0₽ обслуживание и <nobr>переводы <span class="info d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body mr-30&quot;&gt;Бесплатное обслуживание  при любом из условий:&lt;br&gt;&lt;br&gt;— остатки от 100 000 ₽&lt;br&gt; — покупки или поступления на счет от 30 000 ₽ в месяц.
&lt;/p&gt;&lt;button class=&quot;info__button-close&quot;&gt;&lt;svg&gt;&lt;use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;&gt;&lt;/use&gt;&lt;/svg&gt;&lt;/button&gt;" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span></nobr>',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Кэшбэк до&nbsp;10% рублями или&nbsp;бонусами партнёров',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Опции кэшбэка с&nbsp;возможностью смены каждый месяц',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Возможность оплаты смартфоном',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                65 => [
                    'title' => 'Карта «Мир»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4bcc32-d68f-409a-a947-2bac6911d1bf',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/karty/debetovye-karty/debetovaya-karta-mir/',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '500&nbsp;₽ обслуживание карты в&nbsp;год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Бесконтактная оплата смартфоном',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Оплата в&nbsp;любой точке России',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Цифровая карта&nbsp;— бесплатно',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                66 => [
                    'title' => 'Программа лояльности ЮниКредит Банка с картой Mir Supreme Private Banking',
                    'description' => '<iframe class="ql-video" frameborder="0" allowfullscreen="true" src="https://www.youtube.com/embed/s-rfWxqEc50?showinfo=0"></iframe><p><br></p>',
                    'short_description' => 'ЮниКредит Банк предоставляет нашим привилегированным клиентам держателям дебетовой карты Mir Supreme Private Banking управлять Программой лояльности в мобильном приложении Mobile.UniCredit. Выбирайте способ начисления кэшбэка и получайте тот набор преимуществ, который нужен именно вам.',
                    'program_id' => '01997a87-6a87-739f-8bde-aa0fd1e7ba6a',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                67 => [
                    'title' => 'Стратегия «Ликвидные инвестиции»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e52053c-0e70-4db1-ad72-edc785bbcd45',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/doveritel-noe-upravlenie-strategiya-likvidnye-investitsii-yunikredit-bank',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Стратегия ориентирована на&nbsp;инвесторов, которые хотят регулярно получать потенциальный доход в&nbsp;рублях, превышающий ставки<br> по&nbsp;вкладам, раз&nbsp;в&nbsp;полгода.',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '<b>2&nbsp;года</b> срок работы стратегии',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>500&nbsp;тыс.&nbsp;₽</b> минимальная сумма инвестирования',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>17,9% годовых</b> ожидаемая доходность',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                68 => [
                    'title' => 'Кредитная карта для привилегированных клиентов',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                69 => [
                    'title' => 'Комиссия за обслуживание 5 000 ₽ / мес',
                    'description' => '<p><span style="background-color: rgb(255, 255, 255); color: rgb(33, 33, 33);">Или бесплатно при соблюдении любого из условий:</span></p><ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(38, 38, 38); background-color: transparent;">держать в Банке от 3 млн ₽</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(38, 38, 38); background-color: transparent;">держать в Банке от 1,5 млн ₽ и тратить по картам одного типа от 100 000 ₽ в месяц</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(38, 38, 38); background-color: transparent;">держать в Банке от 1,5 млн ₽ и получать переводы на рублевые счета от 100 000 ₽ в месяц</span></li></ol><p><span style="background-color: rgb(255, 255, 255); color: rgb(33, 33, 33);">В другом случае комиссия за обслуживание составит 5 000 ₽ в месяц.</span></p>',
                    'short_description' => null,
                    'program_id' => '01997b7f-2acf-73af-8c4b-85149cf66bce',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                70 => [
                    'title' => 'Mir Supreme',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'ПОДРОБНЕЕ',
                            'url' => '/private-banking/mir-supreme-debetovaya-karta-dlya-privilegirovannyh-klientov',
                        ],
                    ],
                    'content' => [
                        2 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Специальные преимущества',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'КОНСЬЕРЖ-КЛУБ,СТРАХОВАНИЕ,БЛАГОТВОРИТЕЛЬНОСТЬ',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'Кэшбэк:',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => '<b>до&nbsp;30%</b> за&nbsp;ежедневные покупки',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => '<b>до&nbsp;10%</b> в&nbsp;любых ресторанах, барах и&nbsp;кафе',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        9 => [
                            'text' => null,
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        10 => [
                            'text' => 'Особые условия посещения одного из крупнейших мировых музеев — ГМИИ им. А.С. Пушкина в Москве',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        11 => [
                            'text' => 'Индивидуальный подход, высокий уровень компетентности и оперативность при решении финансовых вопросов',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                71 => [
                    'title' => 'Ренессанс Жизнь',
                    'description' => '<p>Страховая компания «Ренессанс Жизнь» оказывает широкий спектр страховых услуг по различным видам страхования жизни и здоровья.
</p><p><br></p><p>
</p><p><br></p><p>
Компания основана в 2004 году и с первых лет работы демонстрирует динамично растущие показатели деятельности. За эти годы «Ренессанс Жизнь» стала одним из лидеров российского рынка страхования жизни. По итогам первого полугодия 2022 года с объемом сборов в 23,3 млрд руб. компания входит в топ-3 страховщиков жизни РФ по этому показателю.</p>',
                    'short_description' => 'Страховая компания «Ренессанс Жизнь» оказывает широкий спектр страховых услуг по различным видам страхования жизни и здоровья.
<br>
<br>
Компания основана в 2004 году и с первых лет работы демонстрирует динамично растущие показатели деятельности. За эти годы «Ренессанс Жизнь» стала одним из лидеров российского рынка страхования жизни. По итогам первого полугодия 2022 года с объемом сборов в 23,3 млрд руб. компания входит в топ-3 страховщиков жизни РФ по этому показателю.',
                    'program_id' => '9e4bd9b2-a33c-4b86-a6f9-bd95c5499696',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'https://boxes.cloud.renlife.ru/',
                            'target_blank' => '1',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                72 => [
                    'title' => 'САО «РЕСО-Гарантия»',
                    'description' => '<p>&lt;p class="text-body mb-20"&gt;Страховое акционерное общество РЕСО-Гарантия (САО «РЕСО-Гарантия») основано в 1991 году и является одним из крупнейших в России универсальных страховщиков (5-е место по&amp;nbsp;итогам 9&amp;nbsp;месяцев 2019 года в рэнкинге страховых компаний РФ (без учета страхования жизни).&lt;/p&gt;</p><p>                                    &lt;p class="text-body"&gt;Компания оказывает клиентам более 100 видов страховых услуг. Приоритетные направления — автострахование, добровольное медицинское cтрахование, страхование имущества физических&lt;br&gt; и юридических лиц, ипотечное страхование, страхование туристов, страхование от несчастных случаев и другие.&lt;/p&gt;</p>',
                    'short_description' => '<p class="text-body mb-20">Страховое акционерное общество РЕСО-Гарантия (САО «РЕСО-Гарантия») основано в 1991 году и является одним из крупнейших в России универсальных страховщиков (5-е место по&nbsp;итогам 9&nbsp;месяцев 2019 года в рэнкинге страховых компаний РФ (без учета страхования жизни).</p>
                                                                                                                                                                                                                                                                                                <p class="text-body">Компания оказывает клиентам более 100 видов страховых услуг. Приоритетные направления — автострахование, добровольное медицинское cтрахование, страхование имущества физических<br> и юридических лиц, ипотечное страхование, страхование туристов, страхование от несчастных случаев и другие.</p>',
                    'program_id' => '9e521cc0-54df-4e8c-a06f-6e3f9303e04e',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'https://reso.ru/',
                            'target_blank' => '1',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                73 => [
                    'title' => 'Требования к логину и паролю',
                    'description' => '<h3><span style="background-color: rgb(245, 245, 245); color: rgb(38, 38, 38);">Требования к логину</span></h3><p><span style="background-color: rgb(245, 245, 245); color: rgb(33, 33, 33);">Логин должен содержать:</span></p><ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(33, 33, 33); background-color: transparent;">от 6 до 30 символов</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(33, 33, 33); background-color: transparent;">латинские буквы и/или цифры</span></li></ol><p><span style="background-color: rgb(245, 245, 245); color: rgb(33, 33, 33);"> </span></p><h3><span style="background-color: rgb(245, 245, 245); color: rgb(38, 38, 38);">Требования к паролю</span></h3><p><span style="background-color: rgb(245, 245, 245); color: rgb(33, 33, 33);">Пароль должен содержать: </span></p><ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(33, 33, 33); background-color: transparent;">8 символов</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(33, 33, 33); background-color: transparent;">1 специальный символ</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(33, 33, 33); background-color: transparent;">1 цифру</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(33, 33, 33); background-color: transparent;">русские или латинские буквы</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="color: rgb(33, 33, 33); background-color: transparent;">строчные и прописные буквы</span></li></ol><p><span style="background-color: rgb(245, 245, 245); color: rgb(33, 33, 33);">При наличии технической возможности и необходимости на этапе регистрации подключите </span><strong style="background-color: rgb(245, 245, 245); color: rgb(33, 33, 33);">вход по номеру телефона</strong><span style="background-color: rgb(245, 245, 245); color: rgb(33, 33, 33);"> вместо логина.</span></p>',
                    'short_description' => null,
                    'program_id' => '01999a72-1196-726f-9580-299c5a6c85e3',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                74 => [
                    'title' => 'Карта «Раунд»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '01997021-543b-72b2-8b37-9d3a9e6087db',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        2 => [
                            'text' => '<p>Проводите таможенные платежи в режиме реального времени, используя таможенную карту «Раунд»* ЮниКредит Банка.</p><br>
<p><span style="line-height: 1em;font-size: 12px;color: #606060;">* Выпуск таможенных карт «Раунд» ЮниКредит Банка осуществляется через координатора эмиссии <a href="https://www.payhd.ru/uchastnikam-ved/karta-raund" target="_blank" rel="noopener noreferrer" style="color: #007a91;">ООО «Мультисервисная платежная система»</a>.</span></p>',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                75 => [
                    'title' => 'Новостройка',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Это&nbsp;возможность приобретения в&nbsp;ипотеку квартиры или&nbsp;апартаментов на&nbsp;первичном рынке недвижимости на&nbsp;этапе строительства многоквартирного дома.</span></p>',
                    'short_description' => 'Это возможность приобретения в ипотеку квартиры или апартаментов на первичном рынке недвижимости на этапе строительства многоквартирного дома.',
                    'program_id' => '0199b982-9f93-737d-a581-74167a1a0915',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                76 => [
                    'title' => 'Скидки в ресторанах и кафе аэропортов',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b94bd-21fb-419d-bc88-b03bd1057ce5',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => '<b>1 500 ₽ и равна одному проходу в бизнес-зал аэропорта.</b>  За одно посещение ресторана по программе <b>•ON•FOOD</b> вы можете использовать QR-код несколько раз, скидки суммируются <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;><b>Например:</b><br>Ваш счёт в ресторане составил 1&nbsp;700&nbsp;₽. При использовании QR-кода ·ON·FOOD вам необходимо будет доплатить 200 ₽.<br><br>
Ваш счёт в ресторане составил  2&nbsp;800&nbsp;₽. Вы можете применить QR-код ·ON·FOOD два раза, полностью оплатив счёт (остаток не возвращается).</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span>',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Количество доступных проходов в бизнес-зал уменьшается  на количество использованных скидок в ресторанах и кафе',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<a href="https://mirpass.vamprivet.ru/business-lounge/" target="_blank">Рестораны</a>, участвующие в программе, представлены в 4 крупнейших аэропортах России',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Скидки доступны не более <b>4 раз в месяц</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                77 => [
                    'title' => 'Страхование во время поездок',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e4b9506-9dae-43a6-b1ce-6c3b5160bfda',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Программа страхования для выезжающих за рубеж и на территории России (100 км от вашего дома) <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>Услугу по страхованию предоставляет САО «Ресо-Гарантия» (Лицензия CЛ&nbsp;№&nbsp;1209  от 22.02.2022 г. выдана Банком России). reso.ru</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span> , распространяется  на держателя основной рублевой карты EXTRA',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                78 => [
                    'title' => '115 дней',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/karty/kreditnye-karty/115-dney',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Основные условия',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'снятие без комиссии,беспроцентный период,бесплатное пополнение',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                79 => [
                    'title' => 'Используйте эффективные стратегии<br class="d-none@sm"> и инструменты для защиты ваших<br class="d-none@sm"> сбережений',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b913-0baa-7014-b0b0-96921ae8e935',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Выбрать отделение',
                            'url' => '/ofisy-i-bankomaty/',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Программа гарантирует сохранность капитала и потенциально высокий доход при любом изменении рынка',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Вы выбираете сумму взноса и заключаете договор',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => 'mt-40 mt-20@xs',
                        ],
                        3 => [
                            'text' => 'Вносите регулярные взносы и получаете налоговые вычеты',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Мы выплатим страховку, как только закончится срок действия договора или наступит страховой случай',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => 'mb-5@xs',
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                80 => [
                    'title' => 'Лучшее — детям!',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Программа «Лучшее&nbsp;— детям!» обеспечит финансовую поддержку в&nbsp;случае травм, в&nbsp;том&nbsp;числе при&nbsp;занятиях спортом. </span></p>',
                    'short_description' => 'Программа «Лучшее — детям!» обеспечит финансовую поддержку  в случае травм, в том числе при занятиях спортом.',
                    'program_id' => '0199b950-356b-73f0-8482-ff41ff70ad56',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/luchshee-detyam',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                81 => [
                    'title' => 'Семейная защита',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Позаботьтесь о&nbsp;близких заранее с&nbsp;программой страхования «Семейная защита». Она&nbsp;финансово поддержит при&nbsp;несчастном случае с&nbsp;любым из&nbsp;членов вашей семьи.</span></p>',
                    'short_description' => 'Позаботьтесь о близких заранее с программой страхования «Семейная защита». Она финансово поддержит при несчастном случае с любым из членов вашей семьи.',
                    'program_id' => '0199b950-3581-725a-a690-270b77ea7e68',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'ПОДРОБНЕЕ',
                            'url' => '/programmy-strahovaniya/semeynaya-zaschita',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                82 => [
                    'title' => 'Безопасность моей карты',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Получите финансовую поддержку по программе «Безопасность моей карты» от страховой компании Ренессанс Страхование в случае мошеннических действий с вашей картой или её компрометации. </span></p>',
                    'short_description' => 'Получите финансовую поддержку по программе «Безопасность моей карты» от страховой компании Ренессанс Страхование в случае мошеннических действий с вашей картой или её компрометации.',
                    'program_id' => '0199b950-3597-7377-be85-ce34d348774b',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/bezopasnost-moey-karty',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                83 => [
                    'title' => 'Медицина без границ',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Позаботьтесь о&nbsp;себе и&nbsp;о&nbsp;будущем ваших близких. Программа позволяет организовать лечение или&nbsp;получить выплату в&nbsp;случае возникновения неблагоприятных событий, связанных со&nbsp;здоровьем и&nbsp;жизнью.</span></p>',
                    'short_description' => 'Позаботьтесь о себе и о будущем ваших близких. Программа позволяет организовать лечение или получить выплату в случае возникновения неблагоприятных событий, связанных со здоровьем и жизнью.',
                    'program_id' => '0199b950-35af-7296-a706-1a2febf67945',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/meditsina-bez-granits',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                84 => [
                    'title' => 'Домохранитель',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Полис «Домохранитель» сведет к минимуму финансовые потери, связанные с такими рисками, и избавит от долгих и утомительных процедур возмещения причинённого ущерба. </span></p>',
                    'short_description' => 'Полис «Домохранитель» сведет к минимуму финансовые потери, связанные с такими рисками,  и избавит от долгих и утомительных процедур возмещения причинённого ущерба.',
                    'program_id' => '0199b950-35c5-730d-91cb-2c380543191f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/domohranitel',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                85 => [
                    'title' => 'Ренессанс Жизнь',
                    'description' => '<p>Страховая компания «Ренессанс Жизнь» оказывает широкий спектр страховых услуг по различным видам страхования жизни и здоровья.
</p><p><br></p><p>
</p><p><br></p><p>
Компания основана в 2004 году и с первых лет работы демонстрирует динамично растущие показатели деятельности. За эти годы «Ренессанс Жизнь» стала одним из лидеров российского рынка страхования жизни. По итогам первого полугодия 2022 года с объемом сборов в 23,3 млрд руб. компания входит в топ-3 страховщиков жизни РФ по этому показателю.</p>',
                    'short_description' => 'Страховая компания «Ренессанс Жизнь» оказывает широкий спектр страховых услуг по различным видам страхования жизни и здоровья.
<br>
<br>
Компания основана в 2004 году и с первых лет работы демонстрирует динамично растущие показатели деятельности. За эти годы «Ренессанс Жизнь» стала одним из лидеров российского рынка страхования жизни. По итогам первого полугодия 2022 года с объемом сборов в 23,3 млрд руб. компания входит в топ-3 страховщиков жизни РФ по этому показателю.',
                    'program_id' => '0199b95a-537f-710f-9f57-1d7faeeba092',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'https://boxes.cloud.renlife.ru/',
                            'target_blank' => '1',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                86 => [
                    'title' => 'Ренессанс Жизнь',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b95e-fa3c-7313-b5a6-91550f9f130f',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'https://boxes.cloud.renlife.ru/',
                            'target_blank' => '1',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Страховая компания «Ренессанс Жизнь» оказывает широкий спектр страховых услуг по различным видам страхования жизни и здоровья.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Компания основана в 2004 году и с первых лет работы демонстрирует динамично растущие показатели деятельности. За эти годы «Ренессанс Жизнь» стала одним из лидеров российского рынка страхования жизни. По итогам первого полугодия 2022 года с объемом сборов в 23,3 млрд руб. компания входит в топ-3 страховщиков жизни РФ по этому показателю.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                87 => [
                    'title' => 'Медицина без границ. ДМС',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '0199b95e-fadf-7044-8b78-91281a89d855',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/meditsina-bez-granits/dms',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Благодаря программе «Медицина без границ. ДМС» можно получить лечение смертельно опасных заболеваний у лучших врачей как на территории РФ, так и по всему миру.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                88 => [
                    'title' => 'Медицина без границ. Финансовая поддержка',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b95e-fafa-709c-9299-75510107fdbf',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/programmy-strahovaniya/meditsina-bez-granits/finansovaya-podderzhka',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Программа страхования «Медицина без границ. Финансовая поддержка» покроет затраты, которые могут появиться при неблагоприятных событиях, связанных со здоровьем и жизнью.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                89 => [
                    'title' => 'Ренессанс Жизнь',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b960-b45a-705d-8fce-9be826995977',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'https://boxes.cloud.renlife.ru/',
                            'target_blank' => '1',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Страховая компания «Ренессанс Жизнь» оказывает широкий спектр страховых услуг по различным видам страхования жизни и здоровья.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Компания основана в 2004 году и с первых лет работы демонстрирует динамично растущие показатели деятельности. За эти годы «Ренессанс Жизнь» стала одним из лидеров российского рынка страхования жизни. По итогам первого полугодия 2022 года с объемом сборов в 23,3 млрд руб. компания входит в топ-3 страховщиков жизни РФ по этому показателю.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                90 => [
                    'title' => 'Рефинансирование ипотеки<br>(вторичный рынок жилья)',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Рефинансирование ипотечного кредита на&nbsp;вторичном рынке жилья&nbsp;— это&nbsp;возможность досрочно погасить до&nbsp;4&nbsp;кредитов (ипотека, автокредит, потребительский кредит, кредитная карта) под&nbsp;залог объекта недвижимости и&nbsp;при&nbsp;этом снизить ежемесячный платёж за&nbsp;счёт более низкой ипотечной ставки.</span></p>',
                    'short_description' => 'Рефинансирование ипотечного кредита на вторичном рынке жилья — это возможность досрочно погасить до 4 кредитов (ипотека, автокредит, потребительский кредит, кредитная карта) под залог объекта недвижимости и при этом снизить ежемесячный платёж за счёт более низкой ипотечной ставки.',
                    'program_id' => '0199b982-9faa-7320-a566-acd8ffdf4fa1',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                91 => [
                    'title' => 'Рефинансирование ипотеки<br>(первичный рынок жилья)',
                    'description' => '<p><span style="color: rgb(0, 0, 0);">Рефинансирование ипотечного кредита на&nbsp;первичном рынке жилья&nbsp;— это&nbsp;возможность досрочно погасить до&nbsp;4&nbsp;кредитов (ипотека, автокредит, потребительский кредит, кредитная карта) под&nbsp;залог прав требования на&nbsp;объект недвижимости и&nbsp;при&nbsp;этом снизить ежемесячный платёж за&nbsp;счёт более низкой ипотечной ставки</span></p>',
                    'short_description' => 'Рефинансирование ипотечного кредита на первичном рынке жилья — это возможность досрочно погасить до 4 кредитов (ипотека, автокредит, потребительский кредит, кредитная карта) под залог прав требования на объект недвижимости и при этом снизить ежемесячный платёж за счёт более низкой ипотечной ставки',
                    'program_id' => '0199b982-9fc1-7319-aebb-310731e74820',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                92 => [
                    'title' => 'АвтоКарта',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c3be-72c0-89d1-efffff90b431',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Специальные преимущества',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'пакет водителя,беспроцентный период,55 дней',
                            'type' => 'tags',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Кэшбэк:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>1%</b> все покупки',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>до&nbsp;10%</b> специальные категории',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                93 => [
                    'title' => 'Auto card',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c3be-72c0-89d1-efffff90b431',
                    'locale' => 'en',
                    'buttons' => [
                        1 => [
                            'name' => 'Read more',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1,990 ₽ per year',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Special advantages',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'driver\'s package,interest-free period,55 days',
                            'type' => 'tags',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Cashback:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>1%</b> all purchases',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>up to 10%</b> special categories',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                94 => [
                    'title' => 'Карта PRIME',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b99a-b877-717f-99d9-4a65f866b4ec',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '<s class="fw400">5000</s> 0₽ в месяц <span class="info d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>Бесплатное обслуживание  при любом из условий:<br><br>— остатки от 100 000 ₽<br> — покупки или поступления на счет от 30 000 ₽ в месяц.
</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span>',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Кэшбэк до 8% рублями или до 12% милями, +7% кэшбэк<br>  в ресторанах',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Оплата смартфоном',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Трансфер в аэропорты, страхование в поездках, бизнес-залы',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                95 => [
                    'title' => 'AIR',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1 990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Получайте мили за покупки на travel.unicredit.ru',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>30%</b> за&nbsp;покупки&nbsp;в&nbsp;магазинах Duty Free',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>7%</b> за&nbsp;отели',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>2%</b> за&nbsp;авиа и&nbsp;ж/д билеты',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => '<b>3%</b> за&nbsp;аренду автомобиля',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => '<b>3%</b> за&nbsp;билеты на&nbsp;автобус',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        8 => [
                            'text' => 'Дополнительно',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        9 => [
                            'text' => '<b>1,5%</b> на&nbsp;остальные покупки',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                96 => [
                    'title' => 'Air',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'locale' => 'en',
                    'buttons' => [
                        1 => [
                            'name' => 'More detailed',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '1,990 ₽ per year',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Get miles for purchases on travel.unicredit.ru',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b> 30% </b> for & nbsp;bags & nbsp;In & nbsp; Duty Free stores',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '<b>7% </b> for&nbsp;hotels',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b> 2% </b> for air and air tickets',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>3% </b> for & nbsp;rental car',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        7 => [
                            'text' => '<b>3% </b> for&nbsp;tickets for&nbsp;bus',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        8 => [
                            'text' => 'Additional',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        9 => [
                            'text' => '<b> 1.5%</b> on & nbsp;local packages',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                97 => [
                    'title' => 'Кредитная карта для привилегированных клиентов',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c40f-7048-a025-0e3a418880fa',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                98 => [
                    'title' => '115 дней',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c42a-7147-b395-2cbd60426d73',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/karty/kreditnye-karty/115-dney',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '990 ₽ в год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Основные условия',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'снятие без комиссии,беспроцентный период,бесплатное пополнение',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                99 => [
                    'title' => '115 days',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b98b-c42a-7147-b395-2cbd60426d73',
                    'locale' => 'en',
                    'buttons' => [
                        1 => [
                            'name' => 'More detailed',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '990 ₽ per year',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Basic conditions',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'withdrawal without commission,interest-free period,free replenishment',
                            'type' => 'tags',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                100 => [
                    'title' => 'Карта «Мир»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b99a-b80e-7159-a1c9-7b31757139c4',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/karty/debetovye-karty/debetovaya-karta-mir/',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '500&nbsp;₽ обслуживание карты в&nbsp;год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Бесконтактная оплата смартфоном',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Оплата в&nbsp;любой точке России',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Цифровая карта&nbsp;— бесплатно',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                101 => [
                    'title' => 'Карта EXTRA Mir Supreme',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b99a-b863-7016-9e1b-6730753e3a9c',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '<s class="fw400">1500</s> 0₽ <nobr>в месяц <span class="info d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body mr-30&quot;&gt;Бесплатное обслуживание  при любом из условий:&lt;br&gt;&lt;br&gt;— остатки от 100 000 ₽&lt;br&gt; — покупки или поступления на счет от 30 000 ₽ в месяц.
&lt;/p&gt;&lt;button class=&quot;info__button-close&quot;&gt;&lt;svg&gt;&lt;use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;&gt;&lt;/use&gt;&lt;/svg&gt;&lt;/button&gt;" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span></nobr>',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '<b>Кэшбэк до 7%</b> рублями или до 10% милями',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>+7%</b> кэшбэк в ресторанах',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Оплата смартфоном',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'Бесплатное снятие наличных в России в рублях',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Страхование в поездках и бизнес-залы',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                102 => [
                    'title' => 'Цифровые дебетовые карты',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b99a-b8f6-73a6-a2ae-4d6eaa7e7be2',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Оплата покупок смартфоном, кэшбэк от&nbsp;банка и&nbsp;платёжной системы «Мир»',
                            'type' => 'subtitle',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Платите смартфоном c Mir Pay',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'Кэшбэк от&nbsp;банка до&nbsp;12%',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Обычная банковская карта, но&nbsp;без&nbsp;пластика',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                103 => [
                    'title' => 'Стратегия «Квантум 3.2»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199ba02-23a7-72e2-b004-ffc8e4b3acc3',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'doveritelnoe-upravlenie/strategiya-kvantum-32',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Стратегия ориентирована на&nbsp;квалифицированных инвесторов,<br> которые заинтересованы в&nbsp;получении дохода, превышающего ставки<br> по&nbsp;депозитам.',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '<b>1,5&nbsp;года</b> срок работы стратегии',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>500&nbsp;тыс.&nbsp;₽</b> минимальная сумма инвестирования',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>90%</b> купонный барьер',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>100%</b> барьер досрочного&nbsp;погашения',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                    ],
                ],
                104 => [
                    'title' => 'Стратегия «Ликвидные инвестиции»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199ba02-23bf-70d4-9dd1-e52be8ce90bd',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/doveritel-noe-upravlenie-strategiya-likvidnye-investitsii-yunikredit-bank',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Стратегия ориентирована на&nbsp;инвесторов, которые хотят регулярно получать потенциальный доход в&nbsp;рублях, превышающий ставки<br> по&nbsp;вкладам, раз&nbsp;в&nbsp;полгода.',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '<b>2&nbsp;года</b> срок работы стратегии',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>500&nbsp;тыс.&nbsp;₽</b> минимальная сумма инвестирования',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>17,9% годовых</b> ожидаемая доходность',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                105 => [
                    'title' => 'Карта «Моя»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b99a-b8c3-722e-9dd1-979c6f30800b',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/karty/debetovye-karty/kidscard',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '300&nbsp;₽ в&nbsp;год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Для&nbsp;подростка от&nbsp;14&nbsp;до&nbsp;18&nbsp;лет',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>4&nbsp;категории кэшбэка</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>7% годовых на&nbsp;остаток по&nbsp;карте</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>5</b> уникальных дизайнов',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Подписка на&nbsp;VK Музыку в&nbsp;подарок',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                106 => [
                    'title' => 'Стратегии «Формула баланса»<br> и&nbsp;«Формула баланса 2.0»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199ba02-23d4-73e7-a1f8-379da2c87da3',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/vklady-i-investitsii/doveritel-noe-upravlenie-strategii-formula-balansa-i-formula-balansa-2-0',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'Стратегия c системой контроля безубыточности и&nbsp;ежегодной выплатой дохода.',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '<b>5&nbsp;лет&nbsp;и&nbsp;3&nbsp;года</b> срок работы стратегии',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                107 => [
                    'title' => 'ТКБ&nbsp;Инвестмент Партнерс',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199ba07-9b1b-7058-af9b-d7e09cfa0cc6',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'https://www.tkbip.ru/',
                            'target_blank' => true,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'ТКБ&nbsp;Инвестмент Партнерс (АО) входит в&nbsp;ТОП-10&nbsp;крупнейших управляющих компаний на&nbsp;российском рынке управления частным и&nbsp;корпоративным капиталом с&nbsp;общим объёмом чистых активов<br> под&nbsp;управлением и&nbsp;консультированием около&nbsp;480&nbsp;млрд рублей (на&nbsp;30.04.2021) и&nbsp;рейтингом максимальной надёжности от&nbsp;ведущего российского рейтингового агентства RAEX («Эксперт РА»).',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                108 => [
                    'title' => 'Мили',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199bdc3-936a-72f5-884f-5ad85967a2d9',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'На&nbsp;все&nbsp;покупки:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => '<b>1%</b> при тратах от 10 000 ₽ до 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b>3%</b> при тратах свыше 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Дополнительно мили на travel.unicredit.ru',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        5 => [
                            'text' => '<b>7%</b> за отели',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        6 => [
                            'text' => '<b>2%</b> за&nbsp;авиа и&nbsp;ж/д билеты',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        7 => [
                            'text' => '<b>3%</b> за&nbsp;аренду автомобиля',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        8 => [
                            'text' => '<b>3%</b> за&nbsp;билеты на&nbsp;автобус',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                109 => [
                    'title' => 'Кэшбэк на все',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199bdc3-938a-7123-a863-e1dad46d3358',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'В зависимости от суммы трат за месяц:',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => '<b>5%</b> при тратах более 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => '<b>2%</b> при тратах от 50 000 ₽ до 100 000 ₽',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => '<b>1%</b> на все остальные покупки',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                110 => [
                    'title' => 'Умный кэшбэк',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199bdc3-93a1-72ab-bb8f-9d0bb2f54ec7',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Получайте до 7% кэшбэка в одной из категорий:',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'рестораны и кафе, развлечения и игры, одежда и обувь, авто и транспорт, красота и здоровье',
                            'type' => 'tags',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Как это работает:',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>7%</b> если траты превышают 100 000 ₽ в месяц',
                            'type' => 'text_list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>3%</b> если траты от 10 000 ₽ до 100 000 ₽',
                            'type' => 'text_list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => '<b>1%</b> на все остальные покупки',
                            'type' => 'text_list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        7 => [
                            'text' => 'Если доля трат в выбранной категории превышает 25%, <br>на разницу начисляется 1% кэшбэка без ограничений',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                111 => [
                    'title' => 'Начинайте путешествие с сервисом Mir Pass',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199bdc3-93df-731b-ad30-f5efaae7d02b',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Вы можете получить доступ в бизнес-залы аэропортов и ж/д вокзалов России и зарубежья, а так же получить скидки при посещении кафе  и ресторанов в аэропортах России',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '1 000 000 ₽ в банке = 1 бесплатный проход в бизнес-зал в месяц  или скидка в ресторане',
                            'type' => 'subtitle',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Доступ в бизнес-залы аэропортов и ж/д вокзалов России и зарубежья,  а так же скидки при посещении кафе и ресторанов в аэропортах России',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => 'QR-код для посещения бизнес-зала или ресторана со скидкой после регистрации. Код можно найти в разделе Mir Pass <a href="https://vamprivet.ru/auth/" target="_blank">в личном кабинете  на сайте vamprivet.ru</a> или в разделе Бизнес-залы Mir Pass приложения <a href="https://vamprivet.ru/mobile/" target="_blank">«Привет!» </a>',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Ежемесячное информирование о доступном количестве скидок  в ресторанах аэропортов и проходов в бизнес-залы за счет банка  в отчете об использовании вашей карте',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                112 => [
                    'title' => 'Доступ в бизнес-залы Mir Pass',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199bdc3-93f2-70f9-b0b3-0eb5d8488734',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'В аэропортах и на вокзалах ориентируйтесь по указателям <b>•ON•PASS.</b>  На входе в бизнес-зал сообщите сотруднику, что вы используете программу <b>•ON•PASS</b> и покажите QR-код.',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Посещение бизнес-зала с семьёй или друзьями доступно только вместе с вами. Условия пребывания определяются каждым конкретным бизнес-залом',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>3&nbsp;бесплатных прохода&nbsp;</b>карты в следующем месяце после активации карты (при условии ее активации не позднее месяца следующего  за месяцем выпуска карты) <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>Для карт EXTRA платежной системы «Мир», если ранее у клиента была карта аналогичного уровня и/или выше, приветственные проходы  не предоставляются</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span> , в иных случаях каждый проход, включая гостей, вы оплачиваете самостоятельно, без участия банка',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                113 => [
                    'title' => 'Страхование во время поездок',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199bdc3-9418-738d-93fb-cc2512dd82e8',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Программа страхования для выезжающих за рубеж и на территории России (100 км от вашего дома) <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>Услугу по страхованию предоставляет САО «Ресо-Гарантия» (Лицензия CЛ&nbsp;№&nbsp;1209  от 22.02.2022 г. выдана Банком России). reso.ru</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span> , распространяется  на держателя основной рублевой карты EXTRA',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                114 => [
                    'title' => 'Программа лояльности «Привет!»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199bdc3-944e-7025-b97e-7ba4f996b0d7',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Правила программы',
                            'url' => '#',
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => 'В рамках программы лояльности «Привет!» платежной системы вы можете получать <b>дополнительный повышенный кэшбэк до 30%, скидки и призы</b> за участие в <a href="#" target="_blank">акциях</a>, отмеченных знаками «Только с&nbsp;Mir Supreme» и&nbsp;«Выгоднее с&nbsp;Mir Supreme» в&nbsp;разделе «Все акции»',
                            'type' => 'text',
                            'divider' => '0',
                        ],
                        2 => [
                            'text' => 'Оплачивайте счёт в ресторанах картой EXTRA платежной системы «Мир» и получайте дополнительно 7% <a href="#" target="_blank">кэшбэка</a>!',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        3 => [
                            'text' => 'Скидки и кэшбэк от партнеров платежной системы <b>суммируются</b>  с дисконтными программами магазинов и с вознаграждением от банка',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                        4 => [
                            'text' => 'Кэшбэк на карту начисляется не ранее 3 рабочих дней с момента покупки',
                            'type' => 'list_item',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'after_content',
                    ],
                ],
                115 => [
                    'title' => 'Выделенная телефонная линия',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199bdc3-947a-7197-b1e1-948254f8386b',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Для привилегированных клиентов Банка работает выделенная телефонная линия, которая позволит вам оперативно получать необходимую информацию, при необходимости узнать об операциях, совершенных с использованием карты, активировать или заблокировать карту',
                            'type' => 'text',
                            'divider' => '1',
                        ],
                        2 => [
                            'text' => 'Номер телефона для вас: <a href="tel:88007008303">8 800 700 83 03</a>.',
                            'type' => 'subtitle',
                            'divider' => '0',
                        ],
                    ],
                    'settings' => null,
                ],
                116 => [
                    'title' => 'Скидки в ресторанах и кафе аэропортов',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199bdc3-9405-71b5-947b-3bb68a6721cc',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => '<b>1 500 ₽ и равна одному проходу в бизнес-зал аэропорта.</b>  За одно посещение ресторана по программе <b>•ON•FOOD</b> вы можете использовать QR-код несколько раз, скидки суммируются <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;><b>Например:</b><br>Ваш счёт в ресторане составил 1&nbsp;700&nbsp;₽. При использовании QR-кода ·ON·FOOD вам необходимо будет доплатить 200 ₽.<br><br>
Ваш счёт в ресторане составил  2&nbsp;800&nbsp;₽. Вы можете применить QR-код ·ON·FOOD два раза, полностью оплатив счёт (остаток не возвращается).</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span>',
                            'type' => 'text',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Количество доступных проходов в бизнес-зал уменьшается  на количество использованных скидок в ресторанах и кафе',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<a href="https://mirpass.vamprivet.ru/business-lounge/" target="_blank">Рестораны</a>, участвующие в программе, представлены в 4 крупнейших аэропортах России',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Скидки доступны не более <b>4 раз в месяц</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                117 => [
                    'title' => 'Карта «Первая»',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b99a-b8ae-71e1-a778-90f9375dd55e',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/karty/debetovye-karty/kidscard',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '300&nbsp;₽ в&nbsp;год',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Для&nbsp;детей от&nbsp;6&nbsp;до&nbsp;13&nbsp;лет',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => '<b>4&nbsp;категории кэшбэка</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => '<b>7% годовых на&nbsp;остаток по&nbsp;карте</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        5 => [
                            'text' => '<b>5&nbsp;уникальных дизайнов</b>',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        6 => [
                            'text' => 'Подписка на&nbsp;Изи&nbsp;Иви в&nbsp;подарок',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                118 => [
                    'title' => 'Страховой полис',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Держатели карты имеют возможность за дополнительную плату приобрести полис страховой компании АО СК «Альянс»<span class="info d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body&quot;&gt;>С 6 августа 2020 года Услуга предоставляется АО СК «Альянс» в соответствии с условиями договоров страхования между АО СК «Альянс» и АО ЮниКредит Банк. Лицензия на осуществление страхования — СИ № 0290, СЛ № 0290. www.allianz.ru</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span> для владельца карты.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                119 => [
                    'title' => 'Страховой полис',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Держатели карты имеют возможность за дополнительную плату приобрести полис страховой компании АО СК «Альянс» <span class="info d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body&quot;&gt;С 6 августа 2020 года Услуга предоставляется АО СК «Альянс» в соответствии с условиями договоров страхования между АО СК «Альянс» и АО ЮниКредит Банк. Лицензия на осуществление страхования — СИ № 0290, СЛ № 0290. www.allianz.ru&lt;/p&gt;&lt;button class=&quot;info__button-close&quot;&gt;&lt;svg&gt;&lt;use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;&gt;&lt;/use&gt;&lt;/svg&gt;&lt;/button&gt;" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="347"></i></span> для владельца карты.',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                120 => [
                    'title' => 'САО «РЕСО-Гарантия»',
                    'description' => '<p>&lt;p class="text-body mb-20"&gt;Страховое акционерное общество РЕСО-Гарантия (САО «РЕСО-Гарантия») основано в 1991 году и является одним из крупнейших в России универсальных страховщиков (5-е место по&amp;nbsp;итогам 9&amp;nbsp;месяцев 2019 года в рэнкинге страховых компаний РФ (без учета страхования жизни).&lt;/p&gt;</p><p>                                    &lt;p class="text-body"&gt;Компания оказывает клиентам более 100 видов страховых услуг. Приоритетные направления — автострахование, добровольное медицинское cтрахование, страхование имущества физических&lt;br&gt; и юридических лиц, ипотечное страхование, страхование туристов, страхование от несчастных случаев и другие.&lt;/p&gt;</p>',
                    'short_description' => '<p class="text-body mb-20">Страховое акционерное общество РЕСО-Гарантия (САО «РЕСО-Гарантия») основано в 1991 году и является одним из крупнейших в России универсальных страховщиков (5-е место по&nbsp;итогам 9&nbsp;месяцев 2019 года в рэнкинге страховых компаний РФ (без учета страхования жизни).</p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p class="text-body">Компания оказывает клиентам более 100 видов страховых услуг. Приоритетные направления — автострахование, добровольное медицинское cтрахование, страхование имущества физических<br> и юридических лиц, ипотечное страхование, страхование туристов, страхование от несчастных случаев и другие.</p>',
                    'program_id' => '0199b962-c280-7391-a2e5-9818e5a06132',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => 'https://reso.ru/',
                            'target_blank' => '1',
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                121 => [
                    'title' => 'Противодействие<br>отмыванию денег<br>и финансированию<br>терроризма',
                    'description' => null,
                    'short_description' => 'В целях реализации положений Федерального закона от 7 августа 2001 года «О противодействии легализации (отмыванию) доходов, полученных преступным путем, и финансированию терроризма» № 115-ФЗ и нормативных актов Банка России в АО ЮниКредит Банке разработаны, утверждены и введены в действие «Правила внутреннего контроля АО ЮниКредит Банка, направленные на противодействие легализации (отмыванию) доходов, полученных преступным путем, и финансированию терроризма».',
                    'program_id' => '0199c2f3-60b9-721a-9729-463c1973aa48',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/o-nas/protivodeystvie-otmyvaniyu-deneg-i-finansirovaniyu-terrorizma/',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'after_content',
                        'buttons_class' => 'mt-20',
                    ],
                ],
                122 => [
                    'title' => 'ПЕРВАЯ',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '0199be87-781f-7091-96aa-be5b5dbfcd61',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Для детей от 6 до 13 лет',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '300 ₽ в год',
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
                123 => [
                    'title' => 'Моя',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199be8f-360e-7043-a61a-12b6030a57fa',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Для подростков от 14 до 18 лет',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '300 ₽ в год',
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
                124 => [
                    'title' => 'ПЕРВАЯ',
                    'description' => '<p><br></p>',
                    'short_description' => null,
                    'program_id' => '0199c881-cef3-730e-8b3b-561ce02f3420',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Для детей от 6 до 13 лет',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '300 ₽ в год',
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
                125 => [
                    'title' => 'Моя',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199c881-cf0d-71fc-b904-0b0794610ffd',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => [
                        1 => [
                            'text' => 'Для подростков от 14 до 18 лет',
                            'type' => 'text',
                            'divider' => '0',
                            'class' => null,
                        ],
                        2 => [
                            'text' => '300 ₽ в год',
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
                126 => [
                    'title' => 'ДО «Заневская площадь»',
                    'description' => null,
                    'short_description' => '195196, г. Санкт-Петербург, Новочеркасский пр., д. 43/17, лит. А, пом. 13 Н',
                    'program_id' => '0199f981-f0e1-718a-9656-573ab18b5ea9',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                127 => [
                    'title' => 'Карта CASH&BACK',
                    'description' => null,
                    'short_description' => null,
                    'program_id' => '0199b99a-b824-706a-b619-f98a351c1933',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/karty/debetovye-karty/cashback',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => [
                        1 => [
                            'text' => '<s class="fw400">249</s> 0₽ обслуживание и <nobr>переводы <span class="info d-inline-block"><i class="info__img" data-tippy="&lt;p class=&quot;text-body mr-30&quot;&gt;Бесплатное обслуживание  при любом из условий:&lt;br&gt;&lt;br&gt;— остатки от 100 000 ₽&lt;br&gt; — покупки или поступления на счет от 30 000 ₽ в месяц.
&lt;/p&gt;&lt;button class=&quot;info__button-close&quot;&gt;&lt;svg&gt;&lt;use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;&gt;&lt;/use&gt;&lt;/svg&gt;&lt;/button&gt;" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span></nobr>',
                            'type' => 'subtitle',
                            'divider' => '1',
                            'class' => null,
                        ],
                        2 => [
                            'text' => 'Кэшбэк до&nbsp;10% рублями или&nbsp;бонусами партнёров',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        3 => [
                            'text' => 'Опции кэшбэка с&nbsp;возможностью смены каждый месяц',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                        4 => [
                            'text' => 'Возможность оплаты смартфоном',
                            'type' => 'list_item',
                            'divider' => '0',
                            'class' => null,
                        ],
                    ],
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => null,
                    ],
                ],
                128 => [
                    'title' => 'FATCA/CRS',
                    'description' => null,
                    'short_description' => '<p class="text-body mb-15">Акционерное общество «ЮниКредит Банк», в связи с погашением ценных бумаг, не являющихся акциями,&nbsp;в&nbsp;отношении&nbsp;которых был зарегистрирован их проспект (идентификационный номер 4B021100001B),&nbsp;прекратил исполнения обязанностей по раскрытию информации в соответствии с&nbsp;пунктом&nbsp;4 статьи&nbsp;30 Федерального закона от 22.04.1996 г № 39-ФЗ «О рынке ценных бумаг».</p>
<p class="text-body">Также в соответствии с требованиями Положения банка России от 27.03.2020 N 714-П «О раскрытии информации&nbsp;эмитентами эмиссионных ценных бумаг» АО ЮниКредит Банк ранее раскрытая информация&nbsp;размещена&nbsp;на странице в сети Интернет ООО «Интерфакс-ЦРКИ» — информационного агентства,&nbsp;аккредитованного ЦБ РФ на раскрытие информации. Информация доступна по адресу</p>',
                    'program_id' => '0199c2f3-6198-7367-a046-d28bb4a0fc65',
                    'locale' => 'ru',
                    'buttons' => [
                        1 => [
                            'name' => 'Подробнее',
                            'url' => '/o-nas/fatca-crs/',
                            'target_blank' => false,
                        ],
                    ],
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => 'mt-20',
                    ],
                ],
                129 => [
                    'title' => 'Противодействие <br>коррупции',
                    'description' => null,
                    'short_description' => '<p class="text-body mb-15">АО&nbsp;ЮниКредит Банк повсеместно внедряет программу противодействия коррупции и&nbsp;формирует внутреннюю&nbsp;культуру, в&nbsp;которой коррупционные действия неприемлемы ни&nbsp;при&nbsp;каких обстоятельствах.</p>
<p class="text-body mb-15">С&nbsp;этой целью в&nbsp;АО&nbsp;ЮниКредит Банке разработаны, утверждены и&nbsp;введены в&nbsp;действие нормативные документы,&nbsp;которые отражают приверженность АО&nbsp;ЮниКредит Банка и&nbsp;его&nbsp;руководства высоким этическим&nbsp;стандартам ведения открытого и&nbsp;честного бизнеса, следования лучшим практикам корпоративного&nbsp;управления и&nbsp;поддержания деловой репутации, а&nbsp;также&nbsp;определяют ключевые принципы&nbsp;и&nbsp;требования, направленные на&nbsp;предотвращение коррупции и&nbsp;соблюдение норм применимого&nbsp;антикоррупционного законодательства членами органов управления и&nbsp;сотрудниками АО&nbsp;ЮниКредит&nbsp;Банка, а&nbsp;также&nbsp;третьими лицами, с&nbsp;которыми банк состоит в&nbsp;деловых отношениях.</p>
<p class="text-body mb-15">ЮниКредит Банк возлагает на&nbsp;себя обязательства по&nbsp;совершенствованию культуры, основанной на&nbsp;безупречном&nbsp;поведении и&nbsp;надёжном корпоративном руководстве, и&nbsp;в&nbsp;этой связи принимает важность&nbsp;наличия&nbsp;правил обращения с&nbsp;сообщениями о&nbsp;нарушениях и&nbsp;злоупотреблениях, направляемыми&nbsp;работниками, клиентами и&nbsp;контрагентами (Whistleblowing).</p>
<p class="text-body mb-15">Для&nbsp;целей надлежащего приёма, анализа и&nbsp;рассмотрения сообщений о&nbsp;нарушениях и/или злоупотреблениях&nbsp;банком&nbsp;создан адрес электронной почты (анонимный канал) <span class="info info_text d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body&quot;>*Анонимность может быть обеспечена при&nbsp;направлении сообщения о&nbsp;нарушении и/или злоупотреблении с&nbsp;адреса электронной почты заявителя в&nbsp;сети Интернет, наименование которого не&nbsp;позволяет идентифицировать заявителя.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span> <a href="mailto:whistle_blowing@unicredit.ru">whistle_blowing@unicredit.ru</a>.&nbsp;Банк&nbsp;обеспечивает заявителю конфиденциальность и&nbsp;гарантирует защиту от&nbsp;любых&nbsp;форм прямых или&nbsp;косвенных действий, направленных против заявителя в&nbsp;связи с&nbsp;получением банком&nbsp;информации, изложенной в&nbsp;сообщении о&nbsp;нарушении и/или злоупотреблении.</p>',
                    'program_id' => '0199c2f3-5dc7-72b4-948d-037e8465a9c4',
                    'locale' => 'ru',
                    'buttons' => null,
                    'content' => null,
                    'settings' => [
                        'buttons_place' => 'bottom',
                        'buttons_class' => 'mb-40 mb-20@xs mt-20',
                    ],
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/08/29/00e71e4e24458353d274332633242063e5dfe7fa.webp',
                    'key' => 'translation|ru|9e337246-e385-49a8-ae00-7f1cc6cea9f8',
                    'original_name' => 'card-feature-hypothec-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                1 => [
                    'path' => '2025/08/29/55e407a1e596d78625a663b159475aa844f7e54e.webp',
                    'key' => 'translation|ru|9e337246-e385-49a8-ae00-7f1cc6cea9f8',
                    'original_name' => 'card-feature-hypothec-2-lg.webp',
                    'group' => 'news_lg',
                ],
                2 => [
                    'path' => '2025/08/29/f701bfc8a46d0fd8e128a6e6ede824dfd535525e.webp',
                    'key' => 'translation|ru|9e337246-e385-49a8-ae00-7f1cc6cea9f8',
                    'original_name' => 'card-feature-hypothec-2-xs.webp',
                    'group' => 'news_xs',
                ],
                3 => [
                    'path' => '2025/08/29/00af70ed83090f59f11ae1b1a7c8dc18220184ed.webp',
                    'key' => 'translation|ru|9e336a0d-3058-48d5-b7b0-4bae13b3573a',
                    'original_name' => 'card-feature-hypothec-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/08/29/d6b538a6ae3f586b9c243003edb7e6fc618ddf1b.webp',
                    'key' => 'translation|ru|9e336a0d-3058-48d5-b7b0-4bae13b3573a',
                    'original_name' => 'card-feature-hypothec-1-lg.webp',
                    'group' => 'news_lg',
                ],
                5 => [
                    'path' => '2025/08/29/4a1218b788920eb7d47ccd2b35f9fa3e0d18ed70.webp',
                    'key' => 'translation|ru|9e336a0d-3058-48d5-b7b0-4bae13b3573a',
                    'original_name' => 'card-feature-hypothec-1-xs.webp',
                    'group' => 'news_xs',
                ],
                6 => [
                    'path' => '2025/08/29/5da5794a5c0dc11d2c46998011d169b1bdec015d.webp',
                    'key' => 'translation|ru|9e2d9f4a-b4b1-4947-8f5a-3765320adfe9',
                    'original_name' => 'card-feature-autocredit-2-lg.webp',
                    'group' => 'news_lg',
                ],
                7 => [
                    'path' => '2025/08/29/5510ea890e19339bc8cb7933ec4e702e525d50ca.webp',
                    'key' => 'translation|ru|9e2d9f4a-b4b1-4947-8f5a-3765320adfe9',
                    'original_name' => 'card-feature-autocredit-2-xs.webp',
                    'group' => 'news_xs',
                ],
                8 => [
                    'path' => '2025/08/29/e8bd7edbd071ae1636feb3b4d98c44f2749f189e.webp',
                    'key' => 'translation|ru|9e2d9f4a-b4b1-4947-8f5a-3765320adfe9',
                    'original_name' => 'card-feature-autocredit-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                9 => [
                    'path' => '2025/08/29/3086fd0eb7d114b3b9c662998647d48794c86d12.webp',
                    'key' => 'translation|ru|9e2d9009-648a-461b-9878-2fa21d27afe2',
                    'original_name' => 'card-feature-autocredit-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                10 => [
                    'path' => '2025/08/29/80bccfeb153b0020a49889e5fb488962bc604ec9.webp',
                    'key' => 'translation|ru|9e2d9009-648a-461b-9878-2fa21d27afe2',
                    'original_name' => 'card-feature-autocredit-1-lg.webp',
                    'group' => 'news_lg',
                ],
                11 => [
                    'path' => '2025/08/29/d9fc930f6b6e0f57d7bb6efd81c10fde0ff68045.webp',
                    'key' => 'translation|ru|9e2d9009-648a-461b-9878-2fa21d27afe2',
                    'original_name' => 'card-feature-autocredit-1-xs.webp',
                    'group' => 'news_xs',
                ],
                12 => [
                    'path' => '2025/08/29/8034598a2b752e2d43055e63c761a3c99f695222.webp',
                    'key' => 'translation|ru|9e337286-afa2-440d-bf9a-63d3fbb883c5',
                    'original_name' => 'card-feature-hypothec-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                13 => [
                    'path' => '2025/08/29/d4a8e625cf31a5f07b7ac7df2d2ae0696dbd6907.webp',
                    'key' => 'translation|ru|9e337286-afa2-440d-bf9a-63d3fbb883c5',
                    'original_name' => 'card-feature-hypothec-3-lg.webp',
                    'group' => 'news_lg',
                ],
                14 => [
                    'path' => '2025/08/29/91ec8262a6cfb6d319eaafd1482f90fb063779b2.webp',
                    'key' => 'translation|ru|9e337286-afa2-440d-bf9a-63d3fbb883c5',
                    'original_name' => 'card-feature-hypothec-3-xs.webp',
                    'group' => 'news_xs',
                ],
                15 => [
                    'path' => '2025/08/29/0bfff48f454e363417a10140479a9f597abc9d8a.webp',
                    'key' => 'translation|ru|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                16 => [
                    'path' => '2025/08/29/f1ec4ebb9c72e286bc3a84aeef8f7b3d4c4ac37c.webp',
                    'key' => 'translation|ru|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                17 => [
                    'path' => '2025/08/29/5ece65821dc2f727b0e704da19b0a8f94dcd119c.webp',
                    'key' => 'translation|ru|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
                18 => [
                    'path' => '2025/08/29/adc66970e4e24c094fd6d5f706108f797ffb6b52.webp',
                    'key' => 'translation|en|9e438006-03dd-4ce1-9e3d-2f79dee2334e',
                    'original_name' => 'card-feature-credit-cards-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                19 => [
                    'path' => '2025/08/29/5658872007807bab3b27ddd3ffce77f6ffa0107e.webp',
                    'key' => 'translation|en|9e438006-03dd-4ce1-9e3d-2f79dee2334e',
                    'original_name' => 'card-feature-credit-cards-1-lg.webp',
                    'group' => 'news_lg',
                ],
                20 => [
                    'path' => '2025/08/29/569dd3dadf6d26be5f563273aa362527acd07bd0.webp',
                    'key' => 'translation|en|9e438006-03dd-4ce1-9e3d-2f79dee2334e',
                    'original_name' => 'card-feature-credit-cards-1-xs.webp',
                    'group' => 'news_xs',
                ],
                21 => [
                    'path' => '2025/08/29/0bfff48f454e363417a10140479a9f597abc9d8a.webp',
                    'key' => 'translation|en|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                22 => [
                    'path' => '2025/08/29/f1ec4ebb9c72e286bc3a84aeef8f7b3d4c4ac37c.webp',
                    'key' => 'translation|en|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                23 => [
                    'path' => '2025/08/29/5ece65821dc2f727b0e704da19b0a8f94dcd119c.webp',
                    'key' => 'translation|en|9e438727-6711-42e5-9cbe-fa891e333b88',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
                24 => [
                    'path' => '2025/08/29/12c3485d4d1f34811451ddf25a943568aaf3a7a3.webp',
                    'key' => 'translation|en|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                25 => [
                    'path' => '2025/08/29/6ab679dfcb439b84d4db62d24d82f3b7594e0350.webp',
                    'key' => 'translation|en|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-lg.webp',
                    'group' => 'news_lg',
                ],
                26 => [
                    'path' => '2025/08/29/1c07b7c36b16b0eab6e9358ed9948126c49dfd5d.webp',
                    'key' => 'translation|en|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-xs.webp',
                    'group' => 'news_xs',
                ],
                27 => [
                    'path' => '2025/08/29/5da5794a5c0dc11d2c46998011d169b1bdec015d.webp',
                    'key' => 'translation|ru|0199b96f-caa3-70ca-a185-57132d9079e5',
                    'original_name' => 'card-feature-autocredit-2-lg.webp',
                    'group' => 'news_lg',
                ],
                28 => [
                    'path' => '2025/08/29/5510ea890e19339bc8cb7933ec4e702e525d50ca.webp',
                    'key' => 'translation|ru|0199b96f-caa3-70ca-a185-57132d9079e5',
                    'original_name' => 'card-feature-autocredit-2-xs.webp',
                    'group' => 'news_xs',
                ],
                29 => [
                    'path' => '2025/08/29/e8bd7edbd071ae1636feb3b4d98c44f2749f189e.webp',
                    'key' => 'translation|ru|0199b96f-caa3-70ca-a185-57132d9079e5',
                    'original_name' => 'card-feature-autocredit-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                30 => [
                    'path' => '2025/08/29/65ce662d413a5ee5534ecf634c9866661be12c50.webp',
                    'key' => 'translation|ru|9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'original_name' => 'card-feature-3-lg.webp',
                    'group' => 'news_lg',
                ],
                31 => [
                    'path' => '2025/08/29/df186ecfe853093ded4ee34eefd0b71ba5b188d7.webp',
                    'key' => 'translation|ru|9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'original_name' => 'card-feature-3-xs.webp',
                    'group' => 'news_xs',
                ],
                32 => [
                    'path' => '2025/08/29/f9d8bad7682d4d056a74e7f7774acf5af65c50fc.webp',
                    'key' => 'translation|ru|9e4b6793-d76d-45bc-ae92-fb4ce95b23a0',
                    'original_name' => 'card-feature-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                33 => [
                    'path' => '2025/08/29/4319c7fa401eeada64c250266cfbf1f1309bf30b.webp',
                    'key' => 'translation|ru|9e4b63e2-8592-4456-8a12-822e8b8bb168',
                    'original_name' => 'card-feature-1-lg.webp',
                    'group' => 'news_lg',
                ],
                34 => [
                    'path' => '2025/08/29/9ad6b71d19bb44b3c7e9538ae22ba62f807b5b48.webp',
                    'key' => 'translation|ru|9e4b63e2-8592-4456-8a12-822e8b8bb168',
                    'original_name' => 'card-feature-1-xs.webp',
                    'group' => 'news_xs',
                ],
                35 => [
                    'path' => '2025/08/29/8631aecea9c4ea700ea33dcd6f48f46a2aa71312.webp',
                    'key' => 'translation|ru|9e4b63e2-8592-4456-8a12-822e8b8bb168',
                    'original_name' => 'card-feature-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                36 => [
                    'path' => '2025/08/29/8ca52cef02e89b41eeca451fa61e9a3ee523edcb.webp',
                    'key' => 'translation|ru|9e3372d9-096f-448e-bcef-1fb00849297e',
                    'original_name' => 'card-feature-hypothec-4-xxl.webp',
                    'group' => 'news_xxl',
                ],
                37 => [
                    'path' => '2025/08/29/79458bd5f1d23e1b3d067e29f4b812cfd19ae880.webp',
                    'key' => 'translation|ru|9e3372d9-096f-448e-bcef-1fb00849297e',
                    'original_name' => 'card-feature-hypothec-4-lg.webp',
                    'group' => 'news_lg',
                ],
                38 => [
                    'path' => '2025/08/29/259413d5e1d8efea64ba70503a2b149fcfba07c5.webp',
                    'key' => 'translation|ru|9e3372d9-096f-448e-bcef-1fb00849297e',
                    'original_name' => 'card-feature-hypothec-4-xs.webp',
                    'group' => 'news_xs',
                ],
                39 => [
                    'path' => '2025/08/29/a141c263f70a707c64543678b17074b797b1fb97.webp',
                    'key' => 'translation|ru|9e4b672a-a246-42c1-9cc9-38c18924c1b3',
                    'original_name' => 'card-feature-2-lg.webp',
                    'group' => 'news_lg',
                ],
                40 => [
                    'path' => '2025/08/29/f23152c3c1fd84b62460f871539d0ea7dbf58324.webp',
                    'key' => 'translation|ru|9e4b672a-a246-42c1-9cc9-38c18924c1b3',
                    'original_name' => 'card-feature-2-xs.webp',
                    'group' => 'news_xs',
                ],
                41 => [
                    'path' => '2025/08/29/6bbce0e40c51d115860c42e9720c0d90c8494686.webp',
                    'key' => 'translation|ru|9e4b672a-a246-42c1-9cc9-38c18924c1b3',
                    'original_name' => 'card-feature-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                42 => [
                    'path' => '2025/08/29/4506a454534f79d942a78fdbb5746c0d90cf209b.webp',
                    'key' => 'translation|ru|9e4b9454-bf8b-496a-bdae-e860927b1661',
                    'original_name' => 'card-feature-4-lg.webp',
                    'group' => 'news_lg',
                ],
                43 => [
                    'path' => '2025/08/29/022a8c370630b17700777203f389edb7435bdc93.webp',
                    'key' => 'translation|ru|9e4b6a0d-9191-49fc-9954-2c137ca85b17',
                    'original_name' => 'card-info-image-1-lg.webp',
                    'group' => 'news_lg',
                ],
                44 => [
                    'path' => '2025/08/29/3086fd0eb7d114b3b9c662998647d48794c86d12.webp',
                    'key' => 'translation|ru|0199b96f-cab9-7034-a391-e984da55f055',
                    'original_name' => 'card-feature-autocredit-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                45 => [
                    'path' => '2025/08/29/80bccfeb153b0020a49889e5fb488962bc604ec9.webp',
                    'key' => 'translation|ru|0199b96f-cab9-7034-a391-e984da55f055',
                    'original_name' => 'card-feature-autocredit-1-lg.webp',
                    'group' => 'news_lg',
                ],
                46 => [
                    'path' => '2025/08/29/d9fc930f6b6e0f57d7bb6efd81c10fde0ff68045.webp',
                    'key' => 'translation|ru|0199b96f-cab9-7034-a391-e984da55f055',
                    'original_name' => 'card-feature-autocredit-1-xs.webp',
                    'group' => 'news_xs',
                ],
                47 => [
                    'path' => '2025/08/29/8517976d6fc4ef7a4cd2965ef429aef37573fe88.webp',
                    'key' => 'translation|ru|9e4bce5c-b04b-4396-aa87-de29b9669d5f',
                    'original_name' => 'card-first-xxl.webp',
                    'group' => 'news_xxl',
                ],
                48 => [
                    'path' => '2025/08/29/64629781033141eca93634e4328f48c400ddf7e7.webp',
                    'key' => 'translation|ru|9e4bce5c-b04b-4396-aa87-de29b9669d5f',
                    'original_name' => 'card-first-lg.webp',
                    'group' => 'news_lg',
                ],
                49 => [
                    'path' => '2025/08/29/8eaf0b0bfbf4fa28fef6c027df51991b6470f04d.webp',
                    'key' => 'translation|ru|9e4bce5c-b04b-4396-aa87-de29b9669d5f',
                    'original_name' => 'card-first-xs.webp',
                    'group' => 'news_xs',
                ],
                50 => [
                    'path' => '2025/08/29/91cea9ed827703ba8cfb05e21cbf56bf632692c2.webp',
                    'key' => 'translation|ru|9e4bceeb-60b2-443e-97d5-0b2fa4f0da8c',
                    'original_name' => 'card-my-xxl.webp',
                    'group' => 'news_xxl',
                ],
                51 => [
                    'path' => '2025/08/29/22ace9f2fbcdfb29c6c1eda8104ec57e0c5ab49a.webp',
                    'key' => 'translation|ru|9e4bceeb-60b2-443e-97d5-0b2fa4f0da8c',
                    'original_name' => 'card-my-lg.webp',
                    'group' => 'news_lg',
                ],
                52 => [
                    'path' => '2025/08/29/527b700518e12e8eafb5a157112e0af5c0b8efb3.webp',
                    'key' => 'translation|ru|9e4bceeb-60b2-443e-97d5-0b2fa4f0da8c',
                    'original_name' => 'card-my-xs.webp',
                    'group' => 'news_xs',
                ],
                53 => [
                    'path' => '2025/08/29/61b8cfa299409a8850bfbe311b59e8fe095b50ec.webp',
                    'key' => 'translation|ru|9e4bcd95-1a73-4a55-aee1-189964ff7f4c',
                    'original_name' => 'card-prime-xxl.webp',
                    'group' => 'news_xxl',
                ],
                54 => [
                    'path' => '2025/08/29/0a8a1f5e1f989ed8b02eae1375e1a5c7230e4ec5.webp',
                    'key' => 'translation|ru|9e4bcd95-1a73-4a55-aee1-189964ff7f4c',
                    'original_name' => 'card-prime-lg.webp',
                    'group' => 'news_lg',
                ],
                55 => [
                    'path' => '2025/08/29/694b9257951ec3f80d5a6c6e43eb3f03c680b764.webp',
                    'key' => 'translation|ru|9e4bcd95-1a73-4a55-aee1-189964ff7f4c',
                    'original_name' => 'card-prime-xs.webp',
                    'group' => 'news_xs',
                ],
                56 => [
                    'path' => '2025/08/29/e6c09995857a6d76cf7b6b8c07ba9d25f2ece82c.webp',
                    'key' => 'translation|ru|9e4bcf59-c6a7-4d89-8516-0782c662e481',
                    'original_name' => 'card-debets-xxl.webp',
                    'group' => 'news_xxl',
                ],
                57 => [
                    'path' => '2025/08/29/228f3d01d8a05ad6370a81f5e646fe5508063e5a.webp',
                    'key' => 'translation|ru|9e4bcf59-c6a7-4d89-8516-0782c662e481',
                    'original_name' => 'card-debets-lg.webp',
                    'group' => 'news_lg',
                ],
                58 => [
                    'path' => '2025/08/29/7fe665e8bf20bac761308f82ceeb727597a30e8d.webp',
                    'key' => 'translation|ru|9e4bcf59-c6a7-4d89-8516-0782c662e481',
                    'original_name' => 'card-debets-xs.webp',
                    'group' => 'news_xs',
                ],
                59 => [
                    'path' => '2025/08/29/f416451b6d2a400183e1d03ed760b2e309cff427.webp',
                    'key' => 'translation|ru|9e4c06de-efea-4ed3-80c6-32b2d8405c46',
                    'original_name' => 'image.webp',
                    'group' => 'news_xxl',
                ],
                60 => [
                    'path' => '2025/08/29/3806d30941d516979514d1949726b0972074cd20.webp',
                    'key' => 'translation|ru|9e4c06de-efea-4ed3-80c6-32b2d8405c46',
                    'original_name' => 'image-lg.webp',
                    'group' => 'news_lg',
                ],
                61 => [
                    'path' => '2025/08/29/ef359812f7f36cc9eafef58e40391bc2ff482c59.webp',
                    'key' => 'translation|ru|9e4c06de-efea-4ed3-80c6-32b2d8405c46',
                    'original_name' => 'image-xs.webp',
                    'group' => 'news_xs',
                ],
                62 => [
                    'path' => '2025/08/29/d0f7763489b01ee13139c95cd364d4b17407a91d.webp',
                    'key' => 'translation|ru|9e51ec61-88fc-4015-b126-3ecad87ce20d',
                    'original_name' => 'image.webp',
                    'group' => 'news_xxl',
                ],
                63 => [
                    'path' => '2025/08/29/3806d30941d516979514d1949726b0972074cd20.webp',
                    'key' => 'translation|ru|9e51ec61-88fc-4015-b126-3ecad87ce20d',
                    'original_name' => 'image-lg.webp',
                    'group' => 'news_lg',
                ],
                64 => [
                    'path' => '2025/08/29/ef359812f7f36cc9eafef58e40391bc2ff482c59.webp',
                    'key' => 'translation|ru|9e51ec61-88fc-4015-b126-3ecad87ce20d',
                    'original_name' => 'image-xs.webp',
                    'group' => 'news_xs',
                ],
                65 => [
                    'path' => '2025/08/29/bc15c05652c87f4ae4e166c5ab6f5e603f4e7cc6.webp',
                    'key' => 'translation|ru|9e5172d3-f6b6-4f11-8631-b8c9251ee690',
                    'original_name' => 'card-feature-medicine-main-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                66 => [
                    'path' => '2025/08/29/bfaaffe5e39b49753ed96dc7e43482a1a41a8f12.webp',
                    'key' => 'translation|ru|9e5172d3-f6b6-4f11-8631-b8c9251ee690',
                    'original_name' => 'card-feature-medicine-main-2-lg.webp',
                    'group' => 'news_lg',
                ],
                67 => [
                    'path' => '2025/08/29/756b5b5d5223a39965d022d03c6e8668b89add11.webp',
                    'key' => 'translation|ru|9e5172d3-f6b6-4f11-8631-b8c9251ee690',
                    'original_name' => 'card-feature-medicine-main-2-xs.webp',
                    'group' => 'news_xs',
                ],
                68 => [
                    'path' => '2025/08/29/be7f12154b9be8f986c21d00615a1e08b7bc2925.webp',
                    'key' => 'translation|ru|9e6810b0-c9a2-4790-a93b-530186f2af14',
                    'original_name' => 'card-app-bg.webp',
                    'group' => 'news_xxl',
                ],
                69 => [
                    'path' => '2025/08/29/be7f12154b9be8f986c21d00615a1e08b7bc2925.webp',
                    'key' => 'translation|ru|9e6810b0-c9a2-4790-a93b-530186f2af14',
                    'original_name' => 'card-app-bg.webp',
                    'group' => 'news_lg',
                ],
                70 => [
                    'path' => '2025/08/29/be7f12154b9be8f986c21d00615a1e08b7bc2925.webp',
                    'key' => 'translation|ru|9e6810b0-c9a2-4790-a93b-530186f2af14',
                    'original_name' => 'card-app-bg.webp',
                    'group' => 'news_xs',
                ],
                71 => [
                    'path' => '2025/08/29/be7f12154b9be8f986c21d00615a1e08b7bc2925.webp',
                    'key' => 'translation|ru|9e6c23b5-f366-4c73-96bc-d43492502035',
                    'original_name' => 'card-app-bg.webp',
                    'group' => 'news_xxl',
                ],
                72 => [
                    'path' => '2025/08/29/53e0bdf47c89e93172fc530c7daee0eab10ffb85.webp',
                    'key' => 'translation|ru|9e57c57b-04e5-4a46-9465-b501028c957a',
                    'original_name' => 'card-image.webp',
                    'group' => 'news_xxl',
                ],
                73 => [
                    'path' => '2025/08/29/1476c3825fa9a90b398edf2ae77f7d4c824af46f.webp',
                    'key' => 'translation|ru|9e57c57b-04e5-4a46-9465-b501028c957a',
                    'original_name' => 'card-image-lg.webp',
                    'group' => 'news_lg',
                ],
                74 => [
                    'path' => '2025/08/29/fe16a0afa27a526d85d07940c59773fde5c9ba02.webp',
                    'key' => 'translation|ru|9e57c57b-04e5-4a46-9465-b501028c957a',
                    'original_name' => 'card-image-xs.webp',
                    'group' => 'news_xs',
                ],
                75 => [
                    'path' => '2025/08/29/c96db873d7304fa41ce00eb2eb8ee144d47d7871.webp',
                    'key' => 'translation|ru|9e59a50b-017d-4ddf-b052-1d5c0377f710',
                    'original_name' => 'tkbip-xxl.webp',
                    'group' => 'news_xxl',
                ],
                76 => [
                    'path' => '2025/08/29/154d4927e59e0c3c761c8a17a916d4af8b6b3162.webp',
                    'key' => 'translation|ru|9e59a50b-017d-4ddf-b052-1d5c0377f710',
                    'original_name' => 'tkbip-lg.webp',
                    'group' => 'news_lg',
                ],
                77 => [
                    'path' => '2025/08/29/e02e9ba776798c293a5563c23d1a591b9eca001b.webp',
                    'key' => 'translation|ru|9e59a50b-017d-4ddf-b052-1d5c0377f710',
                    'original_name' => 'tkbip-xs.webp',
                    'group' => 'news_xs',
                ],
                78 => [
                    'path' => '2025/08/29/be7f12154b9be8f986c21d00615a1e08b7bc2925.webp',
                    'key' => 'translation|ru|9e6e0e3a-93eb-450d-b85c-aff9dd51e4e4',
                    'original_name' => 'card-app-bg.webp',
                    'group' => 'news_xxl',
                ],
                79 => [
                    'path' => '2025/08/29/be7f12154b9be8f986c21d00615a1e08b7bc2925.webp',
                    'key' => 'translation|ru|9e6e0e3a-93eb-450d-b85c-aff9dd51e4e4',
                    'original_name' => 'card-app-bg.webp',
                    'group' => 'news_lg',
                ],
                80 => [
                    'path' => '2025/08/29/be7f12154b9be8f986c21d00615a1e08b7bc2925.webp',
                    'key' => 'translation|ru|9e6e0e3a-93eb-450d-b85c-aff9dd51e4e4',
                    'original_name' => 'card-app-bg.webp',
                    'group' => 'news_xs',
                ],
                81 => [
                    'path' => '2025/08/29/be7f12154b9be8f986c21d00615a1e08b7bc2925.webp',
                    'key' => 'translation|ru|9e6811c5-e25e-4ff7-bb00-4a25d83df5d5',
                    'original_name' => 'card-app-bg.webp',
                    'group' => 'news_xxl',
                ],
                82 => [
                    'path' => '2025/08/29/be7f12154b9be8f986c21d00615a1e08b7bc2925.webp',
                    'key' => 'translation|ru|9e6811c5-e25e-4ff7-bb00-4a25d83df5d5',
                    'original_name' => 'card-app-bg.webp',
                    'group' => 'news_lg',
                ],
                83 => [
                    'path' => '2025/08/29/dcffd39f7e418f9b8eee9423845a31c6e8c5d4d0.webp',
                    'key' => 'translation|ru|9e4b9614-1a04-4e10-a0a3-aa2166132b2e',
                    'original_name' => 'card-info-image-2-lg.webp',
                    'group' => 'news_lg',
                ],
                84 => [
                    'path' => '2025/08/29/9df2d33dee48f8ce0212417a8fadcd6f27cf2b66.webp',
                    'key' => 'translation|ru|9e31642b-01fe-4975-a53f-b17e25e62d46',
                    'original_name' => 'card-feature-insurance-programs-5-xxl.webp',
                    'group' => 'news_xxl',
                ],
                85 => [
                    'path' => '2025/08/29/3d579dd3a6424dc614ae122c77906e6624c9ab0f.webp',
                    'key' => 'translation|ru|9e31642b-01fe-4975-a53f-b17e25e62d46',
                    'original_name' => 'card-feature-insurance-programs-5-lg.webp',
                    'group' => 'news_lg',
                ],
                86 => [
                    'path' => '2025/08/29/240f9d45dfee2a20322417454b0537030c8acf0e.webp',
                    'key' => 'translation|ru|9e31642b-01fe-4975-a53f-b17e25e62d46',
                    'original_name' => 'card-feature-insurance-programs-5-xs.webp',
                    'group' => 'news_xs',
                ],
                87 => [
                    'path' => '2025/08/29/b505f70bc0f0915fddc586c7c6f07d5611a304ee.webp',
                    'key' => 'translation|ru|9e520492-d9d0-45ea-825d-253ea013aad9',
                    'original_name' => 'kvantum-xxl.webp',
                    'group' => 'news_xxl',
                ],
                88 => [
                    'path' => '2025/08/29/9445f517c822a7fe4ff5663fcd858a5488491d73.webp',
                    'key' => 'translation|ru|9e520492-d9d0-45ea-825d-253ea013aad9',
                    'original_name' => 'kvantum-lg.webp',
                    'group' => 'news_lg',
                ],
                89 => [
                    'path' => '2025/08/29/e53d81fff519f420cf5a9dfe6d57e54295702b45.webp',
                    'key' => 'translation|ru|9e520492-d9d0-45ea-825d-253ea013aad9',
                    'original_name' => 'kvantum-xs.webp',
                    'group' => 'news_xs',
                ],
                90 => [
                    'path' => '2025/08/29/6806d507741f6437ea7a424b307e9e49bf18b9ce.webp',
                    'key' => 'translation|ru|9e313aa7-d2cd-49ac-baeb-77f8eabd76c5',
                    'original_name' => 'card-feature-insurance-programs-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                91 => [
                    'path' => '2025/08/29/44c25710892ee792a78217a043609f8500956045.webp',
                    'key' => 'translation|ru|9e313aa7-d2cd-49ac-baeb-77f8eabd76c5',
                    'original_name' => 'card-feature-insurance-programs-2-lg.webp',
                    'group' => 'news_lg',
                ],
                92 => [
                    'path' => '2025/08/29/60c3c3bd24379508e5c977aa37e58b6ba302f337.webp',
                    'key' => 'translation|ru|9e313aa7-d2cd-49ac-baeb-77f8eabd76c5',
                    'original_name' => 'card-feature-insurance-programs-2-xs.webp',
                    'group' => 'news_xs',
                ],
                93 => [
                    'path' => '2025/08/29/076651e24b95b60868b4b1e55fce5c23cd836e65.webp',
                    'key' => 'translation|ru|9e3163ca-9eda-4c6a-bf0c-7c07bdc280ea',
                    'original_name' => 'card-feature-insurance-programs-4-xxl.webp',
                    'group' => 'news_xxl',
                ],
                94 => [
                    'path' => '2025/08/29/38151926259f8bd30848dd2d932d6812996f4458.webp',
                    'key' => 'translation|ru|9e3163ca-9eda-4c6a-bf0c-7c07bdc280ea',
                    'original_name' => 'card-feature-insurance-programs-4-lg.webp',
                    'group' => 'news_lg',
                ],
                95 => [
                    'path' => '2025/08/29/d93f1b807decc9a4471bf7a0c667f655dd39472f.webp',
                    'key' => 'translation|ru|9e3163ca-9eda-4c6a-bf0c-7c07bdc280ea',
                    'original_name' => 'card-feature-insurance-programs-4-xs.webp',
                    'group' => 'news_xs',
                ],
                96 => [
                    'path' => '2025/08/29/14f7c7e69b6c93b88e7b38e6509f60c875d0d69d.webp',
                    'key' => 'translation|ru|9e52062b-7051-4e4d-bf83-07e0cef88443',
                    'original_name' => 'balance-formula-xxl.webp',
                    'group' => 'news_xxl',
                ],
                97 => [
                    'path' => '2025/08/29/0f01a83c8af749514e023bbb60deeaf838fcaf3d.webp',
                    'key' => 'translation|ru|9e52062b-7051-4e4d-bf83-07e0cef88443',
                    'original_name' => 'balance-formula-lg.webp',
                    'group' => 'news_lg',
                ],
                98 => [
                    'path' => '2025/08/29/e758f3407aa937ad722f3d0c1f0cafeaea6de794.webp',
                    'key' => 'translation|ru|9e52062b-7051-4e4d-bf83-07e0cef88443',
                    'original_name' => 'balance-formula-xs.webp',
                    'group' => 'news_xs',
                ],
                99 => [
                    'path' => '2025/08/29/48969c738e175b47720bab69a1d5da2ae5cfa24a.webp',
                    'key' => 'translation|ru|9e2da047-e78d-442b-9c24-326b36e55a9a',
                    'original_name' => 'card-feature-insurance-programs-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                100 => [
                    'path' => '2025/08/29/adcea63ea91074627df70085d28eab4fb16a7adc.webp',
                    'key' => 'translation|ru|9e2da047-e78d-442b-9c24-326b36e55a9a',
                    'original_name' => 'card-feature-insurance-programs-1-lg.webp',
                    'group' => 'news_lg',
                ],
                101 => [
                    'path' => '2025/08/29/8f563d251d47e078ada53d6fd70109fc36c40106.webp',
                    'key' => 'translation|ru|9e2da047-e78d-442b-9c24-326b36e55a9a',
                    'original_name' => 'card-feature-insurance-programs-1-xs.webp',
                    'group' => 'news_xs',
                ],
                102 => [
                    'path' => '2025/08/29/5f61f6031fad3575cb7b58eeb9b715459f43420e.webp',
                    'key' => 'translation|ru|9e313c12-1497-4e56-93fb-f3144032e9a8',
                    'original_name' => 'card-feature-insurance-programs-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                103 => [
                    'path' => '2025/08/29/47d4e564f64ca564ff95bd83e17d3fc7a4c041e4.webp',
                    'key' => 'translation|ru|9e313c12-1497-4e56-93fb-f3144032e9a8',
                    'original_name' => 'card-feature-insurance-programs-3-lg.webp',
                    'group' => 'news_lg',
                ],
                104 => [
                    'path' => '2025/08/29/589e0da60dff1d781ea5a7aa12ec1952bd6a0584.webp',
                    'key' => 'translation|ru|9e313c12-1497-4e56-93fb-f3144032e9a8',
                    'original_name' => 'card-feature-insurance-programs-3-xs.webp',
                    'group' => 'news_xs',
                ],
                105 => [
                    'path' => '2025/08/29/00af70ed83090f59f11ae1b1a7c8dc18220184ed.webp',
                    'key' => 'translation|ru|0199b982-9f7a-727e-a82e-36ec8934769e',
                    'original_name' => 'card-feature-hypothec-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                106 => [
                    'path' => '2025/08/29/d6b538a6ae3f586b9c243003edb7e6fc618ddf1b.webp',
                    'key' => 'translation|ru|0199b982-9f7a-727e-a82e-36ec8934769e',
                    'original_name' => 'card-feature-hypothec-1-lg.webp',
                    'group' => 'news_lg',
                ],
                107 => [
                    'path' => '2025/08/29/4a1218b788920eb7d47ccd2b35f9fa3e0d18ed70.webp',
                    'key' => 'translation|ru|0199b982-9f7a-727e-a82e-36ec8934769e',
                    'original_name' => 'card-feature-hypothec-1-xs.webp',
                    'group' => 'news_xs',
                ],
                108 => [
                    'path' => '2025/08/29/adc66970e4e24c094fd6d5f706108f797ffb6b52.webp',
                    'key' => 'translation|ru|9e438006-03dd-4ce1-9e3d-2f79dee2334e',
                    'original_name' => 'card-feature-credit-cards-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                109 => [
                    'path' => '2025/08/29/5658872007807bab3b27ddd3ffce77f6ffa0107e.webp',
                    'key' => 'translation|ru|9e438006-03dd-4ce1-9e3d-2f79dee2334e',
                    'original_name' => 'card-feature-credit-cards-1-lg.webp',
                    'group' => 'news_lg',
                ],
                110 => [
                    'path' => '2025/08/29/569dd3dadf6d26be5f563273aa362527acd07bd0.webp',
                    'key' => 'translation|ru|9e438006-03dd-4ce1-9e3d-2f79dee2334e',
                    'original_name' => 'card-feature-credit-cards-1-xs.webp',
                    'group' => 'news_xs',
                ],
                111 => [
                    'path' => '2025/08/29/f945993cd99764e15652e0a266ad2d2c0433b3c4.webp',
                    'key' => 'translation|ru|01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'original_name' => 'card-feature-rko-4-xxl.webp',
                    'group' => 'news_xxl',
                ],
                112 => [
                    'path' => '2025/08/29/74e861315361349740f8719f75a4c1903174fcbc.webp',
                    'key' => 'translation|ru|01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'original_name' => 'card-feature-rko-4-lg.webp',
                    'group' => 'news_lg',
                ],
                113 => [
                    'path' => '2025/08/29/25d92cd2d302d3ba85b18d38a451147c26d9c65e.webp',
                    'key' => 'translation|ru|01980a50-f10d-7216-8ec3-e4086caa62f5',
                    'original_name' => 'card-feature-rko-4-xs.webp',
                    'group' => 'news_xs',
                ],
                114 => [
                    'path' => '2025/08/29/1a4ef86ca7e01ac44e9fb674d06ae67bde4c013f.webp',
                    'key' => 'translation|ru|019898fd-eeb4-7199-862b-737dd603389b',
                    'original_name' => 'card-corporate-rko-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                115 => [
                    'path' => '2025/08/29/82da8f945aa394fda24814330b5918a24c02b86a.webp',
                    'key' => 'translation|ru|019898fd-eeb4-7199-862b-737dd603389b',
                    'original_name' => 'card-corporate-rko-2-lg.webp',
                    'group' => 'news_lg',
                ],
                116 => [
                    'path' => '2025/08/29/08f36d727c98b614a5da410f54cd6443e8803ff9.webp',
                    'key' => 'translation|ru|019898fd-eeb4-7199-862b-737dd603389b',
                    'original_name' => 'card-corporate-rko-2-xs.webp',
                    'group' => 'news_xs',
                ],
                117 => [
                    'path' => '2025/09/17/6932eed584fc2799d036c316d0cd94f6a085c270.webp',
                    'key' => 'translation|ru|019898ff-5837-72bf-b012-79167bece4b7',
                    'original_name' => 'card-corporate-rko-3-xxl (1).webp',
                    'group' => 'news_xxl',
                ],
                118 => [
                    'path' => '2025/09/17/ffe9f57eb9583ecdcdae3b4809f8baa3152d467e.webp',
                    'key' => 'translation|ru|019898ff-5837-72bf-b012-79167bece4b7',
                    'original_name' => 'card-corporate-rko-3-lg (1).webp',
                    'group' => 'news_lg',
                ],
                119 => [
                    'path' => '2025/09/17/0a92c27e6599631c0957a950960f04e7f9a1cbdd.webp',
                    'key' => 'translation|ru|019898ff-5837-72bf-b012-79167bece4b7',
                    'original_name' => 'card-corporate-rko-3-xs (1).webp',
                    'group' => 'news_xs',
                ],
                120 => [
                    'path' => '2025/09/18/8d068bccb14f886590527f4d25c0ff5c66acb476.webp',
                    'key' => 'translation|ru|01989903-2750-716c-aac6-92be51b050ea',
                    'original_name' => 'card-corporate-rko-5-xxl.webp',
                    'group' => 'news_xxl',
                ],
                121 => [
                    'path' => '2025/08/29/ba48cc54c9451ad10670ead66c1c5c428cc1a52d.webp',
                    'key' => 'translation|ru|01989903-2750-716c-aac6-92be51b050ea',
                    'original_name' => 'card-corporate-rko-5-lg.webp',
                    'group' => 'news_lg',
                ],
                122 => [
                    'path' => '2025/08/29/bca07f75c240f93f8ad4e721cb34fe8ac7e37a77.webp',
                    'key' => 'translation|ru|01989903-2750-716c-aac6-92be51b050ea',
                    'original_name' => 'card-corporate-rko-5-xs.webp',
                    'group' => 'news_xs',
                ],
                123 => [
                    'path' => '2025/08/29/d26223d8b69924df742ea5e48f793defa8d39454.webp',
                    'key' => 'translation|ru|01989901-b29a-720c-914f-20c935c4968f',
                    'original_name' => 'card-corporate-rko-4-xxl.webp',
                    'group' => 'news_xxl',
                ],
                124 => [
                    'path' => '2025/08/29/b45aae57a82a57dfdbc8478ee4b85cccb7bc29c0.webp',
                    'key' => 'translation|ru|01989901-b29a-720c-914f-20c935c4968f',
                    'original_name' => 'card-corporate-rko-4-lg.webp',
                    'group' => 'news_lg',
                ],
                125 => [
                    'path' => '2025/08/29/334eb852bd039ad4d8d89e92916b817ccd901575.webp',
                    'key' => 'translation|ru|01989901-b29a-720c-914f-20c935c4968f',
                    'original_name' => 'card-corporate-rko-4-xs.webp',
                    'group' => 'news_xs',
                ],
                126 => [
                    'path' => '2025/08/29/eee66c01264f7e73d25da4f7f76aaa32bc226d5c.webp',
                    'key' => 'translation|ru|9e51727d-88c3-476e-ba52-261f21d65b58',
                    'original_name' => 'card-feature-medicine-main-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                127 => [
                    'path' => '2025/08/29/919fbc99ccdeef5104523a6dfcb12adc2b5626de.webp',
                    'key' => 'translation|ru|9e51727d-88c3-476e-ba52-261f21d65b58',
                    'original_name' => 'card-feature-medicine-main-1-lg.webp',
                    'group' => 'news_lg',
                ],
                128 => [
                    'path' => '2025/08/29/7162e93886d1ff777506e0bbcd3eafac8a4afa2f.webp',
                    'key' => 'translation|ru|9e51727d-88c3-476e-ba52-261f21d65b58',
                    'original_name' => 'card-feature-medicine-main-1-xs.webp',
                    'group' => 'news_xs',
                ],
                129 => [
                    'path' => '2025/08/29/c049aaf086728916c8233724316c8cbd15b75ef6.webp',
                    'key' => 'translation|ru|019898f9-53cf-714b-93cf-07bf7b40e910',
                    'original_name' => 'card-corporate-rko-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                130 => [
                    'path' => '2025/08/29/4f50df5d35bcb9ea88cf75caccc79e188baf4205.webp',
                    'key' => 'translation|ru|019898f9-53cf-714b-93cf-07bf7b40e910',
                    'original_name' => 'card-corporate-rko-1-lg.webp',
                    'group' => 'news_lg',
                ],
                131 => [
                    'path' => '2025/08/29/f90f124f359c20a5ed129173b430cf6029e4596f.webp',
                    'key' => 'translation|ru|019898f9-53cf-714b-93cf-07bf7b40e910',
                    'original_name' => 'card-corporate-rko-1-xs.webp',
                    'group' => 'news_xs',
                ],
                132 => [
                    'path' => '2025/08/29/c08b261fa8185bd5bc66ee989dd1b32437aad44f.webp',
                    'key' => 'translation|ru|01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'original_name' => 'card-feature-rko-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                133 => [
                    'path' => '2025/08/29/58d3f817f4530dd35040ff7835f396e73c4ccb36.webp',
                    'key' => 'translation|ru|01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'original_name' => 'card-feature-rko-1-lg.webp',
                    'group' => 'news_lg',
                ],
                134 => [
                    'path' => '2025/08/29/eb8a61492a5c376932a7033ebee84ece264dc70e.webp',
                    'key' => 'translation|ru|01980a4d-27e7-729a-8cee-b4ef60d97e64',
                    'original_name' => 'card-feature-rko-1-xs.webp',
                    'group' => 'news_xs',
                ],
                135 => [
                    'path' => '2025/08/29/c64472d2c78f43aec3a0cf153560c3aa6db97ccb.webp',
                    'key' => 'translation|ru|01980a4d-ea16-7183-8681-227e485d2d7f',
                    'original_name' => 'card-feature-rko-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                136 => [
                    'path' => '2025/08/29/f2b109def2e686da46eee87f341fb412309500d1.webp',
                    'key' => 'translation|ru|01980a4d-ea16-7183-8681-227e485d2d7f',
                    'original_name' => 'card-feature-rko-2-lg.webp',
                    'group' => 'news_lg',
                ],
                137 => [
                    'path' => '2025/08/29/781ca7b4a2e06275b809a5fe231b32e6de0982b5.webp',
                    'key' => 'translation|ru|01980a4d-ea16-7183-8681-227e485d2d7f',
                    'original_name' => 'card-feature-rko-2-xs.webp',
                    'group' => 'news_xs',
                ],
                138 => [
                    'path' => '2025/08/29/13cff0ca815330833e061cba8c0ac41dd8e17550.webp',
                    'key' => 'translation|ru|01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'original_name' => 'card-feature-rko-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                139 => [
                    'path' => '2025/08/29/22b4268d82c70ffb26103a4f2f7341a1fc55ea4a.webp',
                    'key' => 'translation|ru|01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'original_name' => 'card-feature-rko-3-lg.webp',
                    'group' => 'news_lg',
                ],
                140 => [
                    'path' => '2025/08/29/7ec7f58a6b932be58e9f1109de6677fce289a79e.webp',
                    'key' => 'translation|ru|01980a4e-dc0a-73ae-b216-e16593cb939f',
                    'original_name' => 'card-feature-rko-3-xs.webp',
                    'group' => 'news_xs',
                ],
                141 => [
                    'path' => '2025/10/01/370a48d2ddef9ce9d68feada9f126b2dda123468.webp',
                    'key' => 'translation|ru|01981d36-301b-728c-92d2-244e1e2a4614',
                    'original_name' => 'card-bank-black-xxl.webp',
                    'group' => 'news_xxl',
                ],
                142 => [
                    'path' => '2025/10/01/ea89a9f8823fb674aba6a4076d579dd1075cccff.webp',
                    'key' => 'translation|ru|01981d36-301b-728c-92d2-244e1e2a4614',
                    'original_name' => 'card-bank-black-lg.webp',
                    'group' => 'news_lg',
                ],
                143 => [
                    'path' => '2025/10/01/cec6d53ffb165f9f3d3d2eb59dbff08400eac24d.webp',
                    'key' => 'translation|ru|01981d36-301b-728c-92d2-244e1e2a4614',
                    'original_name' => 'card-bank-black-xs.webp',
                    'group' => 'news_xs',
                ],
                144 => [
                    'path' => '2025/08/29/95ece6b350b4ba27e5429f5ca7ff2cad171bfa86.webp',
                    'key' => 'translation|ru|0198082a-5a81-72e2-b621-e597821d1310',
                    'original_name' => 'card-feature-mmb-insurance-xxl.webp',
                    'group' => 'news_xxl',
                ],
                145 => [
                    'path' => '2025/08/29/c2cc6d4a46cc1a20fd2624ffe62f72346fb2918d.webp',
                    'key' => 'translation|ru|0198082a-5a81-72e2-b621-e597821d1310',
                    'original_name' => 'card-feature-mmb-insurance-lg.webp',
                    'group' => 'news_lg',
                ],
                146 => [
                    'path' => '2025/08/29/519d98e7dc8502c1af0b754b54969bf8c88f89a6.webp',
                    'key' => 'translation|ru|0198082a-5a81-72e2-b621-e597821d1310',
                    'original_name' => 'card-feature-mmb-insurance-xs.webp',
                    'group' => 'news_xs',
                ],
                147 => [
                    'path' => '2025/08/29/fff969f25ab4925d82d09d175b83133624602079.webp',
                    'key' => 'translation|ru|9e4bcce4-48ff-4586-8ec6-c319d56b4a1f',
                    'original_name' => 'card-extra-mir-supreme-xxl.webp',
                    'group' => 'news_xxl',
                ],
                148 => [
                    'path' => '2025/08/29/d5271dc4a907b40fe095ccb76a7b72efa49fb84f.webp',
                    'key' => 'translation|ru|9e4bcce4-48ff-4586-8ec6-c319d56b4a1f',
                    'original_name' => 'card-extra-mir-supreme-lg.webp',
                    'group' => 'news_lg',
                ],
                149 => [
                    'path' => '2025/08/29/f0dd1ba57e6681ee06f3ec848b7c9dbd057ef9a9.webp',
                    'key' => 'translation|ru|9e4bcce4-48ff-4586-8ec6-c319d56b4a1f',
                    'original_name' => 'card-extra-mir-supreme-xs.webp',
                    'group' => 'news_xs',
                ],
                150 => [
                    'path' => '2025/08/29/7ac8580320e4212195cf54fd00e7551bd97a648a.webp',
                    'key' => 'translation|ru|9e4bcba8-0cef-412a-bcc3-96bf22c3feda',
                    'original_name' => 'card-gold-xxl.webp',
                    'group' => 'news_xxl',
                ],
                151 => [
                    'path' => '2025/08/29/20b1245213ec63bff615cf910f9f6d7513c54757.webp',
                    'key' => 'translation|ru|9e4bcba8-0cef-412a-bcc3-96bf22c3feda',
                    'original_name' => 'card-gold-lg.webp',
                    'group' => 'news_lg',
                ],
                152 => [
                    'path' => '2025/08/29/7de4c5ebcb581641d486f1fee5acf045419a9f1a.webp',
                    'key' => 'translation|ru|9e4bcba8-0cef-412a-bcc3-96bf22c3feda',
                    'original_name' => 'card-gold-xs.webp',
                    'group' => 'news_xs',
                ],
                153 => [
                    'path' => '2025/08/29/4c8a6a59f243a0d9f8760f6fce0abf68622fa9ba.webp',
                    'key' => 'translation|ru|9e4bcc32-d68f-409a-a947-2bac6911d1bf',
                    'original_name' => 'card-blue-xxl.webp',
                    'group' => 'news_xxl',
                ],
                154 => [
                    'path' => '2025/08/29/42e2cce34092499fcc31f58e50c4e99ad4a59b74.webp',
                    'key' => 'translation|ru|9e4bcc32-d68f-409a-a947-2bac6911d1bf',
                    'original_name' => 'card-blue-lg.webp',
                    'group' => 'news_lg',
                ],
                155 => [
                    'path' => '2025/08/29/ab4c166348b052095da614519037e450ec0b092a.webp',
                    'key' => 'translation|ru|9e4bcc32-d68f-409a-a947-2bac6911d1bf',
                    'original_name' => 'card-blue-xs.webp',
                    'group' => 'news_xs',
                ],
                156 => [
                    'path' => '2025/08/29/f868951cf1a54bba402577f6e082a0c714ac8c60.webp',
                    'key' => 'translation|ru|9e52053c-0e70-4db1-ad72-edc785bbcd45',
                    'original_name' => 'liquid-investments-xxl.webp',
                    'group' => 'news_xxl',
                ],
                157 => [
                    'path' => '2025/08/29/7aa1635376d891dfc3831841589ff3596a69ce8c.webp',
                    'key' => 'translation|ru|9e52053c-0e70-4db1-ad72-edc785bbcd45',
                    'original_name' => 'liquid-investments-lg.webp',
                    'group' => 'news_lg',
                ],
                158 => [
                    'path' => '2025/08/29/085887d8e6f275115b28d0c96062e46f1835ff91.webp',
                    'key' => 'translation|ru|9e52053c-0e70-4db1-ad72-edc785bbcd45',
                    'original_name' => 'liquid-investments-xs.webp',
                    'group' => 'news_xs',
                ],
                159 => [
                    'path' => '2025/10/01/370a48d2ddef9ce9d68feada9f126b2dda123468.webp',
                    'key' => 'translation|ru|01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'original_name' => 'card-bank-black-xxl.webp',
                    'group' => 'news_xxl',
                ],
                160 => [
                    'path' => '2025/10/01/ea89a9f8823fb674aba6a4076d579dd1075cccff.webp',
                    'key' => 'translation|ru|01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'original_name' => 'card-bank-black-lg.webp',
                    'group' => 'news_lg',
                ],
                161 => [
                    'path' => '2025/10/01/cec6d53ffb165f9f3d3d2eb59dbff08400eac24d.webp',
                    'key' => 'translation|ru|01997b13-1b2d-739e-9e4b-419cae74ccc1',
                    'original_name' => 'card-bank-black-xs.webp',
                    'group' => 'news_xs',
                ],
                162 => [
                    'path' => '2025/09/24/59d5786c669eff6f1f43476c9eb3709b2e5fe71f.png',
                    'key' => 'translation|ru|01997b7f-2acf-73af-8c4b-85149cf66bce',
                    'original_name' => 'PRIME_MIR_323x204.png',
                    'group' => 'news_xxl',
                ],
                163 => [
                    'path' => '2025/09/24/59d5786c669eff6f1f43476c9eb3709b2e5fe71f.png',
                    'key' => 'translation|ru|01997b7f-2acf-73af-8c4b-85149cf66bce',
                    'original_name' => 'PRIME_MIR_323x204.png',
                    'group' => 'news_lg',
                ],
                164 => [
                    'path' => '2025/09/24/59d5786c669eff6f1f43476c9eb3709b2e5fe71f.png',
                    'key' => 'translation|ru|01997b7f-2acf-73af-8c4b-85149cf66bce',
                    'original_name' => 'PRIME_MIR_323x204.png',
                    'group' => 'news_xs',
                ],
                165 => [
                    'path' => '2025/08/29/2169348068aaf62ef91316683bffcfce6e6a6c11.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => 'private-card-mir-xxl.webp',
                    'group' => 'news_xxl',
                ],
                166 => [
                    'path' => '2025/08/29/d4987bcdf766f3bde5a4ea67cb5b11c19cfb0082.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => 'private-card-mir-lg.webp',
                    'group' => 'news_lg',
                ],
                167 => [
                    'path' => '2025/08/29/917ce9ca0bc0f6687ce7713137dbab600dc56933.webp',
                    'key' => 'translation|ru|01981d2c-2ad3-70df-9d4e-36ed56fbb09e',
                    'original_name' => 'private-card-mir-xs.webp',
                    'group' => 'news_xs',
                ],
                168 => [
                    'path' => '2025/08/29/f416451b6d2a400183e1d03ed760b2e309cff427.webp',
                    'key' => 'translation|ru|9e4bd9b2-a33c-4b86-a6f9-bd95c5499696',
                    'original_name' => 'image.webp',
                    'group' => 'news_xxl',
                ],
                169 => [
                    'path' => '2025/08/29/3806d30941d516979514d1949726b0972074cd20.webp',
                    'key' => 'translation|ru|9e4bd9b2-a33c-4b86-a6f9-bd95c5499696',
                    'original_name' => 'image-lg.webp',
                    'group' => 'news_lg',
                ],
                170 => [
                    'path' => '2025/08/29/ef359812f7f36cc9eafef58e40391bc2ff482c59.webp',
                    'key' => 'translation|ru|9e4bd9b2-a33c-4b86-a6f9-bd95c5499696',
                    'original_name' => 'image-xs.webp',
                    'group' => 'news_xs',
                ],
                171 => [
                    'path' => '2025/08/29/12c1d94e83d3116b3dd6f4bbd722ff3c97cc127c.webp',
                    'key' => 'translation|ru|9e521cc0-54df-4e8c-a06f-6e3f9303e04e',
                    'original_name' => 'reco-garant-xxl.webp',
                    'group' => 'news_xxl',
                ],
                172 => [
                    'path' => '2025/08/29/a991b3c4c046ef68be2ee1fcea804f8448385d6f.webp',
                    'key' => 'translation|ru|9e521cc0-54df-4e8c-a06f-6e3f9303e04e',
                    'original_name' => 'reco-garant-lg.webp',
                    'group' => 'news_lg',
                ],
                173 => [
                    'path' => '2025/08/29/22f989fe85f7eeeb1ff8b76b49a50de53a363969.webp',
                    'key' => 'translation|ru|9e521cc0-54df-4e8c-a06f-6e3f9303e04e',
                    'original_name' => 'reco-garant-xs.webp',
                    'group' => 'news_xs',
                ],
                174 => [
                    'path' => '2025/09/30/89e3e16444992eeb88171261ac48b2f0f57a19c2.jpg',
                    'key' => 'translation|ru|01999a72-1196-726f-9580-299c5a6c85e3',
                    'original_name' => 'muc-help-reg2-367x630.jpg',
                    'group' => 'news_xxl',
                ],
                175 => [
                    'path' => '2025/09/30/89e3e16444992eeb88171261ac48b2f0f57a19c2.jpg',
                    'key' => 'translation|ru|01999a72-1196-726f-9580-299c5a6c85e3',
                    'original_name' => 'muc-help-reg2-367x630.jpg',
                    'group' => 'news_lg',
                ],
                176 => [
                    'path' => '2025/09/30/89e3e16444992eeb88171261ac48b2f0f57a19c2.jpg',
                    'key' => 'translation|ru|01999a72-1196-726f-9580-299c5a6c85e3',
                    'original_name' => 'muc-help-reg2-367x630.jpg',
                    'group' => 'news_xs',
                ],
                177 => [
                    'path' => '2025/09/29/90504e0cefb3623f0b75929f4776cabb1874823a.png',
                    'key' => 'translation|ru|01997021-543b-72b2-8b37-9d3a9e6087db',
                    'original_name' => '822959ffc175e6e59af16bcae088c1dd40f9040c.png',
                    'group' => 'news_xxl',
                ],
                178 => [
                    'path' => '2025/09/29/90504e0cefb3623f0b75929f4776cabb1874823a.png',
                    'key' => 'translation|ru|01997021-543b-72b2-8b37-9d3a9e6087db',
                    'original_name' => '822959ffc175e6e59af16bcae088c1dd40f9040c.png',
                    'group' => 'news_lg',
                ],
                179 => [
                    'path' => '2025/09/29/90504e0cefb3623f0b75929f4776cabb1874823a.png',
                    'key' => 'translation|ru|01997021-543b-72b2-8b37-9d3a9e6087db',
                    'original_name' => '822959ffc175e6e59af16bcae088c1dd40f9040c.png',
                    'group' => 'news_xs',
                ],
                180 => [
                    'path' => '2025/08/29/00e71e4e24458353d274332633242063e5dfe7fa.webp',
                    'key' => 'translation|ru|0199b982-9f93-737d-a581-74167a1a0915',
                    'original_name' => 'card-feature-hypothec-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                181 => [
                    'path' => '2025/08/29/55e407a1e596d78625a663b159475aa844f7e54e.webp',
                    'key' => 'translation|ru|0199b982-9f93-737d-a581-74167a1a0915',
                    'original_name' => 'card-feature-hypothec-2-lg.webp',
                    'group' => 'news_lg',
                ],
                182 => [
                    'path' => '2025/08/29/f701bfc8a46d0fd8e128a6e6ede824dfd535525e.webp',
                    'key' => 'translation|ru|0199b982-9f93-737d-a581-74167a1a0915',
                    'original_name' => 'card-feature-hypothec-2-xs.webp',
                    'group' => 'news_xs',
                ],
                183 => [
                    'path' => '2025/08/29/6758d6d8f1cceacab9d722e4f5f161084336c65f.webp',
                    'key' => 'translation|ru|9e4b94bd-21fb-419d-bc88-b03bd1057ce5',
                    'original_name' => 'card-feature-5-lg.webp',
                    'group' => 'news_lg',
                ],
                184 => [
                    'path' => '2025/08/29/681a48e5ad7a397b6652de9f6bc0746e20c1f656.webp',
                    'key' => 'translation|ru|9e4b9506-9dae-43a6-b1ce-6c3b5160bfda',
                    'original_name' => 'card-feature-6-lg.webp',
                    'group' => 'news_lg',
                ],
                185 => [
                    'path' => '2025/08/29/12c3485d4d1f34811451ddf25a943568aaf3a7a3.webp',
                    'key' => 'translation|ru|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                186 => [
                    'path' => '2025/08/29/6ab679dfcb439b84d4db62d24d82f3b7594e0350.webp',
                    'key' => 'translation|ru|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-lg.webp',
                    'group' => 'news_lg',
                ],
                187 => [
                    'path' => '2025/08/29/1c07b7c36b16b0eab6e9358ed9948126c49dfd5d.webp',
                    'key' => 'translation|ru|9e438bf1-615f-453c-87c7-7e71c7c0afec',
                    'original_name' => 'card-feature-credit-cards-3-xs.webp',
                    'group' => 'news_xs',
                ],
                188 => [
                    'path' => '2025/08/29/53e0bdf47c89e93172fc530c7daee0eab10ffb85.webp',
                    'key' => 'translation|ru|0199b913-0baa-7014-b0b0-96921ae8e935',
                    'original_name' => 'card-image.webp',
                    'group' => 'news_xxl',
                ],
                189 => [
                    'path' => '2025/08/29/1476c3825fa9a90b398edf2ae77f7d4c824af46f.webp',
                    'key' => 'translation|ru|0199b913-0baa-7014-b0b0-96921ae8e935',
                    'original_name' => 'card-image-lg.webp',
                    'group' => 'news_lg',
                ],
                190 => [
                    'path' => '2025/08/29/fe16a0afa27a526d85d07940c59773fde5c9ba02.webp',
                    'key' => 'translation|ru|0199b913-0baa-7014-b0b0-96921ae8e935',
                    'original_name' => 'card-image-xs.webp',
                    'group' => 'news_xs',
                ],
                191 => [
                    'path' => '2025/08/29/48969c738e175b47720bab69a1d5da2ae5cfa24a.webp',
                    'key' => 'translation|ru|0199b950-356b-73f0-8482-ff41ff70ad56',
                    'original_name' => 'card-feature-insurance-programs-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                192 => [
                    'path' => '2025/08/29/adcea63ea91074627df70085d28eab4fb16a7adc.webp',
                    'key' => 'translation|ru|0199b950-356b-73f0-8482-ff41ff70ad56',
                    'original_name' => 'card-feature-insurance-programs-1-lg.webp',
                    'group' => 'news_lg',
                ],
                193 => [
                    'path' => '2025/08/29/8f563d251d47e078ada53d6fd70109fc36c40106.webp',
                    'key' => 'translation|ru|0199b950-356b-73f0-8482-ff41ff70ad56',
                    'original_name' => 'card-feature-insurance-programs-1-xs.webp',
                    'group' => 'news_xs',
                ],
                194 => [
                    'path' => '2025/08/29/6806d507741f6437ea7a424b307e9e49bf18b9ce.webp',
                    'key' => 'translation|ru|0199b950-3581-725a-a690-270b77ea7e68',
                    'original_name' => 'card-feature-insurance-programs-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                195 => [
                    'path' => '2025/08/29/44c25710892ee792a78217a043609f8500956045.webp',
                    'key' => 'translation|ru|0199b950-3581-725a-a690-270b77ea7e68',
                    'original_name' => 'card-feature-insurance-programs-2-lg.webp',
                    'group' => 'news_lg',
                ],
                196 => [
                    'path' => '2025/08/29/60c3c3bd24379508e5c977aa37e58b6ba302f337.webp',
                    'key' => 'translation|ru|0199b950-3581-725a-a690-270b77ea7e68',
                    'original_name' => 'card-feature-insurance-programs-2-xs.webp',
                    'group' => 'news_xs',
                ],
                197 => [
                    'path' => '2025/08/29/5f61f6031fad3575cb7b58eeb9b715459f43420e.webp',
                    'key' => 'translation|ru|0199b950-3597-7377-be85-ce34d348774b',
                    'original_name' => 'card-feature-insurance-programs-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                198 => [
                    'path' => '2025/08/29/47d4e564f64ca564ff95bd83e17d3fc7a4c041e4.webp',
                    'key' => 'translation|ru|0199b950-3597-7377-be85-ce34d348774b',
                    'original_name' => 'card-feature-insurance-programs-3-lg.webp',
                    'group' => 'news_lg',
                ],
                199 => [
                    'path' => '2025/08/29/589e0da60dff1d781ea5a7aa12ec1952bd6a0584.webp',
                    'key' => 'translation|ru|0199b950-3597-7377-be85-ce34d348774b',
                    'original_name' => 'card-feature-insurance-programs-3-xs.webp',
                    'group' => 'news_xs',
                ],
                200 => [
                    'path' => '2025/08/29/076651e24b95b60868b4b1e55fce5c23cd836e65.webp',
                    'key' => 'translation|ru|0199b950-35af-7296-a706-1a2febf67945',
                    'original_name' => 'card-feature-insurance-programs-4-xxl.webp',
                    'group' => 'news_xxl',
                ],
                201 => [
                    'path' => '2025/08/29/38151926259f8bd30848dd2d932d6812996f4458.webp',
                    'key' => 'translation|ru|0199b950-35af-7296-a706-1a2febf67945',
                    'original_name' => 'card-feature-insurance-programs-4-lg.webp',
                    'group' => 'news_lg',
                ],
                202 => [
                    'path' => '2025/08/29/d93f1b807decc9a4471bf7a0c667f655dd39472f.webp',
                    'key' => 'translation|ru|0199b950-35af-7296-a706-1a2febf67945',
                    'original_name' => 'card-feature-insurance-programs-4-xs.webp',
                    'group' => 'news_xs',
                ],
                203 => [
                    'path' => '2025/08/29/9df2d33dee48f8ce0212417a8fadcd6f27cf2b66.webp',
                    'key' => 'translation|ru|0199b950-35c5-730d-91cb-2c380543191f',
                    'original_name' => 'card-feature-insurance-programs-5-xxl.webp',
                    'group' => 'news_xxl',
                ],
                204 => [
                    'path' => '2025/08/29/3d579dd3a6424dc614ae122c77906e6624c9ab0f.webp',
                    'key' => 'translation|ru|0199b950-35c5-730d-91cb-2c380543191f',
                    'original_name' => 'card-feature-insurance-programs-5-lg.webp',
                    'group' => 'news_lg',
                ],
                205 => [
                    'path' => '2025/08/29/240f9d45dfee2a20322417454b0537030c8acf0e.webp',
                    'key' => 'translation|ru|0199b950-35c5-730d-91cb-2c380543191f',
                    'original_name' => 'card-feature-insurance-programs-5-xs.webp',
                    'group' => 'news_xs',
                ],
                206 => [
                    'path' => '2025/08/29/f416451b6d2a400183e1d03ed760b2e309cff427.webp',
                    'key' => 'translation|ru|0199b95a-537f-710f-9f57-1d7faeeba092',
                    'original_name' => 'image.webp',
                    'group' => 'news_xxl',
                ],
                207 => [
                    'path' => '2025/08/29/3806d30941d516979514d1949726b0972074cd20.webp',
                    'key' => 'translation|ru|0199b95a-537f-710f-9f57-1d7faeeba092',
                    'original_name' => 'image-lg.webp',
                    'group' => 'news_lg',
                ],
                208 => [
                    'path' => '2025/08/29/ef359812f7f36cc9eafef58e40391bc2ff482c59.webp',
                    'key' => 'translation|ru|0199b95a-537f-710f-9f57-1d7faeeba092',
                    'original_name' => 'image-xs.webp',
                    'group' => 'news_xs',
                ],
                209 => [
                    'path' => '2025/08/29/f416451b6d2a400183e1d03ed760b2e309cff427.webp',
                    'key' => 'translation|ru|0199b95e-fa3c-7313-b5a6-91550f9f130f',
                    'original_name' => 'image.webp',
                    'group' => 'news_xxl',
                ],
                210 => [
                    'path' => '2025/08/29/3806d30941d516979514d1949726b0972074cd20.webp',
                    'key' => 'translation|ru|0199b95e-fa3c-7313-b5a6-91550f9f130f',
                    'original_name' => 'image-lg.webp',
                    'group' => 'news_lg',
                ],
                211 => [
                    'path' => '2025/08/29/ef359812f7f36cc9eafef58e40391bc2ff482c59.webp',
                    'key' => 'translation|ru|0199b95e-fa3c-7313-b5a6-91550f9f130f',
                    'original_name' => 'image-xs.webp',
                    'group' => 'news_xs',
                ],
                212 => [
                    'path' => '2025/08/29/eee66c01264f7e73d25da4f7f76aaa32bc226d5c.webp',
                    'key' => 'translation|ru|0199b95e-fadf-7044-8b78-91281a89d855',
                    'original_name' => 'card-feature-medicine-main-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                213 => [
                    'path' => '2025/08/29/919fbc99ccdeef5104523a6dfcb12adc2b5626de.webp',
                    'key' => 'translation|ru|0199b95e-fadf-7044-8b78-91281a89d855',
                    'original_name' => 'card-feature-medicine-main-1-lg.webp',
                    'group' => 'news_lg',
                ],
                214 => [
                    'path' => '2025/08/29/7162e93886d1ff777506e0bbcd3eafac8a4afa2f.webp',
                    'key' => 'translation|ru|0199b95e-fadf-7044-8b78-91281a89d855',
                    'original_name' => 'card-feature-medicine-main-1-xs.webp',
                    'group' => 'news_xs',
                ],
                215 => [
                    'path' => '2025/08/29/bc15c05652c87f4ae4e166c5ab6f5e603f4e7cc6.webp',
                    'key' => 'translation|ru|0199b95e-fafa-709c-9299-75510107fdbf',
                    'original_name' => 'card-feature-medicine-main-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                216 => [
                    'path' => '2025/08/29/bfaaffe5e39b49753ed96dc7e43482a1a41a8f12.webp',
                    'key' => 'translation|ru|0199b95e-fafa-709c-9299-75510107fdbf',
                    'original_name' => 'card-feature-medicine-main-2-lg.webp',
                    'group' => 'news_lg',
                ],
                217 => [
                    'path' => '2025/08/29/756b5b5d5223a39965d022d03c6e8668b89add11.webp',
                    'key' => 'translation|ru|0199b95e-fafa-709c-9299-75510107fdbf',
                    'original_name' => 'card-feature-medicine-main-2-xs.webp',
                    'group' => 'news_xs',
                ],
                218 => [
                    'path' => '2025/08/29/f416451b6d2a400183e1d03ed760b2e309cff427.webp',
                    'key' => 'translation|ru|0199b960-b45a-705d-8fce-9be826995977',
                    'original_name' => 'image.webp',
                    'group' => 'news_xxl',
                ],
                219 => [
                    'path' => '2025/08/29/3806d30941d516979514d1949726b0972074cd20.webp',
                    'key' => 'translation|ru|0199b960-b45a-705d-8fce-9be826995977',
                    'original_name' => 'image-lg.webp',
                    'group' => 'news_lg',
                ],
                220 => [
                    'path' => '2025/08/29/ef359812f7f36cc9eafef58e40391bc2ff482c59.webp',
                    'key' => 'translation|ru|0199b960-b45a-705d-8fce-9be826995977',
                    'original_name' => 'image-xs.webp',
                    'group' => 'news_xs',
                ],
                221 => [
                    'path' => '2025/08/29/8ca52cef02e89b41eeca451fa61e9a3ee523edcb.webp',
                    'key' => 'translation|ru|0199b982-9faa-7320-a566-acd8ffdf4fa1',
                    'original_name' => 'card-feature-hypothec-4-xxl.webp',
                    'group' => 'news_xxl',
                ],
                222 => [
                    'path' => '2025/08/29/79458bd5f1d23e1b3d067e29f4b812cfd19ae880.webp',
                    'key' => 'translation|ru|0199b982-9faa-7320-a566-acd8ffdf4fa1',
                    'original_name' => 'card-feature-hypothec-4-lg.webp',
                    'group' => 'news_lg',
                ],
                223 => [
                    'path' => '2025/08/29/259413d5e1d8efea64ba70503a2b149fcfba07c5.webp',
                    'key' => 'translation|ru|0199b982-9faa-7320-a566-acd8ffdf4fa1',
                    'original_name' => 'card-feature-hypothec-4-xs.webp',
                    'group' => 'news_xs',
                ],
                224 => [
                    'path' => '2025/08/29/8034598a2b752e2d43055e63c761a3c99f695222.webp',
                    'key' => 'translation|ru|0199b982-9fc1-7319-aebb-310731e74820',
                    'original_name' => 'card-feature-hypothec-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                225 => [
                    'path' => '2025/08/29/d4a8e625cf31a5f07b7ac7df2d2ae0696dbd6907.webp',
                    'key' => 'translation|ru|0199b982-9fc1-7319-aebb-310731e74820',
                    'original_name' => 'card-feature-hypothec-3-lg.webp',
                    'group' => 'news_lg',
                ],
                226 => [
                    'path' => '2025/08/29/91ec8262a6cfb6d319eaafd1482f90fb063779b2.webp',
                    'key' => 'translation|ru|0199b982-9fc1-7319-aebb-310731e74820',
                    'original_name' => 'card-feature-hypothec-3-xs.webp',
                    'group' => 'news_xs',
                ],
                227 => [
                    'path' => '2025/08/29/0bfff48f454e363417a10140479a9f597abc9d8a.webp',
                    'key' => 'translation|ru|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                228 => [
                    'path' => '2025/08/29/f1ec4ebb9c72e286bc3a84aeef8f7b3d4c4ac37c.webp',
                    'key' => 'translation|ru|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                229 => [
                    'path' => '2025/08/29/5ece65821dc2f727b0e704da19b0a8f94dcd119c.webp',
                    'key' => 'translation|ru|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
                230 => [
                    'path' => '2025/08/29/0bfff48f454e363417a10140479a9f597abc9d8a.webp',
                    'key' => 'translation|en|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                231 => [
                    'path' => '2025/08/29/f1ec4ebb9c72e286bc3a84aeef8f7b3d4c4ac37c.webp',
                    'key' => 'translation|en|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-lg.webp',
                    'group' => 'news_lg',
                ],
                232 => [
                    'path' => '2025/08/29/5ece65821dc2f727b0e704da19b0a8f94dcd119c.webp',
                    'key' => 'translation|en|0199b98b-c3be-72c0-89d1-efffff90b431',
                    'original_name' => 'card-feature-credit-cards-2-xs.webp',
                    'group' => 'news_xs',
                ],
                233 => [
                    'path' => '2025/08/29/61b8cfa299409a8850bfbe311b59e8fe095b50ec.webp',
                    'key' => 'translation|ru|0199b99a-b877-717f-99d9-4a65f866b4ec',
                    'original_name' => 'card-prime-xxl.webp',
                    'group' => 'news_xxl',
                ],
                234 => [
                    'path' => '2025/08/29/0a8a1f5e1f989ed8b02eae1375e1a5c7230e4ec5.webp',
                    'key' => 'translation|ru|0199b99a-b877-717f-99d9-4a65f866b4ec',
                    'original_name' => 'card-prime-lg.webp',
                    'group' => 'news_lg',
                ],
                235 => [
                    'path' => '2025/08/29/694b9257951ec3f80d5a6c6e43eb3f03c680b764.webp',
                    'key' => 'translation|ru|0199b99a-b877-717f-99d9-4a65f866b4ec',
                    'original_name' => 'card-prime-xs.webp',
                    'group' => 'news_xs',
                ],
                236 => [
                    'path' => '2025/08/29/adc66970e4e24c094fd6d5f706108f797ffb6b52.webp',
                    'key' => 'translation|ru|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                237 => [
                    'path' => '2025/08/29/5658872007807bab3b27ddd3ffce77f6ffa0107e.webp',
                    'key' => 'translation|ru|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-lg.webp',
                    'group' => 'news_lg',
                ],
                238 => [
                    'path' => '2025/08/29/569dd3dadf6d26be5f563273aa362527acd07bd0.webp',
                    'key' => 'translation|ru|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-xs.webp',
                    'group' => 'news_xs',
                ],
                239 => [
                    'path' => '2025/08/29/adc66970e4e24c094fd6d5f706108f797ffb6b52.webp',
                    'key' => 'translation|en|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                240 => [
                    'path' => '2025/08/29/5658872007807bab3b27ddd3ffce77f6ffa0107e.webp',
                    'key' => 'translation|en|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-lg.webp',
                    'group' => 'news_lg',
                ],
                241 => [
                    'path' => '2025/08/29/569dd3dadf6d26be5f563273aa362527acd07bd0.webp',
                    'key' => 'translation|en|0199b98b-c3ea-7030-a833-ceecde1d5a97',
                    'original_name' => 'card-feature-credit-cards-1-xs.webp',
                    'group' => 'news_xs',
                ],
                242 => [
                    'path' => '2025/10/01/370a48d2ddef9ce9d68feada9f126b2dda123468.webp',
                    'key' => 'translation|ru|0199b98b-c40f-7048-a025-0e3a418880fa',
                    'original_name' => 'card-bank-black-xxl.webp',
                    'group' => 'news_xxl',
                ],
                243 => [
                    'path' => '2025/10/01/ea89a9f8823fb674aba6a4076d579dd1075cccff.webp',
                    'key' => 'translation|ru|0199b98b-c40f-7048-a025-0e3a418880fa',
                    'original_name' => 'card-bank-black-lg.webp',
                    'group' => 'news_lg',
                ],
                244 => [
                    'path' => '2025/10/01/cec6d53ffb165f9f3d3d2eb59dbff08400eac24d.webp',
                    'key' => 'translation|ru|0199b98b-c40f-7048-a025-0e3a418880fa',
                    'original_name' => 'card-bank-black-xs.webp',
                    'group' => 'news_xs',
                ],
                245 => [
                    'path' => '2025/08/29/12c3485d4d1f34811451ddf25a943568aaf3a7a3.webp',
                    'key' => 'translation|ru|0199b98b-c42a-7147-b395-2cbd60426d73',
                    'original_name' => 'card-feature-credit-cards-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                246 => [
                    'path' => '2025/08/29/6ab679dfcb439b84d4db62d24d82f3b7594e0350.webp',
                    'key' => 'translation|ru|0199b98b-c42a-7147-b395-2cbd60426d73',
                    'original_name' => 'card-feature-credit-cards-3-lg.webp',
                    'group' => 'news_lg',
                ],
                247 => [
                    'path' => '2025/08/29/1c07b7c36b16b0eab6e9358ed9948126c49dfd5d.webp',
                    'key' => 'translation|ru|0199b98b-c42a-7147-b395-2cbd60426d73',
                    'original_name' => 'card-feature-credit-cards-3-xs.webp',
                    'group' => 'news_xs',
                ],
                248 => [
                    'path' => '2025/08/29/12c3485d4d1f34811451ddf25a943568aaf3a7a3.webp',
                    'key' => 'translation|en|0199b98b-c42a-7147-b395-2cbd60426d73',
                    'original_name' => 'card-feature-credit-cards-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                249 => [
                    'path' => '2025/08/29/6ab679dfcb439b84d4db62d24d82f3b7594e0350.webp',
                    'key' => 'translation|en|0199b98b-c42a-7147-b395-2cbd60426d73',
                    'original_name' => 'card-feature-credit-cards-3-lg.webp',
                    'group' => 'news_lg',
                ],
                250 => [
                    'path' => '2025/08/29/1c07b7c36b16b0eab6e9358ed9948126c49dfd5d.webp',
                    'key' => 'translation|en|0199b98b-c42a-7147-b395-2cbd60426d73',
                    'original_name' => 'card-feature-credit-cards-3-xs.webp',
                    'group' => 'news_xs',
                ],
                251 => [
                    'path' => '2025/08/29/4c8a6a59f243a0d9f8760f6fce0abf68622fa9ba.webp',
                    'key' => 'translation|ru|0199b99a-b80e-7159-a1c9-7b31757139c4',
                    'original_name' => 'card-blue-xxl.webp',
                    'group' => 'news_xxl',
                ],
                252 => [
                    'path' => '2025/08/29/42e2cce34092499fcc31f58e50c4e99ad4a59b74.webp',
                    'key' => 'translation|ru|0199b99a-b80e-7159-a1c9-7b31757139c4',
                    'original_name' => 'card-blue-lg.webp',
                    'group' => 'news_lg',
                ],
                253 => [
                    'path' => '2025/08/29/ab4c166348b052095da614519037e450ec0b092a.webp',
                    'key' => 'translation|ru|0199b99a-b80e-7159-a1c9-7b31757139c4',
                    'original_name' => 'card-blue-xs.webp',
                    'group' => 'news_xs',
                ],
                254 => [
                    'path' => '2025/08/29/fff969f25ab4925d82d09d175b83133624602079.webp',
                    'key' => 'translation|ru|0199b99a-b863-7016-9e1b-6730753e3a9c',
                    'original_name' => 'card-extra-mir-supreme-xxl.webp',
                    'group' => 'news_xxl',
                ],
                255 => [
                    'path' => '2025/08/29/d5271dc4a907b40fe095ccb76a7b72efa49fb84f.webp',
                    'key' => 'translation|ru|0199b99a-b863-7016-9e1b-6730753e3a9c',
                    'original_name' => 'card-extra-mir-supreme-lg.webp',
                    'group' => 'news_lg',
                ],
                256 => [
                    'path' => '2025/08/29/f0dd1ba57e6681ee06f3ec848b7c9dbd057ef9a9.webp',
                    'key' => 'translation|ru|0199b99a-b863-7016-9e1b-6730753e3a9c',
                    'original_name' => 'card-extra-mir-supreme-xs.webp',
                    'group' => 'news_xs',
                ],
                257 => [
                    'path' => '2025/08/29/e6c09995857a6d76cf7b6b8c07ba9d25f2ece82c.webp',
                    'key' => 'translation|ru|0199b99a-b8f6-73a6-a2ae-4d6eaa7e7be2',
                    'original_name' => 'card-debets-xxl.webp',
                    'group' => 'news_xxl',
                ],
                258 => [
                    'path' => '2025/08/29/228f3d01d8a05ad6370a81f5e646fe5508063e5a.webp',
                    'key' => 'translation|ru|0199b99a-b8f6-73a6-a2ae-4d6eaa7e7be2',
                    'original_name' => 'card-debets-lg.webp',
                    'group' => 'news_lg',
                ],
                259 => [
                    'path' => '2025/08/29/7fe665e8bf20bac761308f82ceeb727597a30e8d.webp',
                    'key' => 'translation|ru|0199b99a-b8f6-73a6-a2ae-4d6eaa7e7be2',
                    'original_name' => 'card-debets-xs.webp',
                    'group' => 'news_xs',
                ],
                260 => [
                    'path' => '2025/08/29/b505f70bc0f0915fddc586c7c6f07d5611a304ee.webp',
                    'key' => 'translation|ru|0199ba02-23a7-72e2-b004-ffc8e4b3acc3',
                    'original_name' => 'kvantum-xxl.webp',
                    'group' => 'news_xxl',
                ],
                261 => [
                    'path' => '2025/08/29/9445f517c822a7fe4ff5663fcd858a5488491d73.webp',
                    'key' => 'translation|ru|0199ba02-23a7-72e2-b004-ffc8e4b3acc3',
                    'original_name' => 'kvantum-lg.webp',
                    'group' => 'news_lg',
                ],
                262 => [
                    'path' => '2025/08/29/e53d81fff519f420cf5a9dfe6d57e54295702b45.webp',
                    'key' => 'translation|ru|0199ba02-23a7-72e2-b004-ffc8e4b3acc3',
                    'original_name' => 'kvantum-xs.webp',
                    'group' => 'news_xs',
                ],
                263 => [
                    'path' => '2025/08/29/f868951cf1a54bba402577f6e082a0c714ac8c60.webp',
                    'key' => 'translation|ru|0199ba02-23bf-70d4-9dd1-e52be8ce90bd',
                    'original_name' => 'liquid-investments-xxl.webp',
                    'group' => 'news_xxl',
                ],
                264 => [
                    'path' => '2025/08/29/7aa1635376d891dfc3831841589ff3596a69ce8c.webp',
                    'key' => 'translation|ru|0199ba02-23bf-70d4-9dd1-e52be8ce90bd',
                    'original_name' => 'liquid-investments-lg.webp',
                    'group' => 'news_lg',
                ],
                265 => [
                    'path' => '2025/08/29/085887d8e6f275115b28d0c96062e46f1835ff91.webp',
                    'key' => 'translation|ru|0199ba02-23bf-70d4-9dd1-e52be8ce90bd',
                    'original_name' => 'liquid-investments-xs.webp',
                    'group' => 'news_xs',
                ],
                266 => [
                    'path' => '2025/08/29/91cea9ed827703ba8cfb05e21cbf56bf632692c2.webp',
                    'key' => 'translation|ru|0199b99a-b8c3-722e-9dd1-979c6f30800b',
                    'original_name' => 'card-my-xxl.webp',
                    'group' => 'news_xxl',
                ],
                267 => [
                    'path' => '2025/08/29/22ace9f2fbcdfb29c6c1eda8104ec57e0c5ab49a.webp',
                    'key' => 'translation|ru|0199b99a-b8c3-722e-9dd1-979c6f30800b',
                    'original_name' => 'card-my-lg.webp',
                    'group' => 'news_lg',
                ],
                268 => [
                    'path' => '2025/08/29/527b700518e12e8eafb5a157112e0af5c0b8efb3.webp',
                    'key' => 'translation|ru|0199b99a-b8c3-722e-9dd1-979c6f30800b',
                    'original_name' => 'card-my-xs.webp',
                    'group' => 'news_xs',
                ],
                269 => [
                    'path' => '2025/08/29/14f7c7e69b6c93b88e7b38e6509f60c875d0d69d.webp',
                    'key' => 'translation|ru|0199ba02-23d4-73e7-a1f8-379da2c87da3',
                    'original_name' => 'balance-formula-xxl.webp',
                    'group' => 'news_xxl',
                ],
                270 => [
                    'path' => '2025/08/29/0f01a83c8af749514e023bbb60deeaf838fcaf3d.webp',
                    'key' => 'translation|ru|0199ba02-23d4-73e7-a1f8-379da2c87da3',
                    'original_name' => 'balance-formula-lg.webp',
                    'group' => 'news_lg',
                ],
                271 => [
                    'path' => '2025/08/29/e758f3407aa937ad722f3d0c1f0cafeaea6de794.webp',
                    'key' => 'translation|ru|0199ba02-23d4-73e7-a1f8-379da2c87da3',
                    'original_name' => 'balance-formula-xs.webp',
                    'group' => 'news_xs',
                ],
                272 => [
                    'path' => '2025/08/29/c96db873d7304fa41ce00eb2eb8ee144d47d7871.webp',
                    'key' => 'translation|ru|0199ba07-9b1b-7058-af9b-d7e09cfa0cc6',
                    'original_name' => 'tkbip-xxl.webp',
                    'group' => 'news_xxl',
                ],
                273 => [
                    'path' => '2025/08/29/154d4927e59e0c3c761c8a17a916d4af8b6b3162.webp',
                    'key' => 'translation|ru|0199ba07-9b1b-7058-af9b-d7e09cfa0cc6',
                    'original_name' => 'tkbip-lg.webp',
                    'group' => 'news_lg',
                ],
                274 => [
                    'path' => '2025/08/29/e02e9ba776798c293a5563c23d1a591b9eca001b.webp',
                    'key' => 'translation|ru|0199ba07-9b1b-7058-af9b-d7e09cfa0cc6',
                    'original_name' => 'tkbip-xs.webp',
                    'group' => 'news_xs',
                ],
                275 => [
                    'path' => '2025/08/29/a141c263f70a707c64543678b17074b797b1fb97.webp',
                    'key' => 'translation|ru|0199bdc3-936a-72f5-884f-5ad85967a2d9',
                    'original_name' => 'card-feature-2-lg.webp',
                    'group' => 'news_lg',
                ],
                276 => [
                    'path' => '2025/08/29/f23152c3c1fd84b62460f871539d0ea7dbf58324.webp',
                    'key' => 'translation|ru|0199bdc3-936a-72f5-884f-5ad85967a2d9',
                    'original_name' => 'card-feature-2-xs.webp',
                    'group' => 'news_xs',
                ],
                277 => [
                    'path' => '2025/08/29/6bbce0e40c51d115860c42e9720c0d90c8494686.webp',
                    'key' => 'translation|ru|0199bdc3-936a-72f5-884f-5ad85967a2d9',
                    'original_name' => 'card-feature-2-xxl.webp',
                    'group' => 'news_xxl',
                ],
                278 => [
                    'path' => '2025/08/29/65ce662d413a5ee5534ecf634c9866661be12c50.webp',
                    'key' => 'translation|ru|0199bdc3-938a-7123-a863-e1dad46d3358',
                    'original_name' => 'card-feature-3-lg.webp',
                    'group' => 'news_lg',
                ],
                279 => [
                    'path' => '2025/08/29/df186ecfe853093ded4ee34eefd0b71ba5b188d7.webp',
                    'key' => 'translation|ru|0199bdc3-938a-7123-a863-e1dad46d3358',
                    'original_name' => 'card-feature-3-xs.webp',
                    'group' => 'news_xs',
                ],
                280 => [
                    'path' => '2025/08/29/f9d8bad7682d4d056a74e7f7774acf5af65c50fc.webp',
                    'key' => 'translation|ru|0199bdc3-938a-7123-a863-e1dad46d3358',
                    'original_name' => 'card-feature-3-xxl.webp',
                    'group' => 'news_xxl',
                ],
                281 => [
                    'path' => '2025/08/29/4319c7fa401eeada64c250266cfbf1f1309bf30b.webp',
                    'key' => 'translation|ru|0199bdc3-93a1-72ab-bb8f-9d0bb2f54ec7',
                    'original_name' => 'card-feature-1-lg.webp',
                    'group' => 'news_lg',
                ],
                282 => [
                    'path' => '2025/08/29/9ad6b71d19bb44b3c7e9538ae22ba62f807b5b48.webp',
                    'key' => 'translation|ru|0199bdc3-93a1-72ab-bb8f-9d0bb2f54ec7',
                    'original_name' => 'card-feature-1-xs.webp',
                    'group' => 'news_xs',
                ],
                283 => [
                    'path' => '2025/08/29/8631aecea9c4ea700ea33dcd6f48f46a2aa71312.webp',
                    'key' => 'translation|ru|0199bdc3-93a1-72ab-bb8f-9d0bb2f54ec7',
                    'original_name' => 'card-feature-1-xxl.webp',
                    'group' => 'news_xxl',
                ],
                284 => [
                    'path' => '2025/08/29/022a8c370630b17700777203f389edb7435bdc93.webp',
                    'key' => 'translation|ru|0199bdc3-93df-731b-ad30-f5efaae7d02b',
                    'original_name' => 'card-info-image-1-lg.webp',
                    'group' => 'news_lg',
                ],
                285 => [
                    'path' => '2025/08/29/4506a454534f79d942a78fdbb5746c0d90cf209b.webp',
                    'key' => 'translation|ru|0199bdc3-93f2-70f9-b0b3-0eb5d8488734',
                    'original_name' => 'card-feature-4-lg.webp',
                    'group' => 'news_lg',
                ],
                286 => [
                    'path' => '2025/08/29/681a48e5ad7a397b6652de9f6bc0746e20c1f656.webp',
                    'key' => 'translation|ru|0199bdc3-9418-738d-93fb-cc2512dd82e8',
                    'original_name' => 'card-feature-6-lg.webp',
                    'group' => 'news_lg',
                ],
                287 => [
                    'path' => '2025/08/29/dcffd39f7e418f9b8eee9423845a31c6e8c5d4d0.webp',
                    'key' => 'translation|ru|0199bdc3-944e-7025-b97e-7ba4f996b0d7',
                    'original_name' => 'card-info-image-2-lg.webp',
                    'group' => 'news_lg',
                ],
                288 => [
                    'path' => '2025/08/29/6758d6d8f1cceacab9d722e4f5f161084336c65f.webp',
                    'key' => 'translation|ru|0199bdc3-9405-71b5-947b-3bb68a6721cc',
                    'original_name' => 'card-feature-5-lg.webp',
                    'group' => 'news_lg',
                ],
                289 => [
                    'path' => '2025/08/29/8517976d6fc4ef7a4cd2965ef429aef37573fe88.webp',
                    'key' => 'translation|ru|0199b99a-b8ae-71e1-a778-90f9375dd55e',
                    'original_name' => 'card-first-xxl.webp',
                    'group' => 'news_xxl',
                ],
                290 => [
                    'path' => '2025/08/29/64629781033141eca93634e4328f48c400ddf7e7.webp',
                    'key' => 'translation|ru|0199b99a-b8ae-71e1-a778-90f9375dd55e',
                    'original_name' => 'card-first-lg.webp',
                    'group' => 'news_lg',
                ],
                291 => [
                    'path' => '2025/08/29/8eaf0b0bfbf4fa28fef6c027df51991b6470f04d.webp',
                    'key' => 'translation|ru|0199b99a-b8ae-71e1-a778-90f9375dd55e',
                    'original_name' => 'card-first-xs.webp',
                    'group' => 'news_xs',
                ],
                292 => [
                    'path' => '2025/08/29/95ece6b350b4ba27e5429f5ca7ff2cad171bfa86.webp',
                    'key' => 'translation|ru|0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'original_name' => 'card-feature-mmb-insurance-xxl.webp',
                    'group' => 'news_xxl',
                ],
                293 => [
                    'path' => '2025/08/29/c2cc6d4a46cc1a20fd2624ffe62f72346fb2918d.webp',
                    'key' => 'translation|ru|0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'original_name' => 'card-feature-mmb-insurance-lg.webp',
                    'group' => 'news_lg',
                ],
                294 => [
                    'path' => '2025/08/29/519d98e7dc8502c1af0b754b54969bf8c88f89a6.webp',
                    'key' => 'translation|ru|0199b8ba-e710-72c7-bbb8-5b9f05533be0',
                    'original_name' => 'card-feature-mmb-insurance-xs.webp',
                    'group' => 'news_xs',
                ],
                295 => [
                    'path' => '2025/08/29/95ece6b350b4ba27e5429f5ca7ff2cad171bfa86.webp',
                    'key' => 'translation|ru|0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'original_name' => 'card-feature-mmb-insurance-xxl.webp',
                    'group' => 'news_xxl',
                ],
                296 => [
                    'path' => '2025/08/29/c2cc6d4a46cc1a20fd2624ffe62f72346fb2918d.webp',
                    'key' => 'translation|ru|0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'original_name' => 'card-feature-mmb-insurance-lg.webp',
                    'group' => 'news_lg',
                ],
                297 => [
                    'path' => '2025/08/29/519d98e7dc8502c1af0b754b54969bf8c88f89a6.webp',
                    'key' => 'translation|ru|0199b8bb-a0ce-7035-b26e-51baf8074e35',
                    'original_name' => 'card-feature-mmb-insurance-xs.webp',
                    'group' => 'news_xs',
                ],
                298 => [
                    'path' => '2025/08/29/12c1d94e83d3116b3dd6f4bbd722ff3c97cc127c.webp',
                    'key' => 'translation|ru|0199b962-c280-7391-a2e5-9818e5a06132',
                    'original_name' => 'reco-garant-xxl.webp',
                    'group' => 'news_xxl',
                ],
                299 => [
                    'path' => '2025/08/29/a991b3c4c046ef68be2ee1fcea804f8448385d6f.webp',
                    'key' => 'translation|ru|0199b962-c280-7391-a2e5-9818e5a06132',
                    'original_name' => 'reco-garant-lg.webp',
                    'group' => 'news_lg',
                ],
                300 => [
                    'path' => '2025/08/29/22f989fe85f7eeeb1ff8b76b49a50de53a363969.webp',
                    'key' => 'translation|ru|0199b962-c280-7391-a2e5-9818e5a06132',
                    'original_name' => 'reco-garant-xs.webp',
                    'group' => 'news_xs',
                ],
                301 => [
                    'path' => '2025/10/09/6b22b2b8e1d7fcf814b4d7d041fd8118e552bc37.png',
                    'key' => 'translation|ru|0199be87-781f-7091-96aa-be5b5dbfcd61',
                    'original_name' => '630х380 (1).png',
                    'group' => 'news_xxl',
                ],
                302 => [
                    'path' => '2025/10/09/6b22b2b8e1d7fcf814b4d7d041fd8118e552bc37.png',
                    'key' => 'translation|ru|0199be87-781f-7091-96aa-be5b5dbfcd61',
                    'original_name' => '630х380 (1).png',
                    'group' => 'news_lg',
                ],
                303 => [
                    'path' => '2025/10/09/6da5ef22958c9824c9b1e183d96f75ffeac67857.png',
                    'key' => 'translation|ru|0199be87-781f-7091-96aa-be5b5dbfcd61',
                    'original_name' => '422х380.png',
                    'group' => 'news_xs',
                ],
                304 => [
                    'path' => '2025/10/09/0a88129b93618efcdf22a6252e079779c661a8dc.png',
                    'key' => 'translation|ru|0199be8f-360e-7043-a61a-12b6030a57fa',
                    'original_name' => '630х380 (3).png',
                    'group' => 'news_xxl',
                ],
                305 => [
                    'path' => '2025/10/09/9060d44d98f1b6be47b50387fe2b4875ace29ed6.png',
                    'key' => 'translation|ru|0199be8f-360e-7043-a61a-12b6030a57fa',
                    'original_name' => '550х380 (1).png',
                    'group' => 'news_lg',
                ],
                306 => [
                    'path' => '2025/10/09/693594d7358b6672b9647e806a3b67b7ea2af8f2.png',
                    'key' => 'translation|ru|0199be8f-360e-7043-a61a-12b6030a57fa',
                    'original_name' => '422х380 (1).png',
                    'group' => 'news_xs',
                ],
                307 => [
                    'path' => '2025/10/09/6b22b2b8e1d7fcf814b4d7d041fd8118e552bc37.png',
                    'key' => 'translation|ru|0199c881-cef3-730e-8b3b-561ce02f3420',
                    'original_name' => '630х380 (1).png',
                    'group' => 'news_xxl',
                ],
                308 => [
                    'path' => '2025/10/09/6b22b2b8e1d7fcf814b4d7d041fd8118e552bc37.png',
                    'key' => 'translation|ru|0199c881-cef3-730e-8b3b-561ce02f3420',
                    'original_name' => '630х380 (1).png',
                    'group' => 'news_lg',
                ],
                309 => [
                    'path' => '2025/10/09/6da5ef22958c9824c9b1e183d96f75ffeac67857.png',
                    'key' => 'translation|ru|0199c881-cef3-730e-8b3b-561ce02f3420',
                    'original_name' => '422х380.png',
                    'group' => 'news_xs',
                ],
                310 => [
                    'path' => '2025/10/09/0a88129b93618efcdf22a6252e079779c661a8dc.png',
                    'key' => 'translation|ru|0199c881-cf0d-71fc-b904-0b0794610ffd',
                    'original_name' => '630х380 (3).png',
                    'group' => 'news_xxl',
                ],
                311 => [
                    'path' => '2025/10/09/9060d44d98f1b6be47b50387fe2b4875ace29ed6.png',
                    'key' => 'translation|ru|0199c881-cf0d-71fc-b904-0b0794610ffd',
                    'original_name' => '550х380 (1).png',
                    'group' => 'news_lg',
                ],
                312 => [
                    'path' => '2025/10/09/693594d7358b6672b9647e806a3b67b7ea2af8f2.png',
                    'key' => 'translation|ru|0199c881-cf0d-71fc-b904-0b0794610ffd',
                    'original_name' => '422х380 (1).png',
                    'group' => 'news_xs',
                ],
                313 => [
                    'path' => '2025/10/19/c3a4c129405649add2f0a58686c63923a11ec2ea.png',
                    'key' => 'translation|ru|0199f981-f0e1-718a-9656-573ab18b5ea9',
                    'original_name' => 'ДО-Заневская-площадь-2.png',
                    'group' => 'news_xxl',
                ],
                314 => [
                    'path' => '2025/10/19/c3a4c129405649add2f0a58686c63923a11ec2ea.png',
                    'key' => 'translation|ru|0199f981-f0e1-718a-9656-573ab18b5ea9',
                    'original_name' => 'ДО-Заневская-площадь-2.png',
                    'group' => 'news_lg',
                ],
                315 => [
                    'path' => '2025/10/19/c3a4c129405649add2f0a58686c63923a11ec2ea.png',
                    'key' => 'translation|ru|0199f981-f0e1-718a-9656-573ab18b5ea9',
                    'original_name' => 'ДО-Заневская-площадь-2.png',
                    'group' => 'news_xs',
                ],
                316 => [
                    'path' => '2025/08/29/7ac8580320e4212195cf54fd00e7551bd97a648a.webp',
                    'key' => 'translation|ru|0199b99a-b824-706a-b619-f98a351c1933',
                    'original_name' => 'card-gold-xxl.webp',
                    'group' => 'news_xxl',
                ],
                317 => [
                    'path' => '2025/08/29/20b1245213ec63bff615cf910f9f6d7513c54757.webp',
                    'key' => 'translation|ru|0199b99a-b824-706a-b619-f98a351c1933',
                    'original_name' => 'card-gold-lg.webp',
                    'group' => 'news_lg',
                ],
                318 => [
                    'path' => '2025/08/29/7de4c5ebcb581641d486f1fee5acf045419a9f1a.webp',
                    'key' => 'translation|ru|0199b99a-b824-706a-b619-f98a351c1933',
                    'original_name' => 'card-gold-xs.webp',
                    'group' => 'news_xs',
                ],
            ],
        ];
    }
};
