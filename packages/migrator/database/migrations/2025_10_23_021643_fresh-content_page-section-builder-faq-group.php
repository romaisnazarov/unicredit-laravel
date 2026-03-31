<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderFaqGroupMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderFaqGroupMigration::class)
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
                    'page_section_builder_id' => '01967c69-6130-738c-a178-6e2d25f19d18',
                    'faq_group_id' => '019661de-6d8c-7326-a15d-bc4455eb0f19',
                ],
                1 => [
                    'page_section_builder_id' => '01993e6b-86f2-7030-bad2-72135f3be12f',
                    'faq_group_id' => '01993e6b-e8b7-7399-b948-f447a62f0713',
                ],
                2 => [
                    'page_section_builder_id' => '0199516b-9525-7316-8c07-1f0cc444b36b',
                    'faq_group_id' => '0199516c-6b84-719b-828e-740dc67f8659',
                ],
                3 => [
                    'page_section_builder_id' => '01995c4f-5912-70b4-9376-2bcb5abd1135',
                    'faq_group_id' => '01995c4f-9d46-7148-ae40-b9a3a5554e36',
                ],
                4 => [
                    'page_section_builder_id' => '0199295c-ab2c-716f-9580-1faa928268fe',
                    'faq_group_id' => '0199295d-8e8b-7313-b7ba-ba3db6065f52',
                ],
                5 => [
                    'page_section_builder_id' => '0199858c-d5fc-709e-b2b5-bc8cb2295248',
                    'faq_group_id' => '0199858e-0a95-72a9-9fa8-94818c9c8d3a',
                ],
                6 => [
                    'page_section_builder_id' => '01998615-6ceb-7216-a256-1a1813b3bf1a',
                    'faq_group_id' => '01998616-0997-7164-bba8-e2f9425a90c1',
                ],
                7 => [
                    'page_section_builder_id' => '01995835-125a-7260-9253-0ef13363a68b',
                    'faq_group_id' => '01995835-7a2e-722f-9c37-0a4885177f05',
                ],
                8 => [
                    'page_section_builder_id' => '01995847-0328-71c0-8ed3-3bf6d315e0fb',
                    'faq_group_id' => '01995848-00d3-7101-894e-f8a37710ab58',
                ],
                9 => [
                    'page_section_builder_id' => '0199b999-57f6-730a-8677-2c99641520cf',
                    'faq_group_id' => '01993e6b-e8b7-7399-b948-f447a62f0713',
                ],
                10 => [
                    'page_section_builder_id' => '0199b985-74de-736f-9b88-87a0f0a981c8',
                    'faq_group_id' => '01998616-0997-7164-bba8-e2f9425a90c1',
                ],
                11 => [
                    'page_section_builder_id' => '0199c2d2-cc21-7177-85d5-262708dd4ea5',
                    'faq_group_id' => '0199f283-c5b7-738c-8873-3b794c54e079',
                ],
                12 => [
                    'page_section_builder_id' => '0199bdc2-778a-70be-bfac-74a6ab620b12',
                    'faq_group_id' => '01995835-7a2e-722f-9c37-0a4885177f05',
                ],
                13 => [
                    'page_section_builder_id' => '0199bdc2-7706-7196-99a6-32e29b9bad85',
                    'faq_group_id' => '01995848-00d3-7101-894e-f8a37710ab58',
                ],
                14 => [
                    'page_section_builder_id' => '0199b917-cf72-7255-9349-2e2c1f9d23c5',
                    'faq_group_id' => '01995c4f-9d46-7148-ae40-b9a3a5554e36',
                ],
                15 => [
                    'page_section_builder_id' => '0199b971-e2cd-73c5-abda-5029732a42f7',
                    'faq_group_id' => '0199295d-8e8b-7313-b7ba-ba3db6065f52',
                ],
                16 => [
                    'page_section_builder_id' => '0199bec8-b019-7055-816a-799981591a58',
                    'faq_group_id' => '0199beca-d6ec-7126-a075-ce6e659e9bb9',
                ],
                17 => [
                    'page_section_builder_id' => '0199b97a-df4a-702e-950c-b78a1f1a525e',
                    'faq_group_id' => '0199858e-0a95-72a9-9fa8-94818c9c8d3a',
                ],
                18 => [
                    'page_section_builder_id' => '0199b9a3-ae34-71ef-be85-39d845f47f41',
                    'faq_group_id' => '0199516c-6b84-719b-828e-740dc67f8659',
                ],
                19 => [
                    'page_section_builder_id' => '0199fed2-833a-704d-8294-80aec631aed8',
                    'faq_group_id' => '019a09f1-e2e7-7145-85dd-2fc9ff37e770',
                ],
            ],
        ];
    }
};
