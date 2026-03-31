<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferCategoryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\OfferCategoryMigration::class)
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
                    'id' => '9e0997ba-d205-401b-b9a2-6ff488c34e1a',
                    'active' => true,
                    'sort' => 100,
                    'page_section_builder_id' => '9df99274-9e19-40bf-af04-a2d2c6626aed',
                ],
                1 => [
                    'id' => '01981311-3eae-71b5-acaf-37a38a2c7893',
                    'active' => true,
                    'sort' => 400,
                    'page_section_builder_id' => '019812fb-7d7d-721c-9da6-e941d1366796',
                ],
                2 => [
                    'id' => '019856a7-5546-7312-87ed-c805efc581e0',
                    'active' => true,
                    'sort' => 200,
                    'page_section_builder_id' => '0198569a-3ef8-71e1-ab0e-5dd82193a757',
                ],
                3 => [
                    'id' => '019856a7-8243-73b5-a913-7a1a835fbcb8',
                    'active' => true,
                    'sort' => 300,
                    'page_section_builder_id' => '0198569a-3ef8-71e1-ab0e-5dd82193a757',
                ],
                4 => [
                    'id' => '019856a7-ab05-73e6-90fa-e6c363bdb118',
                    'active' => true,
                    'sort' => 400,
                    'page_section_builder_id' => '0198569a-3ef8-71e1-ab0e-5dd82193a757',
                ],
                5 => [
                    'id' => '0198e601-845f-7292-a5a2-63a24ad88b5d',
                    'active' => true,
                    'sort' => 100,
                    'page_section_builder_id' => '0198e600-e269-7034-8121-457f3c4216c0',
                ],
                6 => [
                    'id' => '9e0b0e8d-2288-4279-931c-450890d4048e',
                    'active' => false,
                    'sort' => 300,
                    'page_section_builder_id' => '9df99274-9e19-40bf-af04-a2d2c6626aed',
                ],
                7 => [
                    'id' => '0198e603-cc3c-7057-8963-02c5a9bf8607',
                    'active' => true,
                    'sort' => 200,
                    'page_section_builder_id' => '0198e600-e269-7034-8121-457f3c4216c0',
                ],
                8 => [
                    'id' => '0198e612-72e6-7328-8e49-0c8a807e36d4',
                    'active' => true,
                    'sort' => 300,
                    'page_section_builder_id' => '0198e600-e269-7034-8121-457f3c4216c0',
                ],
                9 => [
                    'id' => '0198e672-5c4c-71c7-8e44-193d0463ef79',
                    'active' => true,
                    'sort' => 400,
                    'page_section_builder_id' => '0198e600-e269-7034-8121-457f3c4216c0',
                ],
                10 => [
                    'id' => '9e0b0e05-5db2-47a3-8bab-90ad907e3d7b',
                    'active' => true,
                    'sort' => 200,
                    'page_section_builder_id' => '9df99274-9e19-40bf-af04-a2d2c6626aed',
                ],
                11 => [
                    'id' => '9e0b0eb0-9e5c-4ee2-ab7f-53cdc7afced2',
                    'active' => false,
                    'sort' => 400,
                    'page_section_builder_id' => '9df99274-9e19-40bf-af04-a2d2c6626aed',
                ],
                12 => [
                    'id' => '0199b94c-a1e2-731c-8248-c651c3e45696',
                    'active' => true,
                    'sort' => 100,
                    'page_section_builder_id' => '0199b94c-a1ca-738f-af12-ca5bb9f6754a',
                ],
                13 => [
                    'id' => '0199b94c-a25b-70bc-b1d5-ddea1e3e019f',
                    'active' => false,
                    'sort' => 300,
                    'page_section_builder_id' => '0199b94c-a1ca-738f-af12-ca5bb9f6754a',
                ],
                14 => [
                    'id' => '0199b94c-a29b-736e-bfa6-5aa8429661dc',
                    'active' => true,
                    'sort' => 200,
                    'page_section_builder_id' => '0199b94c-a1ca-738f-af12-ca5bb9f6754a',
                ],
                15 => [
                    'id' => '0199b94c-a2e5-70cf-ae91-9ad3c0797ae3',
                    'active' => false,
                    'sort' => 400,
                    'page_section_builder_id' => '0199b94c-a1ca-738f-af12-ca5bb9f6754a',
                ],
                16 => [
                    'id' => '0199be41-032a-71bd-ae0e-b864397b4737',
                    'active' => true,
                    'sort' => 100,
                    'page_section_builder_id' => '0199be41-0317-71bc-9fb5-308f13fcbb34',
                ],
                17 => [
                    'id' => '0199be41-0375-7087-be03-7b2252377ff4',
                    'active' => true,
                    'sort' => 200,
                    'page_section_builder_id' => '0199be41-0317-71bc-9fb5-308f13fcbb34',
                ],
                18 => [
                    'id' => '0199be41-03b2-70ec-9ed1-92301cf40a9b',
                    'active' => true,
                    'sort' => 300,
                    'page_section_builder_id' => '0199be41-0317-71bc-9fb5-308f13fcbb34',
                ],
                19 => [
                    'id' => '0199be41-03f2-70bb-89e2-2c295fe4a5dc',
                    'active' => true,
                    'sort' => 400,
                    'page_section_builder_id' => '0199be41-0317-71bc-9fb5-308f13fcbb34',
                ],
                20 => [
                    'id' => '0199bd9f-f420-7070-8798-64a6ba2c542f',
                    'active' => true,
                    'sort' => 100,
                    'page_section_builder_id' => '0199bd9f-f409-73d7-a116-16dd92ee060a',
                ],
                21 => [
                    'id' => '0199bd9f-f49d-730f-8f7a-bd6be6c11064',
                    'active' => false,
                    'sort' => 300,
                    'page_section_builder_id' => '0199bd9f-f409-73d7-a116-16dd92ee060a',
                ],
                22 => [
                    'id' => '0199bd9f-f4d0-7075-b173-6ba319f7199e',
                    'active' => true,
                    'sort' => 200,
                    'page_section_builder_id' => '0199bd9f-f409-73d7-a116-16dd92ee060a',
                ],
                23 => [
                    'id' => '0199bd9f-f524-7289-8366-3a8979bcf7a5',
                    'active' => false,
                    'sort' => 400,
                    'page_section_builder_id' => '0199bd9f-f409-73d7-a116-16dd92ee060a',
                ],
                24 => [
                    'id' => '0198130a-dc50-714a-9474-5a0e5ad14303',
                    'active' => true,
                    'sort' => 200,
                    'page_section_builder_id' => '019812fb-7d7d-721c-9da6-e941d1366796',
                ],
                25 => [
                    'id' => '01981310-edef-732d-b324-3e056146dec3',
                    'active' => true,
                    'sort' => 300,
                    'page_section_builder_id' => '019812fb-7d7d-721c-9da6-e941d1366796',
                ],
                26 => [
                    'id' => '01981306-c652-729d-acb7-21540a0d325b',
                    'active' => true,
                    'sort' => 100,
                    'page_section_builder_id' => '019812fb-7d7d-721c-9da6-e941d1366796',
                ],
                27 => [
                    'id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                    'active' => true,
                    'sort' => 500,
                    'page_section_builder_id' => '0198569a-3ef8-71e1-ab0e-5dd82193a757',
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Карты',
                    'offer_category_id' => '9e0997ba-d205-401b-b9a2-6ff488c34e1a',
                    'locale' => 'ru',
                    'data' => null,
                ],
                1 => [
                    'title' => 'Deposits and investments',
                    'offer_category_id' => '9e0b0e05-5db2-47a3-8bab-90ad907e3d7b',
                    'locale' => 'en',
                    'data' => null,
                ],
                2 => [
                    'title' => 'Loans and mortgages',
                    'offer_category_id' => '9e0b0eb0-9e5c-4ee2-ab7f-53cdc7afced2',
                    'locale' => 'en',
                    'data' => null,
                ],
                3 => [
                    'title' => 'Cards',
                    'offer_category_id' => '9e0997ba-d205-401b-b9a2-6ff488c34e1a',
                    'locale' => 'en',
                    'data' => null,
                ],
                4 => [
                    'title' => 'Premium',
                    'offer_category_id' => '9e0b0e8d-2288-4279-931c-450890d4048e',
                    'locale' => 'en',
                    'data' => null,
                ],
                5 => [
                    'title' => 'Страхование',
                    'offer_category_id' => '01981311-3eae-71b5-acaf-37a38a2c7893',
                    'locale' => 'ru',
                    'data' => null,
                ],
                6 => [
                    'title' => 'Расчетный бизнес',
                    'offer_category_id' => '019856a7-5546-7312-87ed-c805efc581e0',
                    'locale' => 'ru',
                    'data' => null,
                ],
                7 => [
                    'title' => 'размещение средств',
                    'offer_category_id' => '019856a7-8243-73b5-a913-7a1a835fbcb8',
                    'locale' => 'ru',
                    'data' => null,
                ],
                8 => [
                    'title' => 'Инвестбанковские услуги',
                    'offer_category_id' => '019856a7-ab05-73e6-90fa-e6c363bdb118',
                    'locale' => 'ru',
                    'data' => null,
                ],
                9 => [
                    'title' => 'финансирование',
                    'offer_category_id' => '0198e601-845f-7292-a5a2-63a24ad88b5d',
                    'locale' => 'ru',
                    'data' => null,
                ],
                10 => [
                    'title' => 'Premium',
                    'offer_category_id' => '9e0b0e8d-2288-4279-931c-450890d4048e',
                    'locale' => 'ru',
                    'data' => null,
                ],
                11 => [
                    'title' => 'Транзакционный бизнес',
                    'offer_category_id' => '0198e603-cc3c-7057-8963-02c5a9bf8607',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '1',
                    ],
                ],
                12 => [
                    'title' => 'Финансовые рынки',
                    'offer_category_id' => '0198e612-72e6-7328-8e49-0c8a807e36d4',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '1',
                    ],
                ],
                13 => [
                    'title' => 'Инвестбанковские услуги',
                    'offer_category_id' => '0198e672-5c4c-71c7-8e44-193d0463ef79',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '1',
                    ],
                ],
                14 => [
                    'title' => 'Заемщикам',
                    'offer_category_id' => '9e0b0eb0-9e5c-4ee2-ab7f-53cdc7afced2',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
                15 => [
                    'title' => 'Инвестиции',
                    'offer_category_id' => '9e0b0e05-5db2-47a3-8bab-90ad907e3d7b',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
                16 => [
                    'title' => 'Карты',
                    'offer_category_id' => '0199b94c-a1e2-731c-8248-c651c3e45696',
                    'locale' => 'ru',
                    'data' => null,
                ],
                17 => [
                    'title' => 'Cards',
                    'offer_category_id' => '0199b94c-a1e2-731c-8248-c651c3e45696',
                    'locale' => 'en',
                    'data' => null,
                ],
                18 => [
                    'title' => 'Premium',
                    'offer_category_id' => '0199b94c-a25b-70bc-b1d5-ddea1e3e019f',
                    'locale' => 'ru',
                    'data' => null,
                ],
                19 => [
                    'title' => 'Premium',
                    'offer_category_id' => '0199b94c-a25b-70bc-b1d5-ddea1e3e019f',
                    'locale' => 'en',
                    'data' => null,
                ],
                20 => [
                    'title' => 'Инвестиции',
                    'offer_category_id' => '0199b94c-a29b-736e-bfa6-5aa8429661dc',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
                21 => [
                    'title' => 'Deposits and investments',
                    'offer_category_id' => '0199b94c-a29b-736e-bfa6-5aa8429661dc',
                    'locale' => 'en',
                    'data' => null,
                ],
                22 => [
                    'title' => 'Заемщикам',
                    'offer_category_id' => '0199b94c-a2e5-70cf-ae91-9ad3c0797ae3',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
                23 => [
                    'title' => 'Loans and mortgages',
                    'offer_category_id' => '0199b94c-a2e5-70cf-ae91-9ad3c0797ae3',
                    'locale' => 'en',
                    'data' => null,
                ],
                24 => [
                    'title' => 'Карты',
                    'offer_category_id' => '0199bd9f-f420-7070-8798-64a6ba2c542f',
                    'locale' => 'ru',
                    'data' => null,
                ],
                25 => [
                    'title' => 'Cards',
                    'offer_category_id' => '0199bd9f-f420-7070-8798-64a6ba2c542f',
                    'locale' => 'en',
                    'data' => null,
                ],
                26 => [
                    'title' => 'Premium',
                    'offer_category_id' => '0199bd9f-f49d-730f-8f7a-bd6be6c11064',
                    'locale' => 'ru',
                    'data' => null,
                ],
                27 => [
                    'title' => 'Premium',
                    'offer_category_id' => '0199bd9f-f49d-730f-8f7a-bd6be6c11064',
                    'locale' => 'en',
                    'data' => null,
                ],
                28 => [
                    'title' => 'Инвестиции',
                    'offer_category_id' => '0199bd9f-f4d0-7075-b173-6ba319f7199e',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
                29 => [
                    'title' => 'Deposits and investments',
                    'offer_category_id' => '0199bd9f-f4d0-7075-b173-6ba319f7199e',
                    'locale' => 'en',
                    'data' => null,
                ],
                30 => [
                    'title' => 'Заемщикам',
                    'offer_category_id' => '0199bd9f-f524-7289-8366-3a8979bcf7a5',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
                31 => [
                    'title' => 'Loans and mortgages',
                    'offer_category_id' => '0199bd9f-f524-7289-8366-3a8979bcf7a5',
                    'locale' => 'en',
                    'data' => null,
                ],
                32 => [
                    'title' => 'финансирование',
                    'offer_category_id' => '0199be41-032a-71bd-ae0e-b864397b4737',
                    'locale' => 'ru',
                    'data' => null,
                ],
                33 => [
                    'title' => 'Транзакционный бизнес',
                    'offer_category_id' => '0199be41-0375-7087-be03-7b2252377ff4',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '1',
                    ],
                ],
                34 => [
                    'title' => 'Финансовые рынки',
                    'offer_category_id' => '0199be41-03b2-70ec-9ed1-92301cf40a9b',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '1',
                    ],
                ],
                35 => [
                    'title' => 'Инвестбанковские услуги',
                    'offer_category_id' => '0199be41-03f2-70bb-89e2-2c295fe4a5dc',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '1',
                    ],
                ],
                36 => [
                    'title' => 'РКО',
                    'offer_category_id' => '0198130a-dc50-714a-9474-5a0e5ad14303',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
                37 => [
                    'title' => 'Инвестиции',
                    'offer_category_id' => '01981310-edef-732d-b324-3e056146dec3',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
                38 => [
                    'title' => 'Сбережения и депозиты',
                    'offer_category_id' => '01981306-c652-729d-acb7-21540a0d325b',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
                39 => [
                    'title' => 'другие услуги',
                    'offer_category_id' => '019856a2-5591-70d9-9907-0084cd98eb45',
                    'locale' => 'ru',
                    'data' => [
                        'buttons_is_links' => '0',
                    ],
                ],
            ],
        ];
    }
};
