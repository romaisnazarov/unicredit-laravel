<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferMigration::class)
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
                    'id' => '0198e678-4fe8-7089-a840-957f43e18810',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '0198e672-5c4c-71c7-8e44-193d0463ef79',
                ],
                1 => [
                    'id' => '01997ade-5013-700a-920d-cf41ebd2b482',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                ],
                2 => [
                    'id' => '019856a2-7e5b-7001-b84b-4fd90c34cc54',
                    'active' => false,
                    'sort' => 2,
                    'type' => '1 ',
                    'offer_category_id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                ],
                3 => [
                    'id' => '0199bd9f-f450-7260-a793-5131f34f8911',
                    'active' => false,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '0199bd9f-f420-7070-8798-64a6ba2c542f',
                ],
                4 => [
                    'id' => '019856a2-c304-73b5-aa47-ed5775b67dbc',
                    'active' => false,
                    'sort' => 4,
                    'type' => '2 ',
                    'offer_category_id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                ],
                5 => [
                    'id' => '019856a2-e2a8-7079-9175-af6386960152',
                    'active' => false,
                    'sort' => 5,
                    'type' => '2 ',
                    'offer_category_id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                ],
                6 => [
                    'id' => '0199bd9f-f468-7238-bcbd-83843b3fd45c',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199bd9f-f420-7070-8798-64a6ba2c542f',
                ],
                7 => [
                    'id' => '01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-ab05-73e6-90fa-e6c363bdb118',
                ],
                8 => [
                    'id' => '01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-ab05-73e6-90fa-e6c363bdb118',
                ],
                9 => [
                    'id' => '019856a8-c843-736c-837b-33f8ec51597a',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-5546-7312-87ed-c805efc581e0',
                ],
                10 => [
                    'id' => '019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-5546-7312-87ed-c805efc581e0',
                ],
                11 => [
                    'id' => '01985a05-52eb-7139-b738-b923889fb0a5',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-8243-73b5-a913-7a1a835fbcb8',
                ],
                12 => [
                    'id' => '9e133782-8a42-43d1-9506-1e0f92acbe75',
                    'active' => true,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '9e0b0eb0-9e5c-4ee2-ab7f-53cdc7afced2',
                ],
                13 => [
                    'id' => '9e13379a-6d3f-4460-99a3-67499400eb7b',
                    'active' => true,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '9e0b0eb0-9e5c-4ee2-ab7f-53cdc7afced2',
                ],
                14 => [
                    'id' => '9e133712-bb63-4a56-a619-67ee5138a237',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '9e0b0e8d-2288-4279-931c-450890d4048e',
                ],
                15 => [
                    'id' => '9e133730-df4a-4cd9-94ee-f7dfb65640d4',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '9e0b0e8d-2288-4279-931c-450890d4048e',
                ],
                16 => [
                    'id' => '9e13376e-9be8-455a-a635-61db7c230969',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '9e0b0eb0-9e5c-4ee2-ab7f-53cdc7afced2',
                ],
                17 => [
                    'id' => '0198e604-0488-72f6-bfd3-62b66cdf42fe',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '0198e603-cc3c-7057-8963-02c5a9bf8607',
                ],
                18 => [
                    'id' => '0199bd9f-f489-7369-b269-1758922f2c8e',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '0199bd9f-f420-7070-8798-64a6ba2c542f',
                ],
                19 => [
                    'id' => '0199bd9f-f4aa-7227-9873-c0dcb7c1cd1f',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199bd9f-f49d-730f-8f7a-bd6be6c11064',
                ],
                20 => [
                    'id' => '0199bd9f-f4bd-7134-9f9e-0279ccaaaa4d',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '0199bd9f-f49d-730f-8f7a-bd6be6c11064',
                ],
                21 => [
                    'id' => '0198e603-e6aa-70e5-8860-4f1a9c78221c',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0198e603-cc3c-7057-8963-02c5a9bf8607',
                ],
                22 => [
                    'id' => '0198e601-e21b-708a-8660-5faeaa16b210',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '0198e601-845f-7292-a5a2-63a24ad88b5d',
                ],
                23 => [
                    'id' => '0198e612-a6d9-7013-99f3-e029b4de198f',
                    'active' => true,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0198e612-72e6-7328-8e49-0c8a807e36d4',
                ],
                24 => [
                    'id' => '0198e612-bebf-7394-ae8c-4692af02d768',
                    'active' => true,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '0198e612-72e6-7328-8e49-0c8a807e36d4',
                ],
                25 => [
                    'id' => '0198e678-3c4d-70b8-b2fd-26b098d87fa3',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0198e672-5c4c-71c7-8e44-193d0463ef79',
                ],
                26 => [
                    'id' => '9e0b1238-219f-4a04-a764-e7909e42d17c',
                    'active' => false,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '9e0997ba-d205-401b-b9a2-6ff488c34e1a',
                ],
                27 => [
                    'id' => '9e0b125c-a213-4374-9823-21cf1295e702',
                    'active' => false,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '9e0997ba-d205-401b-b9a2-6ff488c34e1a',
                ],
                28 => [
                    'id' => '9e099ae3-0c60-48b5-8720-a5b8dbc4981b',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '9e0997ba-d205-401b-b9a2-6ff488c34e1a',
                ],
                29 => [
                    'id' => '019984e2-6ff1-72a6-913c-4cc4e563f8ae',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '9e0997ba-d205-401b-b9a2-6ff488c34e1a',
                ],
                30 => [
                    'id' => '9e0b1cc9-b8f6-47c4-b716-5e4bfe8fec4c',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '9e0b0e05-5db2-47a3-8bab-90ad907e3d7b',
                ],
                31 => [
                    'id' => '9e0b1cdb-1dcd-4368-9dd7-8135e94c571f',
                    'active' => true,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '9e0b0e05-5db2-47a3-8bab-90ad907e3d7b',
                ],
                32 => [
                    'id' => '9e0b1cf9-f848-4d9f-a523-f21b874901aa',
                    'active' => true,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '9e0b0e05-5db2-47a3-8bab-90ad907e3d7b',
                ],
                33 => [
                    'id' => '0198e612-8ce7-7184-90ff-890f8685278b',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0198e612-72e6-7328-8e49-0c8a807e36d4',
                ],
                34 => [
                    'id' => '0199be41-03dc-737b-9d04-71a5b3b6db5e',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-03b2-70ec-9ed1-92301cf40a9b',
                ],
                35 => [
                    'id' => '0199be41-035c-73fd-98d5-fcc993f3b791',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-032a-71bd-ae0e-b864397b4737',
                ],
                36 => [
                    'id' => '0199be41-0381-70b9-9492-371df9a5c38a',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-0375-7087-be03-7b2252377ff4',
                ],
                37 => [
                    'id' => '0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-0375-7087-be03-7b2252377ff4',
                ],
                38 => [
                    'id' => '0199be41-03be-7168-8f28-d525b76beb87',
                    'active' => true,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0199be41-03b2-70ec-9ed1-92301cf40a9b',
                ],
                39 => [
                    'id' => '0199be41-03cd-72fa-8920-784e5c48e62f',
                    'active' => true,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '0199be41-03b2-70ec-9ed1-92301cf40a9b',
                ],
                40 => [
                    'id' => '0199b94c-a1fd-718c-99c8-7ccfd6966144',
                    'active' => false,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0199b94c-a1e2-731c-8248-c651c3e45696',
                ],
                41 => [
                    'id' => '0199b94c-a212-703f-8118-0b2b27e3bf42',
                    'active' => false,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '0199b94c-a1e2-731c-8248-c651c3e45696',
                ],
                42 => [
                    'id' => '0199b94c-a224-7271-9973-2a4ebb6c8ccd',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199b94c-a1e2-731c-8248-c651c3e45696',
                ],
                43 => [
                    'id' => '0199b94c-a246-716c-9295-c0f306121281',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '0199b94c-a1e2-731c-8248-c651c3e45696',
                ],
                44 => [
                    'id' => '0199b94c-a272-71c6-9d9c-17a35c47a6da',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199b94c-a25b-70bc-b1d5-ddea1e3e019f',
                ],
                45 => [
                    'id' => '0199be41-03fe-725d-89e2-568a70fac840',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-03f2-70bb-89e2-2c295fe4a5dc',
                ],
                46 => [
                    'id' => '0199be41-0411-71ee-b4bb-2dc7a828c044',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199be41-03f2-70bb-89e2-2c295fe4a5dc',
                ],
                47 => [
                    'id' => '0199b94c-a287-73f3-a11f-4609840c216a',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '0199b94c-a25b-70bc-b1d5-ddea1e3e019f',
                ],
                48 => [
                    'id' => '0199b94c-a2a8-7382-91e2-a010c722b101',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199b94c-a29b-736e-bfa6-5aa8429661dc',
                ],
                49 => [
                    'id' => '0199b94c-a2c2-7016-b576-9a39274d24c0',
                    'active' => true,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0199b94c-a29b-736e-bfa6-5aa8429661dc',
                ],
                50 => [
                    'id' => '0199b94c-a2d4-7136-8350-96c1f670e5b9',
                    'active' => true,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '0199b94c-a29b-736e-bfa6-5aa8429661dc',
                ],
                51 => [
                    'id' => '0199b94c-a2f1-72e5-9d2c-a9e6ad6ccf09',
                    'active' => true,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0199b94c-a2e5-70cf-ae91-9ad3c0797ae3',
                ],
                52 => [
                    'id' => '0199b94c-a303-70f8-8ed1-aef0a55a8d57',
                    'active' => true,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '0199b94c-a2e5-70cf-ae91-9ad3c0797ae3',
                ],
                53 => [
                    'id' => '0199bd9f-f4de-70d3-b11f-9d3e023ea83e',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199bd9f-f4d0-7075-b173-6ba319f7199e',
                ],
                54 => [
                    'id' => '0199bd9f-f4f9-71b3-84a9-25238b6fdaf5',
                    'active' => true,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0199bd9f-f4d0-7075-b173-6ba319f7199e',
                ],
                55 => [
                    'id' => '0199bd9f-f512-719e-a84a-26bf5bda8948',
                    'active' => true,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '0199bd9f-f4d0-7075-b173-6ba319f7199e',
                ],
                56 => [
                    'id' => '0199bd9f-f531-732f-a77a-795a619d1fb1',
                    'active' => true,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0199bd9f-f524-7289-8366-3a8979bcf7a5',
                ],
                57 => [
                    'id' => '019856a2-a46e-7116-82a1-6eccef9e826a',
                    'active' => false,
                    'sort' => 3,
                    'type' => '2 ',
                    'offer_category_id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                ],
                58 => [
                    'id' => '01997a99-7195-7064-b9ba-e7aa629f1526',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                ],
                59 => [
                    'id' => '0199bd9f-f543-70f3-af45-dc1523f2138d',
                    'active' => true,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '0199bd9f-f524-7289-8366-3a8979bcf7a5',
                ],
                60 => [
                    'id' => '0199bd9f-f555-7095-bb87-bc82fa9fd46c',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199bd9f-f524-7289-8366-3a8979bcf7a5',
                ],
                61 => [
                    'id' => '0199bd9f-f438-7006-89d4-6f55b14a1642',
                    'active' => false,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '0199bd9f-f420-7070-8798-64a6ba2c542f',
                ],
                62 => [
                    'id' => '01985a05-7f4f-7018-8a12-5a907cfedfc1',
                    'active' => false,
                    'sort' => 1,
                    'type' => '2 ',
                    'offer_category_id' => '019856a7-8243-73b5-a913-7a1a835fbcb8',
                ],
                63 => [
                    'id' => '01985a05-b5fb-7296-aea0-ba862156f7b9',
                    'active' => false,
                    'sort' => 2,
                    'type' => '2 ',
                    'offer_category_id' => '019856a7-8243-73b5-a913-7a1a835fbcb8',
                ],
                64 => [
                    'id' => '01999e64-71f9-71b9-be48-0b069baec1d1',
                    'active' => true,
                    'sort' => 1,
                    'type' => '1 ',
                    'offer_category_id' => '01981306-c652-729d-acb7-21540a0d325b',
                ],
                65 => [
                    'id' => '0198130b-0bf8-7163-986e-ee278afc1755',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '0198130a-dc50-714a-9474-5a0e5ad14303',
                ],
                66 => [
                    'id' => '01981378-bad1-707c-8758-c4d4cce374e5',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '01981310-edef-732d-b324-3e056146dec3',
                ],
                67 => [
                    'id' => '0198137b-4177-7070-93aa-769e56c2b377',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '01981311-3eae-71b5-acaf-37a38a2c7893',
                ],
                68 => [
                    'id' => '0199b94c-a315-7174-a2e7-be38f82dc5eb',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '0199b94c-a2e5-70cf-ae91-9ad3c0797ae3',
                ],
                69 => [
                    'id' => '019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'active' => true,
                    'sort' => 500,
                    'type' => '1 ',
                    'offer_category_id' => '019856a7-8243-73b5-a913-7a1a835fbcb8',
                ],
                70 => [
                    'id' => '019a058e-e7bc-7014-931e-30df875a7999',
                    'active' => true,
                    'sort' => 0,
                    'type' => '1 ',
                    'offer_category_id' => '01981306-c652-729d-acb7-21540a0d325b',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Mortgage',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Open an account',
                            'url' => '/',
                        ],
                    ],
                    'offer_id' => '9e13376e-9be8-455a-a635-61db7c230969',
                    'locale' => 'en',
                ],
                1 => [
                    'title' => 'Дебетовые карты',
                    'description' => null,
                    'buttons' => [
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/debetovye-karty/',
                        ],
                    ],
                    'offer_id' => '9e099ae3-0c60-48b5-8720-a5b8dbc4981b',
                    'locale' => 'ru',
                ],
                2 => [
                    'title' => 'Debit cards',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Apply for a card',
                            'url' => '/',
                        ],
                        2 => [
                            'name' => 'To learn more',
                            'url' => '/en/karty/debetovye-karty/',
                        ],
                    ],
                    'offer_id' => '9e099ae3-0c60-48b5-8720-a5b8dbc4981b',
                    'locale' => 'en',
                ],
                3 => [
                    'title' => 'Credit cards',
                    'description' => 'With our credit cards, you don\'t have to postpone purchases that can be made today until tomorrow!',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/karty/kreditnye-karty/',
                        ],
                    ],
                    'offer_id' => '9e0b1238-219f-4a04-a764-e7909e42d17c',
                    'locale' => 'en',
                ],
                4 => [
                    'title' => 'The PRIME contribution',
                    'description' => 'Place new funds and earn more',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => 'en/vklady-i-investitsii/vklad-prime/',
                        ],
                    ],
                    'offer_id' => '9e0b1cdb-1dcd-4368-9dd7-8135e94c571f',
                    'locale' => 'en',
                ],
                5 => [
                    'title' => 'Investment insurance',
                    'description' => 'Programs with 100% capital protection and high returns',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/vklady-i-investitsii/investitsionnoe-strahovanie/',
                        ],
                    ],
                    'offer_id' => '9e0b1cf9-f848-4d9f-a523-f21b874901aa',
                    'locale' => 'en',
                ],
                6 => [
                    'title' => 'Программы инвестиционного страхования жизни',
                    'description' => null,
                    'buttons' => [
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/vklady-i-investitsii/investitsionnoe-strahovanie/strahovanie-zhizni-s-doveritelnym-upravleniem-investor-41/',
                        ],
                    ],
                    'offer_id' => '9e0b1cc9-b8f6-47c4-b716-5e4bfe8fec4c',
                    'locale' => 'ru',
                ],
                7 => [
                    'title' => 'Доверительное управление. Стратегии получения дохода в рублях',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/doveritel-noe-upravlenie-strategiya-likvidnye-investitsii-yunikredit-bank/',
                        ],
                    ],
                    'offer_id' => '9e0b1cdb-1dcd-4368-9dd7-8135e94c571f',
                    'locale' => 'ru',
                ],
                8 => [
                    'title' => 'Паевые инвестиционные фонды',
                    'description' => 'Используйте широкие возможности, которые предоставляют инвестиционные продукты ЮниКредит Банка',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/vklady-i-investitsii/investitsionye-fondy/',
                        ],
                    ],
                    'offer_id' => '9e0b1cf9-f848-4d9f-a523-f21b874901aa',
                    'locale' => 'ru',
                ],
                9 => [
                    'title' => 'Премиальная карта PRIME',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Оформить карту',
                            'url' => '#',
                        ],
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '#',
                        ],
                    ],
                    'offer_id' => '9e133712-bb63-4a56-a619-67ee5138a237',
                    'locale' => 'ru',
                ],
                10 => [
                    'title' => 'Премиальная карта EXTRA',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Оформить карту',
                            'url' => '#',
                        ],
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/debetovye-karty/premialnaya-karta-extra',
                        ],
                    ],
                    'offer_id' => '9e133730-df4a-4cd9-94ee-f7dfb65640d4',
                    'locale' => 'ru',
                ],
                11 => [
                    'title' => 'Ипотека',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/kredity-i-ipoteka/ipoteka',
                        ],
                    ],
                    'offer_id' => '9e13376e-9be8-455a-a635-61db7c230969',
                    'locale' => 'ru',
                ],
                12 => [
                    'title' => 'Cashback',
                    'description' => 'Discover the world of UniCredit Bank\'s loyalty program: get all the benefits in one card',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/karty/programma-loyalnosti',
                        ],
                    ],
                    'offer_id' => '9e0b125c-a213-4374-9823-21cf1295e702',
                    'locale' => 'en',
                ],
                13 => [
                    'title' => 'Кредитные карты',
                    'description' => 'С нашими кредитными картами не нужно откладывать на завтра покупки, которые можно сделать сегодня!',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/kreditnye-karty/',
                        ],
                    ],
                    'offer_id' => '9e0b1238-219f-4a04-a764-e7909e42d17c',
                    'locale' => 'ru',
                ],
                14 => [
                    'title' => 'Кэшбэк',
                    'description' => 'Откройте для себя мир программы лояльности ЮниКредит Банка: получите все преимущества в одной карте',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/programma-loyalnosti',
                        ],
                    ],
                    'offer_id' => '9e0b125c-a213-4374-9823-21cf1295e702',
                    'locale' => 'ru',
                ],
                15 => [
                    'title' => 'Current Click account',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Open an account',
                            'url' => '/',
                        ],
                        2 => [
                            'name' => 'To learn more',
                            'url' => '/en/vklady-i-investitsii/tekuschiy-schet-klik/',
                        ],
                    ],
                    'offer_id' => '9e0b1cc9-b8f6-47c4-b716-5e4bfe8fec4c',
                    'locale' => 'en',
                ],
                16 => [
                    'title' => 'Автокредиты',
                    'description' => 'Оформляйте кредит в автосалоне или любом отделении банка с выгодными условиями от ведущих автопроизводителей',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/kredity-i-ipoteka/avtokredit/',
                        ],
                    ],
                    'offer_id' => '9e133782-8a42-43d1-9506-1e0f92acbe75',
                    'locale' => 'ru',
                ],
                17 => [
                    'title' => 'Car loans',
                    'description' => 'Apply for a loan at a car dealership or any bank branch with favorable terms from leading automakers.',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/kredity-i-ipoteka/avtokredit',
                        ],
                    ],
                    'offer_id' => '9e133782-8a42-43d1-9506-1e0f92acbe75',
                    'locale' => 'en',
                ],
                18 => [
                    'title' => 'Consumer credit',
                    'description' => 'A loan for any purpose, as well as the opportunity to refund up to 10% of the purchase amount',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/kredity-i-ipoteka/potrebitelskiy-kredit/',
                        ],
                    ],
                    'offer_id' => '9e13379a-6d3f-4460-99a3-67499400eb7b',
                    'locale' => 'en',
                ],
                19 => [
                    'title' => 'Потребительский кредит',
                    'description' => 'Кредит на любые цели, а также возможность вернуть до 10%<br>от суммы покупок',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/kredity-i-ipoteka/potrebitelskiy-kredit/',
                        ],
                    ],
                    'offer_id' => '9e13379a-6d3f-4460-99a3-67499400eb7b',
                    'locale' => 'ru',
                ],
                20 => [
                    'title' => 'Управление ликвидностью',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/upravlenie-likvidnost-yu',
                        ],
                    ],
                    'offer_id' => '019856a8-c843-736c-837b-33f8ec51597a',
                    'locale' => 'ru',
                ],
                21 => [
                    'title' => 'Карточные решения',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/kartochnye-resheniya/',
                        ],
                    ],
                    'offer_id' => '019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'locale' => 'ru',
                ],
                22 => [
                    'title' => 'Срочные вклады',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/depozity',
                        ],
                    ],
                    'offer_id' => '01985a05-52eb-7139-b738-b923889fb0a5',
                    'locale' => 'ru',
                ],
                23 => [
                    'title' => 'Облигации',
                    'description' => 'Полный спектр услуг по выпуску, размещению и обслуживанию облигационных займов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/obligatsii',
                        ],
                    ],
                    'offer_id' => '01985a05-b5fb-7296-aea0-ba862156f7b9',
                    'locale' => 'ru',
                ],
                24 => [
                    'title' => 'Депозиты',
                    'description' => 'Гибкий график размещения и&nbsp;возврата депозитов в&nbsp;рублях и&nbsp;иностранной валюте для корпоративных клиентов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/depozity/',
                        ],
                    ],
                    'offer_id' => '0198e612-a6d9-7013-99f3-e029b4de198f',
                    'locale' => 'ru',
                ],
                25 => [
                    'title' => 'Брокерские услуги',
                    'description' => 'АО ЮниКредит Банк предлагает брокерское обслуживание с ценными бумагами',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/brokerskie-uslugi/',
                        ],
                    ],
                    'offer_id' => '0198e612-bebf-7394-ae8c-4692af02d768',
                    'locale' => 'ru',
                ],
                26 => [
                    'title' => 'Факторинг',
                    'description' => 'Работа с контрагентами на условиях отсрочки платежа',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '#',
                        ],
                    ],
                    'offer_id' => '019856a2-c304-73b5-aa47-ed5775b67dbc',
                    'locale' => 'ru',
                ],
                27 => [
                    'title' => 'Корпоративное кредитование',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '#',
                        ],
                    ],
                    'offer_id' => '019856a2-7e5b-7001-b84b-4fd90c34cc54',
                    'locale' => 'ru',
                ],
                28 => [
                    'title' => 'Планирование и защита',
                    'description' => 'Чтобы гарантировать финансовую защиту вашего благосостояния в трудных ситуациях, мы предлагаем вам специальные программы страхования',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/private-banking/strahovanie',
                        ],
                    ],
                    'offer_id' => '0198137b-4177-7070-93aa-769e56c2b377',
                    'locale' => 'ru',
                ],
                29 => [
                    'title' => 'Лизинг',
                    'description' => 'Широкий спектр услуг в соответствии с лучшей мировой практикой',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '#',
                        ],
                    ],
                    'offer_id' => '019856a2-a46e-7116-82a1-6eccef9e826a',
                    'locale' => 'ru',
                ],
                30 => [
                    'title' => 'Бивалютные депозиты',
                    'description' => 'Гибкий график размещения и возврата депозитов в рублях и иностранной валюте',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/depozity',
                        ],
                    ],
                    'offer_id' => '01985a05-7f4f-7018-8a12-5a907cfedfc1',
                    'locale' => 'ru',
                ],
                31 => [
                    'title' => 'Расчётно-кассовое обслуживание',
                    'description' => 'Специально для привилегированных клиентов мы создаём комфортные условия обслуживания и стараемся постоянно совершенствовать наши услуги, учитывая все пожелания и индивидуальные потребности',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/private-banking/raschetno-kassovoe-obsluzhivanie',
                        ],
                    ],
                    'offer_id' => '0198130b-0bf8-7163-986e-ee278afc1755',
                    'locale' => 'ru',
                ],
                32 => [
                    'title' => 'Инвестирование',
                    'description' => 'Мы сторонники долгосрочного подхода к инвестированию, составления диверсифицированного портфеля с учётом соотношения потенциального дохода и риска',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/private-banking/investirovanie',
                        ],
                    ],
                    'offer_id' => '01981378-bad1-707c-8758-c4d4cce374e5',
                    'locale' => 'ru',
                ],
                33 => [
                    'title' => 'Торговое и экспортное финансирование',
                    'description' => 'Специалисты Банка предоставляют  высокопрофессиональные услуги и консультации  по различным видам гарантий и аккредитивов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/trade-export-finance/',
                        ],
                    ],
                    'offer_id' => '0198e603-e6aa-70e5-8860-4f1a9c78221c',
                    'locale' => 'ru',
                ],
                34 => [
                    'title' => 'Депозитарные услуги',
                    'description' => 'Широкий перечень услуг по хранению  и обслуживанию ценных бумаг депонентов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/depozitarnye-uslugi-i-edo-dlya-finansovyh-institutov',
                        ],
                    ],
                    'offer_id' => '0198e604-0488-72f6-bfd3-62b66cdf42fe',
                    'locale' => 'ru',
                ],
                35 => [
                    'title' => 'Лизинг',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/lizing',
                        ],
                    ],
                    'offer_id' => '01997a99-7195-7064-b9ba-e7aa629f1526',
                    'locale' => 'ru',
                ],
                36 => [
                    'title' => 'Финансирование, синдицированные и&nbsp;клубные кредиты',
                    'description' => 'Специалисты банка помогут определить наиболее удобную форму кредитования, учитывая специфику каждого бизнеса',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/finansirovanie/',
                        ],
                    ],
                    'offer_id' => '0198e601-e21b-708a-8660-5faeaa16b210',
                    'locale' => 'ru',
                ],
                37 => [
                    'title' => 'Финансовые рынки',
                    'description' => 'Широкий спектр продуктов для работы  на денежном, валютном и процентном рынках',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/finansovye-rynki-i-obligatsii',
                        ],
                    ],
                    'offer_id' => '0198e678-3c4d-70b8-b2fd-26b098d87fa3',
                    'locale' => 'ru',
                ],
                38 => [
                    'title' => 'Корпоративные финансы',
                    'description' => 'Корпоративные финансы и&nbsp;рынки капитала&nbsp;— полный спектр консультационных услуг',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/korporativnye-finansy',
                        ],
                    ],
                    'offer_id' => '0198e678-4fe8-7089-a840-957f43e18810',
                    'locale' => 'ru',
                ],
                39 => [
                    'title' => 'Финансирование торговли',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/finansirovanie-torgovli',
                        ],
                    ],
                    'offer_id' => '01997ade-5013-700a-920d-cf41ebd2b482',
                    'locale' => 'ru',
                ],
                40 => [
                    'title' => 'Финансирование торговли',
                    'description' => 'Профессиональные услуги и консультации по гарантиям и аккредитивам',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '#',
                        ],
                    ],
                    'offer_id' => '019856a2-e2a8-7079-9175-af6386960152',
                    'locale' => 'ru',
                ],
                41 => [
                    'title' => 'Депозитарий',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/depozitariy-i-edo-dlya-korporativnyh-klientov',
                        ],
                    ],
                    'offer_id' => '01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'locale' => 'ru',
                ],
                42 => [
                    'title' => 'Финансовые рынки',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/produkty-i-operatsii-na-finansovyh-rynkah',
                        ],
                    ],
                    'offer_id' => '01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'locale' => 'ru',
                ],
                43 => [
                    'title' => 'Автокредиты',
                    'description' => 'Оформляйте кредит в автосалоне или любом отделении банка с выгодными условиями от ведущих автопроизводителей',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/kredity-i-ipoteka/avtokredit/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2f1-72e5-9d2c-a9e6ad6ccf09',
                    'locale' => 'ru',
                ],
                44 => [
                    'title' => 'Программа страхования карточных рисков',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/rekomendatsii-po-bezopasnomu-ispol-zovaniyu-bankovskih-kart/',
                        ],
                    ],
                    'offer_id' => '019984e2-6ff1-72a6-913c-4cc4e563f8ae',
                    'locale' => 'ru',
                ],
                45 => [
                    'title' => 'Операции на валютном и процентном рынках',
                    'description' => 'Широкий спектр продуктов для работы на денежном, валютном и процентном рынках',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/operatsii-na-valyutnom-i-protsentnom-rynkah',
                        ],
                    ],
                    'offer_id' => '0198e612-8ce7-7184-90ff-890f8685278b',
                    'locale' => 'ru',
                ],
                46 => [
                    'title' => 'Сейфовая ячейка',
                    'description' => null,
                    'buttons' => null,
                    'offer_id' => '01999e64-71f9-71b9-be48-0b069baec1d1',
                    'locale' => 'ru',
                ],
                47 => [
                    'title' => 'Credit cards',
                    'description' => 'With our credit cards, you don\'t have to postpone purchases that can be made today until tomorrow!',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/karty/kreditnye-karty/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a1fd-718c-99c8-7ccfd6966144',
                    'locale' => 'en',
                ],
                48 => [
                    'title' => 'Кредитные карты',
                    'description' => 'С нашими кредитными картами не нужно откладывать на завтра покупки, которые можно сделать сегодня!',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/kreditnye-karty/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a1fd-718c-99c8-7ccfd6966144',
                    'locale' => 'ru',
                ],
                49 => [
                    'title' => 'Кэшбэк',
                    'description' => 'Откройте для себя мир программы лояльности ЮниКредит Банка: получите все преимущества в одной карте',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/programma-loyalnosti',
                        ],
                    ],
                    'offer_id' => '0199b94c-a212-703f-8118-0b2b27e3bf42',
                    'locale' => 'ru',
                ],
                50 => [
                    'title' => 'Cashback',
                    'description' => 'Discover the world of UniCredit Bank\'s loyalty program: get all the benefits in one card',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/karty/programma-loyalnosti',
                        ],
                    ],
                    'offer_id' => '0199b94c-a212-703f-8118-0b2b27e3bf42',
                    'locale' => 'en',
                ],
                51 => [
                    'title' => 'Дебетовые карты',
                    'description' => null,
                    'buttons' => [
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/debetovye-karty/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a224-7271-9973-2a4ebb6c8ccd',
                    'locale' => 'ru',
                ],
                52 => [
                    'title' => 'Debit cards',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Apply for a card',
                            'url' => '/',
                        ],
                        2 => [
                            'name' => 'To learn more',
                            'url' => '/en/karty/debetovye-karty/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a224-7271-9973-2a4ebb6c8ccd',
                    'locale' => 'en',
                ],
                53 => [
                    'title' => 'Программа страхования карточных рисков',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/rekomendatsii-po-bezopasnomu-ispol-zovaniyu-bankovskih-kart/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a246-716c-9295-c0f306121281',
                    'locale' => 'ru',
                ],
                54 => [
                    'title' => 'Премиальная карта PRIME',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Оформить карту',
                            'url' => '#',
                        ],
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '#',
                        ],
                    ],
                    'offer_id' => '0199b94c-a272-71c6-9d9c-17a35c47a6da',
                    'locale' => 'ru',
                ],
                55 => [
                    'title' => 'Премиальная карта EXTRA',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Оформить карту',
                            'url' => '#',
                        ],
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/debetovye-karty/premialnaya-karta-extra',
                        ],
                    ],
                    'offer_id' => '0199b94c-a287-73f3-a11f-4609840c216a',
                    'locale' => 'ru',
                ],
                56 => [
                    'title' => 'Программы инвестиционного страхования жизни',
                    'description' => null,
                    'buttons' => [
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/vklady-i-investitsii/investitsionnoe-strahovanie/strahovanie-zhizni-s-doveritelnym-upravleniem-investor-41/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2a8-7382-91e2-a010c722b101',
                    'locale' => 'ru',
                ],
                57 => [
                    'title' => 'Current Click account',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Open an account',
                            'url' => '/',
                        ],
                        2 => [
                            'name' => 'To learn more',
                            'url' => '/en/vklady-i-investitsii/tekuschiy-schet-klik/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2a8-7382-91e2-a010c722b101',
                    'locale' => 'en',
                ],
                58 => [
                    'title' => 'Доверительное управление. Стратегии получения дохода в рублях',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/doveritel-noe-upravlenie-strategiya-likvidnye-investitsii-yunikredit-bank/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2c2-7016-b576-9a39274d24c0',
                    'locale' => 'ru',
                ],
                59 => [
                    'title' => 'The PRIME contribution',
                    'description' => 'Place new funds and earn more',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => 'en/vklady-i-investitsii/vklad-prime/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2c2-7016-b576-9a39274d24c0',
                    'locale' => 'en',
                ],
                60 => [
                    'title' => 'Паевые инвестиционные фонды',
                    'description' => 'Используйте широкие возможности, которые предоставляют инвестиционные продукты ЮниКредит Банка',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/vklady-i-investitsii/investitsionye-fondy/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2d4-7136-8350-96c1f670e5b9',
                    'locale' => 'ru',
                ],
                61 => [
                    'title' => 'Investment insurance',
                    'description' => 'Programs with 100% capital protection and high returns',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/vklady-i-investitsii/investitsionnoe-strahovanie/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2d4-7136-8350-96c1f670e5b9',
                    'locale' => 'en',
                ],
                62 => [
                    'title' => 'Car loans',
                    'description' => 'Apply for a loan at a car dealership or any bank branch with favorable terms from leading automakers.',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/kredity-i-ipoteka/avtokredit',
                        ],
                    ],
                    'offer_id' => '0199b94c-a2f1-72e5-9d2c-a9e6ad6ccf09',
                    'locale' => 'en',
                ],
                63 => [
                    'title' => 'Consumer credit',
                    'description' => 'A loan for any purpose, as well as the opportunity to refund up to 10% of the purchase amount',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/kredity-i-ipoteka/potrebitelskiy-kredit/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a303-70f8-8ed1-aef0a55a8d57',
                    'locale' => 'en',
                ],
                64 => [
                    'title' => 'Потребительский кредит',
                    'description' => 'Кредит на любые цели, а также возможность вернуть до 10%<br>от суммы покупок',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/kredity-i-ipoteka/potrebitelskiy-kredit/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a303-70f8-8ed1-aef0a55a8d57',
                    'locale' => 'ru',
                ],
                65 => [
                    'title' => 'Ипотека',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/kredity-i-ipoteka/ipoteka',
                        ],
                    ],
                    'offer_id' => '0199b94c-a315-7174-a2e7-be38f82dc5eb',
                    'locale' => 'ru',
                ],
                66 => [
                    'title' => 'Mortgage',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Open an account',
                            'url' => '/',
                        ],
                    ],
                    'offer_id' => '0199b94c-a315-7174-a2e7-be38f82dc5eb',
                    'locale' => 'en',
                ],
                67 => [
                    'title' => 'Credit cards',
                    'description' => 'With our credit cards, you don\'t have to postpone purchases that can be made today until tomorrow!',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/karty/kreditnye-karty/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f438-7006-89d4-6f55b14a1642',
                    'locale' => 'en',
                ],
                68 => [
                    'title' => 'Кредитные карты',
                    'description' => 'С нашими кредитными картами не нужно откладывать на завтра покупки, которые можно сделать сегодня!',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/kreditnye-karty/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f438-7006-89d4-6f55b14a1642',
                    'locale' => 'ru',
                ],
                69 => [
                    'title' => 'Кэшбэк',
                    'description' => 'Откройте для себя мир программы лояльности ЮниКредит Банка: получите все преимущества в одной карте',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/programma-loyalnosti',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f450-7260-a793-5131f34f8911',
                    'locale' => 'ru',
                ],
                70 => [
                    'title' => 'Cashback',
                    'description' => 'Discover the world of UniCredit Bank\'s loyalty program: get all the benefits in one card',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/karty/programma-loyalnosti',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f450-7260-a793-5131f34f8911',
                    'locale' => 'en',
                ],
                71 => [
                    'title' => 'Дебетовые карты',
                    'description' => null,
                    'buttons' => [
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/debetovye-karty/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f468-7238-bcbd-83843b3fd45c',
                    'locale' => 'ru',
                ],
                72 => [
                    'title' => 'Debit cards',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Apply for a card',
                            'url' => '/',
                        ],
                        2 => [
                            'name' => 'To learn more',
                            'url' => '/en/karty/debetovye-karty/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f468-7238-bcbd-83843b3fd45c',
                    'locale' => 'en',
                ],
                73 => [
                    'title' => 'Программа страхования карточных рисков',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/rekomendatsii-po-bezopasnomu-ispol-zovaniyu-bankovskih-kart/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f489-7369-b269-1758922f2c8e',
                    'locale' => 'ru',
                ],
                74 => [
                    'title' => 'Премиальная карта PRIME',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Оформить карту',
                            'url' => '#',
                        ],
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '#',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f4aa-7227-9873-c0dcb7c1cd1f',
                    'locale' => 'ru',
                ],
                75 => [
                    'title' => 'Премиальная карта EXTRA',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Оформить карту',
                            'url' => '#',
                        ],
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/karty/debetovye-karty/premialnaya-karta-extra',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f4bd-7134-9f9e-0279ccaaaa4d',
                    'locale' => 'ru',
                ],
                76 => [
                    'title' => 'Программы инвестиционного страхования жизни',
                    'description' => null,
                    'buttons' => [
                        2 => [
                            'name' => 'Узнать больше',
                            'url' => '/vklady-i-investitsii/investitsionnoe-strahovanie/strahovanie-zhizni-s-doveritelnym-upravleniem-investor-41/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f4de-70d3-b11f-9d3e023ea83e',
                    'locale' => 'ru',
                ],
                77 => [
                    'title' => 'Current Click account',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Open an account',
                            'url' => '/',
                        ],
                        2 => [
                            'name' => 'To learn more',
                            'url' => '/en/vklady-i-investitsii/tekuschiy-schet-klik/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f4de-70d3-b11f-9d3e023ea83e',
                    'locale' => 'en',
                ],
                78 => [
                    'title' => 'Доверительное управление. Стратегии получения дохода в рублях',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/doveritel-noe-upravlenie-strategiya-likvidnye-investitsii-yunikredit-bank/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f4f9-71b3-84a9-25238b6fdaf5',
                    'locale' => 'ru',
                ],
                79 => [
                    'title' => 'The PRIME contribution',
                    'description' => 'Place new funds and earn more',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => 'en/vklady-i-investitsii/vklad-prime/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f4f9-71b3-84a9-25238b6fdaf5',
                    'locale' => 'en',
                ],
                80 => [
                    'title' => 'Паевые инвестиционные фонды',
                    'description' => 'Используйте широкие возможности, которые предоставляют инвестиционные продукты ЮниКредит Банка',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/vklady-i-investitsii/investitsionye-fondy/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f512-719e-a84a-26bf5bda8948',
                    'locale' => 'ru',
                ],
                81 => [
                    'title' => 'Investment insurance',
                    'description' => 'Programs with 100% capital protection and high returns',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/vklady-i-investitsii/investitsionnoe-strahovanie/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f512-719e-a84a-26bf5bda8948',
                    'locale' => 'en',
                ],
                82 => [
                    'title' => 'Автокредиты',
                    'description' => 'Оформляйте кредит в автосалоне или любом отделении банка с выгодными условиями от ведущих автопроизводителей',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/kredity-i-ipoteka/avtokredit/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f531-732f-a77a-795a619d1fb1',
                    'locale' => 'ru',
                ],
                83 => [
                    'title' => 'Car loans',
                    'description' => 'Apply for a loan at a car dealership or any bank branch with favorable terms from leading automakers.',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/kredity-i-ipoteka/avtokredit',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f531-732f-a77a-795a619d1fb1',
                    'locale' => 'en',
                ],
                84 => [
                    'title' => 'Consumer credit',
                    'description' => 'A loan for any purpose, as well as the opportunity to refund up to 10% of the purchase amount',
                    'buttons' => [
                        1 => [
                            'name' => 'To learn more',
                            'url' => '/en/kredity-i-ipoteka/potrebitelskiy-kredit/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f543-70f3-af45-dc1523f2138d',
                    'locale' => 'en',
                ],
                85 => [
                    'title' => 'Потребительский кредит',
                    'description' => 'Кредит на любые цели, а также возможность вернуть до 10%<br>от суммы покупок',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/kredity-i-ipoteka/potrebitelskiy-kredit/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f543-70f3-af45-dc1523f2138d',
                    'locale' => 'ru',
                ],
                86 => [
                    'title' => 'Ипотека',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/kredity-i-ipoteka/ipoteka',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f555-7095-bb87-bc82fa9fd46c',
                    'locale' => 'ru',
                ],
                87 => [
                    'title' => 'Mortgage',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Open an account',
                            'url' => '/',
                        ],
                    ],
                    'offer_id' => '0199bd9f-f555-7095-bb87-bc82fa9fd46c',
                    'locale' => 'en',
                ],
                88 => [
                    'title' => 'Финансирование, синдицированные и&nbsp;клубные кредиты',
                    'description' => 'Специалисты банка помогут определить наиболее удобную форму кредитования, учитывая специфику каждого бизнеса',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/finansirovanie/',
                        ],
                    ],
                    'offer_id' => '0199be41-035c-73fd-98d5-fcc993f3b791',
                    'locale' => 'ru',
                ],
                89 => [
                    'title' => 'Депозитарные услуги',
                    'description' => 'Широкий перечень услуг по хранению  и обслуживанию ценных бумаг депонентов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/depozitarnye-uslugi-i-edo-dlya-finansovyh-institutov',
                        ],
                    ],
                    'offer_id' => '0199be41-0381-70b9-9492-371df9a5c38a',
                    'locale' => 'ru',
                ],
                90 => [
                    'title' => 'Торговое и экспортное финансирование',
                    'description' => 'Специалисты Банка предоставляют  высокопрофессиональные услуги и консультации  по различным видам гарантий и аккредитивов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/trade-export-finance/',
                        ],
                    ],
                    'offer_id' => '0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'locale' => 'ru',
                ],
                91 => [
                    'title' => 'Депозиты',
                    'description' => 'Гибкий график размещения и&nbsp;возврата депозитов в&nbsp;рублях и&nbsp;иностранной валюте для корпоративных клиентов',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/depozity/',
                        ],
                    ],
                    'offer_id' => '0199be41-03be-7168-8f28-d525b76beb87',
                    'locale' => 'ru',
                ],
                92 => [
                    'title' => 'Брокерские услуги',
                    'description' => 'АО ЮниКредит Банк предлагает брокерское обслуживание с ценными бумагами',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/brokerskie-uslugi/',
                        ],
                    ],
                    'offer_id' => '0199be41-03cd-72fa-8920-784e5c48e62f',
                    'locale' => 'ru',
                ],
                93 => [
                    'title' => 'Операции на валютном и процентном рынках',
                    'description' => 'Широкий спектр продуктов для работы на денежном, валютном и процентном рынках',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/operatsii-na-valyutnom-i-protsentnom-rynkah',
                        ],
                    ],
                    'offer_id' => '0199be41-03dc-737b-9d04-71a5b3b6db5e',
                    'locale' => 'ru',
                ],
                94 => [
                    'title' => 'Корпоративные финансы',
                    'description' => 'Корпоративные финансы и&nbsp;рынки капитала&nbsp;— полный спектр консультационных услуг',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/korporativnye-finansy',
                        ],
                    ],
                    'offer_id' => '0199be41-03fe-725d-89e2-568a70fac840',
                    'locale' => 'ru',
                ],
                95 => [
                    'title' => 'Финансовые рынки',
                    'description' => 'Широкий спектр продуктов для работы  на денежном, валютном и процентном рынках',
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/finansovym-institutam/finansovye-rynki-i-obligatsii',
                        ],
                    ],
                    'offer_id' => '0199be41-0411-71ee-b4bb-2dc7a828c044',
                    'locale' => 'ru',
                ],
                96 => [
                    'title' => 'Облигации',
                    'description' => null,
                    'buttons' => [
                        1 => [
                            'name' => 'Узнать больше',
                            'url' => '/korporativnym-klientam/obligatsii',
                        ],
                    ],
                    'offer_id' => '019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'locale' => 'ru',
                ],
                97 => [
                    'title' => 'Специальный депозит «Плюс»',
                    'description' => null,
                    'buttons' => null,
                    'offer_id' => '019a058e-e7bc-7014-931e-30df875a7999',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/08/29/1d3225094c915152d4fe08ee89c28f0e794b0e70.png',
                    'key' => 'translation|en|9e13376e-9be8-455a-a635-61db7c230969',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                1 => [
                    'path' => '2025/08/29/362f6fd1e7f10ff6c393e6986caf707b21cda06b.png',
                    'key' => 'translation|en|9e13376e-9be8-455a-a635-61db7c230969',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                2 => [
                    'path' => '2025/09/26/52c70bda5b4292f23976296a23148546583f29aa.jpg',
                    'key' => 'translation|ru|9e099ae3-0c60-48b5-8720-a5b8dbc4981b',
                    'original_name' => '1.jpg',
                    'group' => 'offer_xxl',
                ],
                3 => [
                    'path' => '2025/09/26/ff2f29f74a42c00fe142c0a47e5d803901d962e7.jpg',
                    'key' => 'translation|ru|9e099ae3-0c60-48b5-8720-a5b8dbc4981b',
                    'original_name' => '2.jpg',
                    'group' => 'offer_lg',
                ],
                4 => [
                    'path' => '2025/09/26/e2aa4ae73730f48f9831bc553295bf22e212a69f.jpg',
                    'key' => 'translation|ru|9e099ae3-0c60-48b5-8720-a5b8dbc4981b',
                    'original_name' => '3.jpg',
                    'group' => 'offer_xs',
                ],
                5 => [
                    'path' => '2025/08/29/1d3225094c915152d4fe08ee89c28f0e794b0e70.png',
                    'key' => 'translation|en|9e099ae3-0c60-48b5-8720-a5b8dbc4981b',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                6 => [
                    'path' => '2025/08/29/362f6fd1e7f10ff6c393e6986caf707b21cda06b.png',
                    'key' => 'translation|en|9e099ae3-0c60-48b5-8720-a5b8dbc4981b',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                7 => [
                    'path' => '2025/09/26/8a65b0d2503e85fa5464182198628c6fba991845.webp',
                    'key' => 'translation|ru|9e0b1cc9-b8f6-47c4-b716-5e4bfe8fec4c',
                    'original_name' => '2.webp',
                    'group' => 'offer_lg',
                ],
                8 => [
                    'path' => '2025/08/29/69a1205131f62c0ff790ba0d822ffa8af10c3f1a.webp',
                    'key' => 'translation|ru|9e133712-bb63-4a56-a619-67ee5138a237',
                    'original_name' => 'offers-cards-2-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                9 => [
                    'path' => '2025/08/29/b9b8d4611a61bb6f77e98ab621826e8d19136647.webp',
                    'key' => 'translation|ru|9e133712-bb63-4a56-a619-67ee5138a237',
                    'original_name' => 'offers-cards-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                10 => [
                    'path' => '2025/08/29/7598f3e0fa798cdc8765c1e9c08ba412fefc2bc3.webp',
                    'key' => 'translation|ru|9e133712-bb63-4a56-a619-67ee5138a237',
                    'original_name' => 'offers-cards-2-xs.webp',
                    'group' => 'offer_xs',
                ],
                11 => [
                    'path' => '2025/08/29/b07eb8e6db1ef3e22633584051f323d9d35032a3.webp',
                    'key' => 'translation|ru|9e133730-df4a-4cd9-94ee-f7dfb65640d4',
                    'original_name' => 'offers-cards-3-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                12 => [
                    'path' => '2025/08/29/57723de05385c38eafd7d8a0463c6331989a447a.webp',
                    'key' => 'translation|ru|9e133730-df4a-4cd9-94ee-f7dfb65640d4',
                    'original_name' => 'offers-cards-3-lg.webp',
                    'group' => 'offer_lg',
                ],
                13 => [
                    'path' => '2025/08/29/6966afae1b0dbf92339d4c06710de14a9e3289a8.webp',
                    'key' => 'translation|ru|9e133730-df4a-4cd9-94ee-f7dfb65640d4',
                    'original_name' => 'offers-cards-3-xs.webp',
                    'group' => 'offer_xs',
                ],
                14 => [
                    'path' => '2025/08/29/a0a52a28f18dc0fcc3680258b59a6c2c64b265ca.webp',
                    'key' => 'translation|ru|9e13376e-9be8-455a-a635-61db7c230969',
                    'original_name' => 'offers-credits-lg.webp',
                    'group' => 'offer_lg',
                ],
                15 => [
                    'path' => '2025/08/29/1d3225094c915152d4fe08ee89c28f0e794b0e70.png',
                    'key' => 'translation|en|9e0b1cc9-b8f6-47c4-b716-5e4bfe8fec4c',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                16 => [
                    'path' => '2025/08/29/362f6fd1e7f10ff6c393e6986caf707b21cda06b.png',
                    'key' => 'translation|en|9e0b1cc9-b8f6-47c4-b716-5e4bfe8fec4c',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                17 => [
                    'path' => '2025/08/29/a738da1d098556846141cd77497b58a8b5f18784.webp',
                    'key' => 'translation|ru|019856a8-c843-736c-837b-33f8ec51597a',
                    'original_name' => 'business-cards-lg.webp',
                    'group' => 'offer_xxl',
                ],
                18 => [
                    'path' => '2025/08/29/a738da1d098556846141cd77497b58a8b5f18784.webp',
                    'key' => 'translation|ru|019856a8-c843-736c-837b-33f8ec51597a',
                    'original_name' => 'business-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                19 => [
                    'path' => '2025/08/29/44361a6126a0afeaca604e19d5dd4e38b6251072.webp',
                    'key' => 'translation|ru|019856a8-c843-736c-837b-33f8ec51597a',
                    'original_name' => 'business-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
                20 => [
                    'path' => '2025/08/29/f3babcd0892366b1078ed0e232b9a884b4793bef.webp',
                    'key' => 'translation|ru|019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'original_name' => 'business-cards-2-lg.webp',
                    'group' => 'offer_xxl',
                ],
                21 => [
                    'path' => '2025/08/29/f3babcd0892366b1078ed0e232b9a884b4793bef.webp',
                    'key' => 'translation|ru|019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'original_name' => 'business-cards-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                22 => [
                    'path' => '2025/08/29/0ceb8c21f7533967ff93253d9d0d0c1a1907ac98.webp',
                    'key' => 'translation|ru|019856a8-e8a4-7033-ab29-8f67c1efa0f8',
                    'original_name' => 'business-cards-2-xs.webp',
                    'group' => 'offer_xs',
                ],
                23 => [
                    'path' => '2025/08/29/297932114f7eb3c0e8f2b712d7adb985c68b868e.webp',
                    'key' => 'translation|ru|01985a05-52eb-7139-b738-b923889fb0a5',
                    'original_name' => 'acommodation-cards-lg.webp',
                    'group' => 'offer_xxl',
                ],
                24 => [
                    'path' => '2025/08/29/297932114f7eb3c0e8f2b712d7adb985c68b868e.webp',
                    'key' => 'translation|ru|01985a05-52eb-7139-b738-b923889fb0a5',
                    'original_name' => 'acommodation-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                25 => [
                    'path' => '2025/08/29/3eb3e03e5f1a211577915b1af72d5149600139de.webp',
                    'key' => 'translation|ru|01985a05-52eb-7139-b738-b923889fb0a5',
                    'original_name' => 'acommodation-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
                26 => [
                    'path' => '2025/08/29/a9822312462541e3aafe4eb59d66f2f9a3bddf6c.webp',
                    'key' => 'translation|ru|019856a2-7e5b-7001-b84b-4fd90c34cc54',
                    'original_name' => 'finance-cards-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                27 => [
                    'path' => '2025/08/29/c018ca725744953af904533f0ec1e4611165721b.webp',
                    'key' => 'translation|ru|019856a2-7e5b-7001-b84b-4fd90c34cc54',
                    'original_name' => 'finance-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                28 => [
                    'path' => '2025/08/29/a9d5011a3a7dc5c336d57384a2a8cea0d849d615.webp',
                    'key' => 'translation|ru|019856a2-7e5b-7001-b84b-4fd90c34cc54',
                    'original_name' => 'finance-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
                29 => [
                    'path' => '2025/10/21/203e4fa773830af4672d8cdb65d90b3cfc189de7.webp',
                    'key' => 'translation|ru|0198137b-4177-7070-93aa-769e56c2b377',
                    'original_name' => 'insurance-cards-lg.webp',
                    'group' => 'offer_xxl',
                ],
                30 => [
                    'path' => '2025/10/21/203e4fa773830af4672d8cdb65d90b3cfc189de7.webp',
                    'key' => 'translation|ru|0198137b-4177-7070-93aa-769e56c2b377',
                    'original_name' => 'insurance-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                31 => [
                    'path' => '2025/10/21/203e4fa773830af4672d8cdb65d90b3cfc189de7.webp',
                    'key' => 'translation|ru|0198137b-4177-7070-93aa-769e56c2b377',
                    'original_name' => 'insurance-cards-lg.webp',
                    'group' => 'offer_xs',
                ],
                32 => [
                    'path' => '2025/08/29/8d9655f38def52dcf422710ca054fd11a8a35bbd.webp',
                    'key' => 'translation|ru|0198130b-0bf8-7163-986e-ee278afc1755',
                    'original_name' => 'rko-cards-lg.webp',
                    'group' => 'offer_xxl',
                ],
                33 => [
                    'path' => '2025/08/29/8d9655f38def52dcf422710ca054fd11a8a35bbd.webp',
                    'key' => 'translation|ru|0198130b-0bf8-7163-986e-ee278afc1755',
                    'original_name' => 'rko-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                34 => [
                    'path' => '2025/08/29/8d9655f38def52dcf422710ca054fd11a8a35bbd.webp',
                    'key' => 'translation|ru|0198130b-0bf8-7163-986e-ee278afc1755',
                    'original_name' => 'rko-cards-lg.webp',
                    'group' => 'offer_xs',
                ],
                35 => [
                    'path' => '2025/08/29/e9aa5084025e15af56be552a5852854d2b32a352.webp',
                    'key' => 'translation|ru|01981378-bad1-707c-8758-c4d4cce374e5',
                    'original_name' => 'investment-cards-lg.webp',
                    'group' => 'offer_xxl',
                ],
                36 => [
                    'path' => '2025/08/29/e9aa5084025e15af56be552a5852854d2b32a352.webp',
                    'key' => 'translation|ru|01981378-bad1-707c-8758-c4d4cce374e5',
                    'original_name' => 'investment-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                37 => [
                    'path' => '2025/08/29/e9aa5084025e15af56be552a5852854d2b32a352.webp',
                    'key' => 'translation|ru|01981378-bad1-707c-8758-c4d4cce374e5',
                    'original_name' => 'investment-cards-lg.webp',
                    'group' => 'offer_xs',
                ],
                38 => [
                    'path' => '2025/08/29/a44478b3c4120a536f15a604902a925d08e87ec5.webp',
                    'key' => 'translation|ru|0198e603-e6aa-70e5-8860-4f1a9c78221c',
                    'original_name' => 'fi-main-page-card-1-lg.webp',
                    'group' => 'offer_xxl',
                ],
                39 => [
                    'path' => '2025/08/29/a44478b3c4120a536f15a604902a925d08e87ec5.webp',
                    'key' => 'translation|ru|0198e603-e6aa-70e5-8860-4f1a9c78221c',
                    'original_name' => 'fi-main-page-card-1-lg.webp',
                    'group' => 'offer_lg',
                ],
                40 => [
                    'path' => '2025/08/29/0cb3ce3a597ed6b6da55bfdc8866faf1dcd3540b.webp',
                    'key' => 'translation|ru|0198e603-e6aa-70e5-8860-4f1a9c78221c',
                    'original_name' => 'fi-main-page-card-1-xs.webp',
                    'group' => 'offer_xs',
                ],
                41 => [
                    'path' => '2025/08/29/a748bffd47891c68631c195a25c568d08732c6f7.webp',
                    'key' => 'translation|ru|0198e604-0488-72f6-bfd3-62b66cdf42fe',
                    'original_name' => 'fi-main-page-card-2-lg.webp',
                    'group' => 'offer_xxl',
                ],
                42 => [
                    'path' => '2025/08/29/a748bffd47891c68631c195a25c568d08732c6f7.webp',
                    'key' => 'translation|ru|0198e604-0488-72f6-bfd3-62b66cdf42fe',
                    'original_name' => 'fi-main-page-card-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                43 => [
                    'path' => '2025/08/29/5e4b7112ef08667b6a911487a29fe44a4cd73c8c.webp',
                    'key' => 'translation|ru|0198e604-0488-72f6-bfd3-62b66cdf42fe',
                    'original_name' => 'fi-main-page-card-2-xs.webp',
                    'group' => 'offer_xs',
                ],
                44 => [
                    'path' => '2025/09/24/3506be4c57f41e286f6a0e8c620f013c8fcada52.webp',
                    'key' => 'translation|ru|01997a99-7195-7064-b9ba-e7aa629f1526',
                    'original_name' => 'finance1-cards-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                45 => [
                    'path' => '2025/09/24/56d33e8973490cfdf3c3bd519a95c909514e9f32.webp',
                    'key' => 'translation|ru|01997a99-7195-7064-b9ba-e7aa629f1526',
                    'original_name' => 'finance1-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                46 => [
                    'path' => '2025/09/24/7372c46799c0db40674eff27a0a63c4e24160f9d.webp',
                    'key' => 'translation|ru|01997a99-7195-7064-b9ba-e7aa629f1526',
                    'original_name' => 'finance1-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
                47 => [
                    'path' => '2025/08/29/933943874be2bfcb59e8c99240f8524ae2f97ee3.webp',
                    'key' => 'translation|ru|0198e601-e21b-708a-8660-5faeaa16b210',
                    'original_name' => 'fi-main-page-cards-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                48 => [
                    'path' => '2025/08/29/cc5c054f060b050fd1f34f44db246ab7c5d0cc0a.webp',
                    'key' => 'translation|ru|0198e601-e21b-708a-8660-5faeaa16b210',
                    'original_name' => 'fi-main-page-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                49 => [
                    'path' => '2025/08/29/b1e0f97deaa0475ca8195dc362c8531dd29e2735.webp',
                    'key' => 'translation|ru|0198e601-e21b-708a-8660-5faeaa16b210',
                    'original_name' => 'fi-main-page-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
                50 => [
                    'path' => '2025/08/29/432f8a5715d97001ace140318c6100a3cf983b0b.webp',
                    'key' => 'translation|ru|0198e678-3c4d-70b8-b2fd-26b098d87fa3',
                    'original_name' => 'fi-main-page-card-4-lg.webp',
                    'group' => 'offer_lg',
                ],
                51 => [
                    'path' => '2025/08/29/346ad8b0a087aef25b59c89bcec72a54c04bf114.webp',
                    'key' => 'translation|ru|0198e678-3c4d-70b8-b2fd-26b098d87fa3',
                    'original_name' => 'fi-main-page-card-4-xs.webp',
                    'group' => 'offer_xs',
                ],
                52 => [
                    'path' => '2025/08/29/4e5ea622ce144772c2c446395da7317364f9dd61.webp',
                    'key' => 'translation|ru|0198e678-4fe8-7089-a840-957f43e18810',
                    'original_name' => 'fi-main-page-card-5-lg.webp',
                    'group' => 'offer_lg',
                ],
                53 => [
                    'path' => '2025/08/29/17accb779087f6a3698e50cc01c04ffeb3ab0498.webp',
                    'key' => 'translation|ru|0198e678-4fe8-7089-a840-957f43e18810',
                    'original_name' => 'fi-main-page-card-5-xs.webp',
                    'group' => 'offer_xs',
                ],
                54 => [
                    'path' => '2025/09/24/acd3ed7e6a9ad4780e5a3e4808426b7348741c32.webp',
                    'key' => 'translation|ru|01997ade-5013-700a-920d-cf41ebd2b482',
                    'original_name' => 'finance2-cards-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                55 => [
                    'path' => '2025/09/24/c0093ab4a92b19476f6db29f531e4f3b9d157871.webp',
                    'key' => 'translation|ru|01997ade-5013-700a-920d-cf41ebd2b482',
                    'original_name' => 'finance2-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                56 => [
                    'path' => '2025/09/24/84ad60f9537f86b07c1b2423f28aff75a1fa4ce8.webp',
                    'key' => 'translation|ru|01997ade-5013-700a-920d-cf41ebd2b482',
                    'original_name' => 'finance2-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
                57 => [
                    'path' => '2025/08/29/0f63a030a78b2fb4395910b693a4598977e12c31.webp',
                    'key' => 'translation|ru|01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'original_name' => 'invest-cards-1-lg.webp',
                    'group' => 'offer_xxl',
                ],
                58 => [
                    'path' => '2025/08/29/0f63a030a78b2fb4395910b693a4598977e12c31.webp',
                    'key' => 'translation|ru|01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'original_name' => 'invest-cards-1-lg.webp',
                    'group' => 'offer_lg',
                ],
                59 => [
                    'path' => '2025/08/29/090dcd68cb15cc83230c4b36c659882fc514f3aa.webp',
                    'key' => 'translation|ru|01985a10-87e2-71fc-84bc-dbe5f954a1d4',
                    'original_name' => 'invest-cards-1-xs.webp',
                    'group' => 'offer_xs',
                ],
                60 => [
                    'path' => '2025/08/29/5f3b71918dc348c91baf480b9e81ee6653caf7f9.webp',
                    'key' => 'translation|ru|01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'original_name' => 'invest-cards-2-lg.webp',
                    'group' => 'offer_xxl',
                ],
                61 => [
                    'path' => '2025/08/29/5f3b71918dc348c91baf480b9e81ee6653caf7f9.webp',
                    'key' => 'translation|ru|01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'original_name' => 'invest-cards-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                62 => [
                    'path' => '2025/08/29/6386143aa40ec3c1990c1f13074b1291996a4f00.webp',
                    'key' => 'translation|ru|01985a10-9e9e-704c-ba4b-250ef53f9169',
                    'original_name' => 'invest-cards-2-xs.webp',
                    'group' => 'offer_xs',
                ],
                63 => [
                    'path' => '2025/09/26/af71ea6e7f10f6a4f3de734b7dd9786ba540af1f.webp',
                    'key' => 'translation|ru|019984e2-6ff1-72a6-913c-4cc4e563f8ae',
                    'original_name' => '1.webp',
                    'group' => 'offer_xxl',
                ],
                64 => [
                    'path' => '2025/09/26/c863f02f800bd465c94ed3f82eb56e8908765caa.webp',
                    'key' => 'translation|ru|019984e2-6ff1-72a6-913c-4cc4e563f8ae',
                    'original_name' => '2.webp',
                    'group' => 'offer_lg',
                ],
                65 => [
                    'path' => '2025/09/26/0d17d91be7deff74151b09e36523aebfcdd5f554.webp',
                    'key' => 'translation|ru|019984e2-6ff1-72a6-913c-4cc4e563f8ae',
                    'original_name' => '3.webp',
                    'group' => 'offer_xs',
                ],
                66 => [
                    'path' => '2025/08/29/2fa70fbe8d6b53e4dc1d93cd0e0a469f9781a566.webp',
                    'key' => 'translation|ru|0198e612-8ce7-7184-90ff-890f8685278b',
                    'original_name' => 'fi-main-page-card-3-lg.webp',
                    'group' => 'offer_lg',
                ],
                67 => [
                    'path' => '2025/08/29/351da4683a62f299ec95fbadc23dd7699f344a91.webp',
                    'key' => 'translation|ru|0198e612-8ce7-7184-90ff-890f8685278b',
                    'original_name' => 'fi-main-page-card-3-xs.webp',
                    'group' => 'offer_xs',
                ],
                68 => [
                    'path' => '2025/08/29/36b83bc3253806d10b750760c60b31bfbb658fc4.webp',
                    'key' => 'translation|ru|01999e64-71f9-71b9-be48-0b069baec1d1',
                    'original_name' => '36b83bc3253806d10b750760c60b31bfbb658fc4.webp',
                    'group' => 'offer_xxl',
                ],
                69 => [
                    'path' => '2025/08/29/dba7c40a13340edd596079686d1ea2ccd3a24d01.webp',
                    'key' => 'translation|ru|01999e64-71f9-71b9-be48-0b069baec1d1',
                    'original_name' => 'dba7c40a13340edd596079686d1ea2ccd3a24d01.webp',
                    'group' => 'offer_lg',
                ],
                70 => [
                    'path' => '2025/08/29/b50447468e739f7ddd1a45fff1f29f84c326f2e7.webp',
                    'key' => 'translation|ru|01999e64-71f9-71b9-be48-0b069baec1d1',
                    'original_name' => 'b50447468e739f7ddd1a45fff1f29f84c326f2e7.webp',
                    'group' => 'offer_xs',
                ],
                71 => [
                    'path' => '2025/09/26/52c70bda5b4292f23976296a23148546583f29aa.jpg',
                    'key' => 'translation|ru|0199b94c-a224-7271-9973-2a4ebb6c8ccd',
                    'original_name' => '1.jpg',
                    'group' => 'offer_xxl',
                ],
                72 => [
                    'path' => '2025/09/26/ff2f29f74a42c00fe142c0a47e5d803901d962e7.jpg',
                    'key' => 'translation|ru|0199b94c-a224-7271-9973-2a4ebb6c8ccd',
                    'original_name' => '2.jpg',
                    'group' => 'offer_lg',
                ],
                73 => [
                    'path' => '2025/09/26/e2aa4ae73730f48f9831bc553295bf22e212a69f.jpg',
                    'key' => 'translation|ru|0199b94c-a224-7271-9973-2a4ebb6c8ccd',
                    'original_name' => '3.jpg',
                    'group' => 'offer_xs',
                ],
                74 => [
                    'path' => '2025/08/29/1d3225094c915152d4fe08ee89c28f0e794b0e70.png',
                    'key' => 'translation|en|0199b94c-a224-7271-9973-2a4ebb6c8ccd',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                75 => [
                    'path' => '2025/08/29/362f6fd1e7f10ff6c393e6986caf707b21cda06b.png',
                    'key' => 'translation|en|0199b94c-a224-7271-9973-2a4ebb6c8ccd',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                76 => [
                    'path' => '2025/09/26/af71ea6e7f10f6a4f3de734b7dd9786ba540af1f.webp',
                    'key' => 'translation|ru|0199b94c-a246-716c-9295-c0f306121281',
                    'original_name' => '1.webp',
                    'group' => 'offer_xxl',
                ],
                77 => [
                    'path' => '2025/09/26/c863f02f800bd465c94ed3f82eb56e8908765caa.webp',
                    'key' => 'translation|ru|0199b94c-a246-716c-9295-c0f306121281',
                    'original_name' => '2.webp',
                    'group' => 'offer_lg',
                ],
                78 => [
                    'path' => '2025/09/26/0d17d91be7deff74151b09e36523aebfcdd5f554.webp',
                    'key' => 'translation|ru|0199b94c-a246-716c-9295-c0f306121281',
                    'original_name' => '3.webp',
                    'group' => 'offer_xs',
                ],
                79 => [
                    'path' => '2025/08/29/69a1205131f62c0ff790ba0d822ffa8af10c3f1a.webp',
                    'key' => 'translation|ru|0199b94c-a272-71c6-9d9c-17a35c47a6da',
                    'original_name' => 'offers-cards-2-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                80 => [
                    'path' => '2025/08/29/b9b8d4611a61bb6f77e98ab621826e8d19136647.webp',
                    'key' => 'translation|ru|0199b94c-a272-71c6-9d9c-17a35c47a6da',
                    'original_name' => 'offers-cards-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                81 => [
                    'path' => '2025/08/29/7598f3e0fa798cdc8765c1e9c08ba412fefc2bc3.webp',
                    'key' => 'translation|ru|0199b94c-a272-71c6-9d9c-17a35c47a6da',
                    'original_name' => 'offers-cards-2-xs.webp',
                    'group' => 'offer_xs',
                ],
                82 => [
                    'path' => '2025/08/29/b07eb8e6db1ef3e22633584051f323d9d35032a3.webp',
                    'key' => 'translation|ru|0199b94c-a287-73f3-a11f-4609840c216a',
                    'original_name' => 'offers-cards-3-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                83 => [
                    'path' => '2025/08/29/57723de05385c38eafd7d8a0463c6331989a447a.webp',
                    'key' => 'translation|ru|0199b94c-a287-73f3-a11f-4609840c216a',
                    'original_name' => 'offers-cards-3-lg.webp',
                    'group' => 'offer_lg',
                ],
                84 => [
                    'path' => '2025/08/29/6966afae1b0dbf92339d4c06710de14a9e3289a8.webp',
                    'key' => 'translation|ru|0199b94c-a287-73f3-a11f-4609840c216a',
                    'original_name' => 'offers-cards-3-xs.webp',
                    'group' => 'offer_xs',
                ],
                85 => [
                    'path' => '2025/09/26/8a65b0d2503e85fa5464182198628c6fba991845.webp',
                    'key' => 'translation|ru|0199b94c-a2a8-7382-91e2-a010c722b101',
                    'original_name' => '2.webp',
                    'group' => 'offer_lg',
                ],
                86 => [
                    'path' => '2025/08/29/1d3225094c915152d4fe08ee89c28f0e794b0e70.png',
                    'key' => 'translation|en|0199b94c-a2a8-7382-91e2-a010c722b101',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                87 => [
                    'path' => '2025/08/29/362f6fd1e7f10ff6c393e6986caf707b21cda06b.png',
                    'key' => 'translation|en|0199b94c-a2a8-7382-91e2-a010c722b101',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                88 => [
                    'path' => '2025/08/29/a0a52a28f18dc0fcc3680258b59a6c2c64b265ca.webp',
                    'key' => 'translation|ru|0199b94c-a315-7174-a2e7-be38f82dc5eb',
                    'original_name' => 'offers-credits-lg.webp',
                    'group' => 'offer_lg',
                ],
                89 => [
                    'path' => '2025/08/29/1d3225094c915152d4fe08ee89c28f0e794b0e70.png',
                    'key' => 'translation|en|0199b94c-a315-7174-a2e7-be38f82dc5eb',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                90 => [
                    'path' => '2025/08/29/362f6fd1e7f10ff6c393e6986caf707b21cda06b.png',
                    'key' => 'translation|en|0199b94c-a315-7174-a2e7-be38f82dc5eb',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                91 => [
                    'path' => '2025/09/26/52c70bda5b4292f23976296a23148546583f29aa.jpg',
                    'key' => 'translation|ru|0199bd9f-f468-7238-bcbd-83843b3fd45c',
                    'original_name' => '1.jpg',
                    'group' => 'offer_xxl',
                ],
                92 => [
                    'path' => '2025/09/26/ff2f29f74a42c00fe142c0a47e5d803901d962e7.jpg',
                    'key' => 'translation|ru|0199bd9f-f468-7238-bcbd-83843b3fd45c',
                    'original_name' => '2.jpg',
                    'group' => 'offer_lg',
                ],
                93 => [
                    'path' => '2025/09/26/e2aa4ae73730f48f9831bc553295bf22e212a69f.jpg',
                    'key' => 'translation|ru|0199bd9f-f468-7238-bcbd-83843b3fd45c',
                    'original_name' => '3.jpg',
                    'group' => 'offer_xs',
                ],
                94 => [
                    'path' => '2025/08/29/1d3225094c915152d4fe08ee89c28f0e794b0e70.png',
                    'key' => 'translation|en|0199bd9f-f468-7238-bcbd-83843b3fd45c',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                95 => [
                    'path' => '2025/08/29/362f6fd1e7f10ff6c393e6986caf707b21cda06b.png',
                    'key' => 'translation|en|0199bd9f-f468-7238-bcbd-83843b3fd45c',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                96 => [
                    'path' => '2025/09/26/af71ea6e7f10f6a4f3de734b7dd9786ba540af1f.webp',
                    'key' => 'translation|ru|0199bd9f-f489-7369-b269-1758922f2c8e',
                    'original_name' => '1.webp',
                    'group' => 'offer_xxl',
                ],
                97 => [
                    'path' => '2025/09/26/c863f02f800bd465c94ed3f82eb56e8908765caa.webp',
                    'key' => 'translation|ru|0199bd9f-f489-7369-b269-1758922f2c8e',
                    'original_name' => '2.webp',
                    'group' => 'offer_lg',
                ],
                98 => [
                    'path' => '2025/09/26/0d17d91be7deff74151b09e36523aebfcdd5f554.webp',
                    'key' => 'translation|ru|0199bd9f-f489-7369-b269-1758922f2c8e',
                    'original_name' => '3.webp',
                    'group' => 'offer_xs',
                ],
                99 => [
                    'path' => '2025/08/29/69a1205131f62c0ff790ba0d822ffa8af10c3f1a.webp',
                    'key' => 'translation|ru|0199bd9f-f4aa-7227-9873-c0dcb7c1cd1f',
                    'original_name' => 'offers-cards-2-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                100 => [
                    'path' => '2025/08/29/b9b8d4611a61bb6f77e98ab621826e8d19136647.webp',
                    'key' => 'translation|ru|0199bd9f-f4aa-7227-9873-c0dcb7c1cd1f',
                    'original_name' => 'offers-cards-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                101 => [
                    'path' => '2025/08/29/7598f3e0fa798cdc8765c1e9c08ba412fefc2bc3.webp',
                    'key' => 'translation|ru|0199bd9f-f4aa-7227-9873-c0dcb7c1cd1f',
                    'original_name' => 'offers-cards-2-xs.webp',
                    'group' => 'offer_xs',
                ],
                102 => [
                    'path' => '2025/08/29/b07eb8e6db1ef3e22633584051f323d9d35032a3.webp',
                    'key' => 'translation|ru|0199bd9f-f4bd-7134-9f9e-0279ccaaaa4d',
                    'original_name' => 'offers-cards-3-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                103 => [
                    'path' => '2025/08/29/57723de05385c38eafd7d8a0463c6331989a447a.webp',
                    'key' => 'translation|ru|0199bd9f-f4bd-7134-9f9e-0279ccaaaa4d',
                    'original_name' => 'offers-cards-3-lg.webp',
                    'group' => 'offer_lg',
                ],
                104 => [
                    'path' => '2025/08/29/6966afae1b0dbf92339d4c06710de14a9e3289a8.webp',
                    'key' => 'translation|ru|0199bd9f-f4bd-7134-9f9e-0279ccaaaa4d',
                    'original_name' => 'offers-cards-3-xs.webp',
                    'group' => 'offer_xs',
                ],
                105 => [
                    'path' => '2025/09/26/8a65b0d2503e85fa5464182198628c6fba991845.webp',
                    'key' => 'translation|ru|0199bd9f-f4de-70d3-b11f-9d3e023ea83e',
                    'original_name' => '2.webp',
                    'group' => 'offer_lg',
                ],
                106 => [
                    'path' => '2025/08/29/1d3225094c915152d4fe08ee89c28f0e794b0e70.png',
                    'key' => 'translation|en|0199bd9f-f4de-70d3-b11f-9d3e023ea83e',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                107 => [
                    'path' => '2025/08/29/362f6fd1e7f10ff6c393e6986caf707b21cda06b.png',
                    'key' => 'translation|en|0199bd9f-f4de-70d3-b11f-9d3e023ea83e',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                108 => [
                    'path' => '2025/08/29/a0a52a28f18dc0fcc3680258b59a6c2c64b265ca.webp',
                    'key' => 'translation|ru|0199bd9f-f555-7095-bb87-bc82fa9fd46c',
                    'original_name' => 'offers-credits-lg.webp',
                    'group' => 'offer_lg',
                ],
                109 => [
                    'path' => '2025/08/29/1d3225094c915152d4fe08ee89c28f0e794b0e70.png',
                    'key' => 'translation|en|0199bd9f-f555-7095-bb87-bc82fa9fd46c',
                    'original_name' => 'fake-1160x1156.png',
                    'group' => 'offer_lg',
                ],
                110 => [
                    'path' => '2025/08/29/362f6fd1e7f10ff6c393e6986caf707b21cda06b.png',
                    'key' => 'translation|en|0199bd9f-f555-7095-bb87-bc82fa9fd46c',
                    'original_name' => 'fake-820x700.png',
                    'group' => 'offer_xs',
                ],
                111 => [
                    'path' => '2025/08/29/933943874be2bfcb59e8c99240f8524ae2f97ee3.webp',
                    'key' => 'translation|ru|0199be41-035c-73fd-98d5-fcc993f3b791',
                    'original_name' => 'fi-main-page-cards-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                112 => [
                    'path' => '2025/08/29/cc5c054f060b050fd1f34f44db246ab7c5d0cc0a.webp',
                    'key' => 'translation|ru|0199be41-035c-73fd-98d5-fcc993f3b791',
                    'original_name' => 'fi-main-page-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                113 => [
                    'path' => '2025/08/29/b1e0f97deaa0475ca8195dc362c8531dd29e2735.webp',
                    'key' => 'translation|ru|0199be41-035c-73fd-98d5-fcc993f3b791',
                    'original_name' => 'fi-main-page-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
                114 => [
                    'path' => '2025/08/29/a748bffd47891c68631c195a25c568d08732c6f7.webp',
                    'key' => 'translation|ru|0199be41-0381-70b9-9492-371df9a5c38a',
                    'original_name' => 'fi-main-page-card-2-lg.webp',
                    'group' => 'offer_xxl',
                ],
                115 => [
                    'path' => '2025/08/29/a748bffd47891c68631c195a25c568d08732c6f7.webp',
                    'key' => 'translation|ru|0199be41-0381-70b9-9492-371df9a5c38a',
                    'original_name' => 'fi-main-page-card-2-lg.webp',
                    'group' => 'offer_lg',
                ],
                116 => [
                    'path' => '2025/08/29/5e4b7112ef08667b6a911487a29fe44a4cd73c8c.webp',
                    'key' => 'translation|ru|0199be41-0381-70b9-9492-371df9a5c38a',
                    'original_name' => 'fi-main-page-card-2-xs.webp',
                    'group' => 'offer_xs',
                ],
                117 => [
                    'path' => '2025/08/29/a44478b3c4120a536f15a604902a925d08e87ec5.webp',
                    'key' => 'translation|ru|0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'original_name' => 'fi-main-page-card-1-lg.webp',
                    'group' => 'offer_xxl',
                ],
                118 => [
                    'path' => '2025/08/29/a44478b3c4120a536f15a604902a925d08e87ec5.webp',
                    'key' => 'translation|ru|0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'original_name' => 'fi-main-page-card-1-lg.webp',
                    'group' => 'offer_lg',
                ],
                119 => [
                    'path' => '2025/08/29/0cb3ce3a597ed6b6da55bfdc8866faf1dcd3540b.webp',
                    'key' => 'translation|ru|0199be41-0399-7071-b0ed-6ae1f6d228d2',
                    'original_name' => 'fi-main-page-card-1-xs.webp',
                    'group' => 'offer_xs',
                ],
                120 => [
                    'path' => '2025/08/29/2fa70fbe8d6b53e4dc1d93cd0e0a469f9781a566.webp',
                    'key' => 'translation|ru|0199be41-03dc-737b-9d04-71a5b3b6db5e',
                    'original_name' => 'fi-main-page-card-3-lg.webp',
                    'group' => 'offer_lg',
                ],
                121 => [
                    'path' => '2025/08/29/351da4683a62f299ec95fbadc23dd7699f344a91.webp',
                    'key' => 'translation|ru|0199be41-03dc-737b-9d04-71a5b3b6db5e',
                    'original_name' => 'fi-main-page-card-3-xs.webp',
                    'group' => 'offer_xs',
                ],
                122 => [
                    'path' => '2025/08/29/4e5ea622ce144772c2c446395da7317364f9dd61.webp',
                    'key' => 'translation|ru|0199be41-03fe-725d-89e2-568a70fac840',
                    'original_name' => 'fi-main-page-card-5-lg.webp',
                    'group' => 'offer_lg',
                ],
                123 => [
                    'path' => '2025/08/29/17accb779087f6a3698e50cc01c04ffeb3ab0498.webp',
                    'key' => 'translation|ru|0199be41-03fe-725d-89e2-568a70fac840',
                    'original_name' => 'fi-main-page-card-5-xs.webp',
                    'group' => 'offer_xs',
                ],
                124 => [
                    'path' => '2025/08/29/432f8a5715d97001ace140318c6100a3cf983b0b.webp',
                    'key' => 'translation|ru|0199be41-0411-71ee-b4bb-2dc7a828c044',
                    'original_name' => 'fi-main-page-card-4-lg.webp',
                    'group' => 'offer_lg',
                ],
                125 => [
                    'path' => '2025/08/29/346ad8b0a087aef25b59c89bcec72a54c04bf114.webp',
                    'key' => 'translation|ru|0199be41-0411-71ee-b4bb-2dc7a828c044',
                    'original_name' => 'fi-main-page-card-4-xs.webp',
                    'group' => 'offer_xs',
                ],
                126 => [
                    'path' => '2025/10/20/11490811819220b225a0fe7891dd9def02f56a80.png',
                    'key' => 'translation|ru|019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'original_name' => 'bonds-xxl.png',
                    'group' => 'offer_xxl',
                ],
                127 => [
                    'path' => '2025/10/20/52a5a0006bbd9e8f62101eedcc543f71e0403ba1.png',
                    'key' => 'translation|ru|019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'original_name' => 'bonds-lg.png',
                    'group' => 'offer_lg',
                ],
                128 => [
                    'path' => '2025/10/20/110fb422e8499a312dd379f892c77beea0f54a01.png',
                    'key' => 'translation|ru|019a00a9-67cf-7195-ba88-a1e74a9d9c43',
                    'original_name' => 'bonds-xs.png',
                    'group' => 'offer_xs',
                ],
                129 => [
                    'path' => '2025/08/29/4a9af4a28acee0e78ee016afac500d011cda980e.webp',
                    'key' => 'translation|ru|019a058e-e7bc-7014-931e-30df875a7999',
                    'original_name' => 'deposit-cards-xxl.webp',
                    'group' => 'offer_xxl',
                ],
                130 => [
                    'path' => '2025/08/29/75b5a563683ffb7add1d1e294b6de2eaa309abae.webp',
                    'key' => 'translation|ru|019a058e-e7bc-7014-931e-30df875a7999',
                    'original_name' => 'deposit-cards-lg.webp',
                    'group' => 'offer_lg',
                ],
                131 => [
                    'path' => '2025/08/29/c405d0575db9fb6b76c405e8096da1454a2674d9.webp',
                    'key' => 'translation|ru|019a058e-e7bc-7014-931e-30df875a7999',
                    'original_name' => 'deposit-cards-xs.webp',
                    'group' => 'offer_xs',
                ],
            ],
        ];
    }
};
