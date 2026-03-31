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
                    'id' => '019a1649-07d0-7076-9cd5-05b2f0c92667',
                    'information_id' => '019a1647-5eff-7306-aecc-2a8055937475',
                    'information_tab_id' => '019a1648-e475-718a-bd4e-6d31e121f375',
                    'sort' => 2,
                    'active' => true,
                ],
                1 => [
                    'id' => '019a1648-82f2-7159-8357-b9e65dc201e1',
                    'information_id' => '019a1647-5eff-7306-aecc-2a8055937475',
                    'information_tab_id' => '019a1647-ff01-725b-8177-8749406aa9e3',
                    'sort' => 0,
                    'active' => true,
                ],
                2 => [
                    'id' => '019a1648-61ed-7356-bb05-77b615dec7e6',
                    'information_id' => '019a1647-5eff-7306-aecc-2a8055937475',
                    'information_tab_id' => '01994c0c-2682-72f8-bbbc-a5f34005bc0e',
                    'sort' => 1,
                    'active' => true,
                ],
                3 => [
                    'id' => '019a166e-f044-736d-94e3-640dbb72cad1',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a166e-8ea7-73b9-a972-0b1ae6b8afa0',
                    'sort' => 0,
                    'active' => true,
                ],
                4 => [
                    'id' => '019a167f-5b81-71d2-8fc9-64a1358104fe',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a167b-33a7-71fa-8b41-cb4500127dae',
                    'sort' => 0,
                    'active' => true,
                ],
                5 => [
                    'id' => '019a167f-8665-7289-ac4c-88fc741c0724',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a167b-c31f-703e-9a48-b308016b897f',
                    'sort' => 0,
                    'active' => true,
                ],
                6 => [
                    'id' => '019a167f-b51d-71a8-a057-c26f039088ca',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a167c-1ecf-7122-9333-97bd1d7a6027',
                    'sort' => 0,
                    'active' => true,
                ],
                7 => [
                    'id' => '019a167f-e695-7228-8bd0-180cdcb56d19',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a167c-a47a-7240-8699-074e3e03aecf',
                    'sort' => 0,
                    'active' => true,
                ],
                8 => [
                    'id' => '019a1680-328a-70de-8414-7ef2092bf0fe',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a167c-ec52-713f-8052-6ebc55238023',
                    'sort' => 0,
                    'active' => true,
                ],
                9 => [
                    'id' => '019a1680-5f04-711e-b8d0-e51dda8c0c41',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a167d-2ff4-7377-9c97-7cc783f26b1c',
                    'sort' => 0,
                    'active' => true,
                ],
                10 => [
                    'id' => '019a1680-9193-7231-a93e-64eb2f902c6a',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a167d-6be3-714b-b168-9c8e3975c97d',
                    'sort' => 0,
                    'active' => true,
                ],
                11 => [
                    'id' => '019a1680-c4e8-70ad-b89c-398835c9f741',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a167e-0260-71c3-b4fb-bbb64f67993f',
                    'sort' => 0,
                    'active' => true,
                ],
                12 => [
                    'id' => '019a1680-dbab-70b6-a5a9-449cb892c6c1',
                    'information_id' => '019a166c-9e9c-72df-8d6c-9110c61bc0cb',
                    'information_tab_id' => '019a167e-7125-72aa-a4e8-f2dfe9ed4010',
                    'sort' => 0,
                    'active' => true,
                ],
                13 => [
                    'id' => '019a1690-7f29-728d-a57e-2658e3de8c6d',
                    'information_id' => '019a168b-eb34-7116-961f-874eece73bb5',
                    'information_tab_id' => '019a168d-80e2-7148-a09f-40e1ad2ddf74',
                    'sort' => 0,
                    'active' => true,
                ],
                14 => [
                    'id' => '019a1690-bcdc-7228-a86a-2a6a41045efd',
                    'information_id' => '019a168b-eb34-7116-961f-874eece73bb5',
                    'information_tab_id' => '019a168d-d0ca-7012-8bba-f6b61ddad5e6',
                    'sort' => 0,
                    'active' => true,
                ],
                15 => [
                    'id' => '019a1690-e1e9-707d-bee7-b9d10401c454',
                    'information_id' => '019a168b-eb34-7116-961f-874eece73bb5',
                    'information_tab_id' => '019a168e-0fd7-7317-843b-24c4534e9073',
                    'sort' => 0,
                    'active' => true,
                ],
                16 => [
                    'id' => '019a1691-0f1a-725e-ba33-e783d864cee6',
                    'information_id' => '019a168b-eb34-7116-961f-874eece73bb5',
                    'information_tab_id' => '019a168e-5186-71cd-b9f5-f8d3515f004a',
                    'sort' => 0,
                    'active' => true,
                ],
                17 => [
                    'id' => '019a1691-3687-72b4-b3f4-9e1d2a91cebb',
                    'information_id' => '019a168b-eb34-7116-961f-874eece73bb5',
                    'information_tab_id' => '019a168e-870a-7350-8da1-87b1ba0f974e',
                    'sort' => 0,
                    'active' => true,
                ],
                18 => [
                    'id' => '019a1691-5edd-7173-b39f-c13abd711235',
                    'information_id' => '019a168b-eb34-7116-961f-874eece73bb5',
                    'information_tab_id' => '019a168e-e2a6-732a-9e29-78b2a43676ac',
                    'sort' => 0,
                    'active' => true,
                ],
                19 => [
                    'id' => '019a1691-85ed-70bf-b4a4-8ddb193827f4',
                    'information_id' => '019a168b-eb34-7116-961f-874eece73bb5',
                    'information_tab_id' => '019a1690-01d0-7042-b4bf-61c3c69c93ef',
                    'sort' => 0,
                    'active' => true,
                ],
            ],
        ];
    }
};
