<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemUniversalCardCategoryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemUniversalCardCategoryMigration::class)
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
                    'information_item_id' => '9e67a949-6eeb-4223-bc93-2a90d04404eb',
                    'universal_card_category_id' => '9e67a6b1-1661-45f5-b635-3d1d1e05c959',
                    'sort' => 0,
                    'template' => null,
                ],
                1 => [
                    'information_item_id' => '9e6da329-70a5-4f6a-ade2-f245b0c17f48',
                    'universal_card_category_id' => '9e6da376-476a-4717-acdc-481bab63891c',
                    'sort' => 0,
                    'template' => null,
                ],
                2 => [
                    'information_item_id' => '9e6e0d40-c465-4580-b0ac-1c2e79bd3f06',
                    'universal_card_category_id' => '9e6e0f78-10dc-4384-84ae-0047bf505c09',
                    'sort' => 0,
                    'template' => null,
                ],
                3 => [
                    'information_item_id' => '9e6e1ab3-523c-4201-a041-91e357eae074',
                    'universal_card_category_id' => '9e6e1ba7-5621-46ac-ba3f-42c01b314842',
                    'sort' => 0,
                    'template' => null,
                ],
                4 => [
                    'information_item_id' => '9e6e1b31-6749-4066-a7d1-47b48928c764',
                    'universal_card_category_id' => '9e73973f-f176-4acf-ba03-c2b707fcc02c',
                    'sort' => 0,
                    'template' => null,
                ],
                5 => [
                    'information_item_id' => '01985f33-6734-73ec-b223-a335ddf1fbc3',
                    'universal_card_category_id' => '01985f33-d1cc-7148-93b6-6444ce3b79fc',
                    'sort' => 0,
                    'template' => null,
                ],
                6 => [
                    'information_item_id' => '01989909-898a-7243-9960-f0d978c47eb0',
                    'universal_card_category_id' => '01989909-ec18-72ba-bbf2-204c864ab08f',
                    'sort' => 0,
                    'template' => null,
                ],
                7 => [
                    'information_item_id' => '01989992-e9ca-71c5-b736-2154a6dc65f1',
                    'universal_card_category_id' => '01989993-7b29-725d-a430-73017cc637f8',
                    'sort' => 0,
                    'template' => null,
                ],
                8 => [
                    'information_item_id' => '01989d0b-2f27-7127-880b-9e58317e8811',
                    'universal_card_category_id' => '01989d0b-6e7e-72f9-921b-182a6b9de090',
                    'sort' => 0,
                    'template' => null,
                ],
                9 => [
                    'information_item_id' => '01989e02-bd32-734b-8e2f-905a1200916a',
                    'universal_card_category_id' => '01989e05-1a98-70e4-8d45-56195fc57c89',
                    'sort' => 0,
                    'template' => null,
                ],
                10 => [
                    'information_item_id' => '01989e64-6d03-73b3-ac5b-a7cf219821f8',
                    'universal_card_category_id' => '01989e66-8108-7168-a3f3-ef96bee6a78d',
                    'sort' => 0,
                    'template' => null,
                ],
                11 => [
                    'information_item_id' => '01989e64-550d-7261-9388-ded17c7740da',
                    'universal_card_category_id' => '01989e6b-b711-72cd-ba81-f634e0cca21d',
                    'sort' => 0,
                    'template' => null,
                ],
                12 => [
                    'information_item_id' => '0198c148-f1a4-7124-aa20-ae25bb6ba54b',
                    'universal_card_category_id' => '0198c149-48f7-72c6-8fc3-514231a6fab9',
                    'sort' => 0,
                    'template' => null,
                ],
                13 => [
                    'information_item_id' => '0198c7ae-dee6-72e1-85ad-fd06c842bb23',
                    'universal_card_category_id' => '0198c7ba-cc02-7037-9756-94144e278ca7',
                    'sort' => 0,
                    'template' => null,
                ],
                14 => [
                    'information_item_id' => '0198c245-bdd6-7304-a444-e058ddb0e21a',
                    'universal_card_category_id' => '0198c24e-1aa9-71fd-a399-5927c7683e6c',
                    'sort' => 0,
                    'template' => null,
                ],
                15 => [
                    'information_item_id' => '0198c260-b27c-7178-8748-1d11c2e7e99e',
                    'universal_card_category_id' => '0198c261-3e65-726d-acd6-03ffde63e1db',
                    'sort' => 0,
                    'template' => null,
                ],
                16 => [
                    'information_item_id' => '0198c294-cbcf-71d0-942a-390e4034b4a3',
                    'universal_card_category_id' => '0198c295-fb44-7329-ac39-0a6f20b04148',
                    'sort' => 0,
                    'template' => null,
                ],
                17 => [
                    'information_item_id' => '0198d23d-b732-7216-86de-906221bcc4fc',
                    'universal_card_category_id' => '0198d23d-f036-7010-94ff-d4dc32df0355',
                    'sort' => 0,
                    'template' => null,
                ],
                18 => [
                    'information_item_id' => '0198de2c-d475-731f-9495-0132676dd43b',
                    'universal_card_category_id' => '0198de2d-1f2f-7307-9bcf-c168bf0f23ee',
                    'sort' => 0,
                    'template' => null,
                ],
                19 => [
                    'information_item_id' => '0198de34-36e1-7086-89de-318bcb8d3bbe',
                    'universal_card_category_id' => '0198de34-7884-71cb-9259-23600f9f4e20',
                    'sort' => 0,
                    'template' => null,
                ],
                20 => [
                    'information_item_id' => '0198de3a-43fc-736d-a127-219be327f0cb',
                    'universal_card_category_id' => '0198de3a-61d0-720d-99ad-478318169f07',
                    'sort' => 0,
                    'template' => null,
                ],
                21 => [
                    'information_item_id' => '0198ad60-5d31-7288-9ceb-f4eb9ec5cc74',
                    'universal_card_category_id' => '0198ad60-80aa-704d-bee4-8d20f25e9f38',
                    'sort' => 0,
                    'template' => null,
                ],
                22 => [
                    'information_item_id' => '0198ad65-6d05-71a6-879e-b51f80a35ed4',
                    'universal_card_category_id' => '0198ad65-a7dd-7215-9eab-2b7d9c2c13ee',
                    'sort' => 0,
                    'template' => null,
                ],
                23 => [
                    'information_item_id' => '0198bc00-ab7e-7180-b6bc-43c6028fb3e3',
                    'universal_card_category_id' => '0198e4cc-eb85-7053-955d-ca4f07b06a0f',
                    'sort' => 0,
                    'template' => null,
                ],
                24 => [
                    'information_item_id' => '0198e4e9-fb7c-7383-b4da-71f653d0bd63',
                    'universal_card_category_id' => '0198e4ea-1d25-7034-8778-ed133ca678f5',
                    'sort' => 0,
                    'template' => null,
                ],
                25 => [
                    'information_item_id' => '0198e6a5-fc99-702e-974c-588d29e83bcf',
                    'universal_card_category_id' => '0198e6a6-6f8e-70ae-86bd-c4d25562c92b',
                    'sort' => 0,
                    'template' => null,
                ],
                26 => [
                    'information_item_id' => '0198eaa5-7053-7259-8fdc-afa0540918e7',
                    'universal_card_category_id' => '0198c7ba-cc02-7037-9756-94144e278ca7',
                    'sort' => 0,
                    'template' => null,
                ],
                27 => [
                    'information_item_id' => '0198ebca-5bd9-7326-8e9b-f795dae4642b',
                    'universal_card_category_id' => '0198ebcf-835e-70d6-8928-06f856930b7e',
                    'sort' => 0,
                    'template' => null,
                ],
                28 => [
                    'information_item_id' => '0198eaa8-4b04-7162-a205-a57b0a80a40c',
                    'universal_card_category_id' => '0198eaab-a307-717e-afda-28d877c56142',
                    'sort' => 0,
                    'template' => null,
                ],
                29 => [
                    'information_item_id' => '01995126-089e-72e7-aa22-11864623826c',
                    'universal_card_category_id' => '01995126-7c61-734e-9e0a-b7ff3905c390',
                    'sort' => 0,
                    'template' => null,
                ],
                30 => [
                    'information_item_id' => '0199b97c-81c7-708d-9a54-96720527f9ed',
                    'universal_card_category_id' => '0199b97c-81e0-731c-996a-cae9c89d6aba',
                    'sort' => 0,
                    'template' => null,
                ],
                31 => [
                    'information_item_id' => '0199b9af-6e6c-72ed-9f51-a1979ed6b52b',
                    'universal_card_category_id' => '0199b9af-6e81-73cd-aead-12398029966b',
                    'sort' => 0,
                    'template' => null,
                ],
                32 => [
                    'information_item_id' => '0199b9af-6eaf-7337-a383-9b07a8834a73',
                    'universal_card_category_id' => '0199b9af-6ec3-735b-8464-8ac075d31d4b',
                    'sort' => 0,
                    'template' => null,
                ],
                33 => [
                    'information_item_id' => '0199b9af-6eef-704e-bc72-810fc170f55c',
                    'universal_card_category_id' => '0199b9af-6f03-7062-9671-4b7ebbd81e0a',
                    'sort' => 0,
                    'template' => null,
                ],
                34 => [
                    'information_item_id' => '0199b9af-713a-7175-b3bb-f2d880af722a',
                    'universal_card_category_id' => '0199b9af-714d-731e-9ee1-00284a027698',
                    'sort' => 0,
                    'template' => null,
                ],
                35 => [
                    'information_item_id' => '0199b9af-719e-71be-9c67-683c8fee38c7',
                    'universal_card_category_id' => '0199b9af-71b3-7135-9aa8-019ec88d315b',
                    'sort' => 0,
                    'template' => null,
                ],
                36 => [
                    'information_item_id' => '0199b9b1-fd83-70ed-b643-947e212d739c',
                    'universal_card_category_id' => '0199b9b1-fd96-7234-8647-8730907d3220',
                    'sort' => 0,
                    'template' => null,
                ],
                37 => [
                    'information_item_id' => '0199b9b1-feae-7254-a060-6ac731b9e1fc',
                    'universal_card_category_id' => '0199b9b1-fec1-71d8-b0a5-1050ef23a7a6',
                    'sort' => 0,
                    'template' => null,
                ],
                38 => [
                    'information_item_id' => '0199b9b1-fed3-730c-a315-852e809617c2',
                    'universal_card_category_id' => '0199b9b1-fee8-7307-8204-a573e531fa90',
                    'sort' => 0,
                    'template' => null,
                ],
                39 => [
                    'information_item_id' => '0199b9b1-ffaa-73be-b454-fa62903fe93c',
                    'universal_card_category_id' => '0199b9b1-ffbe-73d3-9c71-06d3e4906237',
                    'sort' => 0,
                    'template' => null,
                ],
                40 => [
                    'information_item_id' => '0199b9b2-0009-7101-8680-63435d6238f2',
                    'universal_card_category_id' => '0199b9b2-001c-7094-956e-dfc60e09ce05',
                    'sort' => 0,
                    'template' => null,
                ],
                41 => [
                    'information_item_id' => '0199b9b3-0600-7299-a173-75d52fa512b3',
                    'universal_card_category_id' => '0199b9b3-0616-7040-93db-6322f6fe3aee',
                    'sort' => 0,
                    'template' => null,
                ],
                42 => [
                    'information_item_id' => '0199b9b3-0759-73c1-9a73-a07505c40c93',
                    'universal_card_category_id' => '0199b9b3-076e-73a9-b010-4bf722992148',
                    'sort' => 0,
                    'template' => null,
                ],
                43 => [
                    'information_item_id' => '0199b9b3-0784-70d5-8eb5-febab8f8a7e3',
                    'universal_card_category_id' => '0199b9b3-079e-7319-b955-6a9168ac5436',
                    'sort' => 0,
                    'template' => null,
                ],
                44 => [
                    'information_item_id' => '0199b9b3-087b-7045-8da0-3c1bf37ac9fa',
                    'universal_card_category_id' => '0199b9b3-0898-73a2-899c-2e4f97dbde7f',
                    'sort' => 0,
                    'template' => null,
                ],
                45 => [
                    'information_item_id' => '0199b9b3-08f5-718b-b6b8-27f2a5b4dca5',
                    'universal_card_category_id' => '0199b9b3-090a-7174-8e58-7158d05582be',
                    'sort' => 0,
                    'template' => null,
                ],
                46 => [
                    'information_item_id' => '0199beff-e6d6-7388-83de-052ddb2b537c',
                    'universal_card_category_id' => '0199beff-e6eb-73c1-94cc-a1ad3a4fadf4',
                    'sort' => 0,
                    'template' => null,
                ],
                47 => [
                    'information_item_id' => '0199bf00-f129-71df-bad2-ddbc3b785864',
                    'universal_card_category_id' => '0199bf00-f13f-7267-b8b5-34dbe0349a74',
                    'sort' => 0,
                    'template' => null,
                ],
                48 => [
                    'information_item_id' => '0199bf01-cd44-72e9-8a9b-aaceab80ea99',
                    'universal_card_category_id' => '0199bf01-cd59-71fd-8b2e-b1b2709e7c35',
                    'sort' => 0,
                    'template' => null,
                ],
                49 => [
                    'information_item_id' => '0199bf05-448d-7197-af6d-765c0d2f498c',
                    'universal_card_category_id' => '0199bf05-44a5-7228-b558-13e69d6fd4eb',
                    'sort' => 0,
                    'template' => null,
                ],
                50 => [
                    'information_item_id' => '0199c2c8-0fed-72f8-a5a5-ea03a8f938cc',
                    'universal_card_category_id' => '0199c2c8-1005-705e-959b-cf2a04989a37',
                    'sort' => 0,
                    'template' => null,
                ],
                51 => [
                    'information_item_id' => '0199bf02-35ac-73f8-9a63-ab9ba61344ae',
                    'universal_card_category_id' => '0198ebcf-835e-70d6-8928-06f856930b7e',
                    'sort' => 0,
                    'template' => null,
                ],
                52 => [
                    'information_item_id' => '019a0672-4629-71fc-ba03-4907c52541fe',
                    'universal_card_category_id' => '019a0679-d867-72fc-803a-5cb4c77b5eec',
                    'sort' => 0,
                    'template' => null,
                ],
            ],
        ];
    }
};
