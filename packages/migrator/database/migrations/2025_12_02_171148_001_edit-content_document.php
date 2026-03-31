<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\DocumentMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\DocumentMigration::class)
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
                    'id' => '019adf64-0585-70f2-91cb-dfe1e8d40a2a',
                    'active' => true,
                    'hide_from_search' => false,
                    'legacy_url' => null,
                ],
                1 => [
                    'id' => '019adf64-fe1f-73b6-a19b-393d0c3595a5',
                    'active' => true,
                    'hide_from_search' => false,
                    'legacy_url' => null,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Договор о сопровождении контракта',
                    'document_id' => '019adf64-0585-70f2-91cb-dfe1e8d40a2a',
                    'locale' => 'en',
                ],
                1 => [
                    'title' => 'Договор о сопровождении контракта',
                    'document_id' => '019adf64-0585-70f2-91cb-dfe1e8d40a2a',
                    'locale' => 'ru',
                ],
                2 => [
                    'title' => 'Договор о сопровождении контракта (для субподрядчика)',
                    'document_id' => '019adf64-fe1f-73b6-a19b-393d0c3595a5',
                    'locale' => 'en',
                ],
                3 => [
                    'title' => 'Договор о сопровождении контракта (для субподрядчика)',
                    'document_id' => '019adf64-fe1f-73b6-a19b-393d0c3595a5',
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/02/a964e7b7c27452c26fe873728ba079dc40517289.docx',
                    'key' => 'translation|en|019adf64-0585-70f2-91cb-dfe1e8d40a2a',
                    'original_name' => 'Dogovor_o_soprovozhdenii_kontrakta.docx',
                    'group' => 'document',
                ],
                1 => [
                    'path' => '2025/12/02/a964e7b7c27452c26fe873728ba079dc40517289.docx',
                    'key' => 'translation|ru|019adf64-0585-70f2-91cb-dfe1e8d40a2a',
                    'original_name' => 'Dogovor_o_soprovozhdenii_kontrakta.docx',
                    'group' => 'document',
                ],
                2 => [
                    'path' => '2025/12/02/8c12acc792f1fcce87debd5e1ba39c765892d243.docx',
                    'key' => 'translation|en|019adf64-fe1f-73b6-a19b-393d0c3595a5',
                    'original_name' => 'Dogovor_o_soprovozhdenii_kontrakta_subpodryadchik.docx',
                    'group' => 'document',
                ],
                3 => [
                    'path' => '2025/12/02/8c12acc792f1fcce87debd5e1ba39c765892d243.docx',
                    'key' => 'translation|ru|019adf64-fe1f-73b6-a19b-393d0c3595a5',
                    'original_name' => 'Dogovor_o_soprovozhdenii_kontrakta_subpodryadchik.docx',
                    'group' => 'document',
                ],
            ],
        ];
    }
};
