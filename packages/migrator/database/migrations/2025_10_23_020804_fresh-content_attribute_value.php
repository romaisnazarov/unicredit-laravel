<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Atm\Office\ContentMigrations\AttributeValueMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Atm\Office\ContentMigrations\AttributeValueMigration::class)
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
                    'id' => '01978ca3-5cd1-710a-a743-8c9cb41aa7c7',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                1 => [
                    'id' => '01978ca3-9af3-7068-8f93-3af19fc936c1',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                2 => [
                    'id' => '01978ca3-c636-7303-ae01-b1bc80a791d3',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                3 => [
                    'id' => '01978ca4-c31c-712e-8f84-e1c8e6181a9b',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                4 => [
                    'id' => '01978ca4-e9a1-7385-9b66-c284dc009eda',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                5 => [
                    'id' => '01978ca5-0bb5-73b7-8b0a-27cfebccd9fe',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                6 => [
                    'id' => '01978ca5-2bb9-71ee-b83f-980e9a507a8f',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                7 => [
                    'id' => '01978ca5-83ba-7200-baf4-1672c3e045e0',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                8 => [
                    'id' => '01978ca5-a8a6-71c5-bf5b-c29dc757be46',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                9 => [
                    'id' => '01978ca6-1bef-7320-bbf6-9443b25566cb',
                    'attribute_id' => '01978ca0-a552-714a-8de4-964d56a0c2f5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                10 => [
                    'id' => '01979c2d-2169-7307-8700-3dea03d1eb17',
                    'attribute_id' => '01979c2c-af34-725f-ad06-6f8df1f1ad37',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                11 => [
                    'id' => '01979c2d-6a91-715c-8240-1f85297e1fc4',
                    'attribute_id' => '01979c2c-af34-725f-ad06-6f8df1f1ad37',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                12 => [
                    'id' => '01979c2d-a1ff-73b5-ac27-eddaa1fee9a3',
                    'attribute_id' => '01979c2c-af34-725f-ad06-6f8df1f1ad37',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                13 => [
                    'id' => '0197a142-8b75-720b-a9a1-9e93c8950260',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#F07E24',
                            ],
                            2 => [
                                'c' => '#915133',
                            ],
                        ],
                    ],
                ],
                14 => [
                    'id' => '0197a142-b8b2-71e6-9e16-08d6a84cc6bb',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#4FB04F',
                            ],
                        ],
                    ],
                ],
                15 => [
                    'id' => '0197a142-e0ec-7266-931e-335515390cdd',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#BED12C',
                            ],
                        ],
                    ],
                ],
                16 => [
                    'id' => '0197a143-266d-73d0-b52e-c1bc96b29e90',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#FFCD1C',
                            ],
                        ],
                    ],
                ],
                17 => [
                    'id' => '0197a143-5512-71d9-9be7-4f3d14e8560b',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#ADACAC',
                            ],
                        ],
                    ],
                ],
                18 => [
                    'id' => '0197a143-8468-73fe-af7e-56db58c08da1',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#943E90',
                            ],
                        ],
                    ],
                ],
                19 => [
                    'id' => '019865b3-5139-727a-9f5a-e0fb5bc05710',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#0072BA',
                            ],
                        ],
                    ],
                ],
                20 => [
                    'id' => '019865b3-942c-7394-85af-cf3f0082f1e9',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#943E90',
                            ],
                            2 => [
                                'c' => '#EA5B04',
                            ],
                        ],
                    ],
                ],
                21 => [
                    'id' => '019865b4-2fd4-703d-869f-51ec5af0e533',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#943E90',
                            ],
                            2 => [
                                'c' => '#915133',
                            ],
                        ],
                    ],
                ],
                22 => [
                    'id' => '019865b5-d54e-700e-8abb-dee10fbdde4d',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#702785',
                            ],
                        ],
                    ],
                ],
                23 => [
                    'id' => '019865b6-3045-739b-b118-21a73f764f20',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#1EBCEF',
                            ],
                            2 => [
                                'c' => '#CD0505',
                            ],
                            3 => [
                                'c' => '#069CD3',
                            ],
                        ],
                    ],
                ],
                24 => [
                    'id' => '019865b6-8660-737b-85a2-5c161a9dbf8a',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#4FB04F',
                            ],
                            2 => [
                                'c' => '#915133',
                            ],
                        ],
                    ],
                ],
                25 => [
                    'id' => '019865b6-d464-7180-97ab-5dab53ec4d73',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#F07E24',
                            ],
                        ],
                    ],
                ],
                26 => [
                    'id' => '019865b7-2973-7096-a7a4-144d8aecb30d',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#ADACAC',
                            ],
                        ],
                    ],
                ],
                27 => [
                    'id' => '019865b7-6b8c-73e8-9227-297aa4ed4dcd',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#4FB04F',
                            ],
                        ],
                    ],
                ],
                28 => [
                    'id' => '019865b7-e1d0-705b-bd5d-548afc11eaac',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#4FB04F',
                            ],
                        ],
                    ],
                ],
                29 => [
                    'id' => '019865b8-2079-73ce-9ec6-2a636ff46915',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#E42313',
                            ],
                        ],
                    ],
                ],
                30 => [
                    'id' => '019865bb-50d5-7236-95cf-b9fd7c0097b9',
                    'attribute_id' => '01979c2f-b66b-710a-91c1-9ddab8280795',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:05:31.000000Z',
                    'options' => [
                        'icons' => [
                            1 => [
                                'i' => 'svg-mkb',
                                't' => 'main',
                            ],
                            2 => [
                                'i' => 'pin-atm-mmb',
                                't' => 'point',
                            ],
                        ],
                    ],
                ],
                31 => [
                    'id' => '0197a13d-cfff-7062-8ae7-d54103c822da',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#0072BA',
                            ],
                            2 => [
                                'c' => '#BF0808',
                            ],
                        ],
                    ],
                ],
                32 => [
                    'id' => '019865bb-fbce-7265-9acd-4b27ffd398ad',
                    'attribute_id' => '01979c2f-b66b-710a-91c1-9ddab8280795',
                    'sort' => 0,
                    'created_at' => '2025-09-07T18:46:06.000000Z',
                    'updated_at' => '2025-09-08T11:05:44.000000Z',
                    'options' => [
                        'icons' => [
                            1 => [
                                'i' => 'svg-raiffeisen',
                                't' => 'main',
                            ],
                            2 => [
                                'i' => 'pin-atm-raiffeisen',
                                't' => 'point',
                            ],
                        ],
                    ],
                ],
                33 => [
                    'id' => '01979c30-2747-70c2-a686-568186cafab2',
                    'attribute_id' => '01979c2f-b66b-710a-91c1-9ddab8280795',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:04.000000Z',
                    'options' => [
                        'icons' => [
                            1 => [
                                'i' => 'svg-vtb',
                                't' => 'main',
                            ],
                            2 => [
                                'i' => 'pin-atm-vtb',
                                't' => 'point',
                            ],
                        ],
                    ],
                ],
                34 => [
                    'id' => '0197a13e-5813-73af-9e6a-05ad0fff54e1',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#EA7125',
                            ],
                        ],
                    ],
                ],
                35 => [
                    'id' => '0197a13e-a2e5-7377-9e6b-11c844a20a24',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#D80707',
                            ],
                        ],
                    ],
                ],
                36 => [
                    'id' => '0197a13f-3ddf-7213-9c06-86a079a3a702',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#0078C9',
                            ],
                            2 => [
                                'c' => '#D80707',
                            ],
                            3 => [
                                'c' => '#0071BC',
                            ],
                            4 => [
                                'c' => '#CD0505',
                            ],
                            5 => [
                                'c' => '#0521C3',
                            ],
                        ],
                    ],
                ],
                37 => [
                    'id' => '0197a13f-8d3b-7383-a1a1-ff30c12c43b3',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#D6083B',
                            ],
                            2 => [
                                'c' => '#CD0505',
                            ],
                            3 => [
                                'c' => '#0521C3',
                            ],
                        ],
                    ],
                ],
                38 => [
                    'id' => '0197a13f-c8fb-7079-adbd-63d0b9a6a04a',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#4FB04F',
                            ],
                            2 => [
                                'c' => '#0A6F20',
                            ],
                        ],
                    ],
                ],
                39 => [
                    'id' => '0197a140-070c-725d-b900-d949dc058600',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#F07E24',
                            ],
                            2 => [
                                'c' => '#0A6F20',
                            ],
                        ],
                    ],
                ],
                40 => [
                    'id' => '0197a140-3a66-722a-8f5c-20a18b123226',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#ADACAC',
                            ],
                        ],
                    ],
                ],
                41 => [
                    'id' => '0197a140-d2b9-7051-afdd-f076fc6e72a4',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#4FB04F',
                            ],
                            2 => [
                                'c' => '#915133',
                            ],
                            3 => [
                                'c' => '#F5A528',
                            ],
                            4 => [
                                'c' => '#00CC66',
                            ],
                        ],
                    ],
                ],
                42 => [
                    'id' => '0197a141-0856-72c3-b3bc-70572cedd844',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#943E90',
                            ],
                        ],
                    ],
                ],
                43 => [
                    'id' => '0197a141-378c-7064-bd82-01ef3ba34785',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#ADACAC',
                            ],
                        ],
                    ],
                ],
                44 => [
                    'id' => '0197a141-61b8-7283-90b4-f36c87544b96',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#0072BA',
                            ],
                            2 => [
                                'c' => '#1EBCEF',
                            ],
                            3 => [
                                'c' => '#915133',
                            ],
                            4 => [
                                'c' => '#069CD3',
                            ],
                        ],
                    ],
                ],
                45 => [
                    'id' => '0197a141-919a-734e-9c60-c80fcb3beecf',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#E42313',
                            ],
                            2 => [
                                'c' => '#CD0505',
                            ],
                            3 => [
                                'c' => '#069CD3',
                            ],
                        ],
                    ],
                ],
                46 => [
                    'id' => '0197a141-cc79-72b9-87bb-583fa16e7797',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#E42313',
                            ],
                        ],
                    ],
                ],
                47 => [
                    'id' => '0197a142-0b17-717f-987f-f940841079db',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#915133',
                            ],
                        ],
                    ],
                ],
                48 => [
                    'id' => '0197a142-4743-7080-a7ee-99d7a284e326',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#E42313',
                            ],
                            2 => [
                                'c' => '#88CDCF',
                            ],
                        ],
                    ],
                ],
                49 => [
                    'id' => '0197a144-9f32-72aa-8ee5-9fb92f198550',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                50 => [
                    'id' => '0197ac31-471a-726d-8f81-6d2dbea60873',
                    'attribute_id' => '0197ac2e-b0e3-71c3-8833-08fe511fe1c5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                51 => [
                    'id' => '0197ac31-99a2-7299-978e-f43656a611db',
                    'attribute_id' => '0197ac2e-b0e3-71c3-8833-08fe511fe1c5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                52 => [
                    'id' => '0197ac33-1053-70db-ab65-fb89edeb1caa',
                    'attribute_id' => '0197ac2e-b0e3-71c3-8833-08fe511fe1c5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                53 => [
                    'id' => '0197ac35-404c-7299-87a5-7125ecdd0cce',
                    'attribute_id' => '0197ac2e-b0e3-71c3-8833-08fe511fe1c5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                54 => [
                    'id' => '0197ac35-7e83-7240-9903-d0df77cd3cb0',
                    'attribute_id' => '0197ac2e-b0e3-71c3-8833-08fe511fe1c5',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-08-01T01:49:25.000000Z',
                    'options' => null,
                ],
                55 => [
                    'id' => '0197a143-d3c6-711e-ae3b-c8f9cdcfe4b9',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#0072BA',
                            ],
                            2 => [
                                'c' => '#BF0808',
                            ],
                        ],
                    ],
                ],
                56 => [
                    'id' => '0197a144-65c7-711b-af13-a4ccf6087c56',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#F07E24',
                            ],
                            2 => [
                                'c' => '#D6083B',
                            ],
                        ],
                    ],
                ],
                57 => [
                    'id' => '0197a140-7c27-708e-a882-c7dbba34f579',
                    'attribute_id' => '0197a13d-612d-7033-b08b-13abee015ec0',
                    'sort' => 0,
                    'created_at' => '2025-08-01T01:49:25.000000Z',
                    'updated_at' => '2025-09-08T11:06:37.000000Z',
                    'options' => [
                        'colors' => [
                            1 => [
                                'c' => '#4FB04F',
                            ],
                        ],
                    ],
                ],
            ],
            'translations' => [
                0 => [
                    'name' => 'Внесение',
                    'attribute_value_id' => '0197ac31-99a2-7299-978e-f43656a611db',
                    'locale' => 'ru',
                ],
                1 => [
                    'name' => 'Making a deposit',
                    'attribute_value_id' => '0197ac31-99a2-7299-978e-f43656a611db',
                    'locale' => 'en',
                ],
                2 => [
                    'name' => 'RUB',
                    'attribute_value_id' => '0197ac33-1053-70db-ab65-fb89edeb1caa',
                    'locale' => 'ru',
                ],
                3 => [
                    'name' => 'RUB',
                    'attribute_value_id' => '0197ac33-1053-70db-ab65-fb89edeb1caa',
                    'locale' => 'en',
                ],
                4 => [
                    'name' => 'Физ. лица',
                    'attribute_value_id' => '0197ac35-404c-7299-87a5-7125ecdd0cce',
                    'locale' => 'ru',
                ],
                5 => [
                    'name' => 'Individuals',
                    'attribute_value_id' => '0197ac35-404c-7299-87a5-7125ecdd0cce',
                    'locale' => 'en',
                ],
                6 => [
                    'name' => 'Прием наличных',
                    'attribute_value_id' => '01978ca3-5cd1-710a-a743-8c9cb41aa7c7',
                    'locale' => 'ru',
                ],
                7 => [
                    'name' => 'Прием наличных',
                    'attribute_value_id' => '01978ca3-5cd1-710a-a743-8c9cb41aa7c7',
                    'locale' => 'en',
                ],
                8 => [
                    'name' => 'Круглосуточно',
                    'attribute_value_id' => '01978ca3-9af3-7068-8f93-3af19fc936c1',
                    'locale' => 'ru',
                ],
                9 => [
                    'name' => 'Круглосуточно',
                    'attribute_value_id' => '01978ca3-9af3-7068-8f93-3af19fc936c1',
                    'locale' => 'en',
                ],
                10 => [
                    'name' => 'NFC',
                    'attribute_value_id' => '01978ca3-c636-7303-ae01-b1bc80a791d3',
                    'locale' => 'ru',
                ],
                11 => [
                    'name' => 'NFC',
                    'attribute_value_id' => '01978ca3-c636-7303-ae01-b1bc80a791d3',
                    'locale' => 'en',
                ],
                12 => [
                    'name' => 'Частным лицам',
                    'attribute_value_id' => '01978ca4-c31c-712e-8f84-e1c8e6181a9b',
                    'locale' => 'ru',
                ],
                13 => [
                    'name' => 'Частным лицам',
                    'attribute_value_id' => '01978ca4-c31c-712e-8f84-e1c8e6181a9b',
                    'locale' => 'en',
                ],
                14 => [
                    'name' => 'Малому и среднему бизнесу',
                    'attribute_value_id' => '01978ca4-e9a1-7385-9b66-c284dc009eda',
                    'locale' => 'ru',
                ],
                15 => [
                    'name' => 'Малому и среднему бизнесу',
                    'attribute_value_id' => '01978ca4-e9a1-7385-9b66-c284dc009eda',
                    'locale' => 'en',
                ],
                16 => [
                    'name' => 'Корпоративным клиентам',
                    'attribute_value_id' => '01978ca5-0bb5-73b7-8b0a-27cfebccd9fe',
                    'locale' => 'ru',
                ],
                17 => [
                    'name' => 'Корпоративным клиентам',
                    'attribute_value_id' => '01978ca5-0bb5-73b7-8b0a-27cfebccd9fe',
                    'locale' => 'en',
                ],
                18 => [
                    'name' => 'Депозитарий',
                    'attribute_value_id' => '01978ca5-2bb9-71ee-b83f-980e9a507a8f',
                    'locale' => 'ru',
                ],
                19 => [
                    'name' => 'Депозитарий',
                    'attribute_value_id' => '01978ca5-2bb9-71ee-b83f-980e9a507a8f',
                    'locale' => 'en',
                ],
                20 => [
                    'name' => 'Продленный график работы',
                    'attribute_value_id' => '01978ca5-83ba-7200-baf4-1672c3e045e0',
                    'locale' => 'ru',
                ],
                21 => [
                    'name' => 'Продленный график работы',
                    'attribute_value_id' => '01978ca5-83ba-7200-baf4-1672c3e045e0',
                    'locale' => 'en',
                ],
                22 => [
                    'name' => 'Работает в субботу',
                    'attribute_value_id' => '01978ca5-a8a6-71c5-bf5b-c29dc757be46',
                    'locale' => 'ru',
                ],
                23 => [
                    'name' => 'Работает в субботу',
                    'attribute_value_id' => '01978ca5-a8a6-71c5-bf5b-c29dc757be46',
                    'locale' => 'en',
                ],
                24 => [
                    'name' => 'Unicredit Prime club',
                    'attribute_value_id' => '01978ca6-1bef-7320-bbf6-9443b25566cb',
                    'locale' => 'ru',
                ],
                25 => [
                    'name' => 'Unicredit Prime club',
                    'attribute_value_id' => '01978ca6-1bef-7320-bbf6-9443b25566cb',
                    'locale' => 'en',
                ],
                26 => [
                    'name' => 'Рубли',
                    'attribute_value_id' => '01979c2d-2169-7307-8700-3dea03d1eb17',
                    'locale' => 'ru',
                ],
                27 => [
                    'name' => 'Rub',
                    'attribute_value_id' => '01979c2d-2169-7307-8700-3dea03d1eb17',
                    'locale' => 'en',
                ],
                28 => [
                    'name' => 'Доллары',
                    'attribute_value_id' => '01979c2d-6a91-715c-8240-1f85297e1fc4',
                    'locale' => 'ru',
                ],
                29 => [
                    'name' => 'Usd',
                    'attribute_value_id' => '01979c2d-6a91-715c-8240-1f85297e1fc4',
                    'locale' => 'en',
                ],
                30 => [
                    'name' => 'Евро',
                    'attribute_value_id' => '01979c2d-a1ff-73b5-ac27-eddaa1fee9a3',
                    'locale' => 'ru',
                ],
                31 => [
                    'name' => 'Euro',
                    'attribute_value_id' => '01979c2d-a1ff-73b5-ac27-eddaa1fee9a3',
                    'locale' => 'en',
                ],
                32 => [
                    'name' => 'ВТБ',
                    'attribute_value_id' => '01979c30-2747-70c2-a686-568186cafab2',
                    'locale' => 'ru',
                ],
                33 => [
                    'name' => 'VTB ATM',
                    'attribute_value_id' => '01979c30-2747-70c2-a686-568186cafab2',
                    'locale' => 'en',
                ],
                34 => [
                    'name' => 'Первомайская',
                    'attribute_value_id' => '0197a13d-cfff-7062-8ae7-d54103c822da',
                    'locale' => 'ru',
                ],
                35 => [
                    'name' => 'Pervomayskaya',
                    'attribute_value_id' => '0197a13d-cfff-7062-8ae7-d54103c822da',
                    'locale' => 'en',
                ],
                36 => [
                    'name' => 'Проспект Большевиков',
                    'attribute_value_id' => '0197a13e-5813-73af-9e6a-05ad0fff54e1',
                    'locale' => 'ru',
                ],
                37 => [
                    'name' => 'Prospekt Bolshevikov',
                    'attribute_value_id' => '0197a13e-5813-73af-9e6a-05ad0fff54e1',
                    'locale' => 'en',
                ],
                38 => [
                    'name' => 'Парк Культуры',
                    'attribute_value_id' => '0197a13e-a2e5-7377-9e6b-11c844a20a24',
                    'locale' => 'ru',
                ],
                39 => [
                    'name' => 'Park Kultury',
                    'attribute_value_id' => '0197a13e-a2e5-7377-9e6b-11c844a20a24',
                    'locale' => 'en',
                ],
                40 => [
                    'name' => 'Московская',
                    'attribute_value_id' => '0197a13f-3ddf-7213-9c06-86a079a3a702',
                    'locale' => 'ru',
                ],
                41 => [
                    'name' => 'Moskovskaya',
                    'attribute_value_id' => '0197a13f-3ddf-7213-9c06-86a079a3a702',
                    'locale' => 'en',
                ],
                42 => [
                    'name' => 'Площадь Ленина',
                    'attribute_value_id' => '0197a13f-8d3b-7383-a1a1-ff30c12c43b3',
                    'locale' => 'ru',
                ],
                43 => [
                    'name' => 'Ploshad\' Lenina',
                    'attribute_value_id' => '0197a13f-8d3b-7383-a1a1-ff30c12c43b3',
                    'locale' => 'en',
                ],
                44 => [
                    'name' => 'Динамо',
                    'attribute_value_id' => '0197a13f-c8fb-7079-adbd-63d0b9a6a04a',
                    'locale' => 'ru',
                ],
                45 => [
                    'name' => 'Dynamo',
                    'attribute_value_id' => '0197a13f-c8fb-7079-adbd-63d0b9a6a04a',
                    'locale' => 'en',
                ],
                46 => [
                    'name' => 'Алексеевская',
                    'attribute_value_id' => '0197a140-070c-725d-b900-d949dc058600',
                    'locale' => 'ru',
                ],
                47 => [
                    'name' => 'Alekseevskaya',
                    'attribute_value_id' => '0197a140-070c-725d-b900-d949dc058600',
                    'locale' => 'en',
                ],
                48 => [
                    'name' => 'Алтуфьево',
                    'attribute_value_id' => '0197a140-3a66-722a-8f5c-20a18b123226',
                    'locale' => 'ru',
                ],
                49 => [
                    'name' => 'Altufyevo',
                    'attribute_value_id' => '0197a140-3a66-722a-8f5c-20a18b123226',
                    'locale' => 'en',
                ],
                50 => [
                    'name' => 'Белорусская',
                    'attribute_value_id' => '0197a140-d2b9-7051-afdd-f076fc6e72a4',
                    'locale' => 'ru',
                ],
                51 => [
                    'name' => 'Belorusskaya',
                    'attribute_value_id' => '0197a140-d2b9-7051-afdd-f076fc6e72a4',
                    'locale' => 'en',
                ],
                52 => [
                    'name' => 'Улица 1905 года',
                    'attribute_value_id' => '0197a141-0856-72c3-b3bc-70572cedd844',
                    'locale' => 'ru',
                ],
                53 => [
                    'name' => 'Ulitsa 1905 goda',
                    'attribute_value_id' => '0197a141-0856-72c3-b3bc-70572cedd844',
                    'locale' => 'en',
                ],
                54 => [
                    'name' => 'Полянка',
                    'attribute_value_id' => '0197a141-378c-7064-bd82-01ef3ba34785',
                    'locale' => 'ru',
                ],
                55 => [
                    'name' => 'Polyanka',
                    'attribute_value_id' => '0197a141-378c-7064-bd82-01ef3ba34785',
                    'locale' => 'en',
                ],
                56 => [
                    'name' => 'Киевская',
                    'attribute_value_id' => '0197a141-61b8-7283-90b4-f36c87544b96',
                    'locale' => 'ru',
                ],
                57 => [
                    'name' => 'Kievskaya',
                    'attribute_value_id' => '0197a141-61b8-7283-90b4-f36c87544b96',
                    'locale' => 'en',
                ],
                58 => [
                    'name' => 'Университет',
                    'attribute_value_id' => '0197a141-919a-734e-9c60-c80fcb3beecf',
                    'locale' => 'ru',
                ],
                59 => [
                    'name' => 'Universitet',
                    'attribute_value_id' => '0197a141-919a-734e-9c60-c80fcb3beecf',
                    'locale' => 'en',
                ],
                60 => [
                    'name' => 'Чистые пруды',
                    'attribute_value_id' => '0197a141-cc79-72b9-87bb-583fa16e7797',
                    'locale' => 'ru',
                ],
                61 => [
                    'name' => 'Chistye prudy',
                    'attribute_value_id' => '0197a141-cc79-72b9-87bb-583fa16e7797',
                    'locale' => 'en',
                ],
                62 => [
                    'name' => 'Новослободская',
                    'attribute_value_id' => '0197a142-0b17-717f-987f-f940841079db',
                    'locale' => 'ru',
                ],
                63 => [
                    'name' => 'Novoslobodskaya',
                    'attribute_value_id' => '0197a142-0b17-717f-987f-f940841079db',
                    'locale' => 'en',
                ],
                64 => [
                    'name' => 'Проспект Вернадского',
                    'attribute_value_id' => '0197a142-4743-7080-a7ee-99d7a284e326',
                    'locale' => 'ru',
                ],
                65 => [
                    'name' => 'Prospekt Vernadskogo',
                    'attribute_value_id' => '0197a142-4743-7080-a7ee-99d7a284e326',
                    'locale' => 'en',
                ],
                66 => [
                    'name' => 'Проспект Мира',
                    'attribute_value_id' => '0197a142-8b75-720b-a9a1-9e93c8950260',
                    'locale' => 'ru',
                ],
                67 => [
                    'name' => 'Prospekt Mira',
                    'attribute_value_id' => '0197a142-8b75-720b-a9a1-9e93c8950260',
                    'locale' => 'en',
                ],
                68 => [
                    'name' => 'Новокузнецкая',
                    'attribute_value_id' => '0197a142-b8b2-71e6-9e16-08d6a84cc6bb',
                    'locale' => 'ru',
                ],
                69 => [
                    'name' => 'Novokuznetckaya',
                    'attribute_value_id' => '0197a142-b8b2-71e6-9e16-08d6a84cc6bb',
                    'locale' => 'en',
                ],
                70 => [
                    'name' => 'Римская',
                    'attribute_value_id' => '0197a142-e0ec-7266-931e-335515390cdd',
                    'locale' => 'ru',
                ],
                71 => [
                    'name' => 'Rimskaya',
                    'attribute_value_id' => '0197a142-e0ec-7266-931e-335515390cdd',
                    'locale' => 'en',
                ],
                72 => [
                    'name' => 'Марксистская',
                    'attribute_value_id' => '0197a143-266d-73d0-b52e-c1bc96b29e90',
                    'locale' => 'ru',
                ],
                73 => [
                    'name' => 'Marksistskaya',
                    'attribute_value_id' => '0197a143-266d-73d0-b52e-c1bc96b29e90',
                    'locale' => 'en',
                ],
                74 => [
                    'name' => 'Тульская',
                    'attribute_value_id' => '0197a143-5512-71d9-9be7-4f3d14e8560b',
                    'locale' => 'ru',
                ],
                75 => [
                    'name' => 'Tulskaya',
                    'attribute_value_id' => '0197a143-5512-71d9-9be7-4f3d14e8560b',
                    'locale' => 'en',
                ],
                76 => [
                    'name' => 'Планерная',
                    'attribute_value_id' => '0197a143-8468-73fe-af7e-56db58c08da1',
                    'locale' => 'ru',
                ],
                77 => [
                    'name' => 'Planernaya',
                    'attribute_value_id' => '0197a143-8468-73fe-af7e-56db58c08da1',
                    'locale' => 'en',
                ],
                78 => [
                    'name' => 'Molodezhnaya',
                    'attribute_value_id' => '0197a143-d3c6-711e-ae3b-c8f9cdcfe4b9',
                    'locale' => 'en',
                ],
                79 => [
                    'name' => 'Молодежная',
                    'attribute_value_id' => '0197a143-d3c6-711e-ae3b-c8f9cdcfe4b9',
                    'locale' => 'ru',
                ],
                80 => [
                    'name' => 'Академическая',
                    'attribute_value_id' => '0197a144-65c7-711b-af13-a4ccf6087c56',
                    'locale' => 'ru',
                ],
                81 => [
                    'name' => 'Akademicheskaya',
                    'attribute_value_id' => '0197a144-65c7-711b-af13-a4ccf6087c56',
                    'locale' => 'en',
                ],
                82 => [
                    'name' => 'Хорошёво',
                    'attribute_value_id' => '0197a144-9f32-72aa-8ee5-9fb92f198550',
                    'locale' => 'ru',
                ],
                83 => [
                    'name' => 'Horoshevo',
                    'attribute_value_id' => '0197a144-9f32-72aa-8ee5-9fb92f198550',
                    'locale' => 'en',
                ],
                84 => [
                    'name' => 'Снятие',
                    'attribute_value_id' => '0197ac31-471a-726d-8f81-6d2dbea60873',
                    'locale' => 'ru',
                ],
                85 => [
                    'name' => 'Withdrawal',
                    'attribute_value_id' => '0197ac31-471a-726d-8f81-6d2dbea60873',
                    'locale' => 'en',
                ],
                86 => [
                    'name' => 'Юр. лица',
                    'attribute_value_id' => '0197ac35-7e83-7240-9903-d0df77cd3cb0',
                    'locale' => 'ru',
                ],
                87 => [
                    'name' => 'Legal entities',
                    'attribute_value_id' => '0197ac35-7e83-7240-9903-d0df77cd3cb0',
                    'locale' => 'en',
                ],
                88 => [
                    'name' => 'Аэропорт',
                    'attribute_value_id' => '0197a140-7c27-708e-a882-c7dbba34f579',
                    'locale' => 'ru',
                ],
                89 => [
                    'name' => 'Aeroport',
                    'attribute_value_id' => '0197a140-7c27-708e-a882-c7dbba34f579',
                    'locale' => 'en',
                ],
                90 => [
                    'name' => 'Крылатское',
                    'attribute_value_id' => '019865b3-5139-727a-9f5a-e0fb5bc05710',
                    'locale' => 'ru',
                ],
                91 => [
                    'name' => 'Krilatskoe',
                    'attribute_value_id' => '019865b3-5139-727a-9f5a-e0fb5bc05710',
                    'locale' => 'en',
                ],
                92 => [
                    'name' => 'Выхино',
                    'attribute_value_id' => '019865b3-942c-7394-85af-cf3f0082f1e9',
                    'locale' => 'ru',
                ],
                93 => [
                    'name' => 'Vykhino',
                    'attribute_value_id' => '019865b3-942c-7394-85af-cf3f0082f1e9',
                    'locale' => 'en',
                ],
                94 => [
                    'name' => 'Таганская',
                    'attribute_value_id' => '019865b4-2fd4-703d-869f-51ec5af0e533',
                    'locale' => 'ru',
                ],
                95 => [
                    'name' => 'Taganskaya',
                    'attribute_value_id' => '019865b4-2fd4-703d-869f-51ec5af0e533',
                    'locale' => 'en',
                ],
                96 => [
                    'name' => 'Международная',
                    'attribute_value_id' => '019865b5-d54e-700e-8abb-dee10fbdde4d',
                    'locale' => 'ru',
                ],
                97 => [
                    'name' => 'Mezhdunarodnaya',
                    'attribute_value_id' => '019865b5-d54e-700e-8abb-dee10fbdde4d',
                    'locale' => 'en',
                ],
                98 => [
                    'name' => 'Студенческая',
                    'attribute_value_id' => '019865b6-3045-739b-b118-21a73f764f20',
                    'locale' => 'ru',
                ],
                99 => [
                    'name' => 'Studencheskaya',
                    'attribute_value_id' => '019865b6-3045-739b-b118-21a73f764f20',
                    'locale' => 'en',
                ],
                100 => [
                    'name' => 'Павелецкая',
                    'attribute_value_id' => '019865b6-8660-737b-85a2-5c161a9dbf8a',
                    'locale' => 'ru',
                ],
                101 => [
                    'name' => 'Paveletskaya',
                    'attribute_value_id' => '019865b6-8660-737b-85a2-5c161a9dbf8a',
                    'locale' => 'en',
                ],
                102 => [
                    'name' => 'ВДНХ',
                    'attribute_value_id' => '019865b6-d464-7180-97ab-5dab53ec4d73',
                    'locale' => 'ru',
                ],
                103 => [
                    'name' => 'VDNKH',
                    'attribute_value_id' => '019865b6-d464-7180-97ab-5dab53ec4d73',
                    'locale' => 'en',
                ],
                104 => [
                    'name' => 'Серпуховская',
                    'attribute_value_id' => '019865b7-2973-7096-a7a4-144d8aecb30d',
                    'locale' => 'ru',
                ],
                105 => [
                    'name' => 'Serpukhovskaya',
                    'attribute_value_id' => '019865b7-2973-7096-a7a4-144d8aecb30d',
                    'locale' => 'en',
                ],
                106 => [
                    'name' => 'Коломенская',
                    'attribute_value_id' => '019865b7-6b8c-73e8-9227-297aa4ed4dcd',
                    'locale' => 'ru',
                ],
                107 => [
                    'name' => 'Kolomenskaya',
                    'attribute_value_id' => '019865b7-6b8c-73e8-9227-297aa4ed4dcd',
                    'locale' => 'en',
                ],
                108 => [
                    'name' => 'Технопарк',
                    'attribute_value_id' => '019865b7-e1d0-705b-bd5d-548afc11eaac',
                    'locale' => 'ru',
                ],
                109 => [
                    'name' => 'Технопарк',
                    'attribute_value_id' => '019865b7-e1d0-705b-bd5d-548afc11eaac',
                    'locale' => 'en',
                ],
                110 => [
                    'name' => 'Преображенская площадь',
                    'attribute_value_id' => '019865b8-2079-73ce-9ec6-2a636ff46915',
                    'locale' => 'ru',
                ],
                111 => [
                    'name' => 'Preobrazhenskaya ploshyad',
                    'attribute_value_id' => '019865b8-2079-73ce-9ec6-2a636ff46915',
                    'locale' => 'en',
                ],
                112 => [
                    'name' => 'МКБ',
                    'attribute_value_id' => '019865bb-50d5-7236-95cf-b9fd7c0097b9',
                    'locale' => 'ru',
                ],
                113 => [
                    'name' => 'Credit Bank of Moscow',
                    'attribute_value_id' => '019865bb-50d5-7236-95cf-b9fd7c0097b9',
                    'locale' => 'en',
                ],
                114 => [
                    'name' => 'Райффайзен Банк',
                    'attribute_value_id' => '019865bb-fbce-7265-9acd-4b27ffd398ad',
                    'locale' => 'ru',
                ],
                115 => [
                    'name' => 'Raiffeisen Bank',
                    'attribute_value_id' => '019865bb-fbce-7265-9acd-4b27ffd398ad',
                    'locale' => 'en',
                ],
            ],
        ];
    }
};
