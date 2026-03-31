<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderInformationMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderInformationMigration::class)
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
                    'page_section_builder_id' => '9e3552eb-ce71-4f57-b5cd-099db03e8454',
                    'information_id' => '9e334ab0-28f6-4faf-8044-ec8280172073',
                ],
                1 => [
                    'page_section_builder_id' => '9e3bc77a-5a04-4cc6-80d9-bb6880101a9b',
                    'information_id' => '9e3bca53-8d46-4f48-939d-c816d5d49afb',
                ],
                2 => [
                    'page_section_builder_id' => '9e3db2e4-da8d-4dd5-9228-0409d257153f',
                    'information_id' => '9e3daed3-ad11-4cb7-994d-761558b14c2c',
                ],
                3 => [
                    'page_section_builder_id' => '9e3dd164-131f-46c9-be7b-c63bdcac44b4',
                    'information_id' => '9e3f7c30-e0e6-4c40-a605-7e74e2d1ec9a',
                ],
                4 => [
                    'page_section_builder_id' => '9e417319-d3fa-4968-bb25-f4ece40e0486',
                    'information_id' => '9e416edb-cc08-484c-942d-cdd86ab871e5',
                ],
                5 => [
                    'page_section_builder_id' => '9e43820c-6dea-447d-921e-8e9241e33e65',
                    'information_id' => '9e43812a-abb8-4a71-873f-fbbe0de9644f',
                ],
                6 => [
                    'page_section_builder_id' => '9e49cd98-81f8-4b2d-99bc-8d166993abc4',
                    'information_id' => '9e49c658-0fa8-4eb0-b800-b3ddb17426e1',
                ],
                7 => [
                    'page_section_builder_id' => '9e2403e8-198e-4553-9a09-2f41d9c71af6',
                    'information_id' => '9e4b5f0e-a7ee-4c6c-a87b-a062a0f0d4bc',
                ],
                8 => [
                    'page_section_builder_id' => '9e52141c-8c8b-40e4-bb4f-2436f2c1d260',
                    'information_id' => '9e521459-bdcc-4172-b885-65c9fabcd811',
                ],
                9 => [
                    'page_section_builder_id' => '9e596bd2-f476-48dc-9296-45a49abc644d',
                    'information_id' => '9e59eb59-2167-4994-9a4d-055cada024f7',
                ],
                10 => [
                    'page_section_builder_id' => '9e5fa003-f745-48a5-9d02-123fcbc95544',
                    'information_id' => '9e5faa02-d06e-4978-8107-05055fec63f7',
                ],
                11 => [
                    'page_section_builder_id' => '9e67f573-8ba6-474a-9152-a13da1e17aea',
                    'information_id' => '9e67f509-39f3-46cd-af37-a49761c6dcb3',
                ],
                12 => [
                    'page_section_builder_id' => '9e67971d-c81b-452e-a786-5d02ababe203',
                    'information_id' => '9e679adf-53e9-4f83-a733-b76d4fe67f88',
                ],
                13 => [
                    'page_section_builder_id' => '9e77b0ec-3496-461a-a8ec-cb418bdd715b',
                    'information_id' => '9e77b253-ee19-4b33-95da-69f6ab84415c',
                ],
                14 => [
                    'page_section_builder_id' => '9e783ee2-78d3-453d-8e9b-5e1e8bb6fd41',
                    'information_id' => '9e783d03-52e8-4531-99cf-5268c6565936',
                ],
                15 => [
                    'page_section_builder_id' => '9e7a2733-6921-4836-975f-fb273bbc5252',
                    'information_id' => '9e7a107b-0a0a-4922-81d5-94363fb2e50f',
                ],
                16 => [
                    'page_section_builder_id' => '0199b9f7-e6d1-729a-9fcd-fd01dc44b5e5',
                    'information_id' => '0199b9f7-e6ef-7008-ab2a-fb6269d71855',
                ],
                17 => [
                    'page_section_builder_id' => '0195cc45-a745-70a4-933c-b0e6c523afae',
                    'information_id' => '0195c839-f85f-736c-94b3-72006c9b3d89',
                ],
                18 => [
                    'page_section_builder_id' => '019614b0-f377-71c5-ba8f-2e831eb94bda',
                    'information_id' => '01961505-057c-7296-a81a-debd663267ba',
                ],
                19 => [
                    'page_section_builder_id' => '019614b9-a63f-7026-9cd8-27c8ee32529f',
                    'information_id' => '019614b4-33ba-70db-a793-0c68ab1c8825',
                ],
                20 => [
                    'page_section_builder_id' => '01963429-da83-73f3-8985-7317b664d26a',
                    'information_id' => '0196343d-1c8f-73f1-8fe4-92f0866828ac',
                ],
                21 => [
                    'page_section_builder_id' => '01961acf-7bf2-73a6-87a2-c710189d155d',
                    'information_id' => '01961ad9-1eee-7146-803b-67096c810f33',
                ],
                22 => [
                    'page_section_builder_id' => '01963e6f-3ee0-73bc-8d28-82f357db020f',
                    'information_id' => '01963e5a-fb02-72d9-933a-efee36f3c403',
                ],
                23 => [
                    'page_section_builder_id' => '0196c2ae-cccb-71a3-836e-e7e0d0b2f726',
                    'information_id' => '0196c2b1-e485-704b-937c-06f12d25012a',
                ],
                24 => [
                    'page_section_builder_id' => '0196d2d0-0e94-7115-bc1c-9949a9529139',
                    'information_id' => '0196d2d3-5e86-7313-92a5-475275683c06',
                ],
                25 => [
                    'page_section_builder_id' => '0199b9f6-9d2c-712c-9dc7-7fcda68e415e',
                    'information_id' => '0199b9f6-9d4b-713e-ad44-8ec036649311',
                ],
                26 => [
                    'page_section_builder_id' => '0197d013-58d4-72d8-b0ba-ce1ef55418cf',
                    'information_id' => '0197d014-4642-7013-80ed-489d4de2f606',
                ],
                27 => [
                    'page_section_builder_id' => '0197f85c-81c3-73ee-9b19-d070bf831669',
                    'information_id' => '0197f85d-069a-70b5-9d2b-671541f16058',
                ],
                28 => [
                    'page_section_builder_id' => '01980863-b9f7-7070-9c2a-fd29d2f6fa80',
                    'information_id' => '01980864-8de5-7314-b46e-23085f21022f',
                ],
                29 => [
                    'page_section_builder_id' => '01980da8-c425-7124-ae44-341a53c4ec91',
                    'information_id' => '01980d3e-8ebd-7184-a9e7-0d75d01c38a2',
                ],
                30 => [
                    'page_section_builder_id' => '01980ddf-ab11-73f9-a2ba-67f30ae42773',
                    'information_id' => '01980ddf-e233-7185-a74b-d5950263572c',
                ],
                31 => [
                    'page_section_builder_id' => '01980dea-2e43-721f-8474-e8dec427cb0b',
                    'information_id' => '01980dee-cd7f-7301-b9cb-5ecbec720d7d',
                ],
                32 => [
                    'page_section_builder_id' => '01981258-f763-72a9-88c1-5126c6e7b870',
                    'information_id' => '01981259-7b42-7352-9e84-76c37c5982b8',
                ],
                33 => [
                    'page_section_builder_id' => '01989937-39e6-732f-80cb-96e28f4da648',
                    'information_id' => '01989938-668a-72be-8887-7d72972eb3a7',
                ],
                34 => [
                    'page_section_builder_id' => '019a0750-2522-711f-af5e-47e80c6ee1eb',
                    'information_id' => '019938a9-ad1d-73f1-ba66-93a2e7c79ca5',
                ],
                35 => [
                    'page_section_builder_id' => '01989990-99ee-726f-add6-f18d3ee39612',
                    'information_id' => '01989991-0d0f-72ac-a7d6-e2728b764a27',
                ],
                36 => [
                    'page_section_builder_id' => '0198a2a3-eb97-731f-80b5-87f2187dfdae',
                    'information_id' => '0198a2a4-6b36-73fc-8364-d11b11eb47ec',
                ],
                37 => [
                    'page_section_builder_id' => '0198a330-2a1d-719e-a0d9-2003bd032d33',
                    'information_id' => '0198a330-d562-70c5-805f-451c1c5c83ea',
                ],
                38 => [
                    'page_section_builder_id' => '0198a82a-684c-7330-bad1-80161deea7fb',
                    'information_id' => '0198a82a-a5c0-7156-a22c-7658533b9ab0',
                ],
                39 => [
                    'page_section_builder_id' => '0198a85e-373c-731f-91d0-2e3b25d16e61',
                    'information_id' => '0198a85e-7571-7271-a8ce-d41915f5b88d',
                ],
                40 => [
                    'page_section_builder_id' => '0198a701-0370-71d9-aba6-662b16c16dac',
                    'information_id' => '0198a702-2aae-7074-aaea-7ff9b3d70b0b',
                ],
                41 => [
                    'page_section_builder_id' => '0198bc9c-b805-7207-a1ba-1b864ce80037',
                    'information_id' => '0198bca1-d06d-71b2-9f66-01a0d141bfa3',
                ],
                42 => [
                    'page_section_builder_id' => '0198c138-b5f8-7131-aa15-52422bf1302a',
                    'information_id' => '0198c13b-61ab-72e0-9696-68f967c3ae12',
                ],
                43 => [
                    'page_section_builder_id' => '0198d128-ef25-70c1-ad77-5e98887790e8',
                    'information_id' => '0198d12c-559e-70a9-8305-d19d758ae7e4',
                ],
                44 => [
                    'page_section_builder_id' => '0198ea9d-df2b-702c-a1aa-290307f6a49a',
                    'information_id' => '0198eaa1-944e-71bf-a673-11eb5d72a56a',
                ],
                45 => [
                    'page_section_builder_id' => '0198ebc0-f867-73fe-b27b-9a0a23c901d9',
                    'information_id' => '0198ebc3-e5f6-70db-9fdf-eca47bb623ee',
                ],
                46 => [
                    'page_section_builder_id' => '0198ec06-2471-7185-9907-4993b5249ae9',
                    'information_id' => '0198ec0b-ddc1-735b-94a3-42a3b0e94997',
                ],
                47 => [
                    'page_section_builder_id' => '0198ea89-5a0a-72e1-91e7-af70248cf2b7',
                    'information_id' => '0198ea8a-b5e3-73d1-81f1-190d5a5f8c38',
                ],
                48 => [
                    'page_section_builder_id' => '01990a4e-3672-72d3-9db6-7605123c7bd5',
                    'information_id' => '01990a4e-923f-70f5-9e0a-530c6beb135b',
                ],
                49 => [
                    'page_section_builder_id' => '01992963-b537-70e1-b788-38649c0fa4e2',
                    'information_id' => '01992964-16ce-7198-b74b-e6f1a2c1c6e5',
                ],
                50 => [
                    'page_section_builder_id' => '01993896-8c2b-7088-8b6e-f9bb4fd2e5e6',
                    'information_id' => '019938a4-f8c4-713e-a3f2-95a0b52eabc5',
                ],
                51 => [
                    'page_section_builder_id' => '01993e2d-5d40-72e7-ba32-c75d9c253b87',
                    'information_id' => '01993e2f-3c61-71f3-88f0-831f153e9424',
                ],
                52 => [
                    'page_section_builder_id' => '01993e6e-15cc-701e-bbd1-8832d16fc37d',
                    'information_id' => '01993e6e-8942-72fe-9a82-bb1e3a733f0b',
                ],
                53 => [
                    'page_section_builder_id' => '01995122-c90c-704c-bc45-187c5542933c',
                    'information_id' => '01995123-0752-71d6-92f7-3afc6edb7543',
                ],
                54 => [
                    'page_section_builder_id' => '019952f1-0342-73d4-8e89-8249e7a4ac95',
                    'information_id' => '019952f1-4ecc-7146-a327-e81d10be6977',
                ],
                55 => [
                    'page_section_builder_id' => '01995668-3ee4-7018-8de2-5d8dae5a53b6',
                    'information_id' => '0199566e-a7e0-7046-a197-dfb992bc92db',
                ],
                56 => [
                    'page_section_builder_id' => '0199568b-17b4-7377-adde-2bf667271bac',
                    'information_id' => '0199568c-29e4-73f4-b689-3f52d8574415',
                ],
                57 => [
                    'page_section_builder_id' => '01995706-3c5d-706d-8668-14d2dffd9a3e',
                    'information_id' => '01995706-8e2f-7092-922e-d994395e989e',
                ],
                58 => [
                    'page_section_builder_id' => '01995b72-627a-7344-a4a1-223ab22d9e6f',
                    'information_id' => '01995b73-1772-7134-a19b-d443270a9d81',
                ],
                59 => [
                    'page_section_builder_id' => '01995ca1-e82b-70fd-a3f8-ec45d40eecf3',
                    'information_id' => '01995ca2-aefe-7298-9792-ca5d0d74b73e',
                ],
                60 => [
                    'page_section_builder_id' => '01996170-5d35-7259-ab19-d1377b823b6f',
                    'information_id' => '01996170-e6f4-70c9-8949-55a2c5eecea1',
                ],
                61 => [
                    'page_section_builder_id' => '01995810-4f67-739b-934f-694c22732ffb',
                    'information_id' => '01995810-f25b-7184-bb96-af26ddff3385',
                ],
                62 => [
                    'page_section_builder_id' => '01997ac8-e04d-7246-b31b-43852a67b1eb',
                    'information_id' => '01997ac9-6cba-73e9-a1a9-62b3dac322fb',
                ],
                63 => [
                    'page_section_builder_id' => '01997bc2-2f46-70dc-961e-856cd5d7b182',
                    'information_id' => '01997bc3-e2c5-739d-92ea-174a12df1c31',
                ],
                64 => [
                    'page_section_builder_id' => '019985c7-79e8-73e1-b1ae-1e0f13bbc27b',
                    'information_id' => '019985c9-7b5a-72c4-b2ab-31f8bc508d6c',
                ],
                65 => [
                    'page_section_builder_id' => '01998617-fb23-718a-b43a-8193a4cd17e7',
                    'information_id' => '01998618-9070-719c-8dc3-089d7e8813c2',
                ],
                66 => [
                    'page_section_builder_id' => '01999a62-99a5-7004-bc8a-044cd7b17551',
                    'information_id' => '01999a62-f629-713a-b9c4-4641e678254f',
                ],
                67 => [
                    'page_section_builder_id' => '01999ea1-fffc-7297-a961-65665c2a15a2',
                    'information_id' => '01999ea5-a5bd-7028-a41d-d98bab0922f9',
                ],
                68 => [
                    'page_section_builder_id' => '0199a51c-8a5f-723b-a7d7-4938b4293ee3',
                    'information_id' => '0199a51c-8a78-7060-bc7e-237162e6615d',
                ],
                69 => [
                    'page_section_builder_id' => '0199a526-e215-7048-bf1c-a77dfd098e1b',
                    'information_id' => '0199a526-e230-720d-aee1-8dd7c67c995b',
                ],
                70 => [
                    'page_section_builder_id' => '0199b8ba-e494-7232-b24e-77a7e3cff466',
                    'information_id' => '0199b8ba-e4bb-703e-9555-8280251e0c41',
                ],
                71 => [
                    'page_section_builder_id' => '0199b8bb-9e43-7107-bddd-d5d80ca4e04f',
                    'information_id' => '0199b8bb-9e6b-73e0-81f0-8be0c5675b87',
                ],
                72 => [
                    'page_section_builder_id' => '0199b910-8847-7121-8a9f-cc26a33e1ec9',
                    'information_id' => '0199b910-8860-704b-9d71-0bfd02d12bbf',
                ],
                73 => [
                    'page_section_builder_id' => '0199b919-9c59-7102-aecf-bed37463216c',
                    'information_id' => '0199b919-9c72-716e-9e9f-fb123b7674cf',
                ],
                74 => [
                    'page_section_builder_id' => '0199b962-c1d7-719d-8bfd-5cb4bed49a6e',
                    'information_id' => '0199b962-c1f4-72f6-80c8-224c4af8acbd',
                ],
                75 => [
                    'page_section_builder_id' => '0199b96b-28d0-7319-9b1e-60e0589ab055',
                    'information_id' => '0199b96b-28e9-7148-8185-80bb9130449c',
                ],
                76 => [
                    'page_section_builder_id' => '0199b96f-c746-73ea-80ca-c3f845bf5771',
                    'information_id' => '0199b96f-c76a-7243-91e5-7d65e412a89f',
                ],
                77 => [
                    'page_section_builder_id' => '0199b971-e07f-7103-92be-4a81fa1e17cf',
                    'information_id' => '0199b971-e099-71bb-916c-1e6de81714cb',
                ],
                78 => [
                    'page_section_builder_id' => '0199b977-2bd6-7139-87ea-d29f3ed90255',
                    'information_id' => '0199b977-2bf2-736a-b9ae-248521c20f77',
                ],
                79 => [
                    'page_section_builder_id' => '0199b97a-da4d-73d6-b856-dfba3f1e6012',
                    'information_id' => '0199b97a-da6e-7179-b4bc-97f890c4944f',
                ],
                80 => [
                    'page_section_builder_id' => '0199b97c-8196-72a3-a234-ce82f6b12db4',
                    'information_id' => '0199b97c-81ba-729b-ad6a-8d1a125e0766',
                ],
                81 => [
                    'page_section_builder_id' => '0199b988-f79d-7200-9c47-dc24f31001a5',
                    'information_id' => '0199b988-f7b6-7298-a8bb-477154305670',
                ],
                82 => [
                    'page_section_builder_id' => '0199b98a-6534-71ad-b1b9-529f1686187a',
                    'information_id' => '0199b98a-654f-7198-b706-7aaf2cd6c1d6',
                ],
                83 => [
                    'page_section_builder_id' => '0199b98a-684b-7165-bcb2-9a8de34cb99f',
                    'information_id' => '0199b98a-6864-7134-9335-d05764450964',
                ],
                84 => [
                    'page_section_builder_id' => '0199b98b-c658-72be-8b28-ce6644589b49',
                    'information_id' => '0199b98b-c678-7299-99ac-361a5bc05f5b',
                ],
                85 => [
                    'page_section_builder_id' => '0199b999-5840-724c-baca-9285f667c06b',
                    'information_id' => '0199b999-585a-708f-89fc-9d92acdb3efe',
                ],
                86 => [
                    'page_section_builder_id' => '0199b9a5-4d13-7240-8780-5a49aef57520',
                    'information_id' => '0199b9a5-4d2b-7156-b2ec-2b65e462b400',
                ],
                87 => [
                    'page_section_builder_id' => '0199b9af-6d40-72e8-8199-9d98d28727ce',
                    'information_id' => '0199b9af-6d5b-71cc-8bc1-9d7cf6e6ca1b',
                ],
                88 => [
                    'page_section_builder_id' => '0199b9af-6e49-734d-9ad8-15cc66dbca4d',
                    'information_id' => '0199b9af-6e62-7062-a9de-a02bd02c435e',
                ],
                89 => [
                    'page_section_builder_id' => '0199b9b1-fc6b-7367-8e60-c9807f1fabb2',
                    'information_id' => '0199b9b1-fc84-735b-a893-9ef1a27e207d',
                ],
                90 => [
                    'page_section_builder_id' => '0199b9b1-fd64-72a9-9f1a-6796155a7223',
                    'information_id' => '0199b9b1-fd7b-7136-aad1-fccde92146e1',
                ],
                91 => [
                    'page_section_builder_id' => '0199b9b3-04be-71d7-a2dc-62e8a750b76f',
                    'information_id' => '0199b9b3-04d9-7099-9658-663977bf7a2a',
                ],
                92 => [
                    'page_section_builder_id' => '0199b9b3-05dc-734c-9e02-9628eacd83da',
                    'information_id' => '0199b9b3-05f6-70c7-b95e-152f34fc3c72',
                ],
                93 => [
                    'page_section_builder_id' => '0199ba03-8929-735c-8a34-05d545cb47b5',
                    'information_id' => '0199ba03-8941-711d-84ee-d56ba9104627',
                ],
                94 => [
                    'page_section_builder_id' => '0199b9fb-5827-71fd-907a-bf9ad92fb765',
                    'information_id' => '0199b9fb-9bc4-7033-8871-b40aece6bebe',
                ],
                95 => [
                    'page_section_builder_id' => '0199bd97-c950-718f-8751-840296d8e518',
                    'information_id' => '0199bd97-c96d-714c-b057-1b723be42d8c',
                ],
                96 => [
                    'page_section_builder_id' => '0199bda0-a76d-71c6-9c62-40b8c7f09e91',
                    'information_id' => '0199bda0-a78b-72eb-8625-878c94c5c27b',
                ],
                97 => [
                    'page_section_builder_id' => '0199bdc0-45bf-7283-9f42-8363a84970e7',
                    'information_id' => '0199bdc0-45d7-72e7-9267-94852e3eafc0',
                ],
                98 => [
                    'page_section_builder_id' => '0199bdc3-9330-7252-b595-7fce7ebaec51',
                    'information_id' => '0199bdc3-9350-7193-91a3-4186bd47d55b',
                ],
                99 => [
                    'page_section_builder_id' => '0199bdc5-66b9-72be-9916-0a359c4a984a',
                    'information_id' => '0199bdc5-66d1-72ac-8a58-4b774314a564',
                ],
                100 => [
                    'page_section_builder_id' => '0199bdd1-0852-71ab-a3bd-74a1797807ec',
                    'information_id' => '0199bdd1-086c-7189-940f-7c260588820c',
                ],
                101 => [
                    'page_section_builder_id' => '0199bdd1-856c-718c-bcfd-cb2c3e44c026',
                    'information_id' => '0199bdd1-8584-7309-81a1-7c0d86f5d996',
                ],
                102 => [
                    'page_section_builder_id' => '0199bdd2-09d8-70f8-9ce6-a2d822efe3f5',
                    'information_id' => '0199bdd2-09f9-72a5-9b7d-8572e8a1cd0d',
                ],
                103 => [
                    'page_section_builder_id' => '0199bdd2-7d81-7185-ad64-05be2593b207',
                    'information_id' => '0199bdd2-7d9d-70e6-a14a-827bf86589ee',
                ],
                104 => [
                    'page_section_builder_id' => '0199bdd3-4956-734d-b044-c1451def11a2',
                    'information_id' => '0199bdd3-4970-73ec-80c7-84e00159b287',
                ],
                105 => [
                    'page_section_builder_id' => '0199bdd3-7b3e-73c9-863c-68471ce27216',
                    'information_id' => '0199bdd3-7b5a-708e-a975-26b0b6bb5e06',
                ],
                106 => [
                    'page_section_builder_id' => '0199bdd4-e4f6-7232-883f-5b1ad7617bee',
                    'information_id' => '0199bdd4-e513-7314-81c0-0e4ce1b95baa',
                ],
                107 => [
                    'page_section_builder_id' => '0199b985-71f7-72d7-a1b3-81e51632f2e4',
                    'information_id' => '0199b985-720f-7155-a4fd-0a7aea3dd9de',
                ],
                108 => [
                    'page_section_builder_id' => '0199b99a-b7cd-7274-a507-701839681f9e',
                    'information_id' => '0199b99a-b7ed-72f1-a77c-7ab1c88e7ae0',
                ],
                109 => [
                    'page_section_builder_id' => '0199beff-e61e-7164-99df-319a925c1a95',
                    'information_id' => '0199beff-e638-70de-9f81-7d7db20a6c09',
                ],
                110 => [
                    'page_section_builder_id' => '0199bf00-f08a-713a-a42c-c511d25e5eea',
                    'information_id' => '0199bf00-f0a2-71df-b236-77182ee6e1a7',
                ],
                111 => [
                    'page_section_builder_id' => '0199bf01-cc99-71bc-9b56-91e917d2d560',
                    'information_id' => '0199bf01-ccbb-70d1-afa5-a2d35b1757c0',
                ],
                112 => [
                    'page_section_builder_id' => '0199bf02-34ef-70b6-9f2c-a9647d1b7795',
                    'information_id' => '0199bf02-3507-7211-9aaa-b31980b0c353',
                ],
                113 => [
                    'page_section_builder_id' => '0199bf05-4349-72aa-bb08-9fa18d2b616b',
                    'information_id' => '0199bf05-4368-70f8-8acc-19e30409f0fe',
                ],
                114 => [
                    'page_section_builder_id' => '0199bf0b-071c-7037-a069-c27d2f2bfbd1',
                    'information_id' => '0199bf0b-073f-721b-8fb6-1cd9bdfa1ea8',
                ],
                115 => [
                    'page_section_builder_id' => '0199c2c8-0f9c-710e-be6f-d6e1e70a5517',
                    'information_id' => '0199c2c8-0fbe-700e-b4b6-687cfd9a7e11',
                ],
                116 => [
                    'page_section_builder_id' => '0199c2d5-3734-7128-80cb-871769a1ee55',
                    'information_id' => '0199c2d5-3756-71f6-95d7-fb01eb2245e6',
                ],
                117 => [
                    'page_section_builder_id' => '0199c2f3-5c44-72ed-9c19-3057d6dd82bd',
                    'information_id' => '0199c2f3-5c5d-7160-b72e-5487626d9224',
                ],
                118 => [
                    'page_section_builder_id' => '0199c2ff-f871-72f2-9e53-be87a8e81c2b',
                    'information_id' => '0199c2ff-f890-717d-9be3-870cbf6f779e',
                ],
                119 => [
                    'page_section_builder_id' => '0199c307-8903-7016-8401-19df0a9ffbb8',
                    'information_id' => '0199c307-891e-7098-82a7-cb2f1b682eed',
                ],
                120 => [
                    'page_section_builder_id' => '0199c313-15ac-72e1-907a-bdf89d43882f',
                    'information_id' => '0199c313-15c4-73de-810f-ee3764514a1f',
                ],
                121 => [
                    'page_section_builder_id' => '0199c315-532d-7244-873b-afbba9f9b2da',
                    'information_id' => '0199c315-534b-7099-8bd1-5ebb3dbaece0',
                ],
                122 => [
                    'page_section_builder_id' => '0199c357-9f88-71a1-b54b-7ac111a01ee0',
                    'information_id' => '0199c357-9fae-7088-a4d4-eeb4573e65f7',
                ],
                123 => [
                    'page_section_builder_id' => '0199beb5-0b28-70e1-8021-57c6640b14bf',
                    'information_id' => '0199beb5-7d95-72f3-9fea-08725f4aa966',
                ],
                124 => [
                    'page_section_builder_id' => '0199c881-caf0-7137-b132-b50527f5ba11',
                    'information_id' => '0199c881-cb0d-730c-b592-21d6361ba299',
                ],
                125 => [
                    'page_section_builder_id' => '0198ad51-9e88-738d-86c3-015752a338ae',
                    'information_id' => '0198ad54-fa0e-72f9-8a81-bf5814baf839',
                ],
                126 => [
                    'page_section_builder_id' => '0199a525-41d8-7223-b461-d9ae312ca6e8',
                    'information_id' => '0199a525-41f0-737f-8640-713f60fbb2b9',
                ],
                127 => [
                    'page_section_builder_id' => '9e7ba8d0-f6c7-4c6f-a706-95aa6ade3bf8',
                    'information_id' => '9e7baad5-389f-44e1-a09a-cb66c93661cf',
                ],
                128 => [
                    'page_section_builder_id' => '0198bce0-b552-72f5-a31f-78ce48995689',
                    'information_id' => '0198bce4-abe7-70b3-80a1-a467b94481bc',
                ],
                129 => [
                    'page_section_builder_id' => '019960fd-088a-7396-957b-3d8a3e33d182',
                    'information_id' => '01996270-1884-739f-8e7e-ec52a12e0526',
                ],
                130 => [
                    'page_section_builder_id' => '01985b4a-409d-733e-87aa-ec61ae0ec6e8',
                    'information_id' => '01985b4b-793a-7156-bc27-d3eee2f52b99',
                ],
                131 => [
                    'page_section_builder_id' => '0198c754-ca80-73f9-95e2-be69618b07e1',
                    'information_id' => '0198c75b-2f4f-70a9-842a-34bacf71556b',
                ],
                132 => [
                    'page_section_builder_id' => '01989e60-7cc7-7149-93cf-c90cbc4e4406',
                    'information_id' => '01989e60-dcdf-71b2-b90d-ec408d40edb0',
                ],
                133 => [
                    'page_section_builder_id' => '0198d1e2-d55c-7288-b7c2-ab6b587a3bff',
                    'information_id' => '0198d1e8-bc5b-7385-bdf6-c528954c1b4b',
                ],
                134 => [
                    'page_section_builder_id' => '0199a525-41d8-7223-b461-d9ae312ca6e8',
                    'information_id' => '01981259-7b42-7352-9e84-76c37c5982b8',
                ],
            ],
        ];
    }
};
