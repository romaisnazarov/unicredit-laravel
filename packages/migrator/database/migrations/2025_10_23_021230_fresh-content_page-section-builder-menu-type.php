<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageSectionBuilderMenuMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageSectionBuilderMenuMigration::class)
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
                    'page_section_builder_id' => '9df99264-952f-45a3-97e7-43c13178e16f',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                1 => [
                    'page_section_builder_id' => '9df99264-952f-45a3-97e7-43c13178e16f',
                    'menu_type_id' => '9e11a561-c237-495c-82b0-c0fb38b6529a',
                    'position' => 1,
                ],
                2 => [
                    'page_section_builder_id' => '9df99264-952f-45a3-97e7-43c13178e16f',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'position' => 2,
                ],
                3 => [
                    'page_section_builder_id' => '9df99264-952f-45a3-97e7-43c13178e16f',
                    'menu_type_id' => '9e11a595-b342-40af-91e5-11df00c5a007',
                    'position' => 3,
                ],
                4 => [
                    'page_section_builder_id' => '9df99264-952f-45a3-97e7-43c13178e16f',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                5 => [
                    'page_section_builder_id' => '9e1f7455-8221-41bb-adce-bea40c2a54a6',
                    'menu_type_id' => '9e21706a-4e44-48cd-abfe-8870ff3285d0',
                    'position' => 1,
                ],
                6 => [
                    'page_section_builder_id' => '9e2184f8-e98d-4e19-a56b-67841c4a1da3',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'position' => 1,
                ],
                7 => [
                    'page_section_builder_id' => '9df99c2b-a693-427c-b336-539fc87eb883',
                    'menu_type_id' => '9e15149c-a5c8-4032-beaa-019b103c01b5',
                    'position' => 1,
                ],
                8 => [
                    'page_section_builder_id' => '9e77deaf-98c7-44e1-aa5f-d183ecfc7622',
                    'menu_type_id' => '9e77dfa6-0acd-4b19-8809-6c1ea55ed26f',
                    'position' => 1,
                ],
                9 => [
                    'page_section_builder_id' => '0199b942-fb87-7036-b865-97d036e2a3c1',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                10 => [
                    'page_section_builder_id' => '0199be41-028a-73c7-bee2-1067eddfa1c5',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                11 => [
                    'page_section_builder_id' => '0199be41-028a-73c7-bee2-1067eddfa1c5',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'position' => 2,
                ],
                12 => [
                    'page_section_builder_id' => '0199be41-028a-73c7-bee2-1067eddfa1c5',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                13 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                14 => [
                    'page_section_builder_id' => '0197c78d-596e-7388-9435-120eb887c988',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                15 => [
                    'page_section_builder_id' => '0197c78d-596e-7388-9435-120eb887c988',
                    'menu_type_id' => '0197c83a-a202-7139-9900-0118b417a0f7',
                    'position' => 2,
                ],
                16 => [
                    'page_section_builder_id' => '0197c78d-596e-7388-9435-120eb887c988',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                17 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '0198dd1a-6193-705f-8346-2d9a5b65419b',
                    'position' => 1,
                ],
                18 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '0198dd1a-ab92-72a7-935e-10420d89bda7',
                    'position' => 2,
                ],
                19 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '0198dd1b-0cb0-72ca-8ffe-3edfe04f5034',
                    'position' => 3,
                ],
                20 => [
                    'page_section_builder_id' => '0199be41-02e4-7201-9bbd-cea1fc34e8dc',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                21 => [
                    'page_section_builder_id' => '0199be41-044e-71b4-8738-d938d093fb04',
                    'menu_type_id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'position' => 1,
                ],
                22 => [
                    'page_section_builder_id' => '0199c2cb-647b-7260-9549-a8600d58ae64',
                    'menu_type_id' => '9e21706a-4e44-48cd-abfe-8870ff3285d0',
                    'position' => 1,
                ],
                23 => [
                    'page_section_builder_id' => '0199c2cb-662e-7170-8377-5e31a01bce3c',
                    'menu_type_id' => '9e239a5b-ec32-41f1-84f6-4aaf426391e7',
                    'position' => 2,
                ],
                24 => [
                    'page_section_builder_id' => '0199c2cb-662e-7170-8377-5e31a01bce3c',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                25 => [
                    'page_section_builder_id' => '0199c2cb-662e-7170-8377-5e31a01bce3c',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                26 => [
                    'page_section_builder_id' => '0199c2cb-667e-719e-9ed8-fd67542c34ae',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                27 => [
                    'page_section_builder_id' => '0199c2cb-667e-719e-9ed8-fd67542c34ae',
                    'menu_type_id' => '0197d07c-512b-72f0-ab0b-574c3cba51fc',
                    'position' => 1,
                ],
                28 => [
                    'page_section_builder_id' => '0199c2cb-667e-719e-9ed8-fd67542c34ae',
                    'menu_type_id' => '0197d07c-8a05-73f8-b130-c03175e26a6a',
                    'position' => 2,
                ],
                29 => [
                    'page_section_builder_id' => '0199c2cb-667e-719e-9ed8-fd67542c34ae',
                    'menu_type_id' => '0197d07c-6c80-7304-8df2-3833fcdef16b',
                    'position' => 3,
                ],
                30 => [
                    'page_section_builder_id' => '0199c2cb-667e-719e-9ed8-fd67542c34ae',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                31 => [
                    'page_section_builder_id' => '0199c2cb-670d-73cc-a08f-998e8e7c2490',
                    'menu_type_id' => '9e218b03-5d58-416e-9128-6bbe5e587ed2',
                    'position' => 1,
                ],
                32 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '0199fc94-24ed-72dd-972e-49396ddbbee3',
                    'position' => 4,
                ],
                33 => [
                    'page_section_builder_id' => '0199bd9f-f38e-7304-b075-5a109b6b7a43',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                34 => [
                    'page_section_builder_id' => '0199bd9f-f38e-7304-b075-5a109b6b7a43',
                    'menu_type_id' => '9e116992-42e9-4f75-895c-05600468cff6',
                    'position' => 2,
                ],
                35 => [
                    'page_section_builder_id' => '0199bd9f-f38e-7304-b075-5a109b6b7a43',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                36 => [
                    'page_section_builder_id' => '0199bd9f-f74d-71e7-a62e-b1d4fc3624b5',
                    'menu_type_id' => '9e15149c-a5c8-4032-beaa-019b103c01b5',
                    'position' => 1,
                ],
                37 => [
                    'page_section_builder_id' => '0199bd9f-f785-7256-97db-28591f82e531',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                38 => [
                    'page_section_builder_id' => '0199bd9f-f785-7256-97db-28591f82e531',
                    'menu_type_id' => '9e11a561-c237-495c-82b0-c0fb38b6529a',
                    'position' => 1,
                ],
                39 => [
                    'page_section_builder_id' => '0199bd9f-f785-7256-97db-28591f82e531',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'position' => 2,
                ],
                40 => [
                    'page_section_builder_id' => '0199bd9f-f785-7256-97db-28591f82e531',
                    'menu_type_id' => '9e11a595-b342-40af-91e5-11df00c5a007',
                    'position' => 3,
                ],
                41 => [
                    'page_section_builder_id' => '0199bd9f-f785-7256-97db-28591f82e531',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                42 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                43 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '0197cbb6-2092-73dd-8703-fe6d17dcc3ab',
                    'position' => 1,
                ],
                44 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '0197cbb6-659c-7065-b3e4-036eec2f7ca4',
                    'position' => 2,
                ],
                45 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '0197cbb6-3ecc-709d-b5a4-99ea93b6f632',
                    'position' => 3,
                ],
                46 => [
                    'page_section_builder_id' => '0197c78d-7145-7127-8aae-25f5c178f73f',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                47 => [
                    'page_section_builder_id' => '0199b94c-a18f-734f-afcd-ae681aec57b1',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                48 => [
                    'page_section_builder_id' => '0199b94c-a18f-734f-afcd-ae681aec57b1',
                    'menu_type_id' => '9e116992-42e9-4f75-895c-05600468cff6',
                    'position' => 2,
                ],
                49 => [
                    'page_section_builder_id' => '0199b94c-a18f-734f-afcd-ae681aec57b1',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                50 => [
                    'page_section_builder_id' => '0199b94c-a4dc-72a3-a27b-be3d80b44799',
                    'menu_type_id' => '9e15149c-a5c8-4032-beaa-019b103c01b5',
                    'position' => 1,
                ],
                51 => [
                    'page_section_builder_id' => '0199b94c-a516-7191-a544-c4b1f4bdb127',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                52 => [
                    'page_section_builder_id' => '0199b94c-a516-7191-a544-c4b1f4bdb127',
                    'menu_type_id' => '9e11a561-c237-495c-82b0-c0fb38b6529a',
                    'position' => 1,
                ],
                53 => [
                    'page_section_builder_id' => '0199b94c-a516-7191-a544-c4b1f4bdb127',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'position' => 2,
                ],
                54 => [
                    'page_section_builder_id' => '0199b94c-a516-7191-a544-c4b1f4bdb127',
                    'menu_type_id' => '9e11a595-b342-40af-91e5-11df00c5a007',
                    'position' => 3,
                ],
                55 => [
                    'page_section_builder_id' => '0199b94c-a516-7191-a544-c4b1f4bdb127',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                56 => [
                    'page_section_builder_id' => '0199c2e4-532b-72d1-a13f-bd2ecca01b4c',
                    'menu_type_id' => '9e77dfa6-0acd-4b19-8809-6c1ea55ed26f',
                    'position' => 1,
                ],
                57 => [
                    'page_section_builder_id' => '019812e1-ee08-718d-88bb-6b953f1f0b6c',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                58 => [
                    'page_section_builder_id' => '019812e1-ee08-718d-88bb-6b953f1f0b6c',
                    'menu_type_id' => '0198137f-bf03-72e5-a524-79d82314aa0b',
                    'position' => 2,
                ],
                59 => [
                    'page_section_builder_id' => '019812e1-ee08-718d-88bb-6b953f1f0b6c',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                60 => [
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                61 => [
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '019812d1-44eb-7157-8733-8b17b2350719',
                    'position' => 1,
                ],
                62 => [
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '019812d1-9477-73db-b7a8-d2fcab223f72',
                    'position' => 2,
                ],
                63 => [
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '019812d1-6dc1-700b-b5d5-bff907f9eedb',
                    'position' => 3,
                ],
                64 => [
                    'page_section_builder_id' => '019812cc-d22e-7358-b688-2c552eaa9bbe',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                65 => [
                    'page_section_builder_id' => '01981300-8434-70e8-bdbf-d6a173fd3852',
                    'menu_type_id' => '01981319-6f61-714d-82ed-073bbaa74838',
                    'position' => 1,
                ],
                66 => [
                    'page_section_builder_id' => '01985640-c8fd-71a1-9647-f1cb936327fc',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                67 => [
                    'page_section_builder_id' => '01985640-c8fd-71a1-9647-f1cb936327fc',
                    'menu_type_id' => '01985641-7859-72fa-9145-4af4d75e213a',
                    'position' => 2,
                ],
                68 => [
                    'page_section_builder_id' => '01985640-c8fd-71a1-9647-f1cb936327fc',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                69 => [
                    'page_section_builder_id' => '01980cca-18f8-712a-ba70-7aecb595c6ec',
                    'menu_type_id' => '0198a300-6e7b-72bc-8465-2186862921e2',
                    'position' => 1,
                ],
                70 => [
                    'page_section_builder_id' => '0198dcb0-2cb2-73d6-967e-98502f816e82',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                71 => [
                    'page_section_builder_id' => '0198dcb0-2cb2-73d6-967e-98502f816e82',
                    'menu_type_id' => '0198dcb2-4910-7111-8fa4-fb5d32e7105a',
                    'position' => 2,
                ],
                72 => [
                    'page_section_builder_id' => '0198dcb0-2cb2-73d6-967e-98502f816e82',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                73 => [
                    'page_section_builder_id' => '0198dcb0-4181-7168-af85-34d1d6220555',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                74 => [
                    'page_section_builder_id' => '0198dcb0-4181-7168-af85-34d1d6220555',
                    'menu_type_id' => '0198dd1a-6193-705f-8346-2d9a5b65419b',
                    'position' => 1,
                ],
                75 => [
                    'page_section_builder_id' => '0198dcb0-4181-7168-af85-34d1d6220555',
                    'menu_type_id' => '0198dd1a-ab92-72a7-935e-10420d89bda7',
                    'position' => 2,
                ],
                76 => [
                    'page_section_builder_id' => '0198dcb0-4181-7168-af85-34d1d6220555',
                    'menu_type_id' => '0198dd1b-0cb0-72ca-8ffe-3edfe04f5034',
                    'position' => 3,
                ],
                77 => [
                    'page_section_builder_id' => '0198dcb0-4181-7168-af85-34d1d6220555',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                78 => [
                    'page_section_builder_id' => '0198e67e-0727-71d2-8a5d-221691cc024e',
                    'menu_type_id' => '0198e683-41f9-7147-b392-0dfdf759ff78',
                    'position' => 1,
                ],
                79 => [
                    'page_section_builder_id' => '0198eabd-f1fb-7093-9d88-2ec6912c4588',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                80 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                81 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '01985667-6d1d-7216-8fda-0a723789c84a',
                    'position' => 1,
                ],
                82 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '0198566c-3eb2-73c3-b009-dc6121682890',
                    'position' => 2,
                ],
                83 => [
                    'page_section_builder_id' => '01985640-d773-701a-bf40-beb9607fd0cd',
                    'menu_type_id' => '0198566f-1cca-708e-afdc-ea83fb8a9595',
                    'position' => 3,
                ],
                84 => [
                    'page_section_builder_id' => '01996c0f-fc91-722e-b39c-41157c76f69c',
                    'menu_type_id' => '9e239a5b-ec32-41f1-84f6-4aaf426391e7',
                    'position' => 2,
                ],
                85 => [
                    'page_section_builder_id' => '01996c0f-fc91-722e-b39c-41157c76f69c',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                86 => [
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                87 => [
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '0197d07c-512b-72f0-ab0b-574c3cba51fc',
                    'position' => 1,
                ],
                88 => [
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '0197d07c-8a05-73f8-b130-c03175e26a6a',
                    'position' => 2,
                ],
                89 => [
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '0197d07c-6c80-7304-8df2-3833fcdef16b',
                    'position' => 3,
                ],
                90 => [
                    'page_section_builder_id' => '01996c10-098e-73c4-a54d-d3e306e33e91',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                91 => [
                    'page_section_builder_id' => '9df9925c-8df1-4574-9f9f-c061b6ce5766',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                92 => [
                    'page_section_builder_id' => '9df9925c-8df1-4574-9f9f-c061b6ce5766',
                    'menu_type_id' => '9e116992-42e9-4f75-895c-05600468cff6',
                    'position' => 2,
                ],
                93 => [
                    'page_section_builder_id' => '9df9925c-8df1-4574-9f9f-c061b6ce5766',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                94 => [
                    'page_section_builder_id' => '01985a2c-5dbb-7348-9afd-c256560ac0d4',
                    'menu_type_id' => '01985a2e-0f0c-7238-8f5c-5f657ebadc8c',
                    'position' => 1,
                ],
                95 => [
                    'page_section_builder_id' => '01995edd-4f91-709a-a4ce-821efa27f933',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
                96 => [
                    'page_section_builder_id' => '01995edd-4f91-709a-a4ce-821efa27f933',
                    'menu_type_id' => '9e116992-42e9-4f75-895c-05600468cff6',
                    'position' => 2,
                ],
                97 => [
                    'page_section_builder_id' => '01995edd-4f91-709a-a4ce-821efa27f933',
                    'menu_type_id' => '9e1169ac-3c14-497c-abdb-0bdf8ef93446',
                    'position' => 3,
                ],
                98 => [
                    'page_section_builder_id' => '01995edd-8b39-71d7-80c4-f9781529c705',
                    'menu_type_id' => '9e11a54a-2d9c-48b6-a49a-0f2316e7f050',
                    'position' => 5,
                ],
                99 => [
                    'page_section_builder_id' => '01995edd-8b39-71d7-80c4-f9781529c705',
                    'menu_type_id' => '9e11a561-c237-495c-82b0-c0fb38b6529a',
                    'position' => 1,
                ],
                100 => [
                    'page_section_builder_id' => '01995edd-8b39-71d7-80c4-f9781529c705',
                    'menu_type_id' => '9e11a582-0bd0-44b0-acf8-91f4e5bb8317',
                    'position' => 2,
                ],
                101 => [
                    'page_section_builder_id' => '01995edd-8b39-71d7-80c4-f9781529c705',
                    'menu_type_id' => '9e11a595-b342-40af-91e5-11df00c5a007',
                    'position' => 3,
                ],
                102 => [
                    'page_section_builder_id' => '01995edd-8b39-71d7-80c4-f9781529c705',
                    'menu_type_id' => '9e11a5a6-3371-4197-a51c-92fbe57790e7',
                    'position' => 4,
                ],
                103 => [
                    'page_section_builder_id' => '01996c0f-fc91-722e-b39c-41157c76f69c',
                    'menu_type_id' => '9e11697d-1d35-46ff-9cf1-abda48d81055',
                    'position' => 1,
                ],
            ],
        ];
    }
};
