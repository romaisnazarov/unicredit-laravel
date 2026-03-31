<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabSortMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationTabSortMigration::class)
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
                    'id' => '019a3425-228b-7341-8702-4bbd3e66745b',
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                    'information_tab_id' => '019a3423-0452-7199-9f0f-bff6ad387929',
                    'sort' => 0,
                    'active' => true,
                ],
                1 => [
                    'id' => '019a3425-44be-72d6-9778-705360ce94fc',
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                    'information_tab_id' => '019a3424-5f1c-701e-9657-89bc1c3c732f',
                    'sort' => 0,
                    'active' => true,
                ],
                2 => [
                    'id' => '019a3425-ac42-7071-aa5c-8d3fe60aab22',
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                    'information_tab_id' => '019a3424-8a0c-7385-a27f-1c9986e262fd',
                    'sort' => 0,
                    'active' => true,
                ],
                3 => [
                    'id' => '019a3425-c72a-71d3-999a-ad0896f58107',
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                    'information_tab_id' => '019a3424-8a0c-7385-a27f-1c9986e262fd',
                    'sort' => 0,
                    'active' => true,
                ],
                4 => [
                    'id' => '019a3425-e578-701f-9d69-137eda468537',
                    'information_id' => '019a3422-3088-714d-a643-df00f905af0f',
                    'information_tab_id' => '019a3424-8a0c-7385-a27f-1c9986e262fd',
                    'sort' => 0,
                    'active' => true,
                ],
                5 => [
                    'id' => '019a3453-b2a2-709d-aa31-1d6e22a2bb45',
                    'information_id' => '019a3452-26a4-72a5-a896-b6e1f94f0af1',
                    'information_tab_id' => '019a3423-0452-7199-9f0f-bff6ad387929',
                    'sort' => 0,
                    'active' => true,
                ],
                6 => [
                    'id' => '019a3453-d669-7245-b801-7c2b5bf1697f',
                    'information_id' => '019a3452-26a4-72a5-a896-b6e1f94f0af1',
                    'information_tab_id' => '019a3424-5f1c-701e-9657-89bc1c3c732f',
                    'sort' => 0,
                    'active' => true,
                ],
                7 => [
                    'id' => '019a3454-6882-7250-9f55-2ada15dbe0f3',
                    'information_id' => '019a3452-26a4-72a5-a896-b6e1f94f0af1',
                    'information_tab_id' => '019a3454-33bc-7329-994c-8e5bedf3807b',
                    'sort' => 0,
                    'active' => true,
                ],
            ],
        ];
    }
};
