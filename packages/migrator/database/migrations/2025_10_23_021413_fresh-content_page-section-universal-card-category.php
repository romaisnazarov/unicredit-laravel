<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionUniversalCardCategoryCategoryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionUniversalCardCategoryCategoryMigration::class)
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
                    'page_section_builder_id' => '9e2db279-8a6e-4e22-810f-0aebcc94b8c7',
                    'category_card_id' => '9e2dab99-5a99-40f9-b4cf-1e8df7637719',
                ],
                1 => [
                    'page_section_builder_id' => '9e2f5fb6-bcf2-4704-85a9-6a4cc9f25df4',
                    'category_card_id' => '9e2f5a58-8f3b-49b6-98d2-809c77cbfec1',
                ],
                2 => [
                    'page_section_builder_id' => '9e2f5bdc-3b5c-475d-a3b9-e4f36019130d',
                    'category_card_id' => '9e2f598c-e308-4605-bd8f-af7ae9a3b761',
                ],
                3 => [
                    'page_section_builder_id' => '0199bebb-5c77-7245-a1dd-b5ab9047d803',
                    'category_card_id' => '0199bebb-e22a-717c-ba24-07f2041a9e50',
                ],
                4 => [
                    'page_section_builder_id' => '9e35dd65-100c-4deb-a5d1-33c4d0a88ef0',
                    'category_card_id' => '9e35de3c-0685-4356-a93b-c2e765248eea',
                ],
                5 => [
                    'page_section_builder_id' => '9e3da4f4-d33d-41f8-a82a-610f02be090c',
                    'category_card_id' => '9e3da418-5d2a-4d6e-a4c2-b14414812988',
                ],
                6 => [
                    'page_section_builder_id' => '9e3dc641-1045-4420-bf4d-139ac158f403',
                    'category_card_id' => '9e3dc47b-a492-40e6-9992-c090b051e75d',
                ],
                7 => [
                    'page_section_builder_id' => '9e3dcf81-7194-41ac-bbc8-9b90f7c633b6',
                    'category_card_id' => '9e3dd167-9f7a-41f4-9d95-c096aa557a6f',
                ],
                8 => [
                    'page_section_builder_id' => '9e3db34f-cf87-44c3-91fc-9a4750820473',
                    'category_card_id' => '9e3db47d-ebcc-486e-9c82-4ddbfb687a24',
                ],
                9 => [
                    'page_section_builder_id' => '9e3dbe22-7976-4611-aa73-c6bde944bd19',
                    'category_card_id' => '9e3dbe7c-d9fc-4aa4-bc45-eee1b22a7531',
                ],
                10 => [
                    'page_section_builder_id' => '9e2166a3-6c56-4dd0-b4e6-3da602bb24d1',
                    'category_card_id' => '9e439f39-39a8-476a-b05c-ffd6426c1e72',
                ],
                11 => [
                    'page_section_builder_id' => '9e496412-18bc-4eba-b7af-a4fbf8e770c6',
                    'category_card_id' => '9e4972da-8022-4d43-921f-f1c07e4f8403',
                ],
                12 => [
                    'page_section_builder_id' => '9e4bf8a0-f349-4d7e-8cf0-816fd6d37871',
                    'category_card_id' => '9e4bf8ef-5d76-42d4-ba6e-81984d304073',
                ],
                13 => [
                    'page_section_builder_id' => '9e4bd7df-2314-423e-a7de-224e8b7b3cc5',
                    'category_card_id' => '9e4bc1f4-700d-49f0-9997-1f45264ebf15',
                ],
                14 => [
                    'page_section_builder_id' => '9e4dfd5e-b9bc-4c92-a113-186eaa87a3cc',
                    'category_card_id' => '9e4dfd83-b905-4eda-8363-182cc7f1359d',
                ],
                15 => [
                    'page_section_builder_id' => '9e4e0e44-8c93-4fa9-bfe4-0d48631a72e1',
                    'category_card_id' => '9e4e095e-7c8f-410c-bb60-71a7f357d9d4',
                ],
                16 => [
                    'page_section_builder_id' => '9e4e0f67-16d7-42df-812d-679f9c713658',
                    'category_card_id' => '9e4e0eb9-f944-471a-97d4-d9f6416aa741',
                ],
                17 => [
                    'page_section_builder_id' => '9e52163b-b539-4645-9ae8-3dd33bab6894',
                    'category_card_id' => '9e52166a-ac4b-42d4-bf16-9256befd9e58',
                ],
                18 => [
                    'page_section_builder_id' => '9e521648-215f-482e-b992-bbd7e5710a89',
                    'category_card_id' => '9e52173b-4076-49bd-8c3f-e8e70513e091',
                ],
                19 => [
                    'page_section_builder_id' => '9e57bf43-66ae-45a6-b3c4-78516a8342f6',
                    'category_card_id' => '9e57cdb0-1621-43c4-a2f0-ed72e276b1ea',
                ],
                20 => [
                    'page_section_builder_id' => '9e579276-2bd9-497e-85a9-d219631f1626',
                    'category_card_id' => '9e57936d-4e13-445a-a567-af448c64967f',
                ],
                21 => [
                    'page_section_builder_id' => '0199a42e-9668-7060-a957-389e71e5ea3d',
                    'category_card_id' => '0199a42e-f4df-7308-af1f-be7b33dc35a1',
                ],
                22 => [
                    'page_section_builder_id' => '9e59f339-3af0-4f9e-bf40-1b04913e1868',
                    'category_card_id' => '9e59a9b2-bc17-4817-b566-19de6496ad89',
                ],
                23 => [
                    'page_section_builder_id' => '9e596b47-9f5a-41ba-bc82-363520a588b7',
                    'category_card_id' => '9e59a6af-98b2-41d7-8fa1-96e30d4166d0',
                ],
                24 => [
                    'page_section_builder_id' => '9e596aeb-4bff-4480-b310-aa8944efa321',
                    'category_card_id' => '9e5993ad-b6ca-4809-9df9-98564ce889cf',
                ],
                25 => [
                    'page_section_builder_id' => '9e5d7e9c-1e6f-422f-bb5f-0fa80aae4dd4',
                    'category_card_id' => '9e5d7ed6-1045-4121-9a0d-300bfb09ad39',
                ],
                26 => [
                    'page_section_builder_id' => '9e5d852b-ae8a-4945-826c-aed81eb2b474',
                    'category_card_id' => '9e4e0eb9-f944-471a-97d4-d9f6416aa741',
                ],
                27 => [
                    'page_section_builder_id' => '9e5f9ffb-0a12-406e-adcf-fc9473d1e1c1',
                    'category_card_id' => '9e5fa20b-fe1c-4ad8-b93b-0df7dab5bdf5',
                ],
                28 => [
                    'page_section_builder_id' => '9e7642ac-9317-4a26-8079-7366e8b0e502',
                    'category_card_id' => '9e765026-65f5-4545-854d-89224888fbcd',
                ],
                29 => [
                    'page_section_builder_id' => '9e77e3f7-8106-4cda-a8d6-60f2e8120137',
                    'category_card_id' => '9e77e54c-0c6c-4a32-b483-d848c61c0be8',
                ],
                30 => [
                    'page_section_builder_id' => '9e7818a1-59e3-4d21-9312-382164b292a5',
                    'category_card_id' => '9e78171c-7337-4b5f-a303-49bb4ddb0a21',
                ],
                31 => [
                    'page_section_builder_id' => '9e7a0e78-8ac8-41b3-96be-c8e8d16b8adb',
                    'category_card_id' => '9e7a0de3-6eef-4bcb-97bf-572d70e28896',
                ],
                32 => [
                    'page_section_builder_id' => '9e4ff617-d335-4bf4-aa7a-db0740598b0c',
                    'category_card_id' => '9e4e0eb9-f944-471a-97d4-d9f6416aa741',
                ],
                33 => [
                    'page_section_builder_id' => '0199a518-18d2-71c4-a429-04ea2ec8f8d4',
                    'category_card_id' => '0199a518-18e4-70c8-be62-cb00f9611575',
                ],
                34 => [
                    'page_section_builder_id' => '01971623-9d43-721f-a123-e24df688d737',
                    'category_card_id' => '019716b9-8d55-72d5-8771-601e222a9a1d',
                ],
                35 => [
                    'page_section_builder_id' => '0197c7fa-1b6d-73df-8f14-1c3e07dc6eaa',
                    'category_card_id' => '0197c800-ab55-721a-9b4c-7199936bd13b',
                ],
                36 => [
                    'page_section_builder_id' => '0197c87a-507c-70ba-8cda-c4e4c63dee8b',
                    'category_card_id' => '0197c87b-2381-7397-8896-7f6b3871995e',
                ],
                37 => [
                    'page_section_builder_id' => '0197f446-d5e1-7000-be3a-e21b5f78d6c3',
                    'category_card_id' => '0197f447-4626-73fc-826c-cbc558c268eb',
                ],
                38 => [
                    'page_section_builder_id' => '0197f46b-d629-7040-88d3-17a8a466837a',
                    'category_card_id' => '0197f46e-1a7d-71b7-bcf2-01102a8fef22',
                ],
                39 => [
                    'page_section_builder_id' => '0197f856-dca0-7209-b10c-a3d08452dce2',
                    'category_card_id' => '0197eeb3-e9da-72a5-b218-092759be9880',
                ],
                40 => [
                    'page_section_builder_id' => '01980839-9bf2-7079-8788-2b909e4419aa',
                    'category_card_id' => '0198083a-dafd-707b-99b1-2113edab734d',
                ],
                41 => [
                    'page_section_builder_id' => '0198097e-92b8-726d-8fed-4541ac949d5a',
                    'category_card_id' => '01980cc4-5042-71a0-9ac3-87d458994911',
                ],
                42 => [
                    'page_section_builder_id' => '01980cd1-bfaa-72de-94b0-0d645eb98bed',
                    'category_card_id' => '01980cd2-4baa-719b-984d-49cbbeab3888',
                ],
                43 => [
                    'page_section_builder_id' => '01980dd0-f339-72e1-b259-522897278ff8',
                    'category_card_id' => '01980dd1-9647-7212-b276-24c254b22828',
                ],
                44 => [
                    'page_section_builder_id' => '01980e65-54a8-731d-beff-d3ebb83078fe',
                    'category_card_id' => '0197f46e-1a7d-71b7-bcf2-01102a8fef22',
                ],
                45 => [
                    'page_section_builder_id' => '0198128a-5d7d-7272-8452-7015e2403947',
                    'category_card_id' => '01981297-44ba-713a-b3e2-b53390e7fd65',
                ],
                46 => [
                    'page_section_builder_id' => '0198134c-1a91-7112-a1cd-bf1fac468ade',
                    'category_card_id' => '019812a3-20ff-7105-94e4-faa8c5f845bc',
                ],
                47 => [
                    'page_section_builder_id' => '01981723-a34c-7331-adb4-8235819efeae',
                    'category_card_id' => '01981735-4f4b-71e7-8565-b879f8f326ad',
                ],
                48 => [
                    'page_section_builder_id' => '01981863-5912-70a2-b3c0-6fee155e61c5',
                    'category_card_id' => '0198188f-f3ae-729c-a3bd-41877bf97793',
                ],
                49 => [
                    'page_section_builder_id' => '01988a91-e627-723a-9b4a-b29e290a7ff3',
                    'category_card_id' => '01981203-0a8a-7267-a8b3-951a62e03bfe',
                ],
                50 => [
                    'page_section_builder_id' => '01989e6d-26fe-7032-9a58-733233503c41',
                    'category_card_id' => '01989e3f-ae20-70b3-9564-65814db2e2e5',
                ],
                51 => [
                    'page_section_builder_id' => '0199a51a-ff90-7033-adf6-535dc11e0f96',
                    'category_card_id' => '0199a51a-ffa2-7248-934e-200db7e4d241',
                ],
                52 => [
                    'page_section_builder_id' => '0199a51b-0098-71b6-a028-d6c52fbcd4b2',
                    'category_card_id' => '0199a51b-00a9-7249-8475-4fa5410a8ca0',
                ],
                53 => [
                    'page_section_builder_id' => '0198dd35-f553-7198-81b6-7a9b3df7b21e',
                    'category_card_id' => '0198dd48-8e76-7259-8bf9-7d6eb7597926',
                ],
                54 => [
                    'page_section_builder_id' => '0198de2a-2485-7000-a016-bc3a14b76358',
                    'category_card_id' => '0198d248-1576-7241-a27d-98f029e87d43',
                ],
                55 => [
                    'page_section_builder_id' => '01993765-ec18-7329-8471-260dd2387e50',
                    'category_card_id' => '01993766-5a17-7273-8da7-68ec72c3cf3f',
                ],
                56 => [
                    'page_section_builder_id' => '0199a525-4293-70e1-ba05-1010cf1e6622',
                    'category_card_id' => '0199a525-42a6-72cd-a4f7-1a71f59c52a3',
                ],
                57 => [
                    'page_section_builder_id' => '0199a526-fc12-7056-a887-6b71d7a02c68',
                    'category_card_id' => '0199a526-fc30-731b-9677-035df95b7d01',
                ],
                58 => [
                    'page_section_builder_id' => '0199a526-fcbf-7195-82d7-4ec21963ad0c',
                    'category_card_id' => '0199a526-fcd2-727f-9ced-e6bd18f79d39',
                ],
                59 => [
                    'page_section_builder_id' => '9e33a4f3-f9cc-45dd-a52e-21606f197abc',
                    'category_card_id' => '9e33a626-f6aa-45ee-b18b-ed638ea02327',
                ],
                60 => [
                    'page_section_builder_id' => '0199b8ba-e7c1-7314-be0a-0ce7c464ef9a',
                    'category_card_id' => '0199b8ba-e7d1-7139-bace-1badfc77dc8c',
                ],
                61 => [
                    'page_section_builder_id' => '0199b8bb-a1aa-7099-b1e7-591a022212a5',
                    'category_card_id' => '0199b8bb-a1be-72b4-9564-15080f553d81',
                ],
                62 => [
                    'page_section_builder_id' => '0199b910-8a29-7204-8e4e-abacfaa1da5f',
                    'category_card_id' => '0199b910-8a3c-73f8-b3a6-227fce9c8c18',
                ],
                63 => [
                    'page_section_builder_id' => '0199b910-8ae4-73a7-b3c6-de308fcb7307',
                    'category_card_id' => '0199b910-8af5-7010-a9ab-326bd7321b5b',
                ],
                64 => [
                    'page_section_builder_id' => '0199b910-8b6f-7332-93fa-d9ab5152a9dd',
                    'category_card_id' => '0199b910-8b83-709e-b4d9-b81080004b7d',
                ],
                65 => [
                    'page_section_builder_id' => '01994d8f-ea78-70e1-8d6b-edf3d8e57b9e',
                    'category_card_id' => '01994d77-c63c-71a1-a55b-af5ad96412ad',
                ],
                66 => [
                    'page_section_builder_id' => '0199b913-0b30-718d-a31d-5968664f0751',
                    'category_card_id' => '0199b913-0b40-70de-af49-53f8cf3d0429',
                ],
                67 => [
                    'page_section_builder_id' => '0199b913-0c58-70ab-ba7e-1d4afb82b82f',
                    'category_card_id' => '0199b913-0c69-7368-8352-16d26b4d8cb8',
                ],
                68 => [
                    'page_section_builder_id' => '0199b95a-549f-725b-919d-ac447c14892c',
                    'category_card_id' => '0199b95a-54af-705a-a52b-2cb421ffb156',
                ],
                69 => [
                    'page_section_builder_id' => '0199b960-b506-708c-a2dc-309a1ec511c8',
                    'category_card_id' => '0199b960-b518-72c8-9ea1-d82837fddc5f',
                ],
                70 => [
                    'page_section_builder_id' => '0199b962-c301-7171-8537-f2670012e8f6',
                    'category_card_id' => '0199b962-c312-7172-81ef-482d8cf0f717',
                ],
                71 => [
                    'page_section_builder_id' => '0199b962-c3a5-734d-b7e1-0c9211967492',
                    'category_card_id' => '0199b962-c3b6-720c-884c-f2391f92ea85',
                ],
                72 => [
                    'page_section_builder_id' => '01992922-23d2-7089-ac51-abf080c6b916',
                    'category_card_id' => '01992924-b640-71a5-bf8b-745454e8b544',
                ],
                73 => [
                    'page_section_builder_id' => '0199b96f-cadf-7208-9d2a-690fc01ffaec',
                    'category_card_id' => '0199b96f-caf5-71ce-82cb-01eb00aec83d',
                ],
                74 => [
                    'page_section_builder_id' => '0199b96f-cbcc-73ce-86ad-121d6bde5aa8',
                    'category_card_id' => '0199b96f-cbe1-73c7-a215-53090dd51346',
                ],
                75 => [
                    'page_section_builder_id' => '0199b96f-cc67-70a1-bfdd-f26ba03783fd',
                    'category_card_id' => '0199b96f-cc7c-708c-b0ee-ec1505e4ca56',
                ],
                76 => [
                    'page_section_builder_id' => '0199b97a-df6c-715e-9fd0-5b4325925c44',
                    'category_card_id' => '0199b97a-df7d-7179-90a5-7ecd0072144a',
                ],
                77 => [
                    'page_section_builder_id' => '0199b981-3fe2-709a-860d-91940cfbe0d7',
                    'category_card_id' => '0199b981-3ff3-7022-8d19-2d9fa1a92fbf',
                ],
                78 => [
                    'page_section_builder_id' => '01997732-16d6-729a-80e4-5898c54981c6',
                    'category_card_id' => '0199772c-7ab4-7396-9316-78ec83b29316',
                ],
                79 => [
                    'page_section_builder_id' => '0199b982-9fe9-7113-8f49-4814fe18e72f',
                    'category_card_id' => '0199b982-9ffb-7367-bdcd-69aa38a00636',
                ],
                80 => [
                    'page_section_builder_id' => '0199b98a-67eb-73dc-8f2c-f16041fad19c',
                    'category_card_id' => '0199b98a-67fe-7213-8a67-843ff407de54',
                ],
                81 => [
                    'page_section_builder_id' => '01997745-37ef-71f9-b48b-ec3e4bc9e91b',
                    'category_card_id' => '01997745-e709-71ce-bba1-886ed201f450',
                ],
                82 => [
                    'page_section_builder_id' => '01993e53-94e8-731b-a3c5-e65da6b660e9',
                    'category_card_id' => '01993e53-d84d-706f-bbf2-e74a62ee3331',
                ],
                83 => [
                    'page_section_builder_id' => '0199b99a-b939-7092-ae00-578f573c6de7',
                    'category_card_id' => '0199b99a-b948-70e6-b38d-801066696312',
                ],
                84 => [
                    'page_section_builder_id' => '0199b99f-f9de-7286-afab-5826a4833bb0',
                    'category_card_id' => '0199b99f-f9ee-7385-badb-8a190ab2d7d2',
                ],
                85 => [
                    'page_section_builder_id' => '01997a8e-d2c2-72f2-a52e-fbc78dded642',
                    'category_card_id' => '01997a8f-3ff4-72d6-8bc3-e530304a0c8b',
                ],
                86 => [
                    'page_section_builder_id' => '0199b971-e2ec-71b0-bf0a-ae8fc136fd53',
                    'category_card_id' => '0199b971-e2fc-7329-be6d-24b70b907bfa',
                ],
                87 => [
                    'page_section_builder_id' => '0199b985-7139-7356-8eac-4fa4df00f3a7',
                    'category_card_id' => '0199b985-7151-7324-9a9d-c9b8e47ced2e',
                ],
                88 => [
                    'page_section_builder_id' => '0199b999-5719-708d-b17b-accc776e46f1',
                    'category_card_id' => '0199b999-572b-726a-94d8-8bb1887eda15',
                ],
                89 => [
                    'page_section_builder_id' => '01997bb3-c0b4-72e9-8947-cc6faa10fba0',
                    'category_card_id' => '01997bb6-210f-73cc-9c84-9eb7368f7397',
                ],
                90 => [
                    'page_section_builder_id' => '0199ba07-9b81-70ad-b212-fbccf6b1a063',
                    'category_card_id' => '0199ba07-9b93-70d7-b144-9a946400becf',
                ],
                91 => [
                    'page_section_builder_id' => '0199b9b5-2c73-7076-b5a8-c200a25a528b',
                    'category_card_id' => '0199b9b5-a0c2-7137-859a-9766adb23f08',
                ],
                92 => [
                    'page_section_builder_id' => '9e240345-b878-40bd-b700-2f4d2e92390f',
                    'category_card_id' => '9e359251-27e5-4c32-a899-4ff8bda08a5c',
                ],
                93 => [
                    'page_section_builder_id' => '0199b9c9-4d88-7164-b3a5-6c45e373888c',
                    'category_card_id' => '0199b9c9-8343-716e-b12f-f9e875889f53',
                ],
                94 => [
                    'page_section_builder_id' => '01997fe2-5221-701d-a093-aa48e1c80bfb',
                    'category_card_id' => '9e359251-27e5-4c32-a899-4ff8bda08a5c',
                ],
                95 => [
                    'page_section_builder_id' => '0199b9da-f4c9-7257-b055-387dee81da30',
                    'category_card_id' => '0199b9db-22a6-70e7-a9f4-3dea5b189ffb',
                ],
                96 => [
                    'page_section_builder_id' => '0198bd33-76d4-70b3-9a91-2766560c35d9',
                    'category_card_id' => '0198bd35-a274-72a1-86ab-da461fdda740',
                ],
                97 => [
                    'page_section_builder_id' => '0199bdc0-4728-700e-812b-16e07e401fb7',
                    'category_card_id' => '0199bdc0-4739-71d3-a97f-b3331f9fefba',
                ],
                98 => [
                    'page_section_builder_id' => '0199bdc3-9572-702a-adba-dd0b2e103ca3',
                    'category_card_id' => '0199bdc3-9583-7146-b4e8-0fc8aaac04a0',
                ],
                99 => [
                    'page_section_builder_id' => '01998568-e176-730a-9c29-b6a6844fa5f3',
                    'category_card_id' => '0199856a-db02-737c-b0e7-53b4fb373aa1',
                ],
                100 => [
                    'page_section_builder_id' => '0199bdc3-9660-73a3-af63-8a1c892bf965',
                    'category_card_id' => '0199bdc3-9671-735f-aaea-1a9dee82b401',
                ],
                101 => [
                    'page_section_builder_id' => '0199bdc3-96d1-73ae-8911-cd41e0a65b3e',
                    'category_card_id' => '0199bdc3-96e3-7092-b228-7f57e8598dba',
                ],
                102 => [
                    'page_section_builder_id' => '019985fc-63f4-72e5-915c-7164190eedb1',
                    'category_card_id' => '01998608-72b9-71af-beef-fc5a58822bb3',
                ],
                103 => [
                    'page_section_builder_id' => '0199bdc5-65ff-7304-b1a0-39fbacb45db8',
                    'category_card_id' => '0199bdc5-6611-7383-9fb6-9b1966ad88f1',
                ],
                104 => [
                    'page_section_builder_id' => '0199bdc7-7f46-70a2-a71d-2bed276366fb',
                    'category_card_id' => '0199bdc7-7f61-7304-be2f-50c90930bdc0',
                ],
                105 => [
                    'page_section_builder_id' => '01999ff5-c968-728e-b1ca-f32900248dec',
                    'category_card_id' => '01999ff6-3b39-70ea-b7a2-f45871d219aa',
                ],
                106 => [
                    'page_section_builder_id' => '0199a004-d81a-7323-a025-096e96a3125f',
                    'category_card_id' => '0199a005-bed8-7054-b9ac-6439ab43a527',
                ],
                107 => [
                    'page_section_builder_id' => '0199bdc7-8010-7183-897e-d5e2b9f3ae9e',
                    'category_card_id' => '0199bdc7-8020-71b4-8a1c-73f228551722',
                ],
                108 => [
                    'page_section_builder_id' => '0199a009-e883-71c7-a515-26a8c6fb9186',
                    'category_card_id' => '0199a00a-af58-71e8-bac7-c6cf818e219d',
                ],
                109 => [
                    'page_section_builder_id' => '0199bdd1-072a-73dc-8321-021caae356bd',
                    'category_card_id' => '0199bdd1-073d-7303-83f2-ea3688a34bd9',
                ],
                110 => [
                    'page_section_builder_id' => '0199bdd1-07e0-72c1-94a4-ce7e6adff64c',
                    'category_card_id' => '0199bdd1-07f1-715a-a58b-2e1db4a54ece',
                ],
                111 => [
                    'page_section_builder_id' => '0199bdd1-0ca7-7219-82a7-f8e5538af0c5',
                    'category_card_id' => '0199bdd1-0cb9-73b1-855d-ee648710682c',
                ],
                112 => [
                    'page_section_builder_id' => '0199bdd1-8432-7208-9ffc-08bd4e5d50c8',
                    'category_card_id' => '0199bdd1-844d-71ed-8104-f4ff4929717a',
                ],
                113 => [
                    'page_section_builder_id' => '0199a037-8a79-726b-bff0-ff4e37223454',
                    'category_card_id' => '0199a037-d18d-7171-9336-f58e2a654d4b',
                ],
                114 => [
                    'page_section_builder_id' => '9e4402a5-775a-4446-833a-048cfb238d50',
                    'category_card_id' => '9e440331-ebaf-4db2-9760-1526f0e93313',
                ],
                115 => [
                    'page_section_builder_id' => '0199bdd1-84ed-73c0-bc4a-18ab4c39d94e',
                    'category_card_id' => '0199bdd1-8501-716f-8e27-e61d655fc523',
                ],
                116 => [
                    'page_section_builder_id' => '0199bdd1-8986-707f-9113-3cdf40b84a47',
                    'category_card_id' => '0199bdd1-8996-7398-9cc8-9115e3f519b6',
                ],
                117 => [
                    'page_section_builder_id' => '0199bdd2-7c42-7067-b800-7652e90d47b0',
                    'category_card_id' => '0199bdd2-7c55-733b-a0e8-c2f88c76425d',
                ],
                118 => [
                    'page_section_builder_id' => '0199bdd2-7d00-7300-9dec-18c67061029b',
                    'category_card_id' => '0199bdd2-7d12-73cf-9721-ba47e06130b5',
                ],
                119 => [
                    'page_section_builder_id' => '0199bdd2-82ce-7033-b2d7-05e061cfa70d',
                    'category_card_id' => '0199bdd2-82de-70f0-adbb-d7ac0331010b',
                ],
                120 => [
                    'page_section_builder_id' => '0199bdd3-47df-7014-909a-b0db8cf8273e',
                    'category_card_id' => '0199bdd3-47f5-70b9-8cbd-17c59c7cc777',
                ],
                121 => [
                    'page_section_builder_id' => '0199bdd3-48a0-7043-9344-8c844412275e',
                    'category_card_id' => '0199bdd3-48b2-72ab-835b-5e71d9e9b46a',
                ],
                122 => [
                    'page_section_builder_id' => '0199bdd3-4e9a-7305-9029-d1af3dd0d3fb',
                    'category_card_id' => '0199bdd3-4eab-7192-b49d-c4c40087b017',
                ],
                123 => [
                    'page_section_builder_id' => '0199bdd3-79ed-71b1-825d-779c3baaeb42',
                    'category_card_id' => '0199bdd3-7a02-733c-8431-6174eccb7c9d',
                ],
                124 => [
                    'page_section_builder_id' => '0199bdd3-7ab8-733c-a36d-6d7fa4b76461',
                    'category_card_id' => '0199bdd3-7acd-72f9-988e-532d939b670d',
                ],
                125 => [
                    'page_section_builder_id' => '0199bdd3-7f37-738b-8c42-04c49e74d146',
                    'category_card_id' => '0199bdd3-7f48-738a-98b1-26603450ce77',
                ],
                126 => [
                    'page_section_builder_id' => '0199bdd4-e3bb-7213-8465-8a0c57d08996',
                    'category_card_id' => '0199bdd4-e3cc-73c9-904c-98ccc1c7a55d',
                ],
                127 => [
                    'page_section_builder_id' => '0199bdd4-e46b-7020-9e2d-fd8698621263',
                    'category_card_id' => '0199bdd4-e47f-7126-861c-403fd195d518',
                ],
                128 => [
                    'page_section_builder_id' => '0199bdd4-e8a2-717e-a6b9-41863a928afc',
                    'category_card_id' => '0199bdd4-e8b4-701f-84ab-a849792619a5',
                ],
                129 => [
                    'page_section_builder_id' => '0199be43-48f0-7019-8580-e74aeb650f04',
                    'category_card_id' => '0199be43-4954-727e-b744-bfcb36ffacad',
                ],
                130 => [
                    'page_section_builder_id' => '0199bed9-4b97-70f3-b786-cc796af9678c',
                    'category_card_id' => '0199bed9-a929-7321-a354-e7dc14253d33',
                ],
                131 => [
                    'page_section_builder_id' => '0199c2bc-f207-7084-9c2f-c35d2be36f08',
                    'category_card_id' => '0199c2bc-f21a-71a0-b2da-4607a13c8e49',
                ],
                132 => [
                    'page_section_builder_id' => '0199c2bc-f26c-73d3-9af3-aa856f2ce0cc',
                    'category_card_id' => '0199c2bc-f27e-71ba-b465-c7cfcc2ec861',
                ],
                133 => [
                    'page_section_builder_id' => '0199c2cb-6543-73ae-acf6-2bc55a36d271',
                    'category_card_id' => '0199c2cb-6558-71ed-8006-9abc71026f0e',
                ],
                134 => [
                    'page_section_builder_id' => '0199c2e4-5278-7355-8c46-b991f451a624',
                    'category_card_id' => '0199c2e4-528f-714d-a272-75100809362f',
                ],
                135 => [
                    'page_section_builder_id' => '0199be97-001a-7273-a00e-a367c1659554',
                    'category_card_id' => '0199be97-4cc3-7035-bf9a-666a219da946',
                ],
                136 => [
                    'page_section_builder_id' => '0199c881-c9ab-7113-a4f6-4c34b6627d2b',
                    'category_card_id' => '0199c881-c9c0-704e-8713-43b892730d1b',
                ],
                137 => [
                    'page_section_builder_id' => '0197c9f5-fe91-72b8-938a-0d80d60e673b',
                    'category_card_id' => '0197ca0e-915b-7246-98d8-1ed2ed78de2f',
                ],
                138 => [
                    'page_section_builder_id' => '0198097e-719e-7064-af3d-46ab7b33d317',
                    'category_card_id' => '01980cc1-6ba1-7157-ae88-f3b232bf06ed',
                ],
                139 => [
                    'page_section_builder_id' => '0199c35c-a3bf-7186-8d23-fdd316010351',
                    'category_card_id' => '0199c35c-a3d7-72d6-90ca-6af41f5066e7',
                ],
                140 => [
                    'page_section_builder_id' => '0198bc36-f791-71b9-ad1f-f016247090cc',
                    'category_card_id' => '0198bc3a-c16f-7197-beef-1f5d258cd5aa',
                ],
            ],
        ];
    }
};
