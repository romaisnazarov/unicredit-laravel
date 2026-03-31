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
                    'page_section_builder_id' => '019a5e75-a6b5-72b6-8846-aa61e53207ed',
                    'benefit_id' => '019a5e79-ad5e-72bf-a78b-3529e3b448f9',
                ],
                1 => [
                    'page_section_builder_id' => '019a5e7e-578b-73c2-8046-f2f70c97cc5a',
                    'benefit_id' => '019a5e7b-f4f5-706d-9488-2cb470e43ee7',
                ],
                2 => [
                    'page_section_builder_id' => '019a5e88-77be-739c-8977-cd99abd9de0d',
                    'benefit_id' => '019a5e89-f7ce-706d-9494-4339289f8b04',
                ],
                3 => [
                    'page_section_builder_id' => '019a6c1d-2e37-7261-8b2e-d66f37cdfcb0',
                    'benefit_id' => '9e596ed1-543b-44fd-8d58-285ae198f0b5',
                ],
                4 => [
                    'page_section_builder_id' => '019a6c43-f4b2-7321-81b4-f786f16effa6',
                    'benefit_id' => '019a6c46-4b8d-72b5-8646-99b8c79d8dc2',
                ],
                5 => [
                    'page_section_builder_id' => '019a34bc-1dd3-7165-b1fb-45d2dc630ed1',
                    'benefit_id' => '019a34be-bc98-7391-bead-237fa19328c1',
                ],
                6 => [
                    'page_section_builder_id' => '019a34e8-8cc1-73d0-b002-a6a1b5896061',
                    'benefit_id' => '019a34be-bc98-7391-bead-237fa19328c1',
                ],
                7 => [
                    'page_section_builder_id' => '019a355c-6288-7132-8a1d-8a5256d71bca',
                    'benefit_id' => '019a34be-bc98-7391-bead-237fa19328c1',
                ],
            ],
        ];
    }
};
