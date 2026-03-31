<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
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
                    'id' => '019a2f72-3af4-71bc-b1f8-16e0bbf1545e',
                    'active' => true,
                    'sort' => 4,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'breadcrumbs',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                1 => [
                    'id' => '019a2f9a-008e-707f-90f3-0c3a3cde9bcc',
                    'active' => true,
                    'sort' => 1,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                2 => [
                    'id' => '019a2f9d-3484-73ed-922a-d4ea4da56de1',
                    'active' => true,
                    'sort' => 7,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                3 => [
                    'id' => '019a3014-4d8a-70ad-9579-555fa5e68b57',
                    'active' => true,
                    'sort' => 25,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => false,
                ],
                4 => [
                    'id' => '019a345f-6a24-70e1-a473-bd89da2267ba',
                    'active' => true,
                    'sort' => 52,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                5 => [
                    'id' => '019a2f9d-e697-7384-82d4-1aa1b791e94d',
                    'active' => true,
                    'sort' => 10,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                6 => [
                    'id' => '019a2fac-e2db-71f2-a405-e934344b5815',
                    'active' => true,
                    'sort' => 13,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'hero',
                    'is_gradient' => false,
                ],
                7 => [
                    'id' => '019a2ff9-952b-73c8-b18a-015e6d93ddca',
                    'active' => true,
                    'sort' => 16,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                8 => [
                    'id' => '019a2ffc-de27-7362-8a1e-25eaf3f4c76e',
                    'active' => true,
                    'sort' => 19,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'slider',
                    'is_gradient' => false,
                ],
                9 => [
                    'id' => '019a3012-0382-7113-8487-b6e29d8b8195',
                    'active' => true,
                    'sort' => 22,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                10 => [
                    'id' => '019a3018-4e9a-70d0-baf5-43034a131ddc',
                    'active' => true,
                    'sort' => 28,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                11 => [
                    'id' => '019a3019-68f9-70f1-8142-ed42cf55402a',
                    'active' => true,
                    'sort' => 31,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'slider',
                    'is_gradient' => false,
                ],
                12 => [
                    'id' => '019a3418-738d-71f8-8b6b-d899507b5b13',
                    'active' => true,
                    'sort' => 34,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                13 => [
                    'id' => '019a3419-5f53-726e-a977-7642f3c6b4a5',
                    'active' => true,
                    'sort' => 37,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                14 => [
                    'id' => '019a3420-bb5d-7004-ba6b-02599fdf7c3a',
                    'active' => true,
                    'sort' => 40,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'vertical',
                    'is_gradient' => false,
                ],
                15 => [
                    'id' => '019a3446-0b72-72e2-a04f-4e5def16f32a',
                    'active' => true,
                    'sort' => 43,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                16 => [
                    'id' => '019a344e-b59c-72f4-bb03-f786af3046b9',
                    'active' => true,
                    'sort' => 46,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'light',
                    'is_gradient' => false,
                ],
                17 => [
                    'id' => '019a345e-a945-722f-a6ee-e3887399d9a4',
                    'active' => true,
                    'sort' => 49,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                18 => [
                    'id' => '019a3462-634b-7276-82c4-72c430921ec8',
                    'active' => true,
                    'sort' => 55,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                19 => [
                    'id' => '019a34ba-95f5-73cf-8042-febece2edfda',
                    'active' => true,
                    'sort' => 58,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                20 => [
                    'id' => '019a34bc-1dd3-7165-b1fb-45d2dc630ed1',
                    'active' => true,
                    'sort' => 61,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
                21 => [
                    'id' => '019a34e6-c9ad-71b0-a416-7c5ae6c43f0f',
                    'active' => true,
                    'sort' => 64,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                22 => [
                    'id' => '019a34e8-8cc1-73d0-b002-a6a1b5896061',
                    'active' => true,
                    'sort' => 67,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
                23 => [
                    'id' => '019a3559-7511-73b6-9c1d-2b26c06af33b',
                    'active' => true,
                    'sort' => 70,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                24 => [
                    'id' => '019a355c-6288-7132-8a1d-8a5256d71bca',
                    'active' => true,
                    'sort' => 73,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
                25 => [
                    'id' => '019a38bf-c31e-72be-98d3-6cb5f37674ba',
                    'active' => true,
                    'sort' => 76,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                26 => [
                    'id' => '019a38c1-3271-7283-baaf-4b77e9bb4752',
                    'active' => true,
                    'sort' => 79,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'app',
                    'is_gradient' => false,
                ],
                27 => [
                    'id' => '019a38c7-7971-73d9-a647-c9422f2cce9e',
                    'active' => true,
                    'sort' => 82,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                28 => [
                    'id' => '019a38c8-31b4-726f-9793-26b85018fd66',
                    'active' => true,
                    'sort' => 85,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'container_with_simple_bullets',
                    'is_gradient' => false,
                ],
                29 => [
                    'id' => '019a3948-a12c-7297-b2a4-38752f3208c0',
                    'active' => true,
                    'sort' => 88,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                30 => [
                    'id' => '019a3948-2f39-71be-a97d-d2a8c8b9b630',
                    'active' => true,
                    'sort' => 91,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                31 => [
                    'id' => '019a3952-d856-705c-ae1d-045ae8b74ac5',
                    'active' => true,
                    'sort' => 94,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                32 => [
                    'id' => '019a3954-d477-7202-aea3-718b268c3dab',
                    'active' => true,
                    'sort' => 97,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'big-cards',
                    'is_gradient' => false,
                ],
                33 => [
                    'id' => '019a396f-6a3f-725a-a70c-f1baffcdc3af',
                    'active' => true,
                    'sort' => 100,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                34 => [
                    'id' => '019a396f-d6f3-7070-bfb0-5b26876b850c',
                    'active' => true,
                    'sort' => 103,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'big-cards',
                    'is_gradient' => false,
                ],
                35 => [
                    'id' => '019a399e-46fc-739b-ba9c-18a37697a612',
                    'active' => true,
                    'sort' => 106,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                36 => [
                    'id' => '019a39a0-48bf-7305-bdba-ef1e0e4bc7bf',
                    'active' => true,
                    'sort' => 109,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                37 => [
                    'id' => '019a39a1-8a95-702f-a4c8-46df62307518',
                    'active' => true,
                    'sort' => 112,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'program',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                38 => [
                    'id' => '019a39d3-3fe6-728f-8cfa-63ee62ddfb1b',
                    'active' => true,
                    'sort' => 115,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                39 => [
                    'id' => '019a39e2-f8a1-7066-bf78-b093cb649255',
                    'active' => true,
                    'sort' => 118,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'program',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                40 => [
                    'id' => '019a5275-56cf-700a-9f31-82ad66472506',
                    'active' => true,
                    'sort' => 121,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                41 => [
                    'id' => '019a5276-5c52-7009-bfce-7279d23d5f62',
                    'active' => true,
                    'sort' => 127,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                42 => [
                    'id' => '019a5282-ac12-708a-be7d-64c0604f8dd4',
                    'active' => true,
                    'sort' => 130,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'note',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'icon',
                    'is_gradient' => false,
                ],
                43 => [
                    'id' => '019a5291-398c-707c-afa6-fb132da9ca8a',
                    'active' => true,
                    'sort' => 133,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                44 => [
                    'id' => '019a5292-c58b-7347-b9de-6c9d21bfdcc7',
                    'active' => true,
                    'sort' => 136,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                45 => [
                    'id' => '019a52ab-0e5f-70c7-b42b-a9a6cdbe95fb',
                    'active' => true,
                    'sort' => 139,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                46 => [
                    'id' => '019a52ab-9eaa-730c-ad72-7019aeb8cf65',
                    'active' => true,
                    'sort' => 142,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                47 => [
                    'id' => '019a52b3-0b11-7199-8254-50bec2625151',
                    'active' => true,
                    'sort' => 145,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                48 => [
                    'id' => '019a52cd-f5ad-7056-b8e3-cd0e837fb7ee',
                    'active' => true,
                    'sort' => 148,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                49 => [
                    'id' => '019a52e7-e240-7294-9823-51ec7aac2fc7',
                    'active' => true,
                    'sort' => 151,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'one-tab',
                    'is_gradient' => false,
                ],
                50 => [
                    'id' => '019a533f-2d05-71b5-8c82-368c296c04bc',
                    'active' => true,
                    'sort' => 154,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'unicredit',
                    'is_gradient' => false,
                ],
                51 => [
                    'id' => '019a533f-aff0-703b-99f5-e3b114008c2f',
                    'active' => true,
                    'sort' => 157,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                52 => [
                    'id' => '019a5340-28c7-72a4-9151-b83f9e0c41f4',
                    'active' => true,
                    'sort' => 160,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                53 => [
                    'id' => '019a534a-8bdf-7259-b3c9-88d602450674',
                    'active' => true,
                    'sort' => 163,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                54 => [
                    'id' => '019a534f-c50e-7073-bd23-c4a07f65d23b',
                    'active' => true,
                    'sort' => 166,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                55 => [
                    'id' => '019a5364-4011-73d2-a5e8-a68150f8edd0',
                    'active' => true,
                    'sort' => 169,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                56 => [
                    'id' => '019a5366-95a0-710a-ab06-6dc2fa52b52b',
                    'active' => true,
                    'sort' => 172,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                57 => [
                    'id' => '019a5375-1709-7294-b730-bec90bc63c35',
                    'active' => true,
                    'sort' => 175,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                58 => [
                    'id' => '019a5375-d644-7216-a96e-badaf5bc2931',
                    'active' => true,
                    'sort' => 178,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                59 => [
                    'id' => '019a5385-5630-72ed-a586-0d8b4a2b14f8',
                    'active' => true,
                    'sort' => 184,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                60 => [
                    'id' => '019a5387-580d-737c-8f1a-13e43bbe9ae8',
                    'active' => true,
                    'sort' => 187,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                61 => [
                    'id' => '019a5398-6225-7362-89d9-244ea1862153',
                    'active' => true,
                    'sort' => 190,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                62 => [
                    'id' => '019a539d-e7a5-7018-bbed-01265f16f2a7',
                    'active' => true,
                    'sort' => 193,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                63 => [
                    'id' => '019a53a9-59a0-71a0-bd73-c7658534e666',
                    'active' => true,
                    'sort' => 196,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                64 => [
                    'id' => '019a53f6-5ba0-7121-8826-a9d6ccdf2dcb',
                    'active' => true,
                    'sort' => 199,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'program-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'program_horizontal',
                    'is_gradient' => false,
                ],
                65 => [
                    'id' => '019a5e5c-ad62-7107-a5be-4ff41ca9ab53',
                    'active' => true,
                    'sort' => 202,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                66 => [
                    'id' => '019a5e5d-b1dc-70b9-8efd-1322c127645e',
                    'active' => true,
                    'sort' => 205,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                67 => [
                    'id' => '019a5e60-2ad5-7190-91d3-ddafd0a9607d',
                    'active' => true,
                    'sort' => 208,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'simple-card-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'about_bank_ratings',
                    'is_gradient' => false,
                ],
                68 => [
                    'id' => '019a5e5e-2176-7262-98c1-645d31ca141b',
                    'active' => true,
                    'sort' => 211,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                69 => [
                    'id' => '019a5e5d-f309-7282-9fd4-ee6c1bedd730',
                    'active' => true,
                    'sort' => 214,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                70 => [
                    'id' => '019a5e65-3eed-7208-8f83-2849cc368a6e',
                    'active' => true,
                    'sort' => 217,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                71 => [
                    'id' => '019a5e5e-3ba8-7038-8d19-cffe5b0cd8bf',
                    'active' => true,
                    'sort' => 220,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                72 => [
                    'id' => '019a5e6b-a1a7-70b7-a498-3fac06e2fbd0',
                    'active' => true,
                    'sort' => 223,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                73 => [
                    'id' => '019a5e6d-80e2-736e-92b5-a7e52f1fe731',
                    'active' => true,
                    'sort' => 226,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                74 => [
                    'id' => '019a5e6d-6d72-73ec-9bcb-c70c8b8dbe0e',
                    'active' => true,
                    'sort' => 229,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                75 => [
                    'id' => '019a5e6c-43b9-7010-8517-8e273209e0d5',
                    'active' => true,
                    'sort' => 232,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'universal-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base',
                    'is_gradient' => false,
                ],
                76 => [
                    'id' => '019a5e75-132b-7026-b7bd-5f36fa0cfdf3',
                    'active' => true,
                    'sort' => 235,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                77 => [
                    'id' => '019a5e75-8a75-739e-954b-4103a746ff4f',
                    'active' => true,
                    'sort' => 238,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                78 => [
                    'id' => '019a5e75-4bbf-733c-8ade-32f63102137a',
                    'active' => true,
                    'sort' => 241,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'menu-and-picture',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                79 => [
                    'id' => '019a5e74-ef55-7274-a69c-1fb44244d34a',
                    'active' => true,
                    'sort' => 244,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                80 => [
                    'id' => '019a5e75-a6b5-72b6-8846-aa61e53207ed',
                    'active' => true,
                    'sort' => 247,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'benefits_tiles',
                    'is_gradient' => false,
                ],
                81 => [
                    'id' => '019a5e7e-3db4-728a-88d0-a5172787c46d',
                    'active' => true,
                    'sort' => 250,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                82 => [
                    'id' => '019a5e7e-578b-73c2-8046-f2f70c97cc5a',
                    'active' => true,
                    'sort' => 253,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'benefits_base',
                    'is_gradient' => false,
                ],
                83 => [
                    'id' => '019a5e88-a243-736a-80fc-b603ba9ce7cd',
                    'active' => true,
                    'sort' => 256,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                84 => [
                    'id' => '019a5e88-77be-739c-8977-cd99abd9de0d',
                    'active' => true,
                    'sort' => 259,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_right',
                    'is_gradient' => false,
                ],
                85 => [
                    'id' => '019a5e95-f075-7045-9d77-3b5a4f84ffea',
                    'active' => true,
                    'sort' => 262,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                86 => [
                    'id' => '019a5e96-554f-73d8-b1d9-e182c08e6ef2',
                    'active' => true,
                    'sort' => 265,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                87 => [
                    'id' => '019a5e96-7a81-73e0-af7f-6995b7014cb1',
                    'active' => true,
                    'sort' => 268,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'video',
                    'is_gradient' => false,
                ],
                88 => [
                    'id' => '019a5e96-b176-70b2-93da-be74c599658e',
                    'active' => true,
                    'sort' => 271,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                89 => [
                    'id' => '019a5e96-cfb0-733f-bf54-ca35a606f779',
                    'active' => true,
                    'sort' => 274,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                90 => [
                    'id' => '019a5e9d-58a4-72d6-b95b-b21cb1e364b2',
                    'active' => true,
                    'sort' => 277,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'loupe',
                    'is_gradient' => false,
                ],
                91 => [
                    'id' => '019a6c1d-2e37-7261-8b2e-d66f37cdfcb0',
                    'active' => true,
                    'sort' => 283,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                92 => [
                    'id' => '019a6c1d-1640-70a9-8dac-d5ba9da1c804',
                    'active' => true,
                    'sort' => 286,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                93 => [
                    'id' => '019a6c1d-7066-70a0-b249-40d0a0b72f8b',
                    'active' => true,
                    'sort' => 289,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'vertical',
                    'is_gradient' => false,
                ],
                94 => [
                    'id' => '019a6c28-9305-7179-820a-01606134d71c',
                    'active' => true,
                    'sort' => 292,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                95 => [
                    'id' => '019a6c29-68b4-727b-9f63-38d2c001623f',
                    'active' => true,
                    'sort' => 298,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                96 => [
                    'id' => '019a6c29-4fd3-733a-9368-15efcfbd0223',
                    'active' => true,
                    'sort' => 301,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                97 => [
                    'id' => '019a6c29-14bb-7314-8a4b-c5f44ed2ec0d',
                    'active' => true,
                    'sort' => 304,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                98 => [
                    'id' => '019a6c38-fdcb-731f-ba75-60757d3908fe',
                    'active' => true,
                    'sort' => 307,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                99 => [
                    'id' => '019a6c39-175b-726d-b348-7041172d1cf9',
                    'active' => true,
                    'sort' => 310,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                100 => [
                    'id' => '019a6c43-ae3c-7175-8560-d4e2f16b711a',
                    'active' => true,
                    'sort' => 313,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                101 => [
                    'id' => '019a6c43-caa7-703f-bf9f-e4fe507141f6',
                    'active' => true,
                    'sort' => 316,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                102 => [
                    'id' => '019a6c43-f4b2-7321-81b4-f786f16effa6',
                    'active' => true,
                    'sort' => 319,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'benefit-and-universal-cards',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'card_bottom',
                    'is_gradient' => false,
                ],
                103 => [
                    'id' => '019a6c44-2e67-7338-930d-21571d6e7c40',
                    'active' => true,
                    'sort' => 322,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                104 => [
                    'id' => '019a6c44-5766-735f-b6e7-e4dc3f2dbc23',
                    'active' => true,
                    'sort' => 325,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'cashback',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                105 => [
                    'id' => '019a6c4d-964a-7139-9735-6be0619120e6',
                    'active' => true,
                    'sort' => 328,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                106 => [
                    'id' => '019a6c6d-664a-7296-8309-7d465dae0d41',
                    'active' => true,
                    'sort' => 367,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'one-tab',
                    'is_gradient' => false,
                ],
                107 => [
                    'id' => '019a6c95-e3f0-7004-a5d6-01d3b9f9e43e',
                    'active' => true,
                    'sort' => 370,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                108 => [
                    'id' => '019a6c95-abdf-70d4-9f79-6ceb633a2786',
                    'active' => true,
                    'sort' => 373,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'one-tab',
                    'is_gradient' => false,
                ],
                109 => [
                    'id' => '019a6c95-705a-739c-a350-84c041bf7710',
                    'active' => true,
                    'sort' => 376,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                110 => [
                    'id' => '019a6cd2-7682-720f-9559-a44bb627d025',
                    'active' => true,
                    'sort' => -1000,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                111 => [
                    'id' => '019a5275-e28b-70d2-82c0-5dfe819bfffa',
                    'active' => true,
                    'sort' => 124,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                112 => [
                    'id' => '019a5376-ddbe-71f8-bdea-1fdac9cee40e',
                    'active' => true,
                    'sort' => 181,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'simple-card-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'about_bank_ratings',
                    'is_gradient' => false,
                ],
                113 => [
                    'id' => '019a6c1d-4cab-72f8-98a2-8d06fecef456',
                    'active' => true,
                    'sort' => 280,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                114 => [
                    'id' => '019a6c28-f293-733b-adb4-7855dcf5774f',
                    'active' => true,
                    'sort' => 295,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                115 => [
                    'id' => '019a6c4d-aee1-7089-ba14-b50bc321faf3',
                    'active' => true,
                    'sort' => 331,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'exchange-rate-service',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                116 => [
                    'id' => '019a6c4d-d0c9-7043-8c09-7541da96d28c',
                    'active' => true,
                    'sort' => 334,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                117 => [
                    'id' => '019a6c4d-f534-70c9-9b13-05286ee766d4',
                    'active' => true,
                    'sort' => 337,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'news-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                118 => [
                    'id' => '019a6c53-9bc9-7042-add2-922f14dfc334',
                    'active' => true,
                    'sort' => 340,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                119 => [
                    'id' => '019a6c53-b59c-7334-80cc-9d6fe92e142e',
                    'active' => true,
                    'sort' => 343,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'document-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                120 => [
                    'id' => '019a6c53-cbde-7035-a66b-e577327f925e',
                    'active' => true,
                    'sort' => 346,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                121 => [
                    'id' => '019a6c53-e986-7310-8293-89452cb0f199',
                    'active' => true,
                    'sort' => 349,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'information',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'vertical',
                    'is_gradient' => false,
                ],
                122 => [
                    'id' => '019a6c57-1928-70f7-b6bd-67444deff560',
                    'active' => true,
                    'sort' => 352,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                123 => [
                    'id' => '019a6c57-3058-7397-a474-1d52f9ab4cc6',
                    'active' => true,
                    'sort' => 355,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'loupe',
                    'is_gradient' => false,
                ],
                124 => [
                    'id' => '019a6c57-5279-70b9-be91-e95499dc8721',
                    'active' => true,
                    'sort' => 358,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                125 => [
                    'id' => '019a6c57-7203-71ed-bdd0-28b5687aa9c0',
                    'active' => true,
                    'sort' => 361,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'banner-list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-cards',
                    'is_gradient' => false,
                ],
                126 => [
                    'id' => '019a6c66-ce8d-7171-a2f3-d88c4f295b9c',
                    'active' => true,
                    'sort' => 364,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'main',
                    'is_gradient' => false,
                ],
                127 => [
                    'id' => '019a6ca8-ddf7-7377-882d-2c9649509b50',
                    'active' => true,
                    'sort' => 379,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'list',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
                128 => [
                    'id' => '019a6c96-2a71-71b3-be60-0870d391ec5b',
                    'active' => true,
                    'sort' => 382,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
                129 => [
                    'id' => '019a6c96-6428-738e-bdbe-4f1893a8dac2',
                    'active' => true,
                    'sort' => 385,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'editor',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'base-full',
                    'is_gradient' => false,
                ],
                130 => [
                    'id' => '019a6c96-8e45-7044-a375-8b5a3deb1117',
                    'active' => true,
                    'sort' => 388,
                    'page_builder_id' => '019a2f71-cf05-7366-87ad-41d6c7aa86c3',
                    'type' => 'template-page-section-title',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => 'aic',
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 1867,
                    'title' => 'Table',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c28-9305-7179-820a-01606134d71c',
                ],
                1 => [
                    'id' => 1780,
                    'title' => 'banner square + Feature Highlight-3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a34e6-c9ad-71b0-a416-7c5ae6c43f0f',
                ],
                2 => [
                    'id' => 1781,
                    'title' => 'HERO H2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'size' => 'big',
                        ],
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a2ffc-de27-7362-8a1e-25eaf3f4c76e',
                ],
                3 => [
                    'id' => 1782,
                    'title' => 'banner square-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a345f-6a24-70e1-a473-bd89da2267ba',
                ],
                4 => [
                    'id' => 1783,
                    'title' => 'BANNER H2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'size' => 'default',
                        ],
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a3019-68f9-70f1-8142-ed42cf55402a',
                ],
                5 => [
                    'id' => 1784,
                    'title' => 'banner square + SERVICES-4',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3559-7511-73b6-9c1d-2b26c06af33b',
                ],
                6 => [
                    'id' => 1785,
                    'title' => 'HERO H2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a2ff9-952b-73c8-b18a-015e6d93ddca',
                ],
                7 => [
                    'id' => 1786,
                    'title' => 'Tab',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-80',
                                    'xs' => 'mt-60',
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3418-738d-71f8-8b6b-d899507b5b13',
                ],
                8 => [
                    'id' => 1787,
                    'title' => 'VERTICAL TABS',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a344e-b59c-72f4-bb03-f786af3046b9',
                ],
                9 => [
                    'id' => 1788,
                    'title' => 'Banner H1',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3012-0382-7113-8487-b6e29d8b8195',
                ],
                10 => [
                    'id' => 1789,
                    'title' => 'STANDARD TABS',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3419-5f53-726e-a977-7642f3c6b4a5',
                ],
                11 => [
                    'id' => 1790,
                    'title' => 'banner square-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                        'count_columns' => '2',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a3462-634b-7276-82c4-72c430921ec8',
                ],
                12 => [
                    'id' => 1816,
                    'title' => 'Tariff card - 3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a53a9-59a0-71a0-bd73-c7658534e666',
                ],
                13 => [
                    'id' => 1817,
                    'title' => 'visual - 2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                        'count_columns' => '2',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5292-c58b-7347-b9de-6c9d21bfdcc7',
                ],
                14 => [
                    'id' => 1818,
                    'title' => 'FUTURE HIGLIGHT-4',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5364-4011-73d2-a5e8-a68150f8edd0',
                ],
                15 => [
                    'id' => 1791,
                    'title' => 'banner square + Feature Highlight-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'u-cards' => [
                                    'card' => [
                                        'height' => 'minH-[286px]',
                                    ],
                                    'col' => [
                                        'xxl' => 'col-12',
                                        'xs' => 'col-3',
                                        'sm' => 'col-12',
                                        'md' => 'col-12',
                                        'lg' => 'col-12',
                                    ],
                                    'row' => [
                                        'rg' => [
                                            'xxl' => 'rg-20',
                                            'sm' => null,
                                            'xs' => null,
                                        ],
                                    ],
                                    'card_padding' => [
                                        'p' => [
                                            'xxl' => 'p-20',
                                            'xs' => 'p-15',
                                        ],
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'long_card' => [
                                'image_template' => 'composite',
                                'with_title_text' => '0',
                                'image_position' => 'right',
                                'image_position_mobile' => null,
                            ],
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a34bc-1dd3-7165-b1fb-45d2dc630ed1',
                ],
                16 => [
                    'id' => 1819,
                    'title' => 'news card - 3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5385-5630-72ed-a586-0d8b4a2b14f8',
                ],
                17 => [
                    'id' => 1769,
                    'title' => 'Хлебные крошки',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a2f72-3af4-71bc-b1f8-16e0bbf1545e',
                ],
                18 => [
                    'id' => 1770,
                    'title' => 'Breadcrumb',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a2f9a-008e-707f-90f3-0c3a3cde9bcc',
                ],
                19 => [
                    'id' => 1771,
                    'title' => 'Visual',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a2f9d-3484-73ed-922a-d4ea4da56de1',
                ],
                20 => [
                    'id' => 1772,
                    'title' => 'STANDARD TABS',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3420-bb5d-7004-ba6b-02599fdf7c3a',
                ],
                21 => [
                    'id' => 1774,
                    'title' => 'BANNER H1',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'hero_type' => 'h1',
                            'size' => 'default',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3014-4d8a-70ad-9579-555fa5e68b57',
                ],
                22 => [
                    'id' => 1775,
                    'title' => 'VERTICAL TABS',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3446-0b72-72e2-a04f-4e5def16f32a',
                ],
                23 => [
                    'id' => 1776,
                    'title' => 'banner square + Feature Highlight-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a34ba-95f5-73cf-8042-febece2edfda',
                ],
                24 => [
                    'id' => 1777,
                    'title' => 'Hero H1',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a2f9d-e697-7384-82d4-1aa1b791e94d',
                ],
                25 => [
                    'id' => 1778,
                    'title' => 'Banner H2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3018-4e9a-70d0-baf5-43034a131ddc',
                ],
                26 => [
                    'id' => 1779,
                    'title' => 'Banner',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a345e-a945-722f-a6ee-e3887399d9a4',
                ],
                27 => [
                    'id' => 1792,
                    'title' => 'banner square + SERVICES-4',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'u-cards' => [
                                    'card' => [
                                        'height' => null,
                                    ],
                                    'col' => [
                                        'xxl' => 'col-12',
                                        'xs' => 'col-3',
                                        'sm' => 'col-12',
                                        'md' => 'col-12',
                                        'lg' => 'col-12',
                                    ],
                                    'row' => [
                                        'rg' => [
                                            'xxl' => null,
                                            'sm' => null,
                                            'xs' => null,
                                        ],
                                    ],
                                    'card_padding' => [
                                        'p' => [
                                            'xxl' => 'p-20',
                                            'xs' => 'p-15',
                                        ],
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'long_card' => [
                                'image_template' => 'composite',
                                'with_title_text' => '0',
                                'image_position' => 'right',
                                'image_position_mobile' => null,
                            ],
                            'card_type' => 'services',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a355c-6288-7132-8a1d-8a5256d71bca',
                ],
                28 => [
                    'id' => 1793,
                    'title' => 'banner square + Feature Highlight-3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'u-cards' => [
                                    'card' => [
                                        'height' => 'minH-[180px] minH-[150px]@xs',
                                    ],
                                    'col' => [
                                        'xxl' => 'col-12',
                                        'xs' => 'col-3',
                                        'sm' => 'col-12',
                                        'md' => 'col-12',
                                        'lg' => 'col-12',
                                    ],
                                    'row' => [
                                        'rg' => [
                                            'xxl' => 'rg-20',
                                            'sm' => 'rg-15',
                                            'xs' => null,
                                        ],
                                    ],
                                    'card_padding' => [
                                        'p' => [
                                            'xxl' => 'p-20',
                                            'xs' => 'p-15',
                                        ],
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'long_card' => [
                                'image_template' => 'composite',
                                'with_title_text' => '0',
                                'image_position' => 'right',
                                'image_position_mobile' => null,
                            ],
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a34e8-8cc1-73d0-b002-a6a1b5896061',
                ],
                29 => [
                    'id' => 1794,
                    'title' => 'Product',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a39a0-48bf-7305-bdba-ef1e0e4bc7bf',
                ],
                30 => [
                    'id' => 1795,
                    'title' => 'Product',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a39a1-8a95-702f-a4c8-46df62307518',
                ],
                31 => [
                    'id' => 1796,
                    'title' => 'photo',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a39d3-3fe6-728f-8cfa-63ee62ddfb1b',
                ],
                32 => [
                    'id' => 1797,
                    'title' => 'photo',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a39e2-f8a1-7066-bf78-b093cb649255',
                ],
                33 => [
                    'id' => 1798,
                    'title' => 'banner Horizontal/App',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a38bf-c31e-72be-98d3-6cb5f37674ba',
                ],
                34 => [
                    'id' => 1799,
                    'title' => 'banner vertical/product - 2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3948-2f39-71be-a97d-d2a8c8b9b630',
                ],
                35 => [
                    'id' => 1800,
                    'title' => 'banner vertical/app + map',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a396f-6a3f-725a-a70c-f1baffcdc3af',
                ],
                36 => [
                    'id' => 1801,
                    'title' => 'banner Horizontal/App',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a38c1-3271-7283-baaf-4b77e9bb4752',
                ],
                37 => [
                    'id' => 1802,
                    'title' => 'banner vertical/product - 2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                        'count_columns' => '2',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a3948-a12c-7297-b2a4-38752f3208c0',
                ],
                38 => [
                    'id' => 1803,
                    'title' => 'banner Horizontal/Product',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a38c7-7971-73d9-a647-c9422f2cce9e',
                ],
                39 => [
                    'id' => 1804,
                    'title' => 'banner Horizontal/Product',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_banner_long' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a38c8-31b4-726f-9793-26b85018fd66',
                ],
                40 => [
                    'id' => 1805,
                    'title' => 'Card listing',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a399e-46fc-739b-ba9c-18a37697a612',
                ],
                41 => [
                    'id' => 1806,
                    'title' => 'banner vertical/product + map',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a3952-d856-705c-ae1d-045ae8b74ac5',
                ],
                42 => [
                    'id' => 1807,
                    'title' => 'banner vertical/product + map',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => 'pb-15',
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a3954-d477-7202-aea3-718b268c3dab',
                ],
                43 => [
                    'id' => 1808,
                    'title' => 'banner vertical/app + map',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                        'count_columns' => '2',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a396f-d6f3-7070-bfb0-5b26876b850c',
                ],
                44 => [
                    'id' => 1773,
                    'title' => 'Hero H1',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'hero_type' => 'hero_h1',
                            'size' => 'big',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a2fac-e2db-71f2-a405-e934344b5815',
                ],
                45 => [
                    'id' => 1809,
                    'title' => 'Horizontal 2/8',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a52cd-f5ad-7056-b8e3-cd0e837fb7ee',
                ],
                46 => [
                    'id' => 1810,
                    'title' => 'FUTURE HIGLIGHT-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-6',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5340-28c7-72a4-9151-b83f9e0c41f4',
                ],
                47 => [
                    'id' => 1811,
                    'title' => 'Wide card',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-80',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5275-56cf-700a-9f31-82ad66472506',
                ],
                48 => [
                    'id' => 1812,
                    'title' => 'FUTURE HIGLIGHT-3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a534a-8bdf-7259-b3c9-88d602450674',
                ],
                49 => [
                    'id' => 1813,
                    'title' => 'Plain',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5275-e28b-70d2-82c0-5dfe819bfffa',
                ],
                50 => [
                    'id' => 1814,
                    'title' => 'visual - 2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5291-398c-707c-afa6-fb132da9ca8a',
                ],
                51 => [
                    'id' => 1815,
                    'title' => 'Rating card-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'simple-card-list' => [
                            'texts' => [
                                1 => [
                                    'title' => 'АКРА',
                                    'text' => 'Прогноз: стабильный',
                                    'sub_text' => 'AAA(RU)',
                                ],
                                2 => [
                                    'title' => 'RAEX',
                                    'text' => 'Прогноз: стабильный',
                                    'sub_text' => 'ruAAA',
                                ],
                            ],
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5376-ddbe-71f8-bdea-1fdac9cee40e',
                ],
                52 => [
                    'id' => 1820,
                    'title' => 'Tariff card - 3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                        'columnCount' => '3',
                    ],
                    'data' => [
                        'limit' => '3',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a53f6-5ba0-7121-8826-a9d6ccdf2dcb',
                ],
                53 => [
                    'id' => 1821,
                    'title' => 'Product card',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-80',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a52ab-0e5f-70c7-b42b-a9a6cdbe95fb',
                ],
                54 => [
                    'id' => 1822,
                    'title' => 'FUTURE HIGLIGHT-4',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-3',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => 'col-6',
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5366-95a0-710a-ab06-6dc2fa52b52b',
                ],
                55 => [
                    'id' => 1823,
                    'title' => 'news card - 3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                        'count_columns' => '3',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5387-580d-737c-8f1a-13e43bbe9ae8',
                ],
                56 => [
                    'id' => 1824,
                    'title' => 'vertical - 3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a52ab-9eaa-730c-ad72-7019aeb8cf65',
                ],
                57 => [
                    'id' => 1825,
                    'title' => 'Card',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5375-1709-7294-b730-bec90bc63c35',
                ],
                58 => [
                    'id' => 1826,
                    'title' => 'news card - 4',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5398-6225-7362-89d9-244ea1862153',
                ],
                59 => [
                    'id' => 1827,
                    'title' => 'vertical - 3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                        'count_columns' => '3',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a52b3-0b11-7199-8254-50bec2625151',
                ],
                60 => [
                    'id' => 1828,
                    'title' => 'Horizontal 2/8',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a52e7-e240-7294-9823-51ec7aac2fc7',
                ],
                61 => [
                    'id' => 1829,
                    'title' => 'Rating card-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5375-d644-7216-a96e-badaf5bc2931',
                ],
                62 => [
                    'id' => 1830,
                    'title' => 'news card - 4 (1)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                        'count_columns' => '2',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a539d-e7a5-7018-bbed-01265f16f2a7',
                ],
                63 => [
                    'id' => 1831,
                    'title' => 'Feature Highlight',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a533f-2d05-71b5-8c82-368c296c04bc',
                ],
                64 => [
                    'id' => 1832,
                    'title' => 'Title',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'editor' => [
                            'content' => '{"time":1762320182006,"blocks":[{"id":"7IcJVV4eyp","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur rhoncus nulla vitae est facilisis, nec dignissim ex lacinia. Nullam ante nibh, iaculis at lorem et, molestie lobortis.<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5276-5c52-7009-bfce-7279d23d5f62',
                ],
                65 => [
                    'id' => 1833,
                    'title' => 'Title',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'editor' => [
                            'content' => '{"time":1762320944199,"blocks":[{"id":"nmM1-tW1vd","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u041c\\u043e\\u043d\\u0435\\u0442\\u044b \\u0438\\u0437&nbsp;\\u043a\\u043e\\u043b\\u043b\\u0435\\u043a\\u0446\\u0438\\u0438 \\u0413\\u041c\\u0418\\u0418&nbsp;\\u0438\\u043c. \\u0410.\\u0421.&nbsp;\\u041f\\u0443\\u0448\\u043a\\u0438\\u043d\\u0430.<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"TEvYjJprHe","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u0410\\u0432\\u0442\\u043e\\u0440\\u044b \\u0444\\u043e\\u0442\\u043e\\u0433\\u0440\\u0430\\u0444\\u0438\\u0439: \\u041c.\\u042e.&nbsp;\\u0410\\u043b\\u0435\\u043a\\u0441\\u0435\\u0435\\u0432, \\u0410.\\u0410.&nbsp;\\u0411\\u0440\\u043e\\u043d\\u043d\\u0438\\u043a\\u043e\\u0432 (2017).<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"-sFejli8i4","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u0410\\u0432\\u0442\\u043e\\u0440\\u044b \\u0442\\u0435\\u043a\\u0441\\u0442\\u043e\\u0432: \\u0423.\\u041c.&nbsp;\\u0412\\u043e\\u043b\\u043a\\u043e\\u0432\\u0430, \\u0421.\\u0410.&nbsp;\\u041a\\u043e\\u0432\\u0430\\u043b\\u0435\\u043d\\u043a\\u043e, \\u042e.\\u0415.&nbsp;\\u041a\\u0440\\u0430\\u0441\\u043d\\u043e\\u0431\\u0430\\u0435\\u0432\\u0430, \\u041d.\\u041c.&nbsp;\\u0421\\u043c\\u0438\\u0440\\u043d\\u043e\\u0432\\u0430.<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5282-ac12-708a-be7d-64c0604f8dd4',
                ],
                66 => [
                    'id' => 1834,
                    'title' => 'FUTURE HIGLIGHT-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a533f-aff0-703b-99f5-e3b114008c2f',
                ],
                67 => [
                    'id' => 1835,
                    'title' => 'FUTURE HIGLIGHT-3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-4',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a534f-c50e-7073-bd23-c4a07f65d23b',
                ],
                68 => [
                    'id' => 1836,
                    'title' => 'Chart',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e96-b176-70b2-93da-be74c599658e',
                ],
                69 => [
                    'id' => 1837,
                    'title' => 'line',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e96-cfb0-733f-bf54-ca35a606f779',
                ],
                70 => [
                    'id' => 1838,
                    'title' => 'line',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e9d-58a4-72d6-b95b-b21cb1e364b2',
                ],
                71 => [
                    'id' => 1839,
                    'title' => 'bar',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c1d-4cab-72f8-98a2-8d06fecef456',
                ],
                72 => [
                    'id' => 1840,
                    'title' => 'Advantages block',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e5c-ad62-7107-a5be-4ff41ca9ab53',
                ],
                73 => [
                    'id' => 1841,
                    'title' => 'Rating card-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e5d-b1dc-70b9-8efd-1322c127645e',
                ],
                74 => [
                    'id' => 1865,
                    'title' => 'services',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c4d-964a-7139-9735-6be0619120e6',
                ],
                75 => [
                    'id' => 1866,
                    'title' => 'Title',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c1d-7066-70a0-b249-40d0a0b72f8b',
                ],
                76 => [
                    'id' => 1842,
                    'title' => 'Rating card-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'simple-card-list' => [
                            'texts' => [
                                1 => [
                                    'title' => 'АКРА',
                                    'text' => 'Прогноз: стабильный',
                                    'sub_text' => 'AAA(RU)',
                                ],
                                2 => [
                                    'title' => 'RAEX',
                                    'text' => 'Прогноз: стабильный',
                                    'sub_text' => 'ruAAA',
                                ],
                            ],
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5e60-2ad5-7190-91d3-ddafd0a9607d',
                ],
                77 => [
                    'id' => 1843,
                    'title' => 'advantages block-3 (big)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e5e-2176-7262-98c1-645d31ca141b',
                ],
                78 => [
                    'id' => 1844,
                    'title' => 'links',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e75-8a75-739e-954b-4103a746ff4f',
                ],
                79 => [
                    'id' => 1845,
                    'title' => 'pie',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c1d-1640-70a9-8dac-d5ba9da1c804',
                ],
                80 => [
                    'id' => 1846,
                    'title' => 'advantages block-4 (big)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e65-3eed-7208-8f83-2849cc368a6e',
                ],
                81 => [
                    'id' => 1847,
                    'title' => 'advantages block-4 (big)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-3',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'transparent',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5e5e-3ba8-7038-8d19-cffe5b0cd8bf',
                ],
                82 => [
                    'id' => 1848,
                    'title' => 'img left + benefits block',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e88-a243-736a-80fc-b603ba9ce7cd',
                ],
                83 => [
                    'id' => 1849,
                    'title' => 'advantages block-3 (big)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-4',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'transparent',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5e5d-f309-7282-9fd4-ee6c1bedd730',
                ],
                84 => [
                    'id' => 1850,
                    'title' => 'advantages block-3 (small)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e6b-a1a7-70b7-a498-3fac06e2fbd0',
                ],
                85 => [
                    'id' => 1851,
                    'title' => 'advantages block-3 (small)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-4',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'simple_card_text',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5e6d-80e2-736e-92b5-a7e52f1fe731',
                ],
                86 => [
                    'id' => 1852,
                    'title' => 'advantages block-2 (small)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'card' => [
                                    'height' => null,
                                ],
                                'col' => [
                                    'xxl' => 'col-6',
                                    'xs' => null,
                                    'sm' => null,
                                    'md' => null,
                                    'lg' => null,
                                ],
                                'row' => [
                                    'rg' => [
                                        'xxl' => null,
                                        'sm' => null,
                                        'xs' => null,
                                    ],
                                ],
                                'card_padding' => [
                                    'p' => [
                                        'xxl' => 'p-20',
                                        'xs' => 'p-15',
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'simple_card_text',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"blocks":[]}',
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5e6c-43b9-7010-8517-8e273209e0d5',
                ],
                87 => [
                    'id' => 1853,
                    'title' => 'advantages block-2 (small)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e6d-6d72-73ec-9bcb-c70c8b8dbe0e',
                ],
                88 => [
                    'id' => 1854,
                    'title' => 'Content block',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e75-132b-7026-b7bd-5f36fa0cfdf3',
                ],
                89 => [
                    'id' => 1855,
                    'title' => 'benefits\\img right',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e74-ef55-7274-a69c-1fb44244d34a',
                ],
                90 => [
                    'id' => 1856,
                    'title' => 'Title',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'menu-and-picture' => [
                            'button_caption' => null,
                            'button_link' => null,
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a5e75-4bbf-733c-8ade-32f63102137a',
                ],
                91 => [
                    'id' => 1857,
                    'title' => 'Title',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'long_card' => [
                                'image_position' => 'right',
                            ],
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e75-a6b5-72b6-8846-aa61e53207ed',
                ],
                92 => [
                    'id' => 1858,
                    'title' => 'benefits\\img left',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e7e-3db4-728a-88d0-a5172787c46d',
                ],
                93 => [
                    'id' => 1859,
                    'title' => 'Title',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'long_card' => [
                                'image_position' => 'left',
                            ],
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e7e-578b-73c2-8046-f2f70c97cc5a',
                ],
                94 => [
                    'id' => 1860,
                    'title' => 'media-player (one video)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e96-554f-73d8-b1d9-e182c08e6ef2',
                ],
                95 => [
                    'id' => 1861,
                    'title' => 'img left + benefits block',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'u-cards' => [
                                    'card' => [
                                        'height' => null,
                                    ],
                                    'col' => [
                                        'xxl' => 'col-6',
                                        'xs' => null,
                                        'sm' => null,
                                        'md' => null,
                                        'lg' => null,
                                    ],
                                    'row' => [
                                        'rg' => [
                                            'xxl' => null,
                                            'sm' => null,
                                            'xs' => null,
                                        ],
                                    ],
                                    'card_padding' => [
                                        'p' => [
                                            'xxl' => 'p-20',
                                            'xs' => 'p-15',
                                        ],
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => null,
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'long_card' => [
                                'image_template' => 'simple',
                                'with_title_text' => '0',
                                'image_position' => 'left',
                                'image_position_mobile' => 'top',
                            ],
                            'card_type' => null,
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e88-77be-739c-8977-cd99abd9de0d',
                ],
                96 => [
                    'id' => 1862,
                    'title' => 'Media-player',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e95-f075-7045-9d77-3b5a4f84ffea',
                ],
                97 => [
                    'id' => 1863,
                    'title' => 'media-player (one video)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a5e96-7a81-73e0-af7f-6995b7014cb1',
                ],
                98 => [
                    'id' => 1864,
                    'title' => 'bar',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'long_card' => [
                                'image_position' => 'right',
                            ],
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c1d-2e37-7261-8b2e-d66f37cdfcb0',
                ],
                99 => [
                    'id' => 1868,
                    'title' => 'User Table',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c28-f293-733b-adb4-7855dcf5774f',
                ],
                100 => [
                    'id' => 1869,
                    'title' => 'User Table',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"time":1762751834200,"blocks":[{"id":"bGhVM_hZkf","type":"custom_table","data":{"rows":[[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"\\u0422\\u0435\\u043a\\u0441\\u0442","colspan":2,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"","colspan":1,"rowspan":1,"display":false,"bgColor":"","isHeader":false}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"\\u0422\\u0435\\u043a\\u0441\\u0442","colspan":2,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"","colspan":1,"rowspan":1,"display":false,"bgColor":"","isHeader":false}],[{"content":"<b>\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<b>\\u0422\\u0435\\u043a\\u0441\\u0442<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<b>\\u0422\\u0435\\u043a\\u0441\\u0442<\\/b>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"background-color: rgb(255, 255, 255);\\"><b>\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(234, 251, 254)","isHeader":false},{"content":"<span style=\\"background-color: rgb(255, 255, 255);\\"><b>\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435<\\/b><\\/span>","colspan":2,"rowspan":1,"display":true,"bgColor":"rgb(234, 251, 254)","isHeader":false},{"content":"","colspan":1,"rowspan":1,"display":false,"bgColor":"rgb(234, 251, 254)","isHeader":false}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<br>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"\\u041d\\u0430\\u0437\\u0432\\u0430\\u043d\\u0438\\u0435","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<ul><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><li data-empty=\\"false\\">\\u0422\\u0435\\u043a\\u0441\\u0442<\\/li><\\/ul>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}]],"colgroup":[{"span":1,"width":""},{"span":1,"width":""},{"span":1,"width":""}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c29-68b4-727b-9f63-38d2c001623f',
                ],
                101 => [
                    'id' => 1870,
                    'title' => 'tariff Table - 1',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c29-4fd3-733a-9368-15efcfbd0223',
                ],
                102 => [
                    'id' => 1871,
                    'title' => 'tariff Table - 1',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"time":1762752022223,"blocks":[{"id":"Y1XNuug1XQ","type":"custom_table","data":{"rows":[[{"content":"","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>PRO \\u0411\\u0438\\u0437\\u043d\\u0435\\u0441<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0421\\u0442\\u043e\\u0438\\u043c\\u043e\\u0441\\u0442\\u044c<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>1 500 \\u20bd \\/ \\u043c\\u0435\\u0441.<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0412\\u0430\\u043b\\u044e\\u0442\\u043d\\u044b\\u0435 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0438 \\u0432 \\u0434\\u0440\\u0443\\u0433\\u043e\\u0439 \\u0431\\u0430\\u043d\\u043a<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0,3%<\\/b>\\n<\\/span><span style=\\"white-space-collapse: preserve;\\">40 \\/ 250$<\\/span>&nbsp;&nbsp;<span style=\\"white-space-collapse: preserve;\\"><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0421\\u043d\\u044f\\u0442\\u0438\\u0435 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445<span class=\\"tippy-wrapper\\"><span class=\\"info info-text d-inline-block\\" style=\\"margin-left: 4px;\\"><i class=\\"info__img\\" data-tooltip=\\"Lorem ipsum\\" data-tippy=\\"<p class=&quot;text-body&quot;>Lorem ipsum<\\/p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot;><\\/use><\\/svg><\\/button>\\" data-tippy-position=\\"top-start\\" data-tippy-theme=\\"info-theme\\" data-tippy-trigger=\\"click\\" data-tippy-max-width=\\"347\\"><\\/i><\\/span><\\/span><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0 \\u20bd<sup> \\u00b3<\\/sup><\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}]],"colgroup":[{"span":1,"width":""},{"span":1,"width":""}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c29-14bb-7314-8a4b-c5f44ed2ec0d',
                ],
                103 => [
                    'id' => 1872,
                    'title' => 'tariff Table - 3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c38-fdcb-731f-ba75-60757d3908fe',
                ],
                104 => [
                    'id' => 1873,
                    'title' => 'tariff Table - 3',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"time":1762752558312,"blocks":[{"id":"1hty2HPKcE","type":"custom_table","data":{"rows":[[{"content":"","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>\\u0411\\u0438\\u0437\\u043d\\u0435\\u0441 \\u043e\\u043f\\u0442\\u0438\\u043c\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>PRO \\u0411\\u0438\\u0437\\u043d\\u0435\\u0441<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(244, 245, 247)","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>PRO \\u0412\\u042d\\u0414<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0421\\u0442\\u043e\\u0438\\u043c\\u043e\\u0441\\u0442\\u044c<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>1 000 \\u20bd \\/ \\u043c\\u0435\\u0441.<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>1 500 \\u20bd \\/ \\u043c\\u0435\\u0441<span class=\\"tippy-wrapper\\"><span class=\\"info info-text d-inline-block\\" style=\\"margin-left: 4px;\\"><i class=\\"info__img\\" data-tooltip=\\"Lorem ipsum\\" data-tippy=\\"<p class=&quot;text-body&quot;>Lorem ipsum<\\/p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot;><\\/use><\\/svg><\\/button>\\" data-tippy-position=\\"top-start\\" data-tippy-theme=\\"info-theme\\" data-tippy-trigger=\\"click\\" data-tippy-max-width=\\"347\\"><\\/i><\\/span><\\/span><\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(244, 245, 247)","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>2 900 \\u20bd \\/ \\u043c\\u0435\\u0441.<\\/b><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0412\\u0430\\u043b\\u044e\\u0442\\u043d\\u044b\\u0435 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0438 \\u0432 \\u0434\\u0440\\u0443\\u0433\\u043e\\u0439 \\u0431\\u0430\\u043d\\u043a<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0,3%<\\/b>\\n<\\/span><span style=\\"white-space-collapse: preserve;\\">40 \\/ 250$<\\/span>&nbsp;&nbsp;<span style=\\"white-space-collapse: preserve;\\"><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0,3%<\\/b>\\n<\\/span><span style=\\"white-space-collapse: preserve;\\">40 \\/ 250$<\\/span>&nbsp;&nbsp;<span style=\\"white-space-collapse: preserve;\\"><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(244, 245, 247)","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\"><b>0,08%<\\/b>\\n<\\/span><span style=\\"white-space-collapse: preserve;\\">20 \\/ 250$<\\/span>&nbsp;&nbsp;<span style=\\"white-space-collapse: preserve;\\"><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}],[{"content":"<span style=\\"white-space-collapse: preserve;\\">\\u0421\\u043d\\u044f\\u0442\\u0438\\u0435 \\u043d\\u0430\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 \\u24d8<\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">0 \\u20bd <sup>\\u00b3<\\/sup><\\/span>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">0 \\u20bd<\\/span><sup><span style=\\"white-space-collapse: preserve;\\"> <\\/span><sup>\\u00b3<\\/sup><\\/sup><sup><\\/sup>","colspan":1,"rowspan":1,"display":true,"bgColor":"rgb(244, 245, 247)","isHeader":false},{"content":"<span style=\\"white-space-collapse: preserve;\\">0 \\u20bd <\\/span><sup><sup>\\u00b3<\\/sup><\\/sup>","colspan":1,"rowspan":1,"display":true,"bgColor":"","isHeader":false}]],"colgroup":[{"span":1,"width":""},{"span":1,"width":""},{"span":1,"width":""},{"span":1,"width":""}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c39-175b-726d-b348-7041172d1cf9',
                ],
                105 => [
                    'id' => 1874,
                    'title' => 'Templates',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c43-ae3c-7175-8560-d4e2f16b711a',
                ],
                106 => [
                    'id' => 1875,
                    'title' => 'content block+FUTURE HIGLIGHT-6',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c43-caa7-703f-bf9f-e4fe507141f6',
                ],
                107 => [
                    'id' => 1876,
                    'title' => 'cashback',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c44-2e67-7338-930d-21571d6e7c40',
                ],
                108 => [
                    'id' => 1877,
                    'title' => 'Выбирайте, как получать  кэшбэк',
                    'description' => 'Кэшбэк начисляется баллами. Как им распоряжаться — решать только вам:',
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'main' => [
                            'title' => 'Рублями',
                            'accent' => '1 балл = 1 ₽',
                            'description' => 'Менять на рубли и зачислять на карту EXTRA',
                        ],
                        'partners' => [
                            'title' => 'Бонусами на карту  партнёров',
                            'tooltip' => 'Lorem ipsum',
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c44-5766-735f-b6e7-e4dc3f2dbc23',
                ],
                109 => [
                    'id' => 1878,
                    'title' => 'Title',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                            'body' => [
                                'u-cards' => [
                                    'card' => [
                                        'height' => null,
                                    ],
                                    'col' => [
                                        'xxl' => 'col-4',
                                        'xs' => null,
                                        'sm' => null,
                                        'md' => null,
                                        'lg' => null,
                                    ],
                                    'row' => [
                                        'rg' => [
                                            'xxl' => null,
                                            'sm' => null,
                                            'xs' => null,
                                        ],
                                    ],
                                    'card_padding' => [
                                        'p' => [
                                            'xxl' => 'p-20',
                                            'xs' => 'p-15',
                                        ],
                                    ],
                                ],
                            ],
                            'head' => [
                                'row' => [
                                    'mb' => [
                                        'xxl' => 'mb-40',
                                        'xs' => null,
                                    ],
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                            'long_card' => [
                                'image_template' => 'simple',
                                'with_title_text' => '0',
                                'image_position' => 'right',
                                'image_position_mobile' => null,
                            ],
                            'card_type' => 'list',
                            'section_color' => 'white',
                            'card_template' => 'gray',
                            'title_position_bottom' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c43-f4b2-7321-81b4-f786f16effa6',
                ],
                110 => [
                    'id' => 1879,
                    'title' => 'Полезные сервисы',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'tab_mobile_type' => 'column',
                        'currency_rates' => [
                            1 => [
                                'title' => 'Счета физ/юрлиц',
                            ],
                            2 => [
                                'title' => 'Обменные пункты',
                            ],
                            3 => [
                                'title' => 'Карточные операции',
                            ],
                        ],
                        'info_text' => 'Курсы обмена валют могут изменяться в течение дня. При их изменении информация на сайте может обновляться с временными задержками. В праздничные и выходные дни курсы валют на сайте банка не обновляются.<br><br>
Уточнить актуальный курс и условия обмена иностранной валюты вы можете в <a href="/ofisy-i-bankomaty">любом отделении</a> ЮниКредит Банка или по телефону Информационного центра: 8 800 700 10 20 (бесплатно по России).',
                        'buttons' => [
                            1 => [
                                'name' => 'Все курсы',
                                'link' => '/kursy-valyut',
                            ],
                        ],
                        'links' => [
                            1 => [
                                'name' => 'Найти отделения и банкоматы',
                                'text' => 'Адреса на карте, режим работы офисов',
                                'link' => '/ofisy-i-bankomaty',
                            ],
                            2 => [
                                'name' => 'Перевести деньги',
                                'text' => 'Моментальные переводы с карты на карту',
                                'link' => '/perevod-s-karty-na-kartu',
                            ],
                            3 => [
                                'name' => 'Погасить кредит',
                                'text' => 'Оплата с карты любого российского банка',
                                'link' => '/kak-pogashat-kredit',
                            ],
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c4d-aee1-7089-ba14-b50bc321faf3',
                ],
                111 => [
                    'id' => 1880,
                    'title' => 'Press-center (1 version - 2 version)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c4d-d0c9-7043-8c09-7541da96d28c',
                ],
                112 => [
                    'id' => 1881,
                    'title' => 'Пресс-центр',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c4d-f534-70c9-9b13-05286ee766d4',
                ],
                113 => [
                    'id' => 1882,
                    'title' => 'Documents',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c53-9bc9-7042-add2-922f14dfc334',
                ],
                114 => [
                    'id' => 1883,
                    'title' => 'Title',
                    'description' => 'Body text',
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c53-b59c-7334-80cc-9d6fe92e142e',
                ],
                115 => [
                    'id' => 1884,
                    'title' => 'Instruction',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c53-cbde-7035-a66b-e577327f925e',
                ],
                116 => [
                    'id' => 1885,
                    'title' => 'Title',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c53-e986-7310-8293-89452cb0f199',
                ],
                117 => [
                    'id' => 1886,
                    'title' => 'photo+text (full width)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c57-1928-70f7-b6bd-67444deff560',
                ],
                118 => [
                    'id' => 1887,
                    'title' => 'photo-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c57-5279-70b9-be91-e95499dc8721',
                ],
                119 => [
                    'id' => 1888,
                    'title' => 'photo-2',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                        'count_columns' => '2',
                    ],
                    'data' => [
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c57-7203-71ed-bdd0-28b5687aa9c0',
                ],
                120 => [
                    'id' => 1889,
                    'title' => 'photo+text (full width)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c57-3058-7397-a474-1d52f9ab4cc6',
                ],
                121 => [
                    'id' => 1890,
                    'title' => 'headline (1/3) + text block (3/4)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c66-ce8d-7171-a2f3-d88c4f295b9c',
                ],
                122 => [
                    'id' => 1891,
                    'title' => 'Notes',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'list' => [
                            1 => [
                                'text' => 'Учитываются остатки на последний рабочий день месяца на текущих счетах и вкладах, открытых в ЮниКредит Банке, включая сумму страховых взносов по договорам программ инвестиционного и накопительного страхования жизни от ООО «СК «Ингосстрах-Жизнь», ООО СК «Росгосстрах Жизнь» и ООО СК «Альянс Жизнь», заключенным в Банке начиная с 28 августа 2017 года, и средства на счетах инвестиционных фондов под управлением ТКБ Инвестмент Партнерс (АО), которые были приобретены в Банке. Под покупками подразумеваются операции по оплате товаров, работ и услуг в торгово-сервисных предприятиях, в том числе в интернете, совершенные по основным и дополнительным рублевым и валютным картам одного типа и отраженные на счете за календарный месяц. В качестве поступлений учитываются денежные средства по всем счетам в рублях, поступившие переводами из других банков, в том числе с карты другого банка на карту АО ЮниКредит Банка, а также внутрибанковскими переводами со счетов юридических лиц и индивидуальных предпринимателей.',
                            ],
                            2 => [
                                'text' => 'Для расчета количества визитов в бизнес-залы в текущем месяце банк учитывает остатки по счетам, вкладам, страховым и инвестиционным программам на конец операционного дня в последний рабочий день прошлого месяца. Каждый 1 000 000 ₽ остатков = 1 бесплатный проход. В следующем месяце после активации карты Extra клиенту предоставляется 3 бесплатных прохода, при условии активации карты не позднее месяца следующего за месяцем выпуска карты.',
                            ],
                            3 => [
                                'text' => 'Для устройств на операционной системе Android (от версии 7.0 с поддержкой NFC). Расплатиться с помощью Mir Pay можно там, где принимают к оплате карты «Мир», если терминал настроен на бесконтактную оплату этой платежной системы.',
                            ],
                            4 => [
                                'text' => 'Максимальная сумма кэшбэка в месяц — 5 000 ₽. Кэшбэк 7% на все группы ресторанов (Novikov Group, Pinsky&Co, WRF, Раппопорт). Начисляется на сумму оплаты в ресторанах, не превышающую 30% от общего оборота по карте в месяц. Срок действия акции — до 31 декабря 2024.',
                            ],
                            5 => [
                                'text' => 'Вознаграждение за покупки: Банк выплачивает вознаграждение ежемесячно, в течение календарного месяца, следующего за отчетным. С опцией «Кэшбэк на всё»: размер кэшбэка зависит от суммы ежемесячных покупок — 1% при покупках до 50 000 ₽, 2% при покупках от 50 000,01 ₽ до 100 000 ₽, 5% при покупках свыше 100 000 ₽. Максимальная сумма 5 000 бонусных баллов. С опцией «Мили» кэшбэк милями начисляется за все ежемесячные покупки в зависимости от потраченной суммы: 1% — до 100 000 ₽, 3% — от 100 000,01 ₽. Дополнительно начисляются мили за покупки на travel.unicredit.ru: 7% за отели, 2% за авиа и ж/д билеты. Максимальная сумма кэшбэка — 10 000 бонусных миль на все покупки и 10 000 бонусных миль за покупки на travel.unicredit.ru, за покупки в магазинах Duty Free — 500 бонусных миль. С опцией «Умный кэшбэк» повышенный кэшбэк зависит от суммы ежемесячных покупок: 3% — до 100 000 ₽, 7% — свыше 100 000 ₽. В категорию повышенного кэшбэка входят авто и транспорт, одежда и обувь, красота и здоровье, развлечения, рестораны и кафе. 1% начисляется за остальные покупки. Повышенный кэшбэк начисляется на одну из пяти категорий, в которой было больше всего трат за месяц. Если покупки в этой категории превысили 25% от общей суммы трат в месяц, то на сумму превышения начисляется 1%. Максимальная сумма повышенного кэшбэка — 10 000 бонусных баллов, за все остальные покупки — без ограничений. Чтобы получать кэшбэк с любой опцией, нужно тратить свыше 10 000 ₽ в месяц. При зачислении на карту партнера баллы конвертируются на условиях этого партнера. Подробности и управление программой — в мобильном приложении Mobile.UniCredit или интернет-банке Enter.UniCredit.Если в течение 6 календарных месяцев не было оснований для начисления бонусных баллов и пополнения Бонусного счета Клиента в Банке, все накопленные ранее баллы на Бонусном счете Клиента в Банке сгорают.',
                            ],
                        ],
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6ca8-ddf7-7377-882d-2c9649509b50',
                ],
                123 => [
                    'id' => 1892,
                    'title' => 'headline (1/3) + text block (3/4)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c6d-664a-7296-8309-7d465dae0d41',
                ],
                124 => [
                    'id' => 1893,
                    'title' => 'headline (1/3) + FUTURE HIGLIGHT-4 (3/4)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-60',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c95-e3f0-7004-a5d6-01d3b9f9e43e',
                ],
                125 => [
                    'id' => 1894,
                    'title' => 'headline (1/3) + FUTURE HIGLIGHT-4 (3/4)',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c95-abdf-70d4-9f79-6ceb633a2786',
                ],
                126 => [
                    'id' => 1895,
                    'title' => 'Notes',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c95-705a-739c-a350-84c041bf7710',
                ],
                127 => [
                    'id' => 1896,
                    'title' => 'Text',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c96-2a71-71b3-be60-0870d391ec5b',
                ],
                128 => [
                    'id' => 1897,
                    'title' => 'Text',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '1',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-20',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'content' => '{"time":1762759773984,"blocks":[{"id":"33viNt7s1F","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u0423\\u0432\\u0430\\u0436\\u0430\\u0435\\u043c\\u044b\\u0435 \\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u044b, \\u043f\\u0430\\u0440\\u0442\\u043d\\u0451\\u0440\\u044b, \\u0434\\u0440\\u0443\\u0437\\u044c\\u044f!\\n<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"wc-D6inLuP","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u0412&nbsp;2019&nbsp;\\u0433\\u043e\\u0434\\u0443 \\u042e\\u043d\\u0438\\u041a\\u0440\\u0435\\u0434\\u0438\\u0442 \\u0431\\u0430\\u043d\\u043a \\u043e\\u0442\\u043c\\u0435\\u0447\\u0430\\u0435\\u0442 30-\\u043b\\u0435\\u0442\\u043d\\u0438\\u0439 \\u044e\\u0431\\u0438\\u043b\\u0435\\u0439. \\u0412\\u043e\\u0442&nbsp;\\u0443\\u0436\\u0435&nbsp;\\u0442\\u0440\\u0438&nbsp;\\u0434\\u0435\\u0441\\u044f\\u0442\\u0438\\u043b\\u0435\\u0442\\u0438\\u044f \\u0431\\u0430\\u043d\\u043a \\u0443\\u0441\\u043f\\u0435\\u0448\\u043d\\u043e \\u0440\\u0430\\u0431\\u043e\\u0442\\u0430\\u0435\\u0442 \\u043d\\u0430&nbsp;\\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u043e\\u043c \\u0444\\u0438\\u043d\\u0430\\u043d\\u0441\\u043e\\u0432\\u043e\\u043c \\u0440\\u044b\\u043d\\u043a\\u0435 \\u0438&nbsp;\\u0432&nbsp;\\u044e\\u0431\\u0438\\u043b\\u0435\\u0439\\u043d\\u044b\\u0439 \\u0433\\u043e\\u0434, \\u043f\\u0440\\u0438\\u0434\\u0435\\u0440\\u0436\\u0438\\u0432\\u0430\\u044f\\u0441\\u044c \\u0441\\u043b\\u043e\\u0436\\u0438\\u0432\\u0448\\u0435\\u0439\\u0441\\u044f \\u0442\\u0440\\u0430\\u0434\\u0438\\u0446\\u0438\\u0438, \\u043f\\u0440\\u0435\\u0434\\u0441\\u0442\\u0430\\u0432\\u043b\\u044f\\u0435\\u0442 \\u043a\\u0430\\u043b\\u0435\\u043d\\u0434\\u0430\\u0440\\u044c, \\u043f\\u043e\\u0441\\u0432\\u044f\\u0449\\u0451\\u043d\\u043d\\u044b\\u0439 \\u0434\\u0435\\u043d\\u044c\\u0433\\u0430\\u043c. \\u0422\\u043e\\u0447\\u043d\\u0435\\u0435 \\u0433\\u043e\\u0432\\u043e\\u0440\\u044f, \\u043e\\u043d&nbsp;\\u043f\\u043e\\u0441\\u0432\\u044f\\u0449\\u0451\\u043d \\u043c\\u043e\\u043d\\u0435\\u0442\\u0430\\u043c, \\u043f\\u0440\\u0438&nbsp;\\u044d\\u0442\\u043e\\u043c \\u043d\\u0435&nbsp;\\u0442\\u043e\\u043b\\u044c\\u043a\\u043e \\u043a\\u0430\\u043a&nbsp;\\u043f\\u043b\\u0430\\u0442\\u0451\\u0436\\u043d\\u044b\\u043c \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432\\u0430\\u043c, \\u043d\\u043e&nbsp;\\u0438&nbsp;\\u043a\\u0430\\u043a&nbsp;\\u043d\\u0430\\u0441\\u0442\\u043e\\u044f\\u0449\\u0438\\u043c \\u043f\\u0440\\u043e\\u0438\\u0437\\u0432\\u0435\\u0434\\u0435\\u043d\\u0438\\u044f\\u043c \\u0438\\u0441\\u043a\\u0443\\u0441\\u0441\\u0442\\u0432\\u0430 \\u0438\\u0437&nbsp;\\u043a\\u043e\\u043b\\u043b\\u0435\\u043a\\u0446\\u0438\\u0438 \\u0413\\u043e\\u0441\\u0443\\u0434\\u0430\\u0440\\u0441\\u0442\\u0432\\u0435\\u043d\\u043d\\u043e\\u0433\\u043e \\u043c\\u0443\\u0437\\u0435\\u044f \\u0438\\u0437\\u043e\\u0431\\u0440\\u0430\\u0437\\u0438\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u0445 \\u0438\\u0441\\u043a\\u0443\\u0441\\u0441\\u0442\\u0432&nbsp;\\u0438\\u043c. \\u0410.\\u0421.&nbsp;\\u041f\\u0443\\u0448\\u043a\\u0438\\u043d\\u0430.\\n<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"pGGxC_XcEG","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u0415\\u0449\\u0451&nbsp;\\u0441&nbsp;\\u0434\\u0440\\u0435\\u0432\\u043d\\u043e\\u0441\\u0442\\u0438 \\u043c\\u043e\\u043d\\u0435\\u0442\\u044b \\u043d\\u0435&nbsp;\\u0442\\u043e\\u043b\\u044c\\u043a\\u043e \\u043f\\u043e\\u0434\\u0442\\u0432\\u0435\\u0440\\u0436\\u0434\\u0430\\u043b\\u0438 \\u043c\\u0430\\u0442\\u0435\\u0440\\u0438\\u0430\\u043b\\u044c\\u043d\\u0443\\u044e \\u0441\\u043e\\u0441\\u0442\\u043e\\u044f\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0441\\u0442\\u044c \\u0438\\u0445&nbsp;\\u0432\\u043b\\u0430\\u0434\\u0435\\u043b\\u044c\\u0446\\u0430, \\u043d\\u043e&nbsp;\\u0438&nbsp;\\u044f\\u0432\\u043b\\u044f\\u043b\\u0438\\u0441\\u044c \\u043e\\u0442\\u0440\\u0430\\u0436\\u0435\\u043d\\u0438\\u044f\\u043c\\u0438, \\u043f\\u0430\\u043c\\u044f\\u0442\\u043d\\u0438\\u043a\\u0430\\u043c\\u0438 \\u0441\\u0432\\u043e\\u0435\\u0439 \\u044d\\u043f\\u043e\\u0445\\u0438, \\u043e&nbsp;\\u0447\\u0435\\u043c&nbsp;\\u0432\\u0440\\u044f\\u0434&nbsp;\\u043b\\u0438&nbsp;\\u0437\\u0430\\u0434\\u0443\\u043c\\u044b\\u0432\\u0430\\u043b\\u0438\\u0441\\u044c \\u0441\\u043e\\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u0438\\u043a\\u0438, \\u043d\\u043e&nbsp;\\u0447\\u0442\\u043e&nbsp;\\u0432\\u044b\\u0441\\u043e\\u043a\\u043e \\u0446\\u0435\\u043d\\u0438\\u0442\\u0441\\u044f \\u0438\\u0441\\u0442\\u043e\\u0440\\u0438\\u043a\\u0430\\u043c\\u0438, \\u0430\\u0440\\u0445\\u0435\\u043e\\u043b\\u043e\\u0433\\u0430\\u043c\\u0438 \\u0438&nbsp;\\u0434\\u0440\\u0443\\u0433\\u0438\\u043c\\u0438 \\u043f\\u0440\\u0435\\u0434\\u0441\\u0442\\u0430\\u0432\\u0438\\u0442\\u0435\\u043b\\u044f\\u043c\\u0438 \\u043d\\u0430\\u0443\\u043a, \\u0438\\u0437\\u0443\\u0447\\u0430\\u044e\\u0449\\u0438\\u0445 \\u043d\\u0430\\u0448\\u0435 \\u043f\\u0440\\u043e\\u0448\\u043b\\u043e\\u0435. \\u041c\\u043e\\u043d\\u0435\\u0442\\u044b \\u0443\\u043a\\u0440\\u0430\\u0448\\u0430\\u043b\\u0438\\u0441\\u044c \\u0438\\u0437\\u043e\\u0431\\u0440\\u0430\\u0436\\u0435\\u043d\\u0438\\u044f\\u043c\\u0438 \\u0434\\u0432\\u043e\\u0440\\u0446\\u043e\\u0432, \\u0445\\u0440\\u0430\\u043c\\u043e\\u0432, \\u0440\\u0430\\u0437\\u043b\\u0438\\u0447\\u043d\\u044b\\u0445 \\u0441\\u0438\\u043c\\u0432\\u043e\\u043b\\u043e\\u0432, \\u0436\\u0438\\u0432\\u043e\\u0442\\u043d\\u044b\\u0445 \\u0438&nbsp;\\u043f\\u0442\\u0438\\u0446, \\u043f\\u043e\\u0440\\u0442\\u0440\\u0435\\u0442\\u0430\\u043c\\u0438 \\u0441\\u0432\\u044f\\u0442\\u044b\\u0445 \\u0438\\u043b\\u0438&nbsp;\\u043f\\u0440\\u0430\\u0432\\u0438\\u0442\\u0435\\u043b\\u0435\\u0439. \\u0410&nbsp;\\u043f\\u0440\\u043e\\u043e\\u0431\\u0440\\u0430\\u0437\\u0430\\u043c\\u0438 \\u0441\\u043e\\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u043d\\u044b\\u0445 \\u0431\\u0430\\u043d\\u043a\\u043e\\u0432 \\u0432\\u044b\\u0441\\u0442\\u0443\\u043f\\u0430\\u043b\\u0438 \\u0445\\u0440\\u0430\\u043c\\u044b&nbsp;\\u2014 \\u0441\\u0447\\u0438\\u0442\\u0430\\u043b\\u043e\\u0441\\u044c, \\u0447\\u0442\\u043e&nbsp;\\u0434\\u0440\\u0430\\u0433\\u043e\\u0446\\u0435\\u043d\\u043d\\u044b\\u0435 \\u043c\\u043e\\u043d\\u0435\\u0442\\u044b \\u0442\\u0430\\u043c&nbsp;\\u0437\\u0430\\u0449\\u0438\\u0449\\u0430\\u044e\\u0442 \\u0432\\u044b\\u0441\\u0448\\u0438\\u0435 \\u0441\\u0438\\u043b\\u044b.\\n<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"q1Y8J8nRff","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">\\u0412&nbsp;\\u044d\\u0442\\u043e\\u043c \\u043a\\u0430\\u043b\\u0435\\u043d\\u0434\\u0430\\u0440\\u0435 \\u0441\\u043e\\u0431\\u0440\\u0430\\u043d\\u044b \\u0430\\u0432\\u0442\\u043e\\u0440\\u0441\\u043a\\u0438\\u0435 \\u0444\\u043e\\u0442\\u043e\\u0433\\u0440\\u0430\\u0444\\u0438\\u0438 \\u043c\\u043e\\u043d\\u0435\\u0442 \\u0440\\u0430\\u0437\\u043d\\u044b\\u0445 \\u0441\\u0442\\u0440\\u0430\\u043d \\u0438&nbsp;\\u044d\\u043f\\u043e\\u0445. \\u0421\\u0430\\u043c\\u044b\\u0435 \\u0434\\u0440\\u0435\\u0432\\u043d\\u0438\\u0435 \\u0438\\u0437&nbsp;\\u043d\\u0438\\u0445&nbsp;\\u0434\\u0430\\u0442\\u0438\\u0440\\u0443\\u044e\\u0442\\u0441\\u044f \\u043a\\u043e\\u043d\\u0446\\u043e\\u043c VI \\u0438&nbsp;V \\u0432\\u0435\\u043a\\u043e\\u0432 \\u0434\\u043e&nbsp;\\u043d\\u0430\\u0448\\u0435\\u0439 \\u044d\\u0440\\u044b, \\u0430&nbsp;\\u0441\\u0430\\u043c\\u0430\\u044f \\u0431\\u043b\\u0438\\u0437\\u043a\\u0430\\u044f \\u043a&nbsp;\\u043d\\u0430\\u043c&nbsp;\\u043f\\u043e&nbsp;\\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u0438 \\u0431\\u044b\\u043b\\u0430 \\u043e\\u0442\\u0447\\u0435\\u043a\\u0430\\u043d\\u0435\\u043d\\u0430 \\u0432&nbsp;1898\\u20131899&nbsp;\\u0433\\u0433. \\u0415\\u0441\\u0442\\u044c&nbsp;\\u0441\\u0440\\u0435\\u0434\\u0438 \\u043d\\u0438\\u0445&nbsp;\\u0438&nbsp;\\u0440\\u043e\\u0441\\u0441\\u0438\\u0439\\u0441\\u043a\\u0438\\u0439 \\u0430\\u0440\\u0442\\u0435\\u0444\\u0430\\u043a\\u0442. \\u042d\\u0442\\u043e&nbsp;\\u0437\\u043e\\u043b\\u043e\\u0442\\u043e\\u0439 \\u0447\\u0435\\u0440\\u0432\\u043e\\u043d\\u0435\\u0446 1751&nbsp;\\u0433., \\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u0438 \\u043f\\u0440\\u0430\\u0432\\u043b\\u0435\\u043d\\u0438\\u044f \\u0438\\u043c\\u043f\\u0435\\u0440\\u0430\\u0442\\u0440\\u0438\\u0446\\u044b \\u0415\\u043b\\u0438\\u0437\\u0430\\u0432\\u0435\\u0442\\u044b \\u041f\\u0435\\u0442\\u0440\\u043e\\u0432\\u043d\\u044b. \\u0422\\u0430\\u043a\\u0438\\u043c \\u043e\\u0431\\u0440\\u0430\\u0437\\u043e\\u043c \\u043d\\u0430\\u0448&nbsp;\\u043a\\u0430\\u043b\\u0435\\u043d\\u0434\\u0430\\u0440\\u044c&nbsp;\\u2014 \\u044d\\u0442\\u043e&nbsp;\\u0441\\u0432\\u043e\\u0435\\u043e\\u0431\\u0440\\u0430\\u0437\\u043d\\u043e\\u0435 \\u043f\\u0443\\u0442\\u0435\\u0448\\u0435\\u0441\\u0442\\u0432\\u0438\\u0435 \\u0432&nbsp;\\u043f\\u0440\\u043e\\u0448\\u043b\\u043e\\u0435 \\u0441\\u0442\\u0440\\u0430\\u043d \\u0415\\u0432\\u0440\\u043e\\u043f\\u044b \\u0438&nbsp;\\u0410\\u0437\\u0438\\u0438 \\u0441&nbsp;\\u043f\\u043e\\u043c\\u043e\\u0449\\u044c\\u044e \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0445 \\u0437\\u043d\\u0430\\u043a\\u043e\\u0432, \\u0437\\u0430&nbsp;\\u043a\\u0430\\u0436\\u0434\\u044b\\u043c \\u0438\\u0437&nbsp;\\u043a\\u043e\\u0442\\u043e\\u0440\\u044b\\u0445 \\u0441\\u0442\\u043e\\u0438\\u0442 \\u0441\\u0432\\u043e\\u044f \\u0438\\u043d\\u0442\\u0435\\u0440\\u0435\\u0441\\u043d\\u0430\\u044f \\u0438&nbsp;\\u0434\\u0440\\u0430\\u043c\\u0430\\u0442\\u0438\\u0447\\u043d\\u0430\\u044f \\u0438\\u0441\\u0442\\u043e\\u0440\\u0438\\u044f.\\n<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}},{"id":"ucAAN6nO51","type":"paragraph","data":{"text":"<span style=\\"white-space-collapse: preserve;\\">C\\u0435\\u0439\\u0447\\u0430\\u0441 \\u0441\\u043b\\u043e\\u0436\\u043d\\u043e \\u0441&nbsp;\\u0443\\u0432\\u0435\\u0440\\u0435\\u043d\\u043d\\u043e\\u0441\\u0442\\u044c\\u044e \\u0443\\u0442\\u0432\\u0435\\u0440\\u0436\\u0434\\u0430\\u0442\\u044c, \\u0431\\u0443\\u0434\\u0443\\u0442&nbsp;\\u043b\\u0438&nbsp;\\u043d\\u0430\\u0448\\u0438 \\u043f\\u043e\\u0442\\u043e\\u043c\\u043a\\u0438 \\u0432&nbsp;\\u0434\\u0430\\u043b\\u0451\\u043a\\u043e\\u043c \\u0431\\u0443\\u0434\\u0443\\u0449\\u0435\\u043c \\u0441&nbsp;\\u0442\\u0430\\u043a\\u0438\\u043c&nbsp;\\u0436\\u0435&nbsp;\\u0438\\u043d\\u0442\\u0435\\u0440\\u0435\\u0441\\u043e\\u043c \\u0438\\u0437\\u0443\\u0447\\u0430\\u0442\\u044c, \\u043d\\u0430\\u043f\\u0440\\u0438\\u043c\\u0435\\u0440, \\u0438\\u0441\\u0442\\u043e\\u0440\\u0438\\u044e \\u0432\\u043e\\u0437\\u043d\\u0438\\u043a\\u043d\\u043e\\u0432\\u0435\\u043d\\u0438\\u044f \\u044d\\u043b\\u0435\\u043a\\u0442\\u0440\\u043e\\u043d\\u043d\\u044b\\u0445 \\u0441\\u0440\\u0435\\u0434\\u0441\\u0442\\u0432 \\u043f\\u043b\\u0430\\u0442\\u0435\\u0436\\u0435\\u0439 \\u0438\\u043b\\u0438&nbsp;\\u043a\\u0443\\u043f\\u044e\\u0440\\u044b \\u043d\\u043e\\u043c\\u0438\\u043d\\u0430\\u043b\\u043e\\u043c 200&nbsp;\\u0438&nbsp;2000&nbsp;\\u0440\\u0443\\u0431\\u043b\\u0435\\u0439, \\u0432\\u044b\\u043f\\u0443\\u0449\\u0435\\u043d\\u043d\\u044b\\u0435 \\u0432&nbsp;\\u043e\\u0431\\u043e\\u0440\\u043e\\u0442 \\u0432&nbsp;\\u0420\\u043e\\u0441\\u0441\\u0438\\u0438 \\u0432&nbsp;2018&nbsp;\\u0433\\u043e\\u0434\\u0443. \\u041d\\u043e, \\u0441\\u043a\\u043e\\u0440\\u0435\\u0435 \\u0432\\u0441\\u0435\\u0433\\u043e, \\u0438\\u043d\\u0442\\u0435\\u0440\\u0435\\u0441 \\u043a&nbsp;\\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u043c \\u0437\\u043d\\u0430\\u043a\\u0430\\u043c \\u043a\\u0430\\u043a&nbsp;\\u043e\\u0442\\u0440\\u0430\\u0436\\u0435\\u043d\\u0438\\u044f\\u043c \\u0436\\u0438\\u0437\\u043d\\u0438 \\u0438&nbsp;\\u043a\\u0443\\u043b\\u044c\\u0442\\u0443\\u0440\\u044b \\u0441\\u0432\\u043e\\u0435\\u0433\\u043e \\u0432\\u0440\\u0435\\u043c\\u0435\\u043d\\u0438 \\u0431\\u0443\\u0434\\u0435\\u0442 \\u0441\\u043e\\u0445\\u0440\\u0430\\u043d\\u044f\\u0442\\u044c\\u0441\\u044f \\u0443&nbsp;\\u0447\\u0435\\u043b\\u043e\\u0432\\u0435\\u0447\\u0435\\u0441\\u0442\\u0432\\u0430 \\u0432\\u0441\\u0435\\u0433\\u0434\\u0430, \\u043a\\u0430\\u043a&nbsp;\\u0441\\u043e\\u0445\\u0440\\u0430\\u043d\\u044f\\u0442\\u0441\\u044f \\u0438&nbsp;\\u0441\\u0430\\u043c\\u0438 \\u0434\\u0435\\u043d\\u0435\\u0436\\u043d\\u044b\\u0435 \\u0435\\u0434\\u0438\\u043d\\u0438\\u0446\\u044b \\u0432&nbsp;\\u0442\\u043e\\u043c&nbsp;\\u0438\\u043b\\u0438&nbsp;\\u0438\\u043d\\u043e\\u043c \\u0432\\u0438\\u0434\\u0435.<\\/span>"},"tunes":{"paragraphType":{"typeClassName":"text-body"},"opacityTune":{"opacityClass":""},"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                        'button_caption' => null,
                        'button_link' => null,
                    ],
                    'locale' => 'ru',
                    'section_id' => '019a6c96-6428-738e-bdbe-4f1893a8dac2',
                ],
                129 => [
                    'id' => 1898,
                    'title' => 'Footer',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6c96-8e45-7044-a375-8b5a3deb1117',
                ],
                130 => [
                    'id' => 1899,
                    'title' => 'Header',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-0',
                                    'xs' => null,
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => null,
                    'locale' => 'ru',
                    'section_id' => '019a6cd2-7682-720f-9559-a44bb627d025',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/11/10/66eeb1daf55c614deecddbc3d986203f82ee7dd0.png',
                    'key' => 'translation|ru|019a5282-ac12-708a-be7d-64c0604f8dd4',
                    'original_name' => 'Group.png',
                    'group' => 'first_section_picture_xxl',
                ],
                1 => [
                    'path' => '2025/11/10/c537e031cff7232e72399d17f9327324a0761e55.jpg',
                    'key' => 'translation|ru|019a5e75-4bbf-733c-8ade-32f63102137a',
                    'original_name' => 'test.jpg',
                    'group' => 'first_section_picture_xxl',
                ],
            ],
        ];
    }
};
