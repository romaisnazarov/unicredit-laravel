<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderBenefitMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderBenefitMigration::class)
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
                    'page_section_builder_id' => '9e2fc5e8-6d3b-4f40-8673-685afbc17e20',
                    'benefit_id' => '9e2fadb5-e916-4ff8-a12d-e86c2df40047',
                ],
                1 => [
                    'page_section_builder_id' => '9e31a7ae-39cf-463c-91c1-e009252e0463',
                    'benefit_id' => '9e31ab29-0dc3-4e0a-af91-59a6546bc9fc',
                ],
                2 => [
                    'page_section_builder_id' => '9e3d879b-0cef-4840-81f8-8499d20b9967',
                    'benefit_id' => '9e3d8684-ce20-4783-959d-55aa7f94acf3',
                ],
                3 => [
                    'page_section_builder_id' => '9e3dcf81-7194-41ac-bbc8-9b90f7c633b6',
                    'benefit_id' => '9e3dd07c-fbd3-4528-b063-d0febf123b2f',
                ],
                4 => [
                    'page_section_builder_id' => '9e3db362-b27c-4576-9ae2-5ab8d39cc0d3',
                    'benefit_id' => '9e3db77f-f840-4a0f-b786-00846848b281',
                ],
                5 => [
                    'page_section_builder_id' => '9e435203-608c-47f6-b461-990a385e434d',
                    'benefit_id' => '9e43545b-5f37-464e-9b15-a10e5d967714',
                ],
                6 => [
                    'page_section_builder_id' => '9e437430-3d36-40d2-8d73-9445b5ad8a88',
                    'benefit_id' => '9e436e33-6c66-4135-8b24-a9c0848c9eba',
                ],
                7 => [
                    'page_section_builder_id' => '9e2166a3-6c56-4dd0-b4e6-3da602bb24d1',
                    'benefit_id' => '9e43994a-4988-4798-8e8c-4afa69a04ef1',
                ],
                8 => [
                    'page_section_builder_id' => '9e4be4f8-f152-4918-b531-4d1ff856470f',
                    'benefit_id' => '9e4be5fb-fff3-41ca-8e49-41efbbfee8d1',
                ],
                9 => [
                    'page_section_builder_id' => '9e4bcdc4-ed4d-46a2-820f-58fa059bc053',
                    'benefit_id' => '9e4bbe87-7020-47f9-8a47-0dda2e9e3493',
                ],
                10 => [
                    'page_section_builder_id' => '9e4ddc0e-a983-4203-8540-58afc9e96201',
                    'benefit_id' => '9e4ddcba-1dc6-48a1-96e6-feb42fa2b2e7',
                ],
                11 => [
                    'page_section_builder_id' => '9e4fe0be-2a00-4233-ae01-02c88ec68e98',
                    'benefit_id' => '9e4ff826-a8c5-41df-8946-98dcb063b8f1',
                ],
                12 => [
                    'page_section_builder_id' => '9e521336-b720-46d0-b37f-8280d555db59',
                    'benefit_id' => '9e5213db-0b8c-4203-ab17-d8a10fff2cf4',
                ],
                13 => [
                    'page_section_builder_id' => '9e596b06-d0b2-428a-a708-01a4937a09ce',
                    'benefit_id' => '9e596ed1-543b-44fd-8d58-285ae198f0b5',
                ],
                14 => [
                    'page_section_builder_id' => '9e59f339-3af0-4f9e-bf40-1b04913e1868',
                    'benefit_id' => '9e59f56a-ebe9-429d-96db-12ad6b144705',
                ],
                15 => [
                    'page_section_builder_id' => '9e5d91ce-1b85-4b5d-8cfe-25198a087655',
                    'benefit_id' => '9e5d94d7-3fce-4962-a454-e3e64b39cfec',
                ],
                16 => [
                    'page_section_builder_id' => '01961034-efb2-7115-8910-41771cdebed1',
                    'benefit_id' => '01961032-a09f-7210-931d-85b59868d71e',
                ],
                17 => [
                    'page_section_builder_id' => '019614a0-87c0-73c4-a584-4f2b8fb5ff19',
                    'benefit_id' => '019614ab-74db-73d3-9ca6-f44aa715e52f',
                ],
                18 => [
                    'page_section_builder_id' => '019633b0-b9e4-72d1-b226-172473a32441',
                    'benefit_id' => '019633af-c3d7-7191-aff6-6aadf368bc0b',
                ],
                19 => [
                    'page_section_builder_id' => '0196345f-4e7f-7047-8c27-60e86b667b14',
                    'benefit_id' => '01963460-148b-7389-8c0c-effef7cba2ba',
                ],
                20 => [
                    'page_section_builder_id' => '0197c87a-507c-70ba-8cda-c4e4c63dee8b',
                    'benefit_id' => '0197c882-5a36-724e-ab9d-80acb9e8f3be',
                ],
                21 => [
                    'page_section_builder_id' => '01980a86-cbc2-717e-87c2-414b7e9fa057',
                    'benefit_id' => '01980a86-859a-7215-950f-8e8a551ebec8',
                ],
                22 => [
                    'page_section_builder_id' => '0198134c-1a91-7112-a1cd-bf1fac468ade',
                    'benefit_id' => '019812a2-14a8-736f-b8e0-d9ea821b3db7',
                ],
                23 => [
                    'page_section_builder_id' => '0198173f-020d-727e-a999-e77c672809e3',
                    'benefit_id' => '0198173f-bd70-7209-9577-20ca6d06f4ab',
                ],
                24 => [
                    'page_section_builder_id' => '01989930-edcd-72ba-9765-4467d813b1ad',
                    'benefit_id' => '01989932-eea6-73b4-9e37-b6b77c633cee',
                ],
                25 => [
                    'page_section_builder_id' => '0198a821-8406-7274-bb66-c3a135633896',
                    'benefit_id' => '0198a824-f728-71d0-8f75-3bd799ad2476',
                ],
                26 => [
                    'page_section_builder_id' => '0198bbfc-f29a-7345-bf6b-5c60538611e7',
                    'benefit_id' => '0198bbff-bb20-70ae-bcd5-5e7a9823f097',
                ],
                27 => [
                    'page_section_builder_id' => '0198bc36-335e-7399-a37b-7b2612756151',
                    'benefit_id' => '0198bc39-a9fb-7212-8721-6ae2affe425f',
                ],
                28 => [
                    'page_section_builder_id' => '0198bc9c-9652-7074-a1ed-9ebb9e232b8c',
                    'benefit_id' => '0198bca0-1d31-7242-bf97-b3e87982784e',
                ],
                29 => [
                    'page_section_builder_id' => '0198bce0-4f55-709e-9da5-9e0fd0296914',
                    'benefit_id' => '0198bce3-3d6c-705d-b151-e5f4fd05e528',
                ],
                30 => [
                    'page_section_builder_id' => '01994d8f-ea78-70e1-8d6b-edf3d8e57b9e',
                    'benefit_id' => '01994d6e-5b97-7005-9800-9edaa436cc47',
                ],
                31 => [
                    'page_section_builder_id' => '01993d03-3dcf-7189-abb9-d53cd9f16977',
                    'benefit_id' => '01993d07-a491-72a0-ade2-b422ec15579e',
                ],
                32 => [
                    'page_section_builder_id' => '01997731-7123-72cd-aed6-a25f1e50b398',
                    'benefit_id' => '01997709-0e67-7221-b0ef-fd945f2207c5',
                ],
                33 => [
                    'page_section_builder_id' => '9e240345-b878-40bd-b700-2f4d2e92390f',
                    'benefit_id' => '9e359023-c1d8-40bc-8eb7-e73eb877a239',
                ],
                34 => [
                    'page_section_builder_id' => '01997b86-16c3-7345-b9ea-1851c6d1729a',
                    'benefit_id' => '01997b8a-74a6-7036-bde7-c3dec6911a9d',
                ],
                35 => [
                    'page_section_builder_id' => '0198c1e3-393d-7164-b6bd-be3b51b6dd59',
                    'benefit_id' => '0198c1e4-b040-726b-9e14-72299d7418f8',
                ],
                36 => [
                    'page_section_builder_id' => '9e41689d-8412-4ab9-b9bd-54b2f4313abf',
                    'benefit_id' => '9e416549-90af-4706-874b-4b172a66a794',
                ],
                37 => [
                    'page_section_builder_id' => '0199a518-1868-7397-b701-346fb110b3ff',
                    'benefit_id' => '0199a518-1883-7210-8dc6-03f9fb28f1fe',
                ],
                38 => [
                    'page_section_builder_id' => '0199a51a-ff90-7033-adf6-535dc11e0f96',
                    'benefit_id' => '0199a51a-fff4-72ab-9f9b-4f733b6cc187',
                ],
                39 => [
                    'page_section_builder_id' => '9e3361a4-fce3-4d03-848f-b78ba53b3ac0',
                    'benefit_id' => '9e33649c-5be4-4a4f-a016-152d1bba0ea7',
                ],
                40 => [
                    'page_section_builder_id' => '9e33aaa1-2fbe-4621-9bb6-230f121b7797',
                    'benefit_id' => '9e33ab3d-5e99-4473-aa87-30b35a645237',
                ],
                41 => [
                    'page_section_builder_id' => '0199b913-0a9c-7334-a8fd-0e0a1b709b0c',
                    'benefit_id' => '0199b913-0ab8-722c-9ad0-7c37d14e8183',
                ],
                42 => [
                    'page_section_builder_id' => '0199b95a-5425-728b-af5f-2deaf6443a98',
                    'benefit_id' => '0199b95a-543f-71c3-9470-543b349f445e',
                ],
                43 => [
                    'page_section_builder_id' => '0199b960-b489-7296-a6e4-08deeaa7c4bc',
                    'benefit_id' => '0199b960-b4a7-7124-8c25-c0eceb0acec0',
                ],
                44 => [
                    'page_section_builder_id' => '0199b962-c365-7172-be1c-180a3f2c2dac',
                    'benefit_id' => '0199b962-c381-73a5-9179-59dd02c8d415',
                ],
                45 => [
                    'page_section_builder_id' => '0199b96f-cb39-7172-9fe6-9a62eb08e9bb',
                    'benefit_id' => '0199b96f-cb57-71e3-8c4d-d1551a6a7a9f',
                ],
                46 => [
                    'page_section_builder_id' => '0199b96f-cbcc-73ce-86ad-121d6bde5aa8',
                    'benefit_id' => '0199b96f-cc3f-70b3-8afc-f52ae58a65e0',
                ],
                47 => [
                    'page_section_builder_id' => '0199b977-2a08-7088-aee4-a0d1a84dd9c4',
                    'benefit_id' => '0199b977-2a31-7128-84d8-fd0febcb2e12',
                ],
                48 => [
                    'page_section_builder_id' => '0199b982-a038-71e9-b647-b38a2958e76f',
                    'benefit_id' => '0199b982-a053-7219-87a9-ae99178986c1',
                ],
                49 => [
                    'page_section_builder_id' => '0199b982-a078-73e4-afa4-8763cf2b7938',
                    'benefit_id' => '0199b982-a094-7106-a2af-7a92fa151531',
                ],
                50 => [
                    'page_section_builder_id' => '0199b98b-c463-720a-ac27-749d43bd3349',
                    'benefit_id' => '0199b98b-c48c-7281-8330-29718002bd65',
                ],
                51 => [
                    'page_section_builder_id' => '0199b99f-f9de-7286-afab-5826a4833bb0',
                    'benefit_id' => '0199b99f-fa33-71d9-8717-1fbc444cd30e',
                ],
                52 => [
                    'page_section_builder_id' => '0199ba07-9b81-70ad-b212-fbccf6b1a063',
                    'benefit_id' => '0199ba07-9beb-73ec-aafe-172998344c45',
                ],
                53 => [
                    'page_section_builder_id' => '0199b9b5-2c73-7076-b5a8-c200a25a528b',
                    'benefit_id' => '0199b9b3-d6bd-7161-b678-4f2d5e676b9e',
                ],
                54 => [
                    'page_section_builder_id' => '0199bdc3-9660-73a3-af63-8a1c892bf965',
                    'benefit_id' => '0199bdc3-96ac-7228-94f4-fdf0b16263ba',
                ],
                55 => [
                    'page_section_builder_id' => '0199bdd1-07e0-72c1-94a4-ce7e6adff64c',
                    'benefit_id' => '0199bdd1-082e-732c-b966-3c1f35d8bff6',
                ],
                56 => [
                    'page_section_builder_id' => '0199bdd1-84ed-73c0-bc4a-18ab4c39d94e',
                    'benefit_id' => '0199bdd1-8549-724e-8f13-06b884f52214',
                ],
                57 => [
                    'page_section_builder_id' => '0199bdd2-7d00-7300-9dec-18c67061029b',
                    'benefit_id' => '0199bdd2-7d58-73a7-9c89-992b81cc2f92',
                ],
                58 => [
                    'page_section_builder_id' => '0199bdd3-48a0-7043-9344-8c844412275e',
                    'benefit_id' => '0199bdd3-4929-72e3-9f9d-b2473e0a681d',
                ],
                59 => [
                    'page_section_builder_id' => '0199bdd3-7ab8-733c-a36d-6d7fa4b76461',
                    'benefit_id' => '0199bdd3-7b0e-722c-b5e1-905a36449915',
                ],
                60 => [
                    'page_section_builder_id' => '0199bdd4-e46b-7020-9e2d-fd8698621263',
                    'benefit_id' => '0199bdd4-e4ca-70ad-9d47-dce42590b561',
                ],
                61 => [
                    'page_section_builder_id' => '0199be51-3957-72c7-be5d-4467df8f6052',
                    'benefit_id' => '0199be51-3983-709d-8feb-5d4eec5c20af',
                ],
                62 => [
                    'page_section_builder_id' => '0199c2cb-6543-73ae-acf6-2bc55a36d271',
                    'benefit_id' => '0199c2cb-65ce-70dd-8b77-014eb51eec33',
                ],
                63 => [
                    'page_section_builder_id' => '0199c2d4-2802-71ba-b17a-7c3e055a7213',
                    'benefit_id' => '0199c2d4-2826-7300-94bd-3096e9317e11',
                ],
                64 => [
                    'page_section_builder_id' => '0199c2de-c5d6-7203-912d-0a65dc7070f2',
                    'benefit_id' => '0199c2de-c608-7309-a552-732322735bf8',
                ],
                65 => [
                    'page_section_builder_id' => '0199c363-9307-712c-92eb-dcf25fb1eae4',
                    'benefit_id' => '0199c363-9327-709e-b677-34dcd16fc7aa',
                ],
                66 => [
                    'page_section_builder_id' => '0197c9f5-fe91-72b8-938a-0d80d60e673b',
                    'benefit_id' => '0197ca0d-57cd-7258-8003-6b80c1008c4e',
                ],
                67 => [
                    'page_section_builder_id' => '0198998a-7a7a-70e2-903a-b02096d475a1',
                    'benefit_id' => '0198998e-7d97-73e3-8077-9b23daafc7b5',
                ],
                68 => [
                    'page_section_builder_id' => '0199c2d5-36e2-702b-93bc-846c766efbef',
                    'benefit_id' => '0199c2d5-3706-72e1-b0bb-e0b5f545c573',
                ],
                69 => [
                    'page_section_builder_id' => '0199bdc5-6c7c-7121-b2e4-bd961e0a2eb7',
                    'benefit_id' => '0199bdc5-6c96-7271-af1f-dfc0a8d8e49e',
                ],
            ],
        ];
    }
};
