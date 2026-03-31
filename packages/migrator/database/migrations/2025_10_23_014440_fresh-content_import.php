<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Atm\Office\ContentMigrations\ImportMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Atm\Office\ContentMigrations\ImportMigration::class)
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
                    'id' => '0198649b-712d-7167-9650-5c7c9b84f313',
                    'name' => 'Atm',
                    'type' => 1,
                    'request' => [
                        'link' => 'https://test-login.intranet/ms-api/v2/atm',
                    ],
                    'mapping' => [
                        'fields' => [
                            1 => [
                                'path' => 'attributes.attributes.deposit[has-deposit]',
                                'attribute_values' => [
                                    0 => '01978ca3-5cd1-710a-a743-8c9cb41aa7c7',
                                    1 => '0197ac31-471a-726d-8f81-6d2dbea60873',
                                    2 => '0197ac31-99a2-7299-978e-f43656a611db',
                                ],
                            ],
                            2 => [
                                'path' => 'attributes.attributes.nfc[nfc]',
                                'attribute_values' => [
                                    0 => '01978ca3-c636-7303-ae01-b1bc80a791d3',
                                ],
                            ],
                            3 => [
                                'path' => 'currency.currency[RUR]',
                                'attribute_values' => [
                                    0 => '01979c2d-2169-7307-8700-3dea03d1eb17',
                                    1 => '0197ac33-1053-70db-ab65-fb89edeb1caa',
                                ],
                            ],
                            4 => [
                                'path' => 'bankPartnerRu[ВТБ]',
                                'attribute_values' => [
                                    0 => '01979c30-2747-70c2-a686-568186cafab2',
                                ],
                            ],
                            5 => [
                                'path' => 'bankPartnerEn[VTB ATM]',
                                'attribute_values' => [
                                    0 => '01979c30-2747-70c2-a686-568186cafab2',
                                ],
                            ],
                            6 => [
                                'path' => 'attributes.attributes.aroundTheClock[24h]',
                                'attribute_values' => [
                                    0 => '01978ca3-9af3-7068-8f93-3af19fc936c1',
                                ],
                            ],
                            7 => [
                                'path' => 'currency.currency[RUB]',
                                'attribute_values' => [
                                    0 => '0197ac33-1053-70db-ab65-fb89edeb1caa',
                                ],
                            ],
                            8 => [
                                'path' => 'metro[Vykhino]',
                                'attribute_values' => [
                                    0 => '019865b3-942c-7394-85af-cf3f0082f1e9',
                                ],
                            ],
                            9 => [
                                'path' => 'metro[Выхино]',
                                'attribute_values' => [
                                    0 => '019865b3-942c-7394-85af-cf3f0082f1e9',
                                ],
                            ],
                            10 => [
                                'path' => 'metro[Taganskaya, Marksistskaya]',
                                'attribute_values' => [
                                    0 => '019865b4-2fd4-703d-869f-51ec5af0e533',
                                    1 => '0197a143-266d-73d0-b52e-c1bc96b29e90',
                                ],
                            ],
                            11 => [
                                'path' => 'metro[Марксистская, Таганская]',
                                'attribute_values' => [
                                    0 => '019865b4-2fd4-703d-869f-51ec5af0e533',
                                    1 => '0197a143-266d-73d0-b52e-c1bc96b29e90',
                                ],
                            ],
                            12 => [
                                'path' => 'metro[Mezhdunarodnaya]',
                                'attribute_values' => [
                                    0 => '019865b5-d54e-700e-8abb-dee10fbdde4d',
                                ],
                            ],
                            13 => [
                                'path' => 'metro[Международная]',
                                'attribute_values' => [
                                    0 => '019865b5-d54e-700e-8abb-dee10fbdde4d',
                                ],
                            ],
                            14 => [
                                'path' => 'metro[Studencheskaya]',
                                'attribute_values' => [
                                    0 => '019865b6-3045-739b-b118-21a73f764f20',
                                ],
                            ],
                            15 => [
                                'path' => 'metro[Студенческая]',
                                'attribute_values' => [
                                    0 => '019865b6-3045-739b-b118-21a73f764f20',
                                ],
                            ],
                            16 => [
                                'path' => 'metro[Krilatskoe, Molodezhnaya]',
                                'attribute_values' => [
                                    0 => '019865b3-5139-727a-9f5a-e0fb5bc05710',
                                    1 => '0197a143-d3c6-711e-ae3b-c8f9cdcfe4b9',
                                ],
                            ],
                            17 => [
                                'path' => 'metro[Крылатское, Молодежная]',
                                'attribute_values' => [
                                    0 => '019865b3-5139-727a-9f5a-e0fb5bc05710',
                                    1 => '0197a143-d3c6-711e-ae3b-c8f9cdcfe4b9',
                                ],
                            ],
                            18 => [
                                'path' => 'metro[Paveletskaya]',
                                'attribute_values' => [
                                    0 => '019865b6-8660-737b-85a2-5c161a9dbf8a',
                                ],
                            ],
                            19 => [
                                'path' => 'metro[Павелецкая]',
                                'attribute_values' => [
                                    0 => '019865b6-8660-737b-85a2-5c161a9dbf8a',
                                ],
                            ],
                            20 => [
                                'path' => 'metro[Belorusskaya]',
                                'attribute_values' => [
                                    0 => '0197a140-d2b9-7051-afdd-f076fc6e72a4',
                                ],
                            ],
                            21 => [
                                'path' => 'metro[Белорусская]',
                                'attribute_values' => [
                                    0 => '0197a140-d2b9-7051-afdd-f076fc6e72a4',
                                ],
                            ],
                            22 => [
                                'path' => 'metro[Polyanka]',
                                'attribute_values' => [
                                    0 => '0197a141-378c-7064-bd82-01ef3ba34785',
                                ],
                            ],
                            23 => [
                                'path' => 'metro[Полянка]',
                                'attribute_values' => [
                                    0 => '0197a141-378c-7064-bd82-01ef3ba34785',
                                ],
                            ],
                            24 => [
                                'path' => 'metro[VDNKH]',
                                'attribute_values' => [
                                    0 => '019865b6-d464-7180-97ab-5dab53ec4d73',
                                ],
                            ],
                            25 => [
                                'path' => 'metro[ВДНХ]',
                                'attribute_values' => [
                                    0 => '019865b6-d464-7180-97ab-5dab53ec4d73',
                                ],
                            ],
                            26 => [
                                'path' => 'metro[Serpukhovskaya]',
                                'attribute_values' => [
                                    0 => '019865b7-2973-7096-a7a4-144d8aecb30d',
                                ],
                            ],
                            27 => [
                                'path' => 'metro[Серпуховская]',
                                'attribute_values' => [
                                    0 => '019865b7-2973-7096-a7a4-144d8aecb30d',
                                ],
                            ],
                            28 => [
                                'path' => 'metro[Prospekt Bolshevikov]',
                                'attribute_values' => [
                                    0 => '0197a13e-5813-73af-9e6a-05ad0fff54e1',
                                ],
                            ],
                            29 => [
                                'path' => 'metro[Проспект Большевиков]',
                                'attribute_values' => [
                                    0 => '0197a13e-5813-73af-9e6a-05ad0fff54e1',
                                ],
                            ],
                            30 => [
                                'path' => 'metro[Moskovskaya]',
                                'attribute_values' => [
                                    0 => '0197a13f-3ddf-7213-9c06-86a079a3a702',
                                ],
                            ],
                            31 => [
                                'path' => 'metro[Московская]',
                                'attribute_values' => [
                                    0 => '0197a13f-3ddf-7213-9c06-86a079a3a702',
                                ],
                            ],
                            32 => [
                                'path' => 'metro[Alekseevskaya]',
                                'attribute_values' => [
                                    0 => '0197a140-070c-725d-b900-d949dc058600',
                                ],
                            ],
                            33 => [
                                'path' => 'metro[Алексеевская]',
                                'attribute_values' => [
                                    0 => '0197a140-070c-725d-b900-d949dc058600',
                                ],
                            ],
                            34 => [
                                'path' => 'metro[Aeroport]',
                                'attribute_values' => [
                                    0 => '0197a140-7c27-708e-a882-c7dbba34f579',
                                ],
                            ],
                            35 => [
                                'path' => 'metro[Park Kultury]',
                                'attribute_values' => [
                                    0 => '0197a13e-a2e5-7377-9e6b-11c844a20a24',
                                ],
                            ],
                            36 => [
                                'path' => 'metro[Kolomenskaya]',
                                'attribute_values' => [
                                    0 => '019865b7-6b8c-73e8-9227-297aa4ed4dcd',
                                ],
                            ],
                            37 => [
                                'path' => 'metro[Технопарк]',
                                'attribute_values' => [
                                    0 => '019865b7-e1d0-705b-bd5d-548afc11eaac',
                                ],
                            ],
                            38 => [
                                'path' => 'metro[Preobrazhenskaya ploshyad]',
                                'attribute_values' => [
                                    0 => '019865b8-2079-73ce-9ec6-2a636ff46915',
                                ],
                            ],
                            39 => [
                                'path' => 'metro[Преображенская площадь]',
                                'attribute_values' => [
                                    0 => '019865b8-2079-73ce-9ec6-2a636ff46915',
                                ],
                            ],
                            40 => [
                                'path' => 'metro[Novokuznetskaya]',
                                'attribute_values' => [
                                    0 => '0197a142-b8b2-71e6-9e16-08d6a84cc6bb',
                                ],
                            ],
                            41 => [
                                'path' => 'metro[Новокузнецкая]',
                                'attribute_values' => [
                                    0 => '0197a142-b8b2-71e6-9e16-08d6a84cc6bb',
                                ],
                            ],
                            42 => [
                                'path' => 'metro[Ulitsa 1905 goda]',
                                'attribute_values' => [
                                    0 => '0197a141-0856-72c3-b3bc-70572cedd844',
                                ],
                            ],
                            43 => [
                                'path' => 'metro[Улица 1905 года]',
                                'attribute_values' => [
                                    0 => '0197a141-0856-72c3-b3bc-70572cedd844',
                                ],
                            ],
                            44 => [
                                'path' => 'metro[Taganskaya, Marksistskaya)]',
                                'attribute_values' => [
                                    0 => '019865b4-2fd4-703d-869f-51ec5af0e533',
                                    1 => '0197a143-266d-73d0-b52e-c1bc96b29e90',
                                ],
                            ],
                            45 => [
                                'path' => 'metro[Аэропорт]',
                                'attribute_values' => [
                                    0 => '0197a140-7c27-708e-a882-c7dbba34f579',
                                ],
                            ],
                            46 => [
                                'path' => 'bankPartnerRu[МКБ]',
                                'attribute_values' => [
                                    0 => '019865bb-50d5-7236-95cf-b9fd7c0097b9',
                                ],
                            ],
                            47 => [
                                'path' => 'bankPartnerEn[Credit Bank of Moscow ATM]',
                                'attribute_values' => [
                                    0 => '019865bb-50d5-7236-95cf-b9fd7c0097b9',
                                ],
                            ],
                            48 => [
                                'path' => 'bankPartnerRu[РайффайзенБанк]',
                                'attribute_values' => [
                                    0 => '019865bb-fbce-7265-9acd-4b27ffd398ad',
                                ],
                            ],
                            49 => [
                                'path' => 'bankPartnerEn[Raiffeisen Bank ATM]',
                                'attribute_values' => [
                                    0 => '019865bb-fbce-7265-9acd-4b27ffd398ad',
                                ],
                            ],
                        ],
                        'segment_times' => [
                            0 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 19:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            1 => [
                                'path' => 'workhours[Круглосуточно]',
                                'segment_times' => [
                                    0 => '019929a7-794c-7204-9a22-0b27437cd12c',
                                    1 => '019929a7-795d-7195-aa47-7db445775741',
                                    2 => '019929a7-796e-73ef-ad48-b3fb1ed88d49',
                                    3 => '019929a7-797f-73f7-99ce-aa1881c5eefb',
                                    4 => '019929a7-7991-7298-87c1-672d0bcf1ecb',
                                    5 => '019929a7-79a2-71fd-ad09-1b4d0e12d4cb',
                                    6 => '019929a7-79b3-71c7-b99d-41431d20738c',
                                ],
                            ],
                            2 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 20:00; сб.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            3 => [
                                'path' => 'workhours[Every day  from  09:00 till 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-85ef-72cd-a4aa-dd2ffa914dbd',
                                    1 => '019928c4-8605-71dd-8494-61d9b745ff8b',
                                    2 => '019928c4-8629-724d-a46c-2608f448dc80',
                                    3 => '019928c4-8654-70d7-89c7-fd7d6db8f9d7',
                                    4 => '019928c4-8679-70b0-a970-3b3f2281bf23',
                                    5 => '01992978-74ce-7225-be01-19f0ac47ea94',
                                    6 => '01992978-74f2-703d-8367-254fd2e60948',
                                ],
                            ],
                            4 => [
                                'path' => 'workhours[Ежедневно  с  09:00 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-85ef-72cd-a4aa-dd2ffa914dbd',
                                    1 => '019928c4-8605-71dd-8494-61d9b745ff8b',
                                    2 => '019928c4-8629-724d-a46c-2608f448dc80',
                                    3 => '019928c4-8654-70d7-89c7-fd7d6db8f9d7',
                                    4 => '019928c4-8679-70b0-a970-3b3f2281bf23',
                                    5 => '01992978-74ce-7225-be01-19f0ac47ea94',
                                    6 => '01992978-74f2-703d-8367-254fd2e60948',
                                ],
                            ],
                            5 => [
                                'path' => 'workhours[Monday-Thursday: from  09:00 till 19:30 Friday: from  09:00 till 18:30 Saturday, Sunday: from  00:01 till 00:02]',
                                'segment_times' => [
                                    0 => '019928c4-8046-7067-819a-aabbe6921b0e',
                                    1 => '019928c4-805b-70b3-88e2-3a70a0510501',
                                    2 => '019928c4-8080-72b5-a918-d2a82cb57ea1',
                                    3 => '019928c4-80a4-7141-be18-2b0c054d1b27',
                                    4 => '019928c4-80c9-721d-b220-c79ae0e72a7f',
                                    5 => '01996daa-0d8c-73b1-a867-a85a2276b69b',
                                    6 => '01996daa-0da3-738b-bc6e-57049fc95243',
                                ],
                            ],
                            6 => [
                                'path' => 'workhours[Понедельник-Четверг: с  09:00 до 19:30 Пятница: с  09:00 до 18:30 Суббота, Воскресенье: с  00:01 до 00:02]',
                                'segment_times' => [
                                    0 => '019928c4-8046-7067-819a-aabbe6921b0e',
                                    1 => '019928c4-805b-70b3-88e2-3a70a0510501',
                                    2 => '019928c4-8080-72b5-a918-d2a82cb57ea1',
                                    3 => '019928c4-80a4-7141-be18-2b0c054d1b27',
                                    4 => '019928c4-80c9-721d-b220-c79ae0e72a7f',
                                    5 => '01996daa-0d8c-73b1-a867-a85a2276b69b',
                                    6 => '01996daa-0da3-738b-bc6e-57049fc95243',
                                ],
                            ],
                            7 => [
                                'path' => 'workhours[Every day 24 hours]',
                                'segment_times' => [
                                    0 => '019929a7-794c-7204-9a22-0b27437cd12c',
                                    1 => '019929a7-795d-7195-aa47-7db445775741',
                                    2 => '019929a7-796e-73ef-ad48-b3fb1ed88d49',
                                    3 => '019929a7-797f-73f7-99ce-aa1881c5eefb',
                                    4 => '019929a7-7991-7298-87c1-672d0bcf1ecb',
                                    5 => '019929a7-79a2-71fd-ad09-1b4d0e12d4cb',
                                    6 => '019929a7-79b3-71c7-b99d-41431d20738c',
                                ],
                            ],
                            8 => [
                                'path' => 'workhours[Ежедневно Ежедневно, круглосуточно]',
                                'segment_times' => [
                                    0 => '019929a7-794c-7204-9a22-0b27437cd12c',
                                    1 => '019929a7-795d-7195-aa47-7db445775741',
                                    2 => '019929a7-796e-73ef-ad48-b3fb1ed88d49',
                                    3 => '019929a7-797f-73f7-99ce-aa1881c5eefb',
                                    4 => '019929a7-7991-7298-87c1-672d0bcf1ecb',
                                    5 => '019929a7-79a2-71fd-ad09-1b4d0e12d4cb',
                                    6 => '019929a7-79b3-71c7-b99d-41431d20738c',
                                ],
                            ],
                            9 => [
                                'path' => 'workhours[Every day  from  00:01 till 23:59]',
                                'segment_times' => [
                                    0 => '019928c4-70f9-7020-b5a1-152ed04b7b3d',
                                    1 => '019928c4-710e-7258-aff5-c8f1c8cff385',
                                    2 => '019928c4-7137-72e7-a24d-f9de319435f8',
                                    3 => '019928c4-715a-71d9-9103-6a0509f44776',
                                    4 => '019928c4-717f-7312-955c-4ec87cdd61ad',
                                    5 => '01992978-60ce-7108-ae96-efd2040f11dd',
                                    6 => '01992978-60f0-7175-a061-4b12ba114588',
                                ],
                            ],
                            10 => [
                                'path' => 'workhours[Ежедневно  с  00:01 до 23:59]',
                                'segment_times' => [
                                    0 => '019928c4-70f9-7020-b5a1-152ed04b7b3d',
                                    1 => '019928c4-710e-7258-aff5-c8f1c8cff385',
                                    2 => '019928c4-7137-72e7-a24d-f9de319435f8',
                                    3 => '019928c4-715a-71d9-9103-6a0509f44776',
                                    4 => '019928c4-717f-7312-955c-4ec87cdd61ad',
                                    5 => '01992978-60ce-7108-ae96-efd2040f11dd',
                                    6 => '01992978-60f0-7175-a061-4b12ba114588',
                                ],
                            ],
                            11 => [
                                'path' => 'workhours[Every day  from  00:00 till 23:59]',
                                'segment_times' => [
                                    0 => '019928c4-6fe6-71ed-a877-b970189f7312',
                                    1 => '019928c4-7001-7022-9373-ccceb5a640f8',
                                    2 => '019928c4-7024-713d-86c4-df33e8e77687',
                                    3 => '019928c4-7047-70f0-b2fc-697082d2440a',
                                    4 => '019928c4-706a-7306-9517-65b52bd3deda',
                                    5 => '01992978-5fae-7247-9be9-2922ab14ea96',
                                    6 => '01992978-5fd1-7080-8a57-749dc319904f',
                                ],
                            ],
                            12 => [
                                'path' => 'workhours[Ежедневно  с  00:00 до 23:59]',
                                'segment_times' => [
                                    0 => '019928c4-6fe6-71ed-a877-b970189f7312',
                                    1 => '019928c4-7001-7022-9373-ccceb5a640f8',
                                    2 => '019928c4-7024-713d-86c4-df33e8e77687',
                                    3 => '019928c4-7047-70f0-b2fc-697082d2440a',
                                    4 => '019928c4-706a-7306-9517-65b52bd3deda',
                                    5 => '01992978-5fae-7247-9be9-2922ab14ea96',
                                    6 => '01992978-5fd1-7080-8a57-749dc319904f',
                                ],
                            ],
                            13 => [
                                'path' => 'workhours[Monday-Friday: from  09:00 till 22:00 Saturday: from  09:00 till 21:00 Sunday:24 hours]',
                                'segment_times' => [
                                    0 => '019928c4-85ef-72cd-a4aa-dd2ffa914dbd',
                                    1 => '019928c4-8605-71dd-8494-61d9b745ff8b',
                                    2 => '019928c4-8629-724d-a46c-2608f448dc80',
                                    3 => '019928c4-8654-70d7-89c7-fd7d6db8f9d7',
                                    4 => '019928c4-8679-70b0-a970-3b3f2281bf23',
                                    5 => '01992978-74ce-7225-be01-19f0ac47ea94',
                                    6 => '01992978-74f2-703d-8367-254fd2e60948',
                                ],
                            ],
                            14 => [
                                'path' => 'workhours[Понедельник-Пятница: с  09:00 до 22:00 Суббота: с  09:00 до 21:00 Воскресенье:Ежедневно, круглосуточно]',
                                'segment_times' => [
                                    0 => '019928c4-85ef-72cd-a4aa-dd2ffa914dbd',
                                    1 => '019928c4-8605-71dd-8494-61d9b745ff8b',
                                    2 => '019928c4-8629-724d-a46c-2608f448dc80',
                                    3 => '019928c4-8654-70d7-89c7-fd7d6db8f9d7',
                                    4 => '019928c4-8679-70b0-a970-3b3f2281bf23',
                                    5 => '01992978-74ce-7225-be01-19f0ac47ea94',
                                    6 => '01992978-74f2-703d-8367-254fd2e60948',
                                ],
                            ],
                            15 => [
                                'path' => 'workhours[Every day  from  10:00 till 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-720e-7285-95ac-5aa3efae6163',
                                    1 => '019928c4-7223-7082-9855-1b97f11ada57',
                                    2 => '019928c4-7247-7284-8280-b4da7c5b14c4',
                                    3 => '019928c4-7270-72f3-b8d6-15722b7150a7',
                                    4 => '019928c4-7294-71d1-a5d7-d8da1f2fd0d1',
                                    5 => '01992978-61e7-723b-995d-554c82c5c837',
                                    6 => '01992978-6209-725a-be11-34e33e3072b2',
                                ],
                            ],
                            16 => [
                                'path' => 'workhours[Ежедневно  с  10:00 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-720e-7285-95ac-5aa3efae6163',
                                    1 => '019928c4-7223-7082-9855-1b97f11ada57',
                                    2 => '019928c4-7247-7284-8280-b4da7c5b14c4',
                                    3 => '019928c4-7270-72f3-b8d6-15722b7150a7',
                                    4 => '019928c4-7294-71d1-a5d7-d8da1f2fd0d1',
                                    5 => '01992978-61e7-723b-995d-554c82c5c837',
                                    6 => '01992978-6209-725a-be11-34e33e3072b2',
                                ],
                            ],
                            17 => [
                                'path' => 'workhours[Every day  from  08:00 till 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-6cb7-7175-ace8-9c0829471d28',
                                    1 => '019928c4-6cce-73ad-9332-6b9d43c8afac',
                                    2 => '019928c4-6cf9-71b2-b77c-8135fac3b68d',
                                    3 => '019928c4-6d1d-719f-ae22-e5caceacaa2b',
                                    4 => '019928c4-6d42-70d8-a1c5-52c023462f65',
                                    5 => '01992978-5c61-7373-990b-a9523fce02fc',
                                    6 => '01992978-5c85-73f9-9ca1-4c59fa626cac',
                                ],
                            ],
                            18 => [
                                'path' => 'workhours[Ежедневно  с  08:00 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-6cb7-7175-ace8-9c0829471d28',
                                    1 => '019928c4-6cce-73ad-9332-6b9d43c8afac',
                                    2 => '019928c4-6cf9-71b2-b77c-8135fac3b68d',
                                    3 => '019928c4-6d1d-719f-ae22-e5caceacaa2b',
                                    4 => '019928c4-6d42-70d8-a1c5-52c023462f65',
                                    5 => '01992978-5c61-7373-990b-a9523fce02fc',
                                    6 => '01992978-5c85-73f9-9ca1-4c59fa626cac',
                                ],
                            ],
                            19 => [
                                'path' => 'workhours[Every day  from  06:00 till 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-6dce-71d4-92b9-706f4b69cd87',
                                    1 => '019928c4-6de3-7209-87d9-ae0bda677ed3',
                                    2 => '019928c4-6e04-733d-ad31-59207f2cff20',
                                    3 => '019928c4-6e28-720e-a311-6be4c292dea7',
                                    4 => '019928c4-6e4a-70a9-984a-dac791554f6d',
                                    5 => '01992978-5d7b-70e6-9b14-b77ba17779b5',
                                    6 => '01992978-5d9d-7122-bc4a-4d95ef07b905',
                                ],
                            ],
                            20 => [
                                'path' => 'workhours[Ежедневно  с  06:00 до 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-6dce-71d4-92b9-706f4b69cd87',
                                    1 => '019928c4-6de3-7209-87d9-ae0bda677ed3',
                                    2 => '019928c4-6e04-733d-ad31-59207f2cff20',
                                    3 => '019928c4-6e28-720e-a311-6be4c292dea7',
                                    4 => '019928c4-6e4a-70a9-984a-dac791554f6d',
                                    5 => '01992978-5d7b-70e6-9b14-b77ba17779b5',
                                    6 => '01992978-5d9d-7122-bc4a-4d95ef07b905',
                                ],
                            ],
                            21 => [
                                'path' => 'workhours[Every day  from  09:00 till 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-6f59-7376-9c25-6ebddc11f385',
                                    5 => '01992978-5e94-7293-b022-fa93bff7f05b',
                                    6 => '01992978-5eb7-7018-ac84-f38f97771c70',
                                ],
                            ],
                            22 => [
                                'path' => 'workhours[Ежедневно  с  09:00 до 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-6f59-7376-9c25-6ebddc11f385',
                                    5 => '01992978-5e94-7293-b022-fa93bff7f05b',
                                    6 => '01992978-5eb7-7018-ac84-f38f97771c70',
                                ],
                            ],
                            23 => [
                                'path' => 'workhours[Monday-Friday: from  09:00 till 20:00 Saturday, Sunday: from  09:00 till 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            24 => [
                                'path' => 'workhours[Понедельник-Пятница: с  09:00 до 20:00 Суббота, Воскресенье: с  09:00 до 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            25 => [
                                'path' => 'workhours[Every day  from  07:00 till 23:45]',
                                'segment_times' => [
                                    0 => '019928c4-743b-70b7-8f0b-99a926df31c3',
                                    1 => '019928c4-7450-7339-8b48-dcfa3bc729e4',
                                    2 => '019928c4-7474-7136-8996-4a3e5230f884',
                                    3 => '019928c4-7499-732d-93d2-5aedb5d2ce4a',
                                    4 => '019928c4-74bd-73a2-a095-81096996fa23',
                                    5 => '01992978-6305-7147-89de-41e8c2081191',
                                    6 => '01992978-6328-716f-bb6f-24cf447dda78',
                                ],
                            ],
                            26 => [
                                'path' => 'workhours[Ежедневно  с  07:00 до 23:45]',
                                'segment_times' => [
                                    0 => '019928c4-743b-70b7-8f0b-99a926df31c3',
                                    1 => '019928c4-7450-7339-8b48-dcfa3bc729e4',
                                    2 => '019928c4-7474-7136-8996-4a3e5230f884',
                                    3 => '019928c4-7499-732d-93d2-5aedb5d2ce4a',
                                    4 => '019928c4-74bd-73a2-a095-81096996fa23',
                                    5 => '01992978-6305-7147-89de-41e8c2081191',
                                    6 => '01992978-6328-716f-bb6f-24cf447dda78',
                                ],
                            ],
                            27 => [
                                'path' => 'workhours[Every day  from  09:00 till 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            28 => [
                                'path' => 'workhours[Ежедневно  с  09:00 до 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            29 => [
                                'path' => 'workhours[Every day  from  08:00 till 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-7606-7362-b022-70f11c9e651e',
                                    1 => '019928c4-761b-70ed-a39b-718b6f5c05e4',
                                    2 => '019928c4-7644-7172-bbc2-10162007e68b',
                                    3 => '019928c4-7669-723f-b819-a07151d52df2',
                                    4 => '019928c4-768d-71d4-a851-466f0264c466',
                                    5 => '01992978-6541-726b-88b4-7d2a1e3ae92c',
                                    6 => '01992978-6563-7134-a2ec-c856ab1a6ac0',
                                ],
                            ],
                            30 => [
                                'path' => 'workhours[Ежедневно  с  08:00 до 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-7606-7362-b022-70f11c9e651e',
                                    1 => '019928c4-761b-70ed-a39b-718b6f5c05e4',
                                    2 => '019928c4-7644-7172-bbc2-10162007e68b',
                                    3 => '019928c4-7669-723f-b819-a07151d52df2',
                                    4 => '019928c4-768d-71d4-a851-466f0264c466',
                                    5 => '01992978-6541-726b-88b4-7d2a1e3ae92c',
                                    6 => '01992978-6563-7134-a2ec-c856ab1a6ac0',
                                ],
                            ],
                            31 => [
                                'path' => 'workhours[Every day  from  08:00 till 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-771c-7146-a226-c2dfcccb4f2c',
                                    1 => '019928c4-7732-7182-a92e-4e062c8a6980',
                                    2 => '019928c4-7756-72cc-b200-bf516049bd32',
                                    3 => '019928c4-777b-701f-8d12-3b0d86af6376',
                                    4 => '019928c4-779f-7296-8ccd-738dbe0a9c31',
                                    5 => '01992978-665d-72f3-a708-156b7f89bc29',
                                    6 => '01992978-6680-70a6-9178-4d94f516b86b',
                                ],
                            ],
                            32 => [
                                'path' => 'workhours[Ежедневно  с  08:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-771c-7146-a226-c2dfcccb4f2c',
                                    1 => '019928c4-7732-7182-a92e-4e062c8a6980',
                                    2 => '019928c4-7756-72cc-b200-bf516049bd32',
                                    3 => '019928c4-777b-701f-8d12-3b0d86af6376',
                                    4 => '019928c4-779f-7296-8ccd-738dbe0a9c31',
                                    5 => '01992978-665d-72f3-a708-156b7f89bc29',
                                    6 => '01992978-6680-70a6-9178-4d94f516b86b',
                                ],
                            ],
                            33 => [
                                'path' => 'workhours[Every day  from  09:00 till 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7837-73d6-9a9b-af07acca3849',
                                    1 => '019928c4-784b-73c7-ab80-541cede821a3',
                                    2 => '019928c4-7870-7009-b438-3e82078601c2',
                                    3 => '019928c4-7894-70d7-b1a1-e421ca07e044',
                                    4 => '019928c4-78b9-7294-b350-38e6dff64404',
                                    5 => '01992978-677b-702f-8aee-1df76afa3a04',
                                    6 => '01992978-679f-7249-aa26-3a8b223e4ebe',
                                ],
                            ],
                            34 => [
                                'path' => 'workhours[Ежедневно  с  09:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7837-73d6-9a9b-af07acca3849',
                                    1 => '019928c4-784b-73c7-ab80-541cede821a3',
                                    2 => '019928c4-7870-7009-b438-3e82078601c2',
                                    3 => '019928c4-7894-70d7-b1a1-e421ca07e044',
                                    4 => '019928c4-78b9-7294-b350-38e6dff64404',
                                    5 => '01992978-677b-702f-8aee-1df76afa3a04',
                                    6 => '01992978-679f-7249-aa26-3a8b223e4ebe',
                                ],
                            ],
                            35 => [
                                'path' => 'workhours[Every day  from  08:00 till 23:59]',
                                'segment_times' => [
                                    0 => '019928c4-794c-7191-b33c-cfe08a798178',
                                    1 => '019928c4-7967-7367-bdcd-5734bccf2916',
                                    2 => '019928c4-798d-700d-9c35-10ac2b170fa5',
                                    3 => '019928c4-79b1-711d-a1b5-43ea64e1b98e',
                                    4 => '019928c4-79d5-7103-80c9-7457e5ce0511',
                                    5 => '01992978-689c-71e2-9e70-3a18b4f479f6',
                                    6 => '01992978-68bf-7167-8e5c-4059bc5fa658',
                                ],
                            ],
                            36 => [
                                'path' => 'workhours[Ежедневно  с  08:00 до 23:59]',
                                'segment_times' => [
                                    0 => '019928c4-794c-7191-b33c-cfe08a798178',
                                    1 => '019928c4-7967-7367-bdcd-5734bccf2916',
                                    2 => '019928c4-798d-700d-9c35-10ac2b170fa5',
                                    3 => '019928c4-79b1-711d-a1b5-43ea64e1b98e',
                                    4 => '019928c4-79d5-7103-80c9-7457e5ce0511',
                                    5 => '01992978-689c-71e2-9e70-3a18b4f479f6',
                                    6 => '01992978-68bf-7167-8e5c-4059bc5fa658',
                                ],
                            ],
                            37 => [
                                'path' => 'workhours[Every day  from  07:00 till 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7b7c-70ff-85ae-c1ac2625fce9',
                                    1 => '019928c4-7b91-715c-bb11-480e6532644d',
                                    2 => '019928c4-7bb5-71e8-9108-2e225de4074d',
                                    3 => '019928c4-7bda-71f5-a676-7032809d58ee',
                                    4 => '019928c4-7c00-700e-af32-1df2f9ed65a7',
                                    5 => '01992978-6adc-7356-b660-1ef67d553391',
                                    6 => '01992978-6aff-7314-bfae-fd0ce38b7de8',
                                ],
                            ],
                            38 => [
                                'path' => 'workhours[Ежедневно  с  07:00 до 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7b7c-70ff-85ae-c1ac2625fce9',
                                    1 => '019928c4-7b91-715c-bb11-480e6532644d',
                                    2 => '019928c4-7bb5-71e8-9108-2e225de4074d',
                                    3 => '019928c4-7bda-71f5-a676-7032809d58ee',
                                    4 => '019928c4-7c00-700e-af32-1df2f9ed65a7',
                                    5 => '01992978-6adc-7356-b660-1ef67d553391',
                                    6 => '01992978-6aff-7314-bfae-fd0ce38b7de8',
                                ],
                            ],
                            39 => [
                                'path' => 'workhours[Every day  from  10:00 till 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7a66-7320-8489-fd110f9d1d7d',
                                    1 => '019928c4-7a7a-708e-9abe-935376d84c46',
                                    2 => '019928c4-7a9f-71aa-af84-d1ec0b33fead',
                                    3 => '019928c4-7ac3-7371-ad2d-9ab14866b5a5',
                                    4 => '019928c4-7ae7-70ad-8a3a-e234c03d923d',
                                    5 => '01992978-69bd-729c-9f22-1da3028f8ec0',
                                    6 => '01992978-69e0-7270-861c-05c93f464352',
                                ],
                            ],
                            40 => [
                                'path' => 'workhours[Ежедневно  с  10:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7a66-7320-8489-fd110f9d1d7d',
                                    1 => '019928c4-7a7a-708e-9abe-935376d84c46',
                                    2 => '019928c4-7a9f-71aa-af84-d1ec0b33fead',
                                    3 => '019928c4-7ac3-7371-ad2d-9ab14866b5a5',
                                    4 => '019928c4-7ae7-70ad-8a3a-e234c03d923d',
                                    5 => '01992978-69bd-729c-9f22-1da3028f8ec0',
                                    6 => '01992978-69e0-7270-861c-05c93f464352',
                                ],
                            ],
                            41 => [
                                'path' => 'workhours[Every day  from  10:00 till 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-6f38-73ac-a93b-7b2f8e14cc4e',
                                    6 => '01992978-6f5e-7364-9c20-45e9c52da7db',
                                ],
                            ],
                            42 => [
                                'path' => 'workhours[Ежедневно  с  10:00 до 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-6f38-73ac-a93b-7b2f8e14cc4e',
                                    6 => '01992978-6f5e-7364-9c20-45e9c52da7db',
                                ],
                            ],
                            43 => [
                                'path' => 'workhours[Every day  from  08:00 till 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-7d4e-7218-83e2-2b586f8c676c',
                                    1 => '019928c4-7d64-7016-8ebb-4c329dd2779d',
                                    2 => '019928c4-7d89-72c8-89f8-72e8c40f6776',
                                    3 => '019928c4-7db3-70e2-ae04-489afb16f503',
                                    4 => '019928c4-7dd8-71d5-b7b8-c22a58f2ef43',
                                    5 => '01992978-6cfd-70c0-8b50-3fe41541d9bf',
                                    6 => '01992978-6d20-722c-8979-3e42147c992f',
                                ],
                            ],
                            44 => [
                                'path' => 'workhours[Ежедневно  с  08:00 до 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-7d4e-7218-83e2-2b586f8c676c',
                                    1 => '019928c4-7d64-7016-8ebb-4c329dd2779d',
                                    2 => '019928c4-7d89-72c8-89f8-72e8c40f6776',
                                    3 => '019928c4-7db3-70e2-ae04-489afb16f503',
                                    4 => '019928c4-7dd8-71d5-b7b8-c22a58f2ef43',
                                    5 => '01992978-6cfd-70c0-8b50-3fe41541d9bf',
                                    6 => '01992978-6d20-722c-8979-3e42147c992f',
                                ],
                            ],
                            45 => [
                                'path' => 'workhours[Monday-Thursday: from  09:00 till 19:30 Friday: from  09:00 till 18:00 Saturday, Sunday: from  00:01 till 00:02]',
                                'segment_times' => [
                                    0 => '019928c4-8046-7067-819a-aabbe6921b0e',
                                    1 => '019928c4-805b-70b3-88e2-3a70a0510501',
                                    2 => '019928c4-8080-72b5-a918-d2a82cb57ea1',
                                    3 => '019928c4-80a4-7141-be18-2b0c054d1b27',
                                    4 => '019928c4-80c9-721d-b220-c79ae0e72a7f',
                                    5 => '01996daa-0d8c-73b1-a867-a85a2276b69b',
                                    6 => '01996daa-0da3-738b-bc6e-57049fc95243',
                                ],
                            ],
                            46 => [
                                'path' => 'workhours[Понедельник-Четверг: с  09:00 до 19:30 Пятница: с  09:00 до 18:00 Суббота, Воскресенье: с  00:01 до 00:02]',
                                'segment_times' => [
                                    0 => '019928c4-8046-7067-819a-aabbe6921b0e',
                                    1 => '019928c4-805b-70b3-88e2-3a70a0510501',
                                    2 => '019928c4-8080-72b5-a918-d2a82cb57ea1',
                                    3 => '019928c4-80a4-7141-be18-2b0c054d1b27',
                                    4 => '019928c4-80c9-721d-b220-c79ae0e72a7f',
                                    5 => '01996daa-0d8c-73b1-a867-a85a2276b69b',
                                    6 => '01996daa-0da3-738b-bc6e-57049fc95243',
                                ],
                            ],
                            47 => [
                                'path' => 'workhours[Every day  from  07:00 till 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-815c-7121-b4ed-86bf871eebb4',
                                    1 => '019928c4-8171-71c3-97a2-6675fad77eff',
                                    2 => '019928c4-8196-72f7-9e33-f240334fc0f6',
                                    3 => '019928c4-81ba-7298-83d3-6102efe7a091',
                                    4 => '019928c4-81de-734d-85f9-67c6ee1219b8',
                                    5 => '01992978-7061-7073-be76-f649a214eb12',
                                    6 => '01992978-7086-719f-a9fb-a7860449e625',
                                ],
                            ],
                            48 => [
                                'path' => 'workhours[Ежедневно  с  07:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-815c-7121-b4ed-86bf871eebb4',
                                    1 => '019928c4-8171-71c3-97a2-6675fad77eff',
                                    2 => '019928c4-8196-72f7-9e33-f240334fc0f6',
                                    3 => '019928c4-81ba-7298-83d3-6102efe7a091',
                                    4 => '019928c4-81de-734d-85f9-67c6ee1219b8',
                                    5 => '01992978-7061-7073-be76-f649a214eb12',
                                    6 => '01992978-7086-719f-a9fb-a7860449e625',
                                ],
                            ],
                            49 => [
                                'path' => 'workhours[Every day  from  10:00 till 20:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            50 => [
                                'path' => 'workhours[Ежедневно  с  10:00 до 20:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            51 => [
                                'path' => 'workhours[Monday-Friday: from  08:00 till 20:00 Saturday, Sunday:24 hours]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-7cd8-72f0-9cdc-5c86d0094a31',
                                    6 => '01992978-7cfd-7319-83d8-441618182de4',
                                ],
                            ],
                            52 => [
                                'path' => 'workhours[Понедельник-Пятница: с  08:00 до 20:00 Суббота, Воскресенье:Ежедневно, круглосуточно]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-7cd8-72f0-9cdc-5c86d0094a31',
                                    6 => '01992978-7cfd-7319-83d8-441618182de4',
                                ],
                            ],
                            53 => [
                                'path' => 'workhours[Every day  from  08:30 till 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-84d0-73ee-8a11-283371f4e77f',
                                    1 => '019928c4-84e6-73b3-b622-333b067a8e36',
                                    2 => '019928c4-850c-7175-88f3-7f6ef606cbe1',
                                    3 => '019928c4-8533-734f-bbb1-36f09b85e6a6',
                                    4 => '019928c4-8559-7170-bdca-322301544876',
                                    5 => '01992978-73ab-735c-82c4-3112a89bd150',
                                    6 => '01992978-73ce-73af-b2d7-61901e7c46eb',
                                ],
                            ],
                            54 => [
                                'path' => 'workhours[Ежедневно  с  08:30 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-84d0-73ee-8a11-283371f4e77f',
                                    1 => '019928c4-84e6-73b3-b622-333b067a8e36',
                                    2 => '019928c4-850c-7175-88f3-7f6ef606cbe1',
                                    3 => '019928c4-8533-734f-bbb1-36f09b85e6a6',
                                    4 => '019928c4-8559-7170-bdca-322301544876',
                                    5 => '01992978-73ab-735c-82c4-3112a89bd150',
                                    6 => '01992978-73ce-73af-b2d7-61901e7c46eb',
                                ],
                            ],
                            55 => [
                                'path' => 'workhours[Monday-Thursday, Sunday: from  10:00 till 23:00 Friday, Saturday: from  10:00 till 23:59]',
                                'segment_times' => [
                                    0 => '019928c4-7a66-7320-8489-fd110f9d1d7d',
                                    1 => '019928c4-7a7a-708e-9abe-935376d84c46',
                                    2 => '019928c4-7a9f-71aa-af84-d1ec0b33fead',
                                    3 => '019928c4-7ac3-7371-ad2d-9ab14866b5a5',
                                    4 => '019928c4-7ae7-70ad-8a3a-e234c03d923d',
                                    5 => '01992978-69bd-729c-9f22-1da3028f8ec0',
                                    6 => '01992978-69e0-7270-861c-05c93f464352',
                                ],
                            ],
                            56 => [
                                'path' => 'workhours[Понедельник-Четверг, Воскресенье: с  10:00 до 23:00 Пятница, Суббота: с  10:00 до 23:59]',
                                'segment_times' => [
                                    0 => '019928c4-7a66-7320-8489-fd110f9d1d7d',
                                    1 => '019928c4-7a7a-708e-9abe-935376d84c46',
                                    2 => '019928c4-7a9f-71aa-af84-d1ec0b33fead',
                                    3 => '019928c4-7ac3-7371-ad2d-9ab14866b5a5',
                                    4 => '019928c4-7ae7-70ad-8a3a-e234c03d923d',
                                    5 => '01992978-69bd-729c-9f22-1da3028f8ec0',
                                    6 => '01992978-69e0-7270-861c-05c93f464352',
                                ],
                            ],
                            57 => [
                                'path' => 'workhours[Monday-Thursday: from  09:30 till 17:00 Friday: from  09:30 till 16:00 Saturday, Sunday: from  00:01 till 00:02]',
                                'segment_times' => [
                                    0 => '019928c4-87d4-721a-b1a7-9510eca001cf',
                                    1 => '019928c4-87f0-70f8-bd13-5ce5422d50ca',
                                    2 => '019928c4-8817-7200-8e70-30f00266970f',
                                    3 => '019928c4-883d-73cd-9a92-7c090cf0b65b',
                                    4 => '019928c4-8861-73ad-8bd3-47e140206199',
                                    5 => '01996daa-1255-7027-998a-bb1e7ce83ffc',
                                    6 => '01996daa-1268-7349-b467-dd9a149bfee7',
                                ],
                            ],
                            58 => [
                                'path' => 'workhours[Понедельник-Четверг: с  09:30 до 17:00 Пятница: с  09:30 до 16:00 Суббота, Воскресенье: с  00:01 до 00:02]',
                                'segment_times' => [
                                    0 => '019928c4-87d4-721a-b1a7-9510eca001cf',
                                    1 => '019928c4-87f0-70f8-bd13-5ce5422d50ca',
                                    2 => '019928c4-8817-7200-8e70-30f00266970f',
                                    3 => '019928c4-883d-73cd-9a92-7c090cf0b65b',
                                    4 => '019928c4-8861-73ad-8bd3-47e140206199',
                                    5 => '01996daa-1255-7027-998a-bb1e7ce83ffc',
                                    6 => '01996daa-1268-7349-b467-dd9a149bfee7',
                                ],
                            ],
                            59 => [
                                'path' => 'workhours[Monday-Friday: from  12:00 till 21:00 Saturday, Sunday: from  10:00 till 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-88f9-72dd-808d-4f81940dc4ab',
                                    1 => '019928c4-8910-71e8-a480-c6d2a093a39e',
                                    2 => '019928c4-8936-73fa-95f5-e0236104d9c4',
                                    3 => '019928c4-895b-72e2-b4df-9b55db837b6e',
                                    4 => '019928c4-8983-724f-952c-ba600d2d5633',
                                    5 => '01996daa-12fc-718c-be42-a2b28e9a4a41',
                                    6 => '01996daa-130f-7124-96b9-fa931864dca1',
                                ],
                            ],
                            60 => [
                                'path' => 'workhours[Понедельник-Пятница: с  12:00 до 21:00 Суббота, Воскресенье: с  10:00 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-88f9-72dd-808d-4f81940dc4ab',
                                    1 => '019928c4-8910-71e8-a480-c6d2a093a39e',
                                    2 => '019928c4-8936-73fa-95f5-e0236104d9c4',
                                    3 => '019928c4-895b-72e2-b4df-9b55db837b6e',
                                    4 => '019928c4-8983-724f-952c-ba600d2d5633',
                                    5 => '01996daa-12fc-718c-be42-a2b28e9a4a41',
                                    6 => '01996daa-130f-7124-96b9-fa931864dca1',
                                ],
                            ],
                            61 => [
                                'path' => 'workhours[Monday-Saturday: from  10:00 till 20:00 Sunday: from  10:00 till 19:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            62 => [
                                'path' => 'workhours[Понедельник-Суббота: с  10:00 до 20:00 Воскресенье: с  10:00 до 19:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            63 => [
                                'path' => 'workhours[пн-пт с 10:00 до 18:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-8aeb-73ec-9a20-df8aabe33505',
                                    1 => '019928c4-8b02-7387-a2e7-dd79c92b8a97',
                                    2 => '019928c4-8b27-700e-be9a-94d262800929',
                                    3 => '019928c4-8b4d-73b1-a051-74eb78ef5d84',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            64 => [
                                'path' => 'workhours[ежедневно, круглосуточно]',
                                'segment_times' => [
                                    0 => '019929a7-794c-7204-9a22-0b27437cd12c',
                                    1 => '019929a7-795d-7195-aa47-7db445775741',
                                    2 => '019929a7-796e-73ef-ad48-b3fb1ed88d49',
                                    3 => '019929a7-797f-73f7-99ce-aa1881c5eefb',
                                    4 => '019929a7-7991-7298-87c1-672d0bcf1ecb',
                                    5 => '019929a7-79a2-71fd-ad09-1b4d0e12d4cb',
                                    6 => '019929a7-79b3-71c7-b99d-41431d20738c',
                                ],
                            ],
                            65 => [
                                'path' => 'workhours[пн-пт с 9:00 до 19:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                ],
                            ],
                            66 => [
                                'path' => 'workhours[ежедневно с 9:00 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-85ef-72cd-a4aa-dd2ffa914dbd',
                                    1 => '019928c4-8605-71dd-8494-61d9b745ff8b',
                                    2 => '019928c4-8629-724d-a46c-2608f448dc80',
                                    3 => '019928c4-8654-70d7-89c7-fd7d6db8f9d7',
                                    4 => '019928c4-8679-70b0-a970-3b3f2281bf23',
                                    5 => '01992978-74ce-7225-be01-19f0ac47ea94',
                                    6 => '01992978-74f2-703d-8367-254fd2e60948',
                                ],
                            ],
                            67 => [
                                'path' => 'workhours[ежедневно с 9:00 до 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-6f59-7376-9c25-6ebddc11f385',
                                    5 => '01992978-5e94-7293-b022-fa93bff7f05b',
                                    6 => '01992978-5eb7-7018-ac84-f38f97771c70',
                                ],
                            ],
                            68 => [
                                'path' => 'workhours[ежедневно с 10:00 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-720e-7285-95ac-5aa3efae6163',
                                    1 => '019928c4-7223-7082-9855-1b97f11ada57',
                                    2 => '019928c4-7247-7284-8280-b4da7c5b14c4',
                                    3 => '019928c4-7270-72f3-b8d6-15722b7150a7',
                                    4 => '019928c4-7294-71d1-a5d7-d8da1f2fd0d1',
                                    5 => '01992978-61e7-723b-995d-554c82c5c837',
                                    6 => '01992978-6209-725a-be11-34e33e3072b2',
                                ],
                            ],
                            69 => [
                                'path' => 'workhours[ежедневно с 10:00 до 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-6f38-73ac-a93b-7b2f8e14cc4e',
                                    6 => '01992978-6f5e-7364-9c20-45e9c52da7db',
                                ],
                            ],
                            70 => [
                                'path' => 'workhours[пн-пт с 9:30 до 17:30, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-90e4-7016-9c47-010f14512b3f',
                                    1 => '019928c4-90fa-7155-bd06-84956e141069',
                                    2 => '019928c4-9120-7056-b1b2-2feaca3f3842',
                                    3 => '019928c4-9146-7321-b2cf-d113955975c9',
                                    4 => '019928c4-916b-7283-bf2c-706260f7b55f',
                                ],
                            ],
                            71 => [
                                'path' => 'workhours[ежедневно с 8:00 до 00:00]',
                                'segment_times' => [
                                    0 => '019928c4-8ed7-715d-add9-25feb16e7fb9',
                                    1 => '019928c4-8eed-704d-9eb6-16cf12826284',
                                    2 => '019928c4-8f15-7323-b00e-d43e63d01b8a',
                                    3 => '019928c4-8f3d-713e-8d8f-e45daaf131d7',
                                    4 => '019928c4-8f64-726f-b071-9f80bd6b3d9b',
                                    5 => '01992978-794b-72ac-b429-e47df4a4de74',
                                    6 => '01992978-796f-710a-8106-7f023c56982b',
                                ],
                            ],
                            72 => [
                                'path' => 'workhours[ежедневно с 8:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-771c-7146-a226-c2dfcccb4f2c',
                                    1 => '019928c4-7732-7182-a92e-4e062c8a6980',
                                    2 => '019928c4-7756-72cc-b200-bf516049bd32',
                                    3 => '019928c4-777b-701f-8d12-3b0d86af6376',
                                    4 => '019928c4-779f-7296-8ccd-738dbe0a9c31',
                                    5 => '01992978-665d-72f3-a708-156b7f89bc29',
                                    6 => '01992978-6680-70a6-9178-4d94f516b86b',
                                ],
                            ],
                            73 => [
                                'path' => 'workhours[ежедневно с 9:00 до 00:00]',
                                'segment_times' => [
                                    0 => '019928c4-8f9c-7250-9321-4522c793de74',
                                    1 => '019928c4-8fba-7167-92e2-7e1b9af42900',
                                    2 => '019928c4-8fe6-7069-9005-437e4ce7e47b',
                                    3 => '019928c4-900d-71af-a2f5-e449e6df7fca',
                                    4 => '019928c4-903b-72d4-8dee-6159a744cf65',
                                    5 => '01992978-79fa-70ec-a147-835fd1401710',
                                    6 => '01992978-7a1e-72db-afa2-a115131fa59b',
                                ],
                            ],
                            74 => [
                                'path' => 'workhours[ежедневно с 8:00 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-6cb7-7175-ace8-9c0829471d28',
                                    1 => '019928c4-6cce-73ad-9332-6b9d43c8afac',
                                    2 => '019928c4-6cf9-71b2-b77c-8135fac3b68d',
                                    3 => '019928c4-6d1d-719f-ae22-e5caceacaa2b',
                                    4 => '019928c4-6d42-70d8-a1c5-52c023462f65',
                                    5 => '01992978-5c61-7373-990b-a9523fce02fc',
                                    6 => '01992978-5c85-73f9-9ca1-4c59fa626cac',
                                ],
                            ],
                            75 => [
                                'path' => 'workhours[ежедневно с 10:00 до 20:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            76 => [
                                'path' => 'workhours[ежедневно с 9:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7837-73d6-9a9b-af07acca3849',
                                    1 => '019928c4-784b-73c7-ab80-541cede821a3',
                                    2 => '019928c4-7870-7009-b438-3e82078601c2',
                                    3 => '019928c4-7894-70d7-b1a1-e421ca07e044',
                                    4 => '019928c4-78b9-7294-b350-38e6dff64404',
                                    5 => '01992978-677b-702f-8aee-1df76afa3a04',
                                    6 => '01992978-679f-7249-aa26-3a8b223e4ebe',
                                ],
                            ],
                            77 => [
                                'path' => 'workhours[ежедневно с 10:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7a66-7320-8489-fd110f9d1d7d',
                                    1 => '019928c4-7a7a-708e-9abe-935376d84c46',
                                    2 => '019928c4-7a9f-71aa-af84-d1ec0b33fead',
                                    3 => '019928c4-7ac3-7371-ad2d-9ab14866b5a5',
                                    4 => '019928c4-7ae7-70ad-8a3a-e234c03d923d',
                                    5 => '01992978-69bd-729c-9f22-1da3028f8ec0',
                                    6 => '01992978-69e0-7270-861c-05c93f464352',
                                ],
                            ],
                            78 => [
                                'path' => 'workhours[пн-пт с 8:00 до 22:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-6cb7-7175-ace8-9c0829471d28',
                                    1 => '019928c4-6cce-73ad-9332-6b9d43c8afac',
                                    2 => '019928c4-6cf9-71b2-b77c-8135fac3b68d',
                                    3 => '019928c4-6d1d-719f-ae22-e5caceacaa2b',
                                    4 => '019928c4-6d42-70d8-a1c5-52c023462f65',
                                ],
                            ],
                            79 => [
                                'path' => 'workhours[пн, вт с 10:00 до 17:00, ср с 10:00 до 19:00, чт с 10:00 до 17:00, пт с 10:00 до 16:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-9335-708f-944b-dce9a491ac86',
                                    1 => '019928c4-934b-72b3-ba4b-b10ec68e1a6c',
                                    2 => '019928c4-9371-702a-9711-fe433dfc3c31',
                                    3 => '019928c4-9396-7270-9453-1267123d9a01',
                                    4 => '019928c4-93bc-72f4-bd74-880708a7ef7d',
                                ],
                            ],
                            80 => [
                                'path' => 'workhours[пн-пт с 8:00 до 17:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-93f2-700a-98a9-6e91f011af62',
                                    1 => '019928c4-9408-711c-90e8-9b5ab02ae80b',
                                    2 => '019928c4-942c-7094-9c40-11c4e534d6e9',
                                    3 => '019928c4-9450-72bf-aff4-a124d3206a10',
                                    4 => '019928c4-9476-7134-a21e-c46c0704bc8f',
                                ],
                            ],
                            81 => [
                                'path' => 'workhours[ежедневно с 8:00 до 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-7cd8-72f0-9cdc-5c86d0094a31',
                                    6 => '01992978-7cfd-7319-83d8-441618182de4',
                                ],
                            ],
                            82 => [
                                'path' => 'workhours[пн-сб с 9:00 до 20:00, вс с 9:00 до 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            83 => [
                                'path' => 'workhours[ежедневно с 8:00 до 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-7606-7362-b022-70f11c9e651e',
                                    1 => '019928c4-761b-70ed-a39b-718b6f5c05e4',
                                    2 => '019928c4-7644-7172-bbc2-10162007e68b',
                                    3 => '019928c4-7669-723f-b819-a07151d52df2',
                                    4 => '019928c4-768d-71d4-a851-466f0264c466',
                                    5 => '01992978-6541-726b-88b4-7d2a1e3ae92c',
                                    6 => '01992978-6563-7134-a2ec-c856ab1a6ac0',
                                ],
                            ],
                            84 => [
                                'path' => 'workhours[пн-пт с 9:00 до 19:00, сб, вс с 10:00 до 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01992978-801b-70d3-8c48-e2408cf570c6',
                                    6 => '01992978-803e-7039-b2f9-90c460b57d4d',
                                ],
                            ],
                            85 => [
                                'path' => 'workhours[ежедневно с 9:00 до 2:00]',
                                'segment_times' => [
                                    0 => '019928c4-97b8-713c-bc9e-8319cd191849',
                                    1 => '019928c4-97d3-700b-bd70-04cfb439d8ae',
                                    2 => '019928c4-97f9-737b-aba7-9b64dd7fc77a',
                                    3 => '019928c4-981e-714c-8134-7b2f36daeabb',
                                    4 => '019928c4-9843-716c-96ce-473473a3b649',
                                    5 => '01992978-7e1f-73ce-8e9b-f8456d57d43f',
                                    6 => '01992978-7e43-71df-853e-6aad8f17c6b0',
                                ],
                            ],
                            86 => [
                                'path' => 'workhours[пн с 1:00 до 21:00, вт-вс с 10:00 до 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-9879-7118-97d9-04898c74acb6',
                                    1 => '019928c4-988f-7213-b560-8e842286a954',
                                    2 => '019928c4-98b4-7214-bd20-966fc4f5a04b',
                                    3 => '019928c4-98d9-73d0-8a10-396d34608edb',
                                    4 => '019928c4-9904-72f2-ade1-b89147113892',
                                    5 => '01996daa-1cce-7067-b99e-9374f3d69638',
                                    6 => '01996daa-1ce1-70da-98b8-109302530311',
                                ],
                            ],
                            87 => [
                                'path' => 'workhours[пн-сб с 10:00 до 21:00, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-6f38-73ac-a93b-7b2f8e14cc4e',
                                ],
                            ],
                            88 => [
                                'path' => 'workhours[пн-пт с 7:00 до 21:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-9632-7024-8394-19ece702ed12',
                                    1 => '019928c4-9648-7222-87c1-41468c5696a9',
                                    2 => '019928c4-966d-7174-b358-6e003b8d75e1',
                                    3 => '019928c4-9692-73f7-ab42-5f30d8dc0b19',
                                    4 => '019928c4-96b9-7226-a9e4-d5f0c2e665a3',
                                ],
                            ],
                            89 => [
                                'path' => 'workhours[пн-ср с 9:00 до 18:00, чт с 19:00 до 18:00, пт с 9:00 до 18:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            90 => [
                                'path' => 'workhours[пн-пт с 9:00 до 20:00, сб с 10:00 до 18:00, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                ],
                            ],
                            91 => [
                                'path' => 'workhours[пн-пт с 10:00 до 22:00, сб, вс с 00:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-720e-7285-95ac-5aa3efae6163',
                                    1 => '019928c4-7223-7082-9855-1b97f11ada57',
                                    2 => '019928c4-7247-7284-8280-b4da7c5b14c4',
                                    3 => '019928c4-7270-72f3-b8d6-15722b7150a7',
                                    4 => '019928c4-7294-71d1-a5d7-d8da1f2fd0d1',
                                    5 => '01992978-61e7-723b-995d-554c82c5c837',
                                    6 => '01992978-6209-725a-be11-34e33e3072b2',
                                ],
                            ],
                            92 => [
                                'path' => 'workhours[пн-пт с 9:00 до 18:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            93 => [
                                'path' => 'workhours[пн-пт с 8:00 до 20:00, сб с 8:00 до 8:00, вс с 8:00 до 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-7cd8-72f0-9cdc-5c86d0094a31',
                                    6 => '01992978-7cfd-7319-83d8-441618182de4',
                                ],
                            ],
                            94 => [
                                'path' => 'workhours[ежедневно с 9:00 до 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            95 => [
                                'path' => 'workhours[пн, вт с 8:00 до 19:00, ср с 8:00 до 1:00, чт, пт с 8:00 до 19:00, сб, вс с 8:00 до 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-7d4e-7218-83e2-2b586f8c676c',
                                    1 => '019928c4-7d64-7016-8ebb-4c329dd2779d',
                                    2 => '019928c4-7d89-72c8-89f8-72e8c40f6776',
                                    3 => '019928c4-7db3-70e2-ae04-489afb16f503',
                                    4 => '019928c4-7dd8-71d5-b7b8-c22a58f2ef43',
                                    5 => '01992978-6cfd-70c0-8b50-3fe41541d9bf',
                                    6 => '01992978-6d20-722c-8979-3e42147c992f',
                                ],
                            ],
                            96 => [
                                'path' => 'workhours[ежедневно с 10:00 до 12:00]',
                                'segment_times' => [
                                    0 => '019928c4-9c44-713f-87bb-162e94903ace',
                                    1 => '019928c4-9c59-715d-919d-a1a63bad8829',
                                    2 => '019928c4-9c7f-73b0-81a5-43cc409b9865',
                                    3 => '019928c4-9ca5-7120-bff9-19b2127756e6',
                                    4 => '019928c4-9cca-72a9-bfaa-c8aa8d709c69',
                                    5 => '01992978-7f68-717a-81c9-0eee463588f6',
                                    6 => '01992978-7f8c-732c-b832-8aa4f32c8c2c',
                                ],
                            ],
                            97 => [
                                'path' => 'workhours[пн-пт с 10:15 до 18:30, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-83a0-7293-82f5-73657bf30450',
                                    1 => '019928c4-83b6-716f-a6dc-ecedabef0ac8',
                                    2 => '019928c4-83e0-7317-b144-5c8d053b4814',
                                    3 => '019928c4-8406-72a4-9ed5-d4c7f0cdd548',
                                    4 => '019928c4-842d-73ce-b59a-d61df7d6b349',
                                ],
                            ],
                            98 => [
                                'path' => 'workhours[пн-пт с 9:00 до 21:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-6f59-7376-9c25-6ebddc11f385',
                                ],
                            ],
                            99 => [
                                'path' => 'workhours[пн-пт с 9:00 до 19:00, сб, вс с 9:00 до 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01992978-801b-70d3-8c48-e2408cf570c6',
                                    6 => '01992978-803e-7039-b2f9-90c460b57d4d',
                                ],
                            ],
                            100 => [
                                'path' => 'workhours[ежедневно с 9:00 до 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01992978-801b-70d3-8c48-e2408cf570c6',
                                    6 => '01992978-803e-7039-b2f9-90c460b57d4d',
                                ],
                            ],
                            101 => [
                                'path' => 'workhours[ежедневно с 10:00 до 4:00]',
                                'segment_times' => [
                                    0 => '019928c4-9e21-7175-8d32-da3141f3d234',
                                    1 => '019928c4-9e37-71db-b386-fc9bd8922703',
                                    2 => '019928c4-9e5d-71f7-90a5-5420aaedc5e2',
                                    3 => '019928c4-9e88-728c-9c97-d627c06f849a',
                                    4 => '019928c4-9ead-712a-97eb-e0a9d5206931',
                                    5 => '01992978-80c6-708b-8b44-60a13fee94ae',
                                    6 => '01992978-80ea-7347-bb5b-32e4d0b09479',
                                ],
                            ],
                            102 => [
                                'path' => 'workhours[пн-пт с 9:00 до 20:00, сб, вс с 10:00 до 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            103 => [
                                'path' => 'workhours[пн-пт с 8:00 до 00:00, сб, вс с 9:00 до 00:00]',
                                'segment_times' => [
                                    0 => '019928c4-8ed7-715d-add9-25feb16e7fb9',
                                    1 => '019928c4-8eed-704d-9eb6-16cf12826284',
                                    2 => '019928c4-8f15-7323-b00e-d43e63d01b8a',
                                    3 => '019928c4-8f3d-713e-8d8f-e45daaf131d7',
                                    4 => '019928c4-8f64-726f-b071-9f80bd6b3d9b',
                                    5 => '01992978-794b-72ac-b429-e47df4a4de74',
                                    6 => '01992978-796f-710a-8106-7f023c56982b',
                                ],
                            ],
                            104 => [
                                'path' => 'workhours[пн-пт с 9:00 до 20:00, сб, вс с 9:00 до 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            105 => [
                                'path' => 'workhours[ежедневно с 8:00 до 00:30]',
                                'segment_times' => [
                                    0 => '019928c4-9fff-7048-8600-f39426604ad7',
                                    1 => '019928c4-a015-701d-a181-ec2879280903',
                                    2 => '019928c4-a040-70fa-bc92-38dd753ee52a',
                                    3 => '019928c4-a065-712c-9b36-667913165755',
                                    4 => '019928c4-a08a-7272-a03d-e76d36121608',
                                    5 => '01992978-817b-7356-8520-e51a1c48a393',
                                    6 => '01992978-819f-727c-9d06-f7d5534d16b4',
                                ],
                            ],
                            106 => [
                                'path' => 'workhours[пн-сб с 8:00 до 20:00, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-7cd8-72f0-9cdc-5c86d0094a31',
                                ],
                            ],
                            107 => [
                                'path' => 'workhours[ежедневно с 8:00 до 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-7d4e-7218-83e2-2b586f8c676c',
                                    1 => '019928c4-7d64-7016-8ebb-4c329dd2779d',
                                    2 => '019928c4-7d89-72c8-89f8-72e8c40f6776',
                                    3 => '019928c4-7db3-70e2-ae04-489afb16f503',
                                    4 => '019928c4-7dd8-71d5-b7b8-c22a58f2ef43',
                                    5 => '01992978-6cfd-70c0-8b50-3fe41541d9bf',
                                    6 => '01992978-6d20-722c-8979-3e42147c992f',
                                ],
                            ],
                            108 => [
                                'path' => 'workhours[пн-пт с 8:00 до 21:00, сб, вс с 10:00 до 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7606-7362-b022-70f11c9e651e',
                                    1 => '019928c4-761b-70ed-a39b-718b6f5c05e4',
                                    2 => '019928c4-7644-7172-bbc2-10162007e68b',
                                    3 => '019928c4-7669-723f-b819-a07151d52df2',
                                    4 => '019928c4-768d-71d4-a851-466f0264c466',
                                    5 => '01992978-6541-726b-88b4-7d2a1e3ae92c',
                                    6 => '01992978-6563-7134-a2ec-c856ab1a6ac0',
                                ],
                            ],
                            109 => [
                                'path' => 'workhours[ежедневно с 8:30 до 17:30]',
                                'segment_times' => [
                                    0 => '019928c4-a186-717a-90c7-49d70884f5e3',
                                    1 => '019928c4-a19c-70b6-a686-205d4563b362',
                                    2 => '019928c4-a1c1-7226-88fe-8bf0bc66492d',
                                    3 => '019928c4-a1e7-7117-8999-fdf7e559221a',
                                    4 => '019928c4-a20d-700d-93b5-810f3fa11606',
                                    5 => '01992978-822f-7162-b2af-dd07cd9fe51b',
                                    6 => '01992978-8253-739d-9766-546689996a82',
                                ],
                            ],
                            110 => [
                                'path' => 'workhours[ежедневно с 8:30 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-84d0-73ee-8a11-283371f4e77f',
                                    1 => '019928c4-84e6-73b3-b622-333b067a8e36',
                                    2 => '019928c4-850c-7175-88f3-7f6ef606cbe1',
                                    3 => '019928c4-8533-734f-bbb1-36f09b85e6a6',
                                    4 => '019928c4-8559-7170-bdca-322301544876',
                                    5 => '01992978-73ab-735c-82c4-3112a89bd150',
                                    6 => '01992978-73ce-73af-b2d7-61901e7c46eb',
                                ],
                            ],
                            111 => [
                                'path' => 'workhours[ежедневно с 10:00 до 21:45]',
                                'segment_times' => [
                                    0 => '019928c4-a311-71d6-9be9-910010bd8d4e',
                                    1 => '019928c4-a327-7182-8b14-ab4ae7bf21c5',
                                    2 => '019928c4-a34d-7085-a7ad-847d088962ce',
                                    3 => '019928c4-a378-707d-ae5a-51df456e7730',
                                    4 => '019928c4-a39f-7235-9b85-2e8e67037637',
                                    5 => '01992978-83f7-707f-96cb-5c4790ef9675',
                                    6 => '01992978-841b-7216-ba16-1030cd3b3207',
                                ],
                            ],
                            112 => [
                                'path' => 'workhours[пн-сб с 10:00 до 21:00, вс с 10:00 до 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-6f38-73ac-a93b-7b2f8e14cc4e',
                                    6 => '01992978-6f5e-7364-9c20-45e9c52da7db',
                                ],
                            ],
                            113 => [
                                'path' => 'workhours[ежедневно с 10:00 до 19:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '01992978-84a0-7362-9c2d-de14bd123bd4',
                                    6 => '01992978-84c4-71ff-aa6c-3a0e863f63d4',
                                ],
                            ],
                            114 => [
                                'path' => 'workhours[ежедневно с 8:30 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-a49c-71e3-8955-4f48f608094a',
                                    1 => '019928c4-a4b2-71a0-a2bb-38b0874f3062',
                                    2 => '019928c4-a4dd-72ef-8b83-b695554d01ae',
                                    3 => '019928c4-a503-71b2-934c-80c03584fe22',
                                    4 => '019928c4-a52c-7263-aded-b372e64fb48b',
                                    5 => '01992978-8550-7055-8a76-18a526a2d481',
                                    6 => '01992978-8575-7080-b8f4-cb037f537d32',
                                ],
                            ],
                            115 => [
                                'path' => 'workhours[ежедневно с 4:00 до 00:00]',
                                'segment_times' => [
                                    0 => '019928c4-a563-72c2-9cfa-b89a3b153592',
                                    1 => '019928c4-a57a-7318-a1d5-881ef99116a8',
                                    2 => '019928c4-a59f-7242-9c23-05ea579b9e43',
                                    3 => '019928c4-a5c8-72d3-accb-97f4e76e4e22',
                                    4 => '019928c4-a5ed-72a5-a03b-7f43b4da8f7a',
                                    5 => '01992978-85fe-70de-93a4-07b5065cc17c',
                                    6 => '01992978-8622-73a9-955c-239a9cb6ab76',
                                ],
                            ],
                            116 => [
                                'path' => 'workhours[ежедневно с 5:00 до 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-a625-7126-b196-2f7075dbbe6d',
                                    1 => '019928c4-a63b-722d-8f7c-375fcc203410',
                                    2 => '019928c4-a661-7111-84e0-484834cc51b0',
                                    3 => '019928c4-a686-706c-a513-4e26c4e32b3f',
                                    4 => '019928c4-a6ad-7190-b735-1b9b6fe76007',
                                    5 => '01992978-86ad-73f6-a36a-43050a2b4653',
                                    6 => '01992978-86d2-7373-94e1-6563af3739d0',
                                ],
                            ],
                            117 => [
                                'path' => 'workhours[пн-пт с 8:00 до 23:00, сб с 9:00 до 23:00, вс с 9:00 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-771c-7146-a226-c2dfcccb4f2c',
                                    1 => '019928c4-7732-7182-a92e-4e062c8a6980',
                                    2 => '019928c4-7756-72cc-b200-bf516049bd32',
                                    3 => '019928c4-777b-701f-8d12-3b0d86af6376',
                                    4 => '019928c4-779f-7296-8ccd-738dbe0a9c31',
                                    5 => '01992978-665d-72f3-a708-156b7f89bc29',
                                    6 => '01992978-6680-70a6-9178-4d94f516b86b',
                                ],
                            ],
                            118 => [
                                'path' => 'workhours[ежедневно с 7:30 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-a758-7203-a135-16aa0f1a865e',
                                    1 => '019928c4-a770-730f-a519-5a0bd31b3453',
                                    2 => '019928c4-a79c-738d-b668-ef91261c11a4',
                                    3 => '019928c4-a7c9-7031-92cc-f82fdcf72895',
                                    4 => '019928c4-a7f3-7149-a78c-8f28be15daaa',
                                    5 => '01992978-8763-70fd-84fb-8dfa4100331b',
                                    6 => '01992978-8787-7074-a352-8a30992cf0bc',
                                ],
                            ],
                            119 => [
                                'path' => 'workhours[ежедневно с 7:30 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-a833-73cd-b107-9310837fcb83',
                                    1 => '019928c4-a84b-704a-be85-86454a1603ce',
                                    2 => '019928c4-a871-7359-b3f3-18c761b036d7',
                                    3 => '019928c4-a898-733a-9685-4a0ed86db1f7',
                                    4 => '019928c4-a8be-71c0-b636-b89a7be89df5',
                                    5 => '01992978-881a-7179-a4e8-603b06e84497',
                                    6 => '01992978-883f-706e-896a-30f2b857326b',
                                ],
                            ],
                            120 => [
                                'path' => 'workhours[ежедневно с 10:00 до 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-8aeb-73ec-9a20-df8aabe33505',
                                    1 => '019928c4-8b02-7387-a2e7-dd79c92b8a97',
                                    2 => '019928c4-8b27-700e-be9a-94d262800929',
                                    3 => '019928c4-8b4d-73b1-a051-74eb78ef5d84',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    5 => '01992978-88c2-7050-b7db-dcc3cb8736f2',
                                    6 => '01992978-88e6-73ee-9c83-b8aceb60ade8',
                                ],
                            ],
                            121 => [
                                'path' => 'workhours[пн-сб с 10:00 до 21:00, вс с 10:00 до 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-6f38-73ac-a93b-7b2f8e14cc4e',
                                    6 => '01992978-6f5e-7364-9c20-45e9c52da7db',
                                ],
                            ],
                            122 => [
                                'path' => 'workhours[пн-чт с 10:00 до 23:00, пт, сб с 10:00 до 2:00, вс с 10:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7a66-7320-8489-fd110f9d1d7d',
                                    1 => '019928c4-7a7a-708e-9abe-935376d84c46',
                                    2 => '019928c4-7a9f-71aa-af84-d1ec0b33fead',
                                    3 => '019928c4-7ac3-7371-ad2d-9ab14866b5a5',
                                    4 => '019928c4-7ae7-70ad-8a3a-e234c03d923d',
                                    5 => '01992978-69bd-729c-9f22-1da3028f8ec0',
                                    6 => '01992978-69e0-7270-861c-05c93f464352',
                                ],
                            ],
                            123 => [
                                'path' => 'workhours[ежедневно с 12:00 до 23:30]',
                                'segment_times' => [
                                    0 => '019928c4-aa16-7031-8617-40a0fac8503c',
                                    1 => '019928c4-aa2b-73d3-87f2-9a7a43a5764e',
                                    2 => '019928c4-aa51-713a-a45d-f63d3c15d1e3',
                                    3 => '019928c4-aa76-7142-a454-7440ffdd4154',
                                    4 => '019928c4-aa9d-73da-a7db-a31424d582e2',
                                    5 => '01992978-896f-722b-bd8e-3fccb5243628',
                                    6 => '01992978-8993-7292-805a-032867a8bf95',
                                ],
                            ],
                            124 => [
                                'path' => 'workhours[ежедневно с 8:00 до 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-93f2-700a-98a9-6e91f011af62',
                                    1 => '019928c4-9408-711c-90e8-9b5ab02ae80b',
                                    2 => '019928c4-942c-7094-9c40-11c4e534d6e9',
                                    3 => '019928c4-9450-72bf-aff4-a124d3206a10',
                                    4 => '019928c4-9476-7134-a21e-c46c0704bc8f',
                                    5 => '01992978-8a1b-7128-b287-0d43e45585e8',
                                    6 => '01992978-8a3f-7182-b96f-4581a887314b',
                                ],
                            ],
                            125 => [
                                'path' => 'workhours[ежедневно с 9:30 до 22:30]',
                                'segment_times' => [
                                    0 => '019928c4-ab32-7037-a405-3c093466854c',
                                    1 => '019928c4-ab48-7395-860b-deb94f6e5985',
                                    2 => '019928c4-ab6e-735d-93b3-0f28763612e3',
                                    3 => '019928c4-ab92-71cf-9d8c-39e194198344',
                                    4 => '019928c4-abbe-716a-9e87-a4fb07a1a5ad',
                                    5 => '01992978-8acd-72e8-bf92-55ffe4153794',
                                    6 => '01992978-8af2-708e-a968-ea5276109596',
                                ],
                            ],
                            126 => [
                                'path' => 'workhours[пн-сб с 10:00 до 20:00, вс с 10:00 до 19:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            127 => [
                                'path' => 'workhours[ежедневно с 7:00 до 00:00]',
                                'segment_times' => [
                                    0 => '019928c4-ac5c-7366-9a5d-114f7c7b407e',
                                    1 => '019928c4-ac72-71d7-80d9-b02377caba32',
                                    2 => '019928c4-ac98-7231-a206-c7fe8aa43b45',
                                    3 => '019928c4-acbd-7013-96ba-788c1f013c9c',
                                    4 => '019928c4-ace3-707a-a796-6b48f6fd7c04',
                                    5 => '01992978-8b89-7152-997c-ee5ec42210dc',
                                    6 => '01992978-8bb0-7118-954c-d97b692e96aa',
                                ],
                            ],
                            128 => [
                                'path' => 'workhours[пн-чт с 8:00 до 17:00, пт с 8:00 до 14:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-93f2-700a-98a9-6e91f011af62',
                                    1 => '019928c4-9408-711c-90e8-9b5ab02ae80b',
                                    2 => '019928c4-942c-7094-9c40-11c4e534d6e9',
                                    3 => '019928c4-9450-72bf-aff4-a124d3206a10',
                                    4 => '019928c4-9476-7134-a21e-c46c0704bc8f',
                                ],
                            ],
                            129 => [
                                'path' => 'workhours[пн-пт с 9:00 до 23:00, сб, вс с 10:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7837-73d6-9a9b-af07acca3849',
                                    1 => '019928c4-784b-73c7-ab80-541cede821a3',
                                    2 => '019928c4-7870-7009-b438-3e82078601c2',
                                    3 => '019928c4-7894-70d7-b1a1-e421ca07e044',
                                    4 => '019928c4-78b9-7294-b350-38e6dff64404',
                                    5 => '01992978-677b-702f-8aee-1df76afa3a04',
                                    6 => '01992978-679f-7249-aa26-3a8b223e4ebe',
                                ],
                            ],
                            130 => [
                                'path' => 'workhours[ежедневно с 9:00 до 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01992978-8c48-7159-b807-ea164a1041b3',
                                    6 => '01992978-8c6e-71e1-b36d-4c9710fa1db2',
                                ],
                            ],
                            131 => [
                                'path' => 'workhours[пн с 7:00 до 3:00, вт-вс с 7:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-ae44-7281-ad73-979b83f85ef8',
                                    1 => '019928c4-ae5a-73da-9594-83db9b9f3490',
                                    2 => '019928c4-ae7e-7093-aaf9-69385d1a5fe3',
                                    3 => '019928c4-aea4-7255-9388-6714d5c68eb5',
                                    4 => '019928c4-aec9-71a2-a9ef-b504df04ecde',
                                    5 => '019929a7-7e8d-7223-a034-65bb6296f863',
                                    6 => '019929a7-7e9e-71d8-8f27-8610f831d24e',
                                ],
                            ],
                            132 => [
                                'path' => 'workhours[пн-пт с 9:00 до 20:00, сб с 10:00 до 18:00, вс с 10:00 до 16:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            133 => [
                                'path' => 'workhours[пн-пт с 8:00 до 20:00, сб с 8:00 до 22:00, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-7cd8-72f0-9cdc-5c86d0094a31',
                                ],
                            ],
                            134 => [
                                'path' => 'workhours[пн-пт с 8:00 до 16:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-afcb-735a-b640-4d273a4690a8',
                                    1 => '019928c4-afe0-7085-bfc2-689119754d2e',
                                    2 => '019928c4-b006-70ed-b010-e1d475db7233',
                                    3 => '019928c4-b02b-71bf-b5b1-e1add213e6e3',
                                    4 => '019928c4-b052-7277-8ba9-cb67ddf5b226',
                                ],
                            ],
                            135 => [
                                'path' => 'workhours[пн-пт с 9:00 до 17:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-b089-7350-85b3-600827279934',
                                    1 => '019928c4-b0a0-70a9-bb63-25f9203aa82c',
                                    2 => '019928c4-b0c5-73f5-943e-960433cd26ff',
                                    3 => '019928c4-b0eb-7146-80e3-d1242eb86e86',
                                    4 => '019928c4-b111-703a-82ac-adc58e0e3da7',
                                ],
                            ],
                            136 => [
                                'path' => 'workhours[ежедневно с 11:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-b147-7141-9611-f52adda94b24',
                                    1 => '019928c4-b15d-7191-b9fb-b926dd8382b1',
                                    2 => '019928c4-b183-7048-b563-65cb380589a4',
                                    3 => '019928c4-b1ad-7313-9922-bb639f89fb9f',
                                    4 => '019928c4-b1d3-735c-af9c-d949b2525f25',
                                    5 => '01992978-8d00-71fa-850c-7a5924efb962',
                                    6 => '01992978-8d27-72d7-a349-b06cac2a646a',
                                ],
                            ],
                            137 => [
                                'path' => 'workhours[пн-пт с 10:00 до 20:00, сб, вс с 10:00 до 18:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            138 => [
                                'path' => 'workhours[пн-пт с 8:30 до 19:00, сб с 9:00 до 16:00, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-b269-70e9-9a37-a40221c7f42e',
                                    1 => '019928c4-b27f-7354-a5d2-c4c8fc244183',
                                    2 => '019928c4-b2a5-72d1-b160-03ca2ee50795',
                                    3 => '019928c4-b2cb-73f5-942e-e2a17c95c405',
                                    4 => '019928c4-b2f1-71d6-9077-46e08d897b88',
                                    5 => '019929a7-7f12-72d6-ac11-81ea26ba2c29',
                                ],
                            ],
                            139 => [
                                'path' => 'workhours[пн-пт с 8:30 до 19:00, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-b269-70e9-9a37-a40221c7f42e',
                                    1 => '019928c4-b27f-7354-a5d2-c4c8fc244183',
                                    2 => '019928c4-b2a5-72d1-b160-03ca2ee50795',
                                    3 => '019928c4-b2cb-73f5-942e-e2a17c95c405',
                                    4 => '019928c4-b2f1-71d6-9077-46e08d897b88',
                                ],
                            ],
                            140 => [
                                'path' => 'workhours[пн-пт с 9:00 до 18:00, сб с 9:00 до 16:00, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01992978-8c48-7159-b807-ea164a1041b3',
                                ],
                            ],
                            141 => [
                                'path' => 'workhours[пн-пт с 8:00 до 16:00, сб с 8:00 до 13:00, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-afcb-735a-b640-4d273a4690a8',
                                    1 => '019928c4-afe0-7085-bfc2-689119754d2e',
                                    2 => '019928c4-b006-70ed-b010-e1d475db7233',
                                    3 => '019928c4-b02b-71bf-b5b1-e1add213e6e3',
                                    4 => '019928c4-b052-7277-8ba9-cb67ddf5b226',
                                    5 => '019929a7-7ebd-73f1-99a0-7e3dd1baab0f',
                                ],
                            ],
                            142 => [
                                'path' => 'workhours[ежедневно с 6:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-b449-71df-b268-0e94e07b6c33',
                                    1 => '019928c4-b45f-727d-8baa-d08428fc53ee',
                                    2 => '019928c4-b485-73fb-b6c2-5dda87befb8a',
                                    3 => '019928c4-b4ab-7194-ab15-6ae8c3bba891',
                                    4 => '019928c4-b4d1-71bf-ab6f-7df3da23ea67',
                                    5 => '01992978-8dc2-7180-8074-11076fa40780',
                                    6 => '01992978-8de6-7165-a32c-dbb75520dfbe',
                                ],
                            ],
                            143 => [
                                'path' => 'workhours[пн-сб с 9:00 до 21:00, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-6f59-7376-9c25-6ebddc11f385',
                                    5 => '01992978-5e94-7293-b022-fa93bff7f05b',
                                ],
                            ],
                            144 => [
                                'path' => 'workhours[ежедневно с 12:00 до 00:00]',
                                'segment_times' => [
                                    0 => '019928c4-b56c-71e5-bbcf-8e1db162c477',
                                    1 => '019928c4-b582-71bc-b924-6bfb8d88a420',
                                    2 => '019928c4-b5a7-7282-bb8a-d50a0e397cde',
                                    3 => '019928c4-b5cd-71b3-8ad8-5bde2b9c2545',
                                    4 => '019928c4-b5f3-711e-aaa9-e0cd4497882c',
                                    5 => '01992978-8e79-7017-bc35-1e3e5fe5d5c5',
                                    6 => '01992978-8e9f-72f5-a385-609184337d57',
                                ],
                            ],
                            145 => [
                                'path' => 'workhours[ежедневно с 2:00 до 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-b629-7398-8535-61b99ab7f885',
                                    1 => '019928c4-b63f-7183-8a3e-19b427aef05a',
                                    2 => '019928c4-b664-700b-a96a-62ad631100b8',
                                    3 => '019928c4-b68a-71da-b6eb-80a6db619ce0',
                                    4 => '019928c4-b6b6-738c-a201-59f5ff4f6d00',
                                    5 => '01992978-8f35-7383-940d-bec17efb4e8b',
                                    6 => '01992978-8f5a-72f4-8f76-fbaf3558a930',
                                ],
                            ],
                            146 => [
                                'path' => 'workhours[ежедневно с 7:00 до 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-b6ed-7148-bf23-15b907b21d4e',
                                    1 => '019928c4-b703-73dd-a9be-4f04658ffa05',
                                    2 => '019928c4-b729-72c2-a4a9-ce1c365947b8',
                                    3 => '019928c4-b74e-714e-8793-75c24ce482ea',
                                    4 => '019928c4-b774-72fa-aee4-dcfc2805df46',
                                    5 => '01992978-8fec-7203-8247-9603f77a0ae8',
                                    6 => '01992978-9014-70ad-b0d3-a75409966bd2',
                                ],
                            ],
                            147 => [
                                'path' => 'workhours[ежедневно с 7:00 до 23:00]',
                                'segment_times' => [
                                    0 => '019928c4-815c-7121-b4ed-86bf871eebb4',
                                    1 => '019928c4-8171-71c3-97a2-6675fad77eff',
                                    2 => '019928c4-8196-72f7-9e33-f240334fc0f6',
                                    3 => '019928c4-81ba-7298-83d3-6102efe7a091',
                                    4 => '019928c4-81de-734d-85f9-67c6ee1219b8',
                                    5 => '01992978-7061-7073-be76-f649a214eb12',
                                    6 => '01992978-7086-719f-a9fb-a7860449e625',
                                ],
                            ],
                            148 => [
                                'path' => 'workhours[пн-сб с 9:00 до 20:00, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                ],
                            ],
                            149 => [
                                'path' => 'workhours[пн-чт с 9:00 до 18:00, пт с 9:00 до 16:45, сб, вс - выходной]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            150 => [
                                'path' => 'workhours[пн-вс: 04:30-23:59]',
                                'segment_times' => [
                                    0 => '019928c4-b8d6-73b6-8c74-7785b897cda4',
                                    1 => '019928c4-b8ec-7288-8c19-d2f9031e0b56',
                                    2 => '019928c4-b912-71f0-bfb8-cf80eb8f2a2e',
                                    3 => '019928c4-b93d-73fe-a703-122afcda050d',
                                    4 => '019928c4-b966-7031-8624-cdeb218b1297',
                                    5 => '019929a7-7f74-7224-8513-89f38593958d',
                                    6 => '019929a7-7f85-7187-8e58-7cc03c1f5a7b',
                                ],
                            ],
                            151 => [
                                'path' => 'workhours[круглосуточно]',
                                'segment_times' => [
                                    0 => '019929a7-794c-7204-9a22-0b27437cd12c',
                                    1 => '019929a7-795d-7195-aa47-7db445775741',
                                    2 => '019929a7-796e-73ef-ad48-b3fb1ed88d49',
                                    3 => '019929a7-797f-73f7-99ce-aa1881c5eefb',
                                    4 => '019929a7-7991-7298-87c1-672d0bcf1ecb',
                                    5 => '019929a7-79a2-71fd-ad09-1b4d0e12d4cb',
                                    6 => '019929a7-79b3-71c7-b99d-41431d20738c',
                                ],
                            ],
                            152 => [
                                'path' => 'workhours[пн-пт: 10:00-19:00, сб: 11:00-16:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '01992978-84a0-7362-9c2d-de14bd123bd4',
                                ],
                            ],
                            153 => [
                                'path' => 'workhours[пн-пт: 10:00-19:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            154 => [
                                'path' => 'workhours[пн-вс: 10:00-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-720e-7285-95ac-5aa3efae6163',
                                    1 => '019928c4-7223-7082-9855-1b97f11ada57',
                                    2 => '019928c4-7247-7284-8280-b4da7c5b14c4',
                                    3 => '019928c4-7270-72f3-b8d6-15722b7150a7',
                                    4 => '019928c4-7294-71d1-a5d7-d8da1f2fd0d1',
                                    5 => '01992978-61e7-723b-995d-554c82c5c837',
                                    6 => '01992978-6209-725a-be11-34e33e3072b2',
                                ],
                            ],
                            155 => [
                                'path' => 'workhours[пн-пт: 10:00-20:00, сб: 10:00-17:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                ],
                            ],
                            156 => [
                                'path' => 'workhours[пн-вс: 08:00-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-771c-7146-a226-c2dfcccb4f2c',
                                    1 => '019928c4-7732-7182-a92e-4e062c8a6980',
                                    2 => '019928c4-7756-72cc-b200-bf516049bd32',
                                    3 => '019928c4-777b-701f-8d12-3b0d86af6376',
                                    4 => '019928c4-779f-7296-8ccd-738dbe0a9c31',
                                    5 => '01992978-665d-72f3-a708-156b7f89bc29',
                                    6 => '01992978-6680-70a6-9178-4d94f516b86b',
                                ],
                            ],
                            157 => [
                                'path' => 'workhours[пн-вс: 08:00-00:00]',
                                'segment_times' => [
                                    0 => '019928c4-8ed7-715d-add9-25feb16e7fb9',
                                    1 => '019928c4-8eed-704d-9eb6-16cf12826284',
                                    2 => '019928c4-8f15-7323-b00e-d43e63d01b8a',
                                    3 => '019928c4-8f3d-713e-8d8f-e45daaf131d7',
                                    4 => '019928c4-8f64-726f-b071-9f80bd6b3d9b',
                                    5 => '01992978-794b-72ac-b429-e47df4a4de74',
                                    6 => '01992978-796f-710a-8106-7f023c56982b',
                                ],
                            ],
                            158 => [
                                'path' => 'workhours[пн-пт: 09:30-18:30, сб: 10:00-14:00]',
                                'segment_times' => [
                                    0 => '019928c4-bc49-73e5-b01a-dcf083a8d941',
                                    1 => '019928c4-bc5f-723b-bbfe-07d65884d60f',
                                    2 => '019928c4-bc88-72c9-82b1-547722e139fc',
                                    3 => '019928c4-bcae-737d-bcb8-b09eb26c0632',
                                    4 => '019928c4-bcd3-7081-8598-5d859261cc8d',
                                    5 => '019929a7-7fbc-706c-9212-5a83f56ec0e2',
                                ],
                            ],
                            159 => [
                                'path' => 'workhours[пн-вс: 09:00-21:00]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-6f59-7376-9c25-6ebddc11f385',
                                    5 => '01992978-5e94-7293-b022-fa93bff7f05b',
                                    6 => '01992978-5eb7-7018-ac84-f38f97771c70',
                                ],
                            ],
                            160 => [
                                'path' => 'workhours[пн-вс: 09:00-00:00]',
                                'segment_times' => [
                                    0 => '019928c4-8f9c-7250-9321-4522c793de74',
                                    1 => '019928c4-8fba-7167-92e2-7e1b9af42900',
                                    2 => '019928c4-8fe6-7069-9005-437e4ce7e47b',
                                    3 => '019928c4-900d-71af-a2f5-e449e6df7fca',
                                    4 => '019928c4-903b-72d4-8dee-6159a744cf65',
                                    5 => '01992978-79fa-70ec-a147-835fd1401710',
                                    6 => '01992978-7a1e-72db-afa2-a115131fa59b',
                                ],
                            ],
                            161 => [
                                'path' => 'workhours[пн-пт: 09:00-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7837-73d6-9a9b-af07acca3849',
                                    1 => '019928c4-784b-73c7-ab80-541cede821a3',
                                    2 => '019928c4-7870-7009-b438-3e82078601c2',
                                    3 => '019928c4-7894-70d7-b1a1-e421ca07e044',
                                    4 => '019928c4-78b9-7294-b350-38e6dff64404',
                                ],
                            ],
                            162 => [
                                'path' => 'workhours[пн-пт: 10:00-19:00, сб: 10:00-14:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '01992978-84a0-7362-9c2d-de14bd123bd4',
                                ],
                            ],
                            163 => [
                                'path' => 'workhours[пн-вс: 09:00-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7837-73d6-9a9b-af07acca3849',
                                    1 => '019928c4-784b-73c7-ab80-541cede821a3',
                                    2 => '019928c4-7870-7009-b438-3e82078601c2',
                                    3 => '019928c4-7894-70d7-b1a1-e421ca07e044',
                                    4 => '019928c4-78b9-7294-b350-38e6dff64404',
                                    5 => '01992978-677b-702f-8aee-1df76afa3a04',
                                    6 => '01992978-679f-7249-aa26-3a8b223e4ebe',
                                ],
                            ],
                            164 => [
                                'path' => 'workhours[пн-вс: 06:00-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-bef1-7320-a683-81517f316619',
                                    1 => '019928c4-bf08-73ab-9ce9-58f144731cc4',
                                    2 => '019928c4-bf2d-734e-a1e2-520433728508',
                                    3 => '019928c4-bf53-72dc-a1d8-e22b3ab38b26',
                                    4 => '019928c4-bf78-7232-97a8-b537d176ac26',
                                    5 => '019929a7-7fe8-7359-8680-92781d2f28b1',
                                    6 => '019929a7-7ff8-71d1-be6b-d45f6e321bc8',
                                ],
                            ],
                            165 => [
                                'path' => 'workhours[пн-вс: 10:00-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-7a66-7320-8489-fd110f9d1d7d',
                                    1 => '019928c4-7a7a-708e-9abe-935376d84c46',
                                    2 => '019928c4-7a9f-71aa-af84-d1ec0b33fead',
                                    3 => '019928c4-7ac3-7371-ad2d-9ab14866b5a5',
                                    4 => '019928c4-7ae7-70ad-8a3a-e234c03d923d',
                                    5 => '01992978-69bd-729c-9f22-1da3028f8ec0',
                                    6 => '01992978-69e0-7270-861c-05c93f464352',
                                ],
                            ],
                            166 => [
                                'path' => 'workhours[пн-пт: 10:00-20:00, сб: 11:00-17:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                ],
                            ],
                            167 => [
                                'path' => 'workhours[пн-вс: 08:00-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-6cb7-7175-ace8-9c0829471d28',
                                    1 => '019928c4-6cce-73ad-9332-6b9d43c8afac',
                                    2 => '019928c4-6cf9-71b2-b77c-8135fac3b68d',
                                    3 => '019928c4-6d1d-719f-ae22-e5caceacaa2b',
                                    4 => '019928c4-6d42-70d8-a1c5-52c023462f65',
                                    5 => '01992978-5c61-7373-990b-a9523fce02fc',
                                    6 => '01992978-5c85-73f9-9ca1-4c59fa626cac',
                                ],
                            ],
                            168 => [
                                'path' => 'workhours[пн-пт: 09:00-18:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            169 => [
                                'path' => 'workhours[пн-вс: 07:00-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-b6ed-7148-bf23-15b907b21d4e',
                                    1 => '019928c4-b703-73dd-a9be-4f04658ffa05',
                                    2 => '019928c4-b729-72c2-a4a9-ce1c365947b8',
                                    3 => '019928c4-b74e-714e-8793-75c24ce482ea',
                                    4 => '019928c4-b774-72fa-aee4-dcfc2805df46',
                                    5 => '01992978-8fec-7203-8247-9603f77a0ae8',
                                    6 => '01992978-9014-70ad-b0d3-a75409966bd2',
                                ],
                            ],
                            170 => [
                                'path' => 'workhours[пн-пт: 10:00-20:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                ],
                            ],
                            171 => [
                                'path' => 'workhours[пн-пт: 10:00-20:00, сб: 11:00-16:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                ],
                            ],
                            172 => [
                                'path' => 'workhours[пн-вс: 10:00-21:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-6f38-73ac-a93b-7b2f8e14cc4e',
                                    6 => '01992978-6f5e-7364-9c20-45e9c52da7db',
                                ],
                            ],
                            173 => [
                                'path' => 'workhours[пн-вс: 10:00-20:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            174 => [
                                'path' => 'workhours[пн-вс: 07:00-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-815c-7121-b4ed-86bf871eebb4',
                                    1 => '019928c4-8171-71c3-97a2-6675fad77eff',
                                    2 => '019928c4-8196-72f7-9e33-f240334fc0f6',
                                    3 => '019928c4-81ba-7298-83d3-6102efe7a091',
                                    4 => '019928c4-81de-734d-85f9-67c6ee1219b8',
                                    5 => '01992978-7061-7073-be76-f649a214eb12',
                                    6 => '01992978-7086-719f-a9fb-a7860449e625',
                                ],
                            ],
                            175 => [
                                'path' => 'workhours[пн-вс: 07:00-20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7b7c-70ff-85ae-c1ac2625fce9',
                                    1 => '019928c4-7b91-715c-bb11-480e6532644d',
                                    2 => '019928c4-7bb5-71e8-9108-2e225de4074d',
                                    3 => '019928c4-7bda-71f5-a676-7032809d58ee',
                                    4 => '019928c4-7c00-700e-af32-1df2f9ed65a7',
                                    5 => '01992978-6adc-7356-b660-1ef67d553391',
                                    6 => '01992978-6aff-7314-bfae-fd0ce38b7de8',
                                ],
                            ],
                            176 => [
                                'path' => 'workhours[пн-вс: 08:00-23:59]',
                                'segment_times' => [
                                    0 => '019928c4-794c-7191-b33c-cfe08a798178',
                                    1 => '019928c4-7967-7367-bdcd-5734bccf2916',
                                    2 => '019928c4-798d-700d-9c35-10ac2b170fa5',
                                    3 => '019928c4-79b1-711d-a1b5-43ea64e1b98e',
                                    4 => '019928c4-79d5-7103-80c9-7457e5ce0511',
                                    5 => '01992978-689c-71e2-9e70-3a18b4f479f6',
                                    6 => '01992978-68bf-7167-8e5c-4059bc5fa658',
                                ],
                            ],
                            177 => [
                                'path' => 'workhours[пн-вс: 09:00-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-85ef-72cd-a4aa-dd2ffa914dbd',
                                    1 => '019928c4-8605-71dd-8494-61d9b745ff8b',
                                    2 => '019928c4-8629-724d-a46c-2608f448dc80',
                                    3 => '019928c4-8654-70d7-89c7-fd7d6db8f9d7',
                                    4 => '019928c4-8679-70b0-a970-3b3f2281bf23',
                                    5 => '01992978-74ce-7225-be01-19f0ac47ea94',
                                    6 => '01992978-74f2-703d-8367-254fd2e60948',
                                ],
                            ],
                            178 => [
                                'path' => 'workhours[пн-пт: 10:00-19:00, сб: 10:00-17:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '01992978-84a0-7362-9c2d-de14bd123bd4',
                                ],
                            ],
                            179 => [
                                'path' => 'workhours[пн-пт: 08:00-23:00, сб-вс: 09:00-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-771c-7146-a226-c2dfcccb4f2c',
                                    1 => '019928c4-7732-7182-a92e-4e062c8a6980',
                                    2 => '019928c4-7756-72cc-b200-bf516049bd32',
                                    3 => '019928c4-777b-701f-8d12-3b0d86af6376',
                                    4 => '019928c4-779f-7296-8ccd-738dbe0a9c31',
                                    5 => '01992978-665d-72f3-a708-156b7f89bc29',
                                    6 => '01992978-6680-70a6-9178-4d94f516b86b',
                                ],
                            ],
                            180 => [
                                'path' => 'workhours[пн-вс: 06:00-00:00]',
                                'segment_times' => [
                                    0 => '019928c4-c576-722f-a70a-2ba4c6b8265c',
                                    1 => '019928c4-c58c-735e-bf08-8357511753d8',
                                    2 => '019928c4-c5b1-725f-83cd-74a86c490a50',
                                    3 => '019928c4-c5d7-715c-ad58-9f8b92d24269',
                                    4 => '019928c4-c5fd-7280-95e7-2fb233ae2ec7',
                                    5 => '019929a7-8056-71f6-97f7-38b4d593661e',
                                    6 => '019929a7-8067-729a-b61f-33312a5db36c',
                                ],
                            ],
                            181 => [
                                'path' => 'workhours[пн-вс: 07:00-00:00]',
                                'segment_times' => [
                                    0 => '019928c4-ac5c-7366-9a5d-114f7c7b407e',
                                    1 => '019928c4-ac72-71d7-80d9-b02377caba32',
                                    2 => '019928c4-ac98-7231-a206-c7fe8aa43b45',
                                    3 => '019928c4-acbd-7013-96ba-788c1f013c9c',
                                    4 => '019928c4-ace3-707a-a796-6b48f6fd7c04',
                                    5 => '01992978-8b89-7152-997c-ee5ec42210dc',
                                    6 => '01992978-8bb0-7118-954c-d97b692e96aa',
                                ],
                            ],
                            182 => [
                                'path' => 'workhours[пн-вс: 09:00-20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            183 => [
                                'path' => 'workhours[пн-пт: 10:00-19:00, сб: 11:00-17:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '01992978-84a0-7362-9c2d-de14bd123bd4',
                                ],
                            ],
                            184 => [
                                'path' => 'workhours[пн-вс: 08:00-20:00]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-7cd8-72f0-9cdc-5c86d0094a31',
                                    6 => '01992978-7cfd-7319-83d8-441618182de4',
                                ],
                            ],
                            185 => [
                                'path' => 'workhours[пн-пт: 10:00-19:00, сб: 10:00-15:00, вс: 10:00-19:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '01992978-84a0-7362-9c2d-de14bd123bd4',
                                    6 => '01992978-84c4-71ff-aa6c-3a0e863f63d4',
                                ],
                            ],
                            186 => [
                                'path' => 'workhours[пн-вс: 08:30-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-a49c-71e3-8955-4f48f608094a',
                                    1 => '019928c4-a4b2-71a0-a2bb-38b0874f3062',
                                    2 => '019928c4-a4dd-72ef-8b83-b695554d01ae',
                                    3 => '019928c4-a503-71b2-934c-80c03584fe22',
                                    4 => '019928c4-a52c-7263-aded-b372e64fb48b',
                                    5 => '01992978-8550-7055-8a76-18a526a2d481',
                                    6 => '01992978-8575-7080-b8f4-cb037f537d32',
                                ],
                            ],
                            187 => [
                                'path' => 'workhours[пн-пт: 09:00-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-85ef-72cd-a4aa-dd2ffa914dbd',
                                    1 => '019928c4-8605-71dd-8494-61d9b745ff8b',
                                    2 => '019928c4-8629-724d-a46c-2608f448dc80',
                                    3 => '019928c4-8654-70d7-89c7-fd7d6db8f9d7',
                                    4 => '019928c4-8679-70b0-a970-3b3f2281bf23',
                                ],
                            ],
                            188 => [
                                'path' => 'workhours[пн-вс: 11:00-21:00]',
                                'segment_times' => [
                                    0 => '019928c4-c8f8-70b1-9a0b-714c78b0c0f4',
                                    1 => '019928c4-c90e-73cf-9b3f-ebe49b591ec4',
                                    2 => '019928c4-c933-7019-a07c-6a908ea64764',
                                    3 => '019928c4-c959-717d-a78d-cf2fac9c58d4',
                                    4 => '019928c4-c97f-738b-8e09-9e1424350dca',
                                    5 => '019929a7-809f-70f3-82bc-8f5ea3ecb359',
                                    6 => '019929a7-80af-73a5-9e27-80cfb5d3542c',
                                ],
                            ],
                            189 => [
                                'path' => 'workhours[пн-вс: 07:00-01:00]',
                                'segment_times' => [
                                    0 => '019928c4-c9b5-73c8-83b5-3da42f0f698d',
                                    1 => '019928c4-c9cb-710d-b467-bdabd53530d5',
                                    2 => '019928c4-c9f1-706d-ae4d-ddad10ee98cb',
                                    3 => '019928c4-ca18-71bd-b95e-862e9c0e8365',
                                    4 => '019928c4-ca3d-732e-b536-ebb8d26e7378',
                                    5 => '019929a7-80c4-7120-8dfb-7398f2b3c6e2',
                                    6 => '019929a7-80d4-73cb-9d5a-94307e1e57d1',
                                ],
                            ],
                            190 => [
                                'path' => 'workhours[пн-вс: 07:30-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-a758-7203-a135-16aa0f1a865e',
                                    1 => '019928c4-a770-730f-a519-5a0bd31b3453',
                                    2 => '019928c4-a79c-738d-b668-ef91261c11a4',
                                    3 => '019928c4-a7c9-7031-92cc-f82fdcf72895',
                                    4 => '019928c4-a7f3-7149-a78c-8f28be15daaa',
                                    5 => '01992978-8763-70fd-84fb-8dfa4100331b',
                                    6 => '01992978-8787-7074-a352-8a30992cf0bc',
                                ],
                            ],
                            191 => [
                                'path' => 'workhours[пн-вс: 08:30-23:30]',
                                'segment_times' => [
                                    0 => '019928c4-cadc-7367-ad62-bb6b1642323e',
                                    1 => '019928c4-caf3-70dc-83c9-d7380b3b5f85',
                                    2 => '019928c4-cb19-7072-a0c2-ea52ac0635fc',
                                    3 => '019928c4-cb3e-73e1-9fec-9db8307f0d84',
                                    4 => '019928c4-cb64-7013-9d9d-d6ebfb393828',
                                    5 => '019929a7-80ed-7009-b154-980d6e146700',
                                    6 => '019929a7-80fc-737b-9a83-f23e018de7cf',
                                ],
                            ],
                            192 => [
                                'path' => 'workhours[пн-вс: 07:30-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-a833-73cd-b107-9310837fcb83',
                                    1 => '019928c4-a84b-704a-be85-86454a1603ce',
                                    2 => '019928c4-a871-7359-b3f3-18c761b036d7',
                                    3 => '019928c4-a898-733a-9685-4a0ed86db1f7',
                                    4 => '019928c4-a8be-71c0-b636-b89a7be89df5',
                                    5 => '01992978-881a-7179-a4e8-603b06e84497',
                                    6 => '01992978-883f-706e-896a-30f2b857326b',
                                ],
                            ],
                            193 => [
                                'path' => 'workhours[пн-вс: 05:00-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-cc03-7119-aa91-c7527f18561d',
                                    1 => '019928c4-cc19-7375-a608-11510c95318a',
                                    2 => '019928c4-cc3e-7068-b05e-cd26a2f9d421',
                                    3 => '019928c4-cc63-716b-bdf9-f583b341a03c',
                                    4 => '019928c4-cc89-72a5-862e-ca095182d19f',
                                    5 => '019929a7-8116-7048-95d5-f149c354255b',
                                    6 => '019929a7-8126-7172-a2c7-63de33cf8f61',
                                ],
                            ],
                            194 => [
                                'path' => 'workhours[пн-вс: 08:00-21:00]',
                                'segment_times' => [
                                    0 => '019928c4-7606-7362-b022-70f11c9e651e',
                                    1 => '019928c4-761b-70ed-a39b-718b6f5c05e4',
                                    2 => '019928c4-7644-7172-bbc2-10162007e68b',
                                    3 => '019928c4-7669-723f-b819-a07151d52df2',
                                    4 => '019928c4-768d-71d4-a851-466f0264c466',
                                    5 => '01992978-6541-726b-88b4-7d2a1e3ae92c',
                                    6 => '01992978-6563-7134-a2ec-c856ab1a6ac0',
                                ],
                            ],
                            195 => [
                                'path' => 'workhours[пн-сб: 08:00-20:00, вс: 08:00-15:00]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-7cd8-72f0-9cdc-5c86d0094a31',
                                    6 => '01992978-7cfd-7319-83d8-441618182de4',
                                ],
                            ],
                            196 => [
                                'path' => 'workhours[пн-пт: 00:00-23:59]',
                                'segment_times' => [
                                    0 => '019928c4-6fe6-71ed-a877-b970189f7312',
                                    1 => '019928c4-7001-7022-9373-ccceb5a640f8',
                                    2 => '019928c4-7024-713d-86c4-df33e8e77687',
                                    3 => '019928c4-7047-70f0-b2fc-697082d2440a',
                                    4 => '019928c4-706a-7306-9517-65b52bd3deda',
                                ],
                            ],
                            197 => [
                                'path' => 'workhours[пн-вс: 07:00-23:59]',
                                'segment_times' => [
                                    0 => '019928c4-cddf-72da-bc85-f58e3997208a',
                                    1 => '019928c4-cdfa-700b-b72b-64d504420212',
                                    2 => '019928c4-ce1e-73f8-8bb7-0de214e01331',
                                    3 => '019928c4-ce43-70e4-add3-bd3ae90b62b5',
                                    4 => '019928c4-ce67-7178-87ae-32137996cac9',
                                    5 => '019929a7-8149-7339-bb36-8c88f8512e56',
                                    6 => '019929a7-8159-71c9-a32e-facfc0b3a57d',
                                ],
                            ],
                            198 => [
                                'path' => 'workhours[пн-вс: 07:00-21:00]',
                                'segment_times' => [
                                    0 => '019928c4-9632-7024-8394-19ece702ed12',
                                    1 => '019928c4-9648-7222-87c1-41468c5696a9',
                                    2 => '019928c4-966d-7174-b358-6e003b8d75e1',
                                    3 => '019928c4-9692-73f7-ab42-5f30d8dc0b19',
                                    4 => '019928c4-96b9-7226-a9e4-d5f0c2e665a3',
                                    5 => '019929a7-7c50-72ea-bbb9-7b6583a21327',
                                    6 => '019929a7-7c61-729c-9246-f498be24c582',
                                ],
                            ],
                            199 => [
                                'path' => 'workhours[пн-пт: 08:00-19:00]',
                                'segment_times' => [
                                    0 => '019928c4-7d4e-7218-83e2-2b586f8c676c',
                                    1 => '019928c4-7d64-7016-8ebb-4c329dd2779d',
                                    2 => '019928c4-7d89-72c8-89f8-72e8c40f6776',
                                    3 => '019928c4-7db3-70e2-ae04-489afb16f503',
                                    4 => '019928c4-7dd8-71d5-b7b8-c22a58f2ef43',
                                ],
                            ],
                            200 => [
                                'path' => 'workhours[пн-вс: 06:00-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-b449-71df-b268-0e94e07b6c33',
                                    1 => '019928c4-b45f-727d-8baa-d08428fc53ee',
                                    2 => '019928c4-b485-73fb-b6c2-5dda87befb8a',
                                    3 => '019928c4-b4ab-7194-ab15-6ae8c3bba891',
                                    4 => '019928c4-b4d1-71bf-ab6f-7df3da23ea67',
                                    5 => '01992978-8dc2-7180-8074-11076fa40780',
                                    6 => '01992978-8de6-7165-a32c-dbb75520dfbe',
                                ],
                            ],
                            201 => [
                                'path' => 'workhours[пн-вс: 06:00-20:00]',
                                'segment_times' => [
                                    0 => '019928c4-6dce-71d4-92b9-706f4b69cd87',
                                    1 => '019928c4-6de3-7209-87d9-ae0bda677ed3',
                                    2 => '019928c4-6e04-733d-ad31-59207f2cff20',
                                    3 => '019928c4-6e28-720e-a311-6be4c292dea7',
                                    4 => '019928c4-6e4a-70a9-984a-dac791554f6d',
                                    5 => '01992978-5d7b-70e6-9b14-b77ba17779b5',
                                    6 => '01992978-5d9d-7122-bc4a-4d95ef07b905',
                                ],
                            ],
                            202 => [
                                'path' => 'workhours[пн-вс: 08:00-00:30]',
                                'segment_times' => [
                                    0 => '019928c4-9fff-7048-8600-f39426604ad7',
                                    1 => '019928c4-a015-701d-a181-ec2879280903',
                                    2 => '019928c4-a040-70fa-bc92-38dd753ee52a',
                                    3 => '019928c4-a065-712c-9b36-667913165755',
                                    4 => '019928c4-a08a-7272-a03d-e76d36121608',
                                    5 => '01992978-817b-7356-8520-e51a1c48a393',
                                    6 => '01992978-819f-727c-9d06-f7d5534d16b4',
                                ],
                            ],
                            203 => [
                                'path' => 'workhours[пн-вс: 09:30-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-d09d-739d-8907-b4ef5ca48f9d',
                                    1 => '019928c4-d0b4-71d8-9964-5ccd87d1c1f6',
                                    2 => '019928c4-d0d9-728b-9d4c-2b889a500556',
                                    3 => '019928c4-d0fe-72cd-a259-61fca5c690f0',
                                    4 => '019928c4-d124-71e3-8fc8-32f1576eba7d',
                                    5 => '019929a7-8187-7337-b72f-687d585def4c',
                                    6 => '019929a7-8197-7167-9149-5cc5bb9b8578',
                                ],
                            ],
                            204 => [
                                'path' => 'workhours[пн-вс: 06:00-21:00]',
                                'segment_times' => [
                                    0 => '019928c4-d15a-707a-a1c5-93ece9aebe5b',
                                    1 => '019928c4-d171-7101-9968-d19035ea96c3',
                                    2 => '019928c4-d197-71ff-8469-e34dabd640fe',
                                    3 => '019928c4-d1bd-702d-98a5-c3593bfb52f3',
                                    4 => '019928c4-d1e3-722b-b5b7-6261ea72f8d8',
                                    5 => '019929a7-81ab-72d5-bb4d-272f426287c5',
                                    6 => '019929a7-81bc-73dc-9c22-185ffc4d156c',
                                ],
                            ],
                            205 => [
                                'path' => 'workhours[пн-пт: 08:00-20:00, сб: 08:00-17:00, вс: 08:00-14:00]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-7cd8-72f0-9cdc-5c86d0094a31',
                                    6 => '01992978-7cfd-7319-83d8-441618182de4',
                                ],
                            ],
                            206 => [
                                'path' => 'workhours[пн-вс: 05:00-23:45]',
                                'segment_times' => [
                                    0 => '019928c4-d279-7277-9dec-341feacce63d',
                                    1 => '019928c4-d28f-7330-8ae4-3d5158d23822',
                                    2 => '019928c4-d2b3-70c6-a3d4-f642d064232f',
                                    3 => '019928c4-d2d9-7248-8139-7cfe7a7932d0',
                                    4 => '019928c4-d2ff-701b-afc8-b1f43c895a4c',
                                    5 => '019929a7-81d6-7037-acf1-3757db446c2d',
                                    6 => '019929a7-81eb-722a-8b9f-e6824a862eb9',
                                ],
                            ],
                            207 => [
                                'path' => 'workhours[пн-вс: 05:00-00:00]',
                                'segment_times' => [
                                    0 => '019928c4-d336-73db-90dd-6d1193d4743c',
                                    1 => '019928c4-d34b-736d-b91a-941433bd665a',
                                    2 => '019928c4-d371-714a-a050-2b40d1ec6297',
                                    3 => '019928c4-d398-716f-bfba-2e96173a7216',
                                    4 => '019928c4-d3be-7348-bbe9-cb7e6d985b1f',
                                    5 => '019929a7-81ff-7343-897e-c6fd635b40a3',
                                    6 => '019929a7-8210-7164-815c-f9b2050d399b',
                                ],
                            ],
                            208 => [
                                'path' => 'workhours[пн-вс: 06:00-23:59]',
                                'segment_times' => [
                                    0 => '019928c4-d3f6-7155-9ce7-bc150b9b36ab',
                                    1 => '019928c4-d40d-701a-bc9c-14d9b59cb12e',
                                    2 => '019928c4-d434-70d8-8d6f-c395a5357292',
                                    3 => '019928c4-d459-7282-8afd-618bcc01e472',
                                    4 => '019928c4-d480-710d-bba3-61fc7848e6bf',
                                    5 => '019929a7-8224-7378-b25f-aa039f5ac7d7',
                                    6 => '019929a7-8234-729c-be99-69129e3bfe85',
                                ],
                            ],
                            209 => [
                                'path' => 'workhours[пн-вс: 08:00-23:30]',
                                'segment_times' => [
                                    0 => '019928c4-d4b7-724b-859c-3b0065076a2d',
                                    1 => '019928c4-d4cd-71f4-8580-9c170063d6a5',
                                    2 => '019928c4-d4f3-70c2-b994-04bde22c27a4',
                                    3 => '019928c4-d519-7223-91d8-e563bca98095',
                                    4 => '019928c4-d53f-7097-9a31-d8ee47ceedc2',
                                    5 => '019929a7-8248-7207-b365-084c09ec4fab',
                                    6 => '019929a7-8258-73bd-8997-a9ac9b1cb861',
                                ],
                            ],
                            210 => [
                                'path' => 'workhours[пн-пт: 10:00-20:00, сб-вс: 10:00-19:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            211 => [
                                'path' => 'workhours[пн-вс: 08:00-01:00]',
                                'segment_times' => [
                                    0 => '019928c4-d5d9-72d8-8f7d-0ec3d58613c0',
                                    1 => '019928c4-d5ef-7323-ab4c-208febceedc7',
                                    2 => '019928c4-d616-70cf-b9e4-6ab0c1e9937c',
                                    3 => '019928c4-d63b-7312-af9e-55253fbeb5c1',
                                    4 => '019928c4-d662-703d-b84d-15187650a60b',
                                    5 => '019929a7-7d6d-72a0-88fe-8923570507cd',
                                    6 => '019929a7-7d7c-7257-ab48-6deed4663dfd',
                                ],
                            ],
                            212 => [
                                'path' => 'workhours[пн-вс: 08:30-22:30]',
                                'segment_times' => [
                                    0 => '019928c4-d699-73a9-a42d-8cc3525c7917',
                                    1 => '019928c4-d6af-71db-991a-176695bb7bcd',
                                    2 => '019928c4-d6d6-71a1-9822-a3fe9912c477',
                                    3 => '019928c4-d6fb-738c-8948-34161d0fa965',
                                    4 => '019928c4-d721-73b5-9c46-8c58afffc75f',
                                    5 => '019929a7-8277-725e-ab67-107cc2d7c681',
                                    6 => '019929a7-8287-724d-9fa7-241d9b4a3c86',
                                ],
                            ],
                            213 => [
                                'path' => 'workhours[пн: 14:00-21:00, вт-пт: 09:00-21:00, сб-вс: 09:00-18:00]',
                                'segment_times' => [
                                    0 => '019928c4-d757-72a1-af8b-3cc797ab4b75',
                                    1 => '019928c4-d76e-71f3-a6b9-f821e817c841',
                                    2 => '019928c4-d794-711b-87c9-d8862d921990',
                                    3 => '019928c4-d7bb-7345-831a-ed21037e8af8',
                                    4 => '019928c4-d7e1-7047-af3f-865b013e0bf6',
                                    5 => '01996daa-4400-7061-bbea-abe585c3cb2d',
                                    6 => '01996daa-4413-7004-ab2a-b069aae07fbe',
                                ],
                            ],
                            214 => [
                                'path' => 'workhours[пн-вс: 06:30-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-d817-71b2-8eeb-8aff51ab890b',
                                    1 => '019928c4-d82d-71a5-8a10-164f27394e68',
                                    2 => '019928c4-d853-71fd-b68e-8445596f839e',
                                    3 => '019928c4-d879-7288-8a30-e9d610aece4e',
                                    4 => '019928c4-d89e-735f-a25b-8060716ac2bd',
                                    5 => '019929a7-82a0-7071-83b0-a67f4ac44e68',
                                    6 => '019929a7-82b0-72df-bfe0-36d78126fa92',
                                ],
                            ],
                            215 => [
                                'path' => 'workhours[пн-пт: 10:00-20:00, сб-вс: 11:00-19:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01992978-7185-7215-88b0-7e4f894d9560',
                                    6 => '01992978-71a9-7080-a3c5-b2171bcf2190',
                                ],
                            ],
                            216 => [
                                'path' => 'workhours[пн-вс: 07:00-02:00]',
                                'segment_times' => [
                                    0 => '019928c4-d936-7102-af9d-6fbe3674d581',
                                    1 => '019928c4-d94c-7356-89e7-01ced7970d2f',
                                    2 => '019928c4-d972-715c-be51-5de84944e541',
                                    3 => '019928c4-d997-73f6-bb34-1af6c5455457',
                                    4 => '019928c4-d9bd-73f0-bf38-6efe0a59523f',
                                    5 => '019929a7-82ca-7316-b691-de99bf97b30d',
                                    6 => '019929a7-82db-7125-bf83-8651a5f0965a',
                                ],
                            ],
                            217 => [
                                'path' => 'workhours[пн-вс: 10:00-19:30]',
                                'segment_times' => [
                                    0 => '019928c4-d9f5-70f9-8eee-853434a0338b',
                                    1 => '019928c4-da0c-7017-ac91-111d4233388d',
                                    2 => '019928c4-da32-7268-ad9b-b970128640cd',
                                    3 => '019928c4-da58-72ca-a569-55db41915890',
                                    4 => '019928c4-da7e-70b7-a6ff-c867b35056b6',
                                    5 => '019929a7-82ef-732d-9685-9197d5d9c098',
                                    6 => '019929a7-82ff-7117-982f-cf36385cfae6',
                                ],
                            ],
                            218 => [
                                'path' => 'workhours[пн-вс: 05:00-23:59]',
                                'segment_times' => [
                                    0 => '019928c4-dab4-70a2-be16-6e89578e1359',
                                    1 => '019928c4-dacb-721e-a52f-fffb50fa1548',
                                    2 => '019928c4-daf1-70aa-a1ab-d99efdb43b8c',
                                    3 => '019928c4-db16-70eb-b5fd-200534430406',
                                    4 => '019928c4-db3d-723e-94b5-4946fd6fc487',
                                    5 => '019929a7-8313-7105-93f3-f8498c9a0726',
                                    6 => '019929a7-8324-7006-9d9a-3848e432b67c',
                                ],
                            ],
                            219 => [
                                'path' => 'workhours[пн-вс: 05:30-23:00]',
                                'segment_times' => [
                                    0 => '019928c4-db74-70cd-b396-5385e33c5790',
                                    1 => '019928c4-db8b-7070-81b1-4e3a83e614f5',
                                    2 => '019928c4-dbb1-706d-acc9-dbb465eb158b',
                                    3 => '019928c4-dbd6-7338-adfe-145d37b94621',
                                    4 => '019928c4-dbfc-70fe-bf07-fb2f694ace32',
                                    5 => '019929a7-8338-72f5-8c07-af03df39c596',
                                    6 => '019929a7-8348-727f-b2e4-c6f54eaa748c',
                                ],
                            ],
                            220 => [
                                'path' => 'workhours[пн-вс: 07:00-23:50]',
                                'segment_times' => [
                                    0 => '019928c4-dc35-71f6-bdf3-d4583b50b71a',
                                    1 => '019928c4-dc4b-720f-b45d-47e51baf13f8',
                                    2 => '019928c4-dc72-7081-bc05-54abaa07ce30',
                                    3 => '019928c4-dc98-71e6-813e-ff455afd9158',
                                    4 => '019928c4-dcbe-72bc-a5ec-c720a8614260',
                                    5 => '019929a7-835c-73e5-8818-11384f6865d9',
                                    6 => '019929a7-836d-731f-bff4-7be7020ac17a',
                                ],
                            ],
                            221 => [
                                'path' => 'workhours[пн-вс: 05:00-23:50]',
                                'segment_times' => [
                                    0 => '019928c4-dcf4-72f7-9def-b83924abac08',
                                    1 => '019928c4-dd0a-7370-a605-6f263b45d8ed',
                                    2 => '019928c4-dd30-7283-bf02-1797d1d8e2c8',
                                    3 => '019928c4-dd56-7340-ab16-19a17bc57e06',
                                    4 => '019928c4-dd7c-70bc-9faa-3b8116b28540',
                                    5 => '019929a7-8381-739c-9951-15d665c6e1f2',
                                    6 => '019929a7-8392-71e0-850e-3169eb646f2a',
                                ],
                            ],
                            222 => [
                                'path' => 'workhours[пн-вс: 08:00-23:50]',
                                'segment_times' => [
                                    0 => '019928c4-ddb4-72ba-be97-2b866a11412d',
                                    1 => '019928c4-ddca-73ed-91b9-01a4aa15c323',
                                    2 => '019928c4-ddef-700c-b8ad-d4c31577435e',
                                    3 => '019928c4-de15-71e6-b8a3-423318c73f30',
                                    4 => '019928c4-de3a-7359-b8c1-81d72ff556f3',
                                    5 => '019929a7-83a6-7231-b26d-ec98dc92e3d6',
                                    6 => '019929a7-83b6-71c2-bd4e-5f6bd4c41d0e',
                                ],
                            ],
                            223 => [
                                'path' => 'workhours[пн-вс: 06:00-23:45]',
                                'segment_times' => [
                                    0 => '019928c4-de72-70d4-bce7-97946ab503d9',
                                    1 => '019928c4-de88-73e1-a272-a67213e80988',
                                    2 => '019928c4-dead-7297-905d-d1ce25862f55',
                                    3 => '019928c4-ded3-7324-a997-41eb3eb6dfee',
                                    4 => '019928c4-def8-73fd-b4f7-a0617533a336',
                                    5 => '019929a7-83cc-739a-add1-eb78e4cf0c2e',
                                    6 => '019929a7-83dc-71ed-99ac-4efbf243fb8b',
                                ],
                            ],
                            224 => [
                                'path' => 'workhours[пн-вс: 09:00-23:50]',
                                'segment_times' => [
                                    0 => '019928c4-df36-7225-9651-d14335ea3e5e',
                                    1 => '019928c4-df4c-70bf-ac58-b9dc54ef46f9',
                                    2 => '019928c4-df73-70c5-88da-ce51d9308cd5',
                                    3 => '019928c4-df99-716d-b2f3-6483a9abf703',
                                    4 => '019928c4-dfbf-704e-9eac-4e8b3bfb6de0',
                                    5 => '019929a7-83f0-710f-a5f4-c0b29f148903',
                                    6 => '019929a7-8401-7021-837c-9eae9a280433',
                                ],
                            ],
                            225 => [
                                'path' => 'workhours[пн-вс: 10:00-05:00]',
                                'segment_times' => [
                                    0 => '019928c4-dff7-72ba-85e9-ff4a13167f39',
                                    1 => '019928c4-e00f-7382-97a1-f59c10a89c23',
                                    2 => '019928c4-e035-717a-92af-c8e1dfdf01e3',
                                    3 => '019928c4-e05b-70ff-8aa4-b8629ce52a5f',
                                    4 => '019928c4-e081-7245-a1ee-1fa646926d8d',
                                    5 => '019929a7-8415-720f-8d3c-adde42568dc7',
                                    6 => '019929a7-8426-71f4-8927-93c60773303f',
                                ],
                            ],
                            226 => [
                                'path' => 'workhours[пн-вс: 08:00-23:55]',
                                'segment_times' => [
                                    0 => '019928c4-e0b7-7360-88d4-c3efd8de4936',
                                    1 => '019928c4-e0ce-72f9-856a-e8359e967b33',
                                    2 => '019928c4-e0f5-7164-a684-c86367af56f0',
                                    3 => '019928c4-e11c-7267-b35c-374320066534',
                                    4 => '019928c4-e142-703d-9d9d-3b145cbbdc50',
                                    5 => '019929a7-843a-722a-aeba-69958b2a8377',
                                    6 => '019929a7-844b-729f-97a8-7fce8a24b30e',
                                ],
                            ],
                            227 => [
                                'path' => 'workhours[пн-сб: 06:00-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-bef1-7320-a683-81517f316619',
                                    1 => '019928c4-bf08-73ab-9ce9-58f144731cc4',
                                    2 => '019928c4-bf2d-734e-a1e2-520433728508',
                                    3 => '019928c4-bf53-72dc-a1d8-e22b3ab38b26',
                                    4 => '019928c4-bf78-7232-97a8-b537d176ac26',
                                    5 => '019929a7-7fe8-7359-8680-92781d2f28b1',
                                ],
                            ],
                            228 => [
                                'path' => 'workhours[пн-вс: 09:00-18:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01992978-8c48-7159-b807-ea164a1041b3',
                                    6 => '01992978-8c6e-71e1-b36d-4c9710fa1db2',
                                ],
                            ],
                            229 => [
                                'path' => 'workhours[пн-вс: 08:00-19:00]',
                                'segment_times' => [
                                    0 => '019928c4-7d4e-7218-83e2-2b586f8c676c',
                                    1 => '019928c4-7d64-7016-8ebb-4c329dd2779d',
                                    2 => '019928c4-7d89-72c8-89f8-72e8c40f6776',
                                    3 => '019928c4-7db3-70e2-ae04-489afb16f503',
                                    4 => '019928c4-7dd8-71d5-b7b8-c22a58f2ef43',
                                    5 => '01992978-6cfd-70c0-8b50-3fe41541d9bf',
                                    6 => '01992978-6d20-722c-8979-3e42147c992f',
                                ],
                            ],
                            230 => [
                                'path' => 'workhours[пн-вс: 09:00-23:59]',
                                'segment_times' => [
                                    0 => '019928c4-e29f-7171-aea7-43cb692285b0',
                                    1 => '019928c4-e2b5-70c7-a9b1-8d1303fbeec8',
                                    2 => '019928c4-e2db-7217-85a6-d172ffd1b260',
                                    3 => '019928c4-e303-701a-8d1a-aa7fe866c313',
                                    4 => '019928c4-e32b-7215-a0c7-99cacda0dfe9',
                                    5 => '019929a7-846f-70bf-907d-aaf23c54af77',
                                    6 => '019929a7-847f-7136-b552-1f2365c5bb04',
                                ],
                            ],
                            231 => [
                                'path' => 'workhours[пн-пт: 08:00-20:00]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                ],
                            ],
                            232 => [
                                'path' => 'workhours[пн-вс: 12:00-23:59]',
                                'segment_times' => [
                                    0 => '019928c4-e3c5-73cb-9382-5f2356016d78',
                                    1 => '019928c4-e3db-7290-ba5f-0e40a0730b04',
                                    2 => '019928c4-e400-739c-9bf2-798d8d33b8bb',
                                    3 => '019928c4-e426-738d-b2cf-4eb0f278e534',
                                    4 => '019928c4-e44c-71bd-bae2-fdccb3d90382',
                                    5 => '019929a7-8497-7289-9c07-770dac6937d8',
                                    6 => '019929a7-84a8-737c-a43a-11702df74f2d',
                                ],
                            ],
                            233 => [
                                'path' => 'workhours[пн-вс: 06:30-23:30]',
                                'segment_times' => [
                                    0 => '019928c4-e484-7245-9fc8-66e84856b289',
                                    1 => '019928c4-e49a-717c-ab15-f8b2d20598e4',
                                    2 => '019928c4-e4c1-7147-a901-e69069a5f175',
                                    3 => '019928c4-e4e7-7132-92d9-a8f88200b9d0',
                                    4 => '019928c4-e50c-708b-b779-0182bd3f5e81',
                                    5 => '019929a7-84bc-737a-9ce5-fe5f4b1ff4ff',
                                    6 => '019929a7-84cd-710a-b51f-07f41ab36b35',
                                ],
                            ],
                            234 => [
                                'path' => 'workhours[пн-вс: 10:00-02:00]',
                                'segment_times' => [
                                    0 => '019928c4-e542-7157-8f26-045db71cf849',
                                    1 => '019928c4-e558-7183-a113-c6aeca09fd57',
                                    2 => '019928c4-e57f-720f-bd06-573bfe0ef960',
                                    3 => '019928c4-e5a5-7005-9bc5-7e6a8e72a3ef',
                                    4 => '019928c4-e5cc-73ff-8614-1844e1f8554d',
                                    5 => '019929a7-7e3c-726c-8402-3b6506f2f5f2',
                                    6 => '019929a7-7e4d-72bd-96d9-2c5a65deb2af',
                                ],
                            ],
                            235 => [
                                'path' => 'workhours[пн-вс: 10:00-01:00]',
                                'segment_times' => [
                                    0 => '019928c4-e602-72d6-92b4-412fb5d475c0',
                                    1 => '019928c4-e618-73d7-a71a-3f535d654b32',
                                    2 => '019928c4-e63e-73e0-8ffe-8ad2a70f92dc',
                                    3 => '019928c4-e663-733e-8473-69541a516d28',
                                    4 => '019928c4-e688-7119-89c5-a8cb0ad1643e',
                                    5 => '019929a7-84e7-70a7-9e9e-c27c91e37c2a',
                                    6 => '019929a7-84f7-703a-9c8e-fff72cacdcc5',
                                ],
                            ],
                            236 => [
                                'path' => 'workhours[пн-пт: 08:00-18:00]',
                                'segment_times' => [
                                    0 => '019928c4-e6bf-71a0-9350-749db302bcbb',
                                    1 => '019928c4-e6d4-7313-b66f-88139b60f09b',
                                    2 => '019928c4-e6fa-72b0-b82e-376aa4aa1c16',
                                    3 => '019928c4-e721-71c1-925a-86bc8a72cd25',
                                    4 => '019928c4-e746-7249-b84b-046bdc5c0ccd',
                                ],
                            ],
                            237 => [
                                'path' => 'workhours[пн-сб: 09:00-21:00, вс: 10:00-19:00]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-6f59-7376-9c25-6ebddc11f385',
                                    5 => '01992978-5e94-7293-b022-fa93bff7f05b',
                                    6 => '01992978-5eb7-7018-ac84-f38f97771c70',
                                ],
                            ],
                            238 => [
                                'path' => 'workhours[пн-вс: 08:30-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-84d0-73ee-8a11-283371f4e77f',
                                    1 => '019928c4-84e6-73b3-b622-333b067a8e36',
                                    2 => '019928c4-850c-7175-88f3-7f6ef606cbe1',
                                    3 => '019928c4-8533-734f-bbb1-36f09b85e6a6',
                                    4 => '019928c4-8559-7170-bdca-322301544876',
                                    5 => '01992978-73ab-735c-82c4-3112a89bd150',
                                    6 => '01992978-73ce-73af-b2d7-61901e7c46eb',
                                ],
                            ],
                            239 => [
                                'path' => 'workhours[пн-вс: 07:00-00:30]',
                                'segment_times' => [
                                    0 => '019928c4-e83f-7374-8311-82fb54f8f9e2',
                                    1 => '019928c4-e855-72bb-8cb4-f617d78b2e46',
                                    2 => '019928c4-e87b-730f-af84-668e43a17a01',
                                    3 => '019928c4-e8a5-71e2-9796-14e30e7e2e95',
                                    4 => '019928c4-e8cb-71bc-a27f-1fbb4b38770f',
                                    5 => '019929a7-851a-7060-943c-d3c86da6f466',
                                    6 => '019929a7-852b-72f7-b0fb-4f05077b3d38',
                                ],
                            ],
                            240 => [
                                'path' => 'workhours[пн-вс: 07:00-23:45]',
                                'segment_times' => [
                                    0 => '019928c4-743b-70b7-8f0b-99a926df31c3',
                                    1 => '019928c4-7450-7339-8b48-dcfa3bc729e4',
                                    2 => '019928c4-7474-7136-8996-4a3e5230f884',
                                    3 => '019928c4-7499-732d-93d2-5aedb5d2ce4a',
                                    4 => '019928c4-74bd-73a2-a095-81096996fa23',
                                    5 => '01992978-6305-7147-89de-41e8c2081191',
                                    6 => '01992978-6328-716f-bb6f-24cf447dda78',
                                ],
                            ],
                            241 => [
                                'path' => 'workhours[пн-вс: 04:30-00:00]',
                                'segment_times' => [
                                    0 => '019928c4-e9c7-733b-a6f2-9585b6653084',
                                    1 => '019928c4-e9dd-707b-a6ba-46951a48d6dd',
                                    2 => '019928c4-ea02-727f-9819-c7078abfc40b',
                                    3 => '019928c4-ea28-70fd-85c1-1dc959752fcf',
                                    4 => '019928c4-ea4e-712a-9de6-a32a672570e6',
                                    5 => '019929a7-8545-714f-b447-b1170a292acc',
                                    6 => '019929a7-8555-70be-aa54-c248db5d0ece',
                                ],
                            ],
                            242 => [
                                'path' => 'workhours[пн-вс: 00:00-23:59]',
                                'segment_times' => [
                                    0 => '019928c4-6fe6-71ed-a877-b970189f7312',
                                    1 => '019928c4-7001-7022-9373-ccceb5a640f8',
                                    2 => '019928c4-7024-713d-86c4-df33e8e77687',
                                    3 => '019928c4-7047-70f0-b2fc-697082d2440a',
                                    4 => '019928c4-706a-7306-9517-65b52bd3deda',
                                    5 => '01992978-5fae-7247-9be9-2922ab14ea96',
                                    6 => '01992978-5fd1-7080-8a57-749dc319904f',
                                ],
                            ],
                            243 => [
                                'path' => 'workhours[пн-вс: 10:00-03:00]',
                                'segment_times' => [
                                    0 => '019928c4-eae6-71f8-88fe-084391118b30',
                                    1 => '019928c4-eafc-73f5-80be-7826e1f1ee2c',
                                    2 => '019928c4-eb22-734c-95c2-94a992adb176',
                                    3 => '019928c4-eb48-7370-9281-6a2eebe1a521',
                                    4 => '019928c4-eb6f-71a6-baa9-6dd9fdb37822',
                                    5 => '019929a7-856f-70ff-b9ef-f5c8a9e91690',
                                    6 => '019929a7-8581-712e-867e-af9abadc0497',
                                ],
                            ],
                            244 => [
                                'path' => 'workhours[пн-чт: 10:00-22:00, пт-сб: 10:00-23:00, вс: 10:00-22:00]',
                                'segment_times' => [
                                    0 => '019928c4-720e-7285-95ac-5aa3efae6163',
                                    1 => '019928c4-7223-7082-9855-1b97f11ada57',
                                    2 => '019928c4-7247-7284-8280-b4da7c5b14c4',
                                    3 => '019928c4-7270-72f3-b8d6-15722b7150a7',
                                    4 => '019928c4-7294-71d1-a5d7-d8da1f2fd0d1',
                                    5 => '01992978-61e7-723b-995d-554c82c5c837',
                                    6 => '01992978-6209-725a-be11-34e33e3072b2',
                                ],
                            ],
                            245 => [
                                'path' => 'workhours[пн-вс: 07:30-20:00]',
                                'segment_times' => [
                                    0 => '019928c4-eba6-72c4-8f08-c2f9aab6ff3a',
                                    1 => '019928c4-ebbe-719e-8946-d853e72860be',
                                    2 => '019928c4-ebe6-73d0-94ca-a10cc6a93ee6',
                                    3 => '019928c4-ec0c-71df-a285-243813b2b157',
                                    4 => '019928c4-ec32-7283-952f-7a85aade2c0d',
                                    5 => '019929a7-859a-733e-b9d6-66e188ad7cb1',
                                    6 => '019929a7-85ab-7160-9b81-8eb32b776671',
                                ],
                            ],
                            246 => [
                                'path' => 'workhours[пн-вс: 08:00-02:00]',
                                'segment_times' => [
                                    0 => '019928c4-ec69-73e1-88a5-a1c5bb2488d3',
                                    1 => '019928c4-ec7f-730c-a2e0-fcfab08ae6c6',
                                    2 => '019928c4-eca6-7239-bf1b-146ddcb0a2d6',
                                    3 => '019928c4-eccd-73ef-8560-c0794756a5e6',
                                    4 => '019928c4-ecf2-706b-9dcf-08c00495581b',
                                    5 => '019929a7-85bf-7339-b3e8-3b255badc166',
                                    6 => '019929a7-85d0-7315-b4ec-b87b7cb17b58',
                                ],
                            ],
                            247 => [
                                'path' => 'workhours[пн-вс: 07:30-21:00]',
                                'segment_times' => [
                                    0 => '019928c4-ed29-73f7-97ab-d0dd47c01e27',
                                    1 => '019928c4-ed40-710b-961f-f23d251bbce1',
                                    2 => '019928c4-ed65-702f-84b3-ecf09d9a9317',
                                    3 => '019928c4-ed8a-7129-8ebc-17f7f8ca98ea',
                                    4 => '019928c4-edb0-7202-8290-0a76658932e2',
                                    5 => '019929a7-85e5-7152-ba1a-cb8296708ec5',
                                    6 => '019929a7-85f5-71e1-a031-3539483d2c43',
                                ],
                            ],
                            248 => [
                                'path' => 'workhours[пн-сб: 10:00-21:00, вс: 10:00-20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-6f38-73ac-a93b-7b2f8e14cc4e',
                                    6 => '01992978-6f5e-7364-9c20-45e9c52da7db',
                                ],
                            ],
                            249 => [
                                'path' => 'workhours[пн-вс: 05:30-01:00]',
                                'segment_times' => [
                                    0 => '019928c4-ee49-7181-afcf-631f45520386',
                                    1 => '019928c4-ee60-7067-ad40-08bda4fa37b9',
                                    2 => '019928c4-ee84-71f9-bef7-d42e3c23f263',
                                    3 => '019928c4-eeab-7310-b64f-2b06c5b3934a',
                                    4 => '019928c4-eed0-72b8-ab91-9a0da521537c',
                                    5 => '019929a7-860e-7217-b420-ea98a22aca8e',
                                    6 => '019929a7-861e-70de-9468-ab471c92b89a',
                                ],
                            ],
                            250 => [
                                'path' => 'workhours[пн-вс: 09:00-22:30]',
                                'segment_times' => [
                                    0 => '019928c4-ef06-7196-8611-43904e6dac08',
                                    1 => '019928c4-ef1c-7016-a1d0-968360ec6d21',
                                    2 => '019928c4-ef42-739b-9a1e-e8a84af5ebac',
                                    3 => '019928c4-ef67-7195-b2e3-7d5ba1d3684e',
                                    4 => '019928c4-ef8d-71e9-a60b-aee0db8aea34',
                                    5 => '019929a7-8633-70ba-9775-2af82ae311a4',
                                    6 => '019929a7-8644-71ba-a298-184b94b55b38',
                                ],
                            ],
                            251 => [
                                'path' => 'workhours[В режиме работы организации]',
                                'segment_times' => [
                                    0 => '019929a7-794c-7204-9a22-0b27437cd12c',
                                    1 => '019929a7-795d-7195-aa47-7db445775741',
                                    2 => '019929a7-796e-73ef-ad48-b3fb1ed88d49',
                                    3 => '019929a7-797f-73f7-99ce-aa1881c5eefb',
                                    4 => '019929a7-7991-7298-87c1-672d0bcf1ecb',
                                    5 => '019929a7-79a2-71fd-ad09-1b4d0e12d4cb',
                                    6 => '019929a7-79b3-71c7-b99d-41431d20738c',
                                ],
                            ],
                            252 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 19:00; сб.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            253 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            254 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 18:00; сб.: c 09:00 по 14:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01997110-91ef-7279-8e1f-f124cf2f90f2',
                                ],
                            ],
                            255 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 19:00; сб.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '01996db6-5766-729d-a388-de3a87f0ee2b',
                                ],
                            ],
                            256 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01996db6-5766-729d-a388-de3a87f0ee2b',
                                ],
                            ],
                            257 => [
                                'path' => 'workhours[пн.-чт.: c 09:00 по 18:00; пт.: c 09:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-b111-703a-82ac-adc58e0e3da7',
                                ],
                            ],
                            258 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                ],
                            ],
                            259 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 18:00; сб.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-8aeb-73ec-9a20-df8aabe33505',
                                    1 => '019928c4-8b02-7387-a2e7-dd79c92b8a97',
                                    2 => '019928c4-8b27-700e-be9a-94d262800929',
                                    3 => '019928c4-8b4d-73b1-a051-74eb78ef5d84',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    5 => '01996db6-5766-729d-a388-de3a87f0ee2b',
                                ],
                            ],
                            260 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            261 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 18:00; сб.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01996db6-5766-729d-a388-de3a87f0ee2b',
                                ],
                            ],
                            262 => [
                                'path' => 'workhours[вт.: c 14:00 по 18:00; ср.: c 09:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-f502-7239-9d1d-a32b68b5fdfd',
                                    1 => '019928c4-9975-7081-9d92-815649ca0903',
                                ],
                            ],
                            263 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 20:00; сб.-вс.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                    6 => '01996daa-19af-71da-a394-c566db89be57',
                                ],
                            ],
                            264 => [
                                'path' => 'workhours[пн.-вс.: c 10:00 по 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-720e-7285-95ac-5aa3efae6163',
                                    1 => '019928c4-7223-7082-9855-1b97f11ada57',
                                    2 => '019928c4-7247-7284-8280-b4da7c5b14c4',
                                    3 => '019928c4-7270-72f3-b8d6-15722b7150a7',
                                    4 => '019928c4-7294-71d1-a5d7-d8da1f2fd0d1',
                                    5 => '01992978-61e7-723b-995d-554c82c5c837',
                                    6 => '01992978-6209-725a-be11-34e33e3072b2',
                                ],
                            ],
                            265 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 20:00; сб.: c 10:00 по 17:00; вс.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                    6 => '01997110-9246-73fb-99cd-c273e49be15b',
                                ],
                            ],
                            266 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 20:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                ],
                            ],
                            267 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 20:00; сб.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            268 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-b089-7350-85b3-600827279934',
                                    1 => '019928c4-b0a0-70a9-bb63-25f9203aa82c',
                                    2 => '019928c4-b0c5-73f5-943e-960433cd26ff',
                                    3 => '019928c4-b0eb-7146-80e3-d1242eb86e86',
                                    4 => '019928c4-b111-703a-82ac-adc58e0e3da7',
                                ],
                            ],
                            269 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-8aeb-73ec-9a20-df8aabe33505',
                                    1 => '019928c4-8b02-7387-a2e7-dd79c92b8a97',
                                    2 => '019928c4-8b27-700e-be9a-94d262800929',
                                    3 => '019928c4-8b4d-73b1-a051-74eb78ef5d84',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            270 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 18:00; сб.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            271 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                ],
                            ],
                            272 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 09:00 по 16:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01996daa-7454-73d9-97a2-41c8e7497124',
                                ],
                            ],
                            273 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 10:00 по 16:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01996daa-78f9-706e-aeff-0cd125fac31d',
                                ],
                            ],
                            274 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 09:00 по 14:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01997110-91ef-7279-8e1f-f124cf2f90f2',
                                ],
                            ],
                            275 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 20:00; сб.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01996db6-5766-729d-a388-de3a87f0ee2b',
                                ],
                            ],
                            276 => [
                                'path' => 'workhours[вт.-сб.: c 10:00 по 19:00]',
                                'segment_times' => [
                                    0 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    1 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    2 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    3 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    4 => '01992978-84a0-7362-9c2d-de14bd123bd4',
                                ],
                            ],
                            277 => [
                                'path' => 'workhours[пн.-пт.: c 11:00 по 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-fb40-7283-aa87-80ff41fd7bc2',
                                    1 => '019928c4-fb57-73df-8490-bbd90a244cb8',
                                    2 => '019928c4-fb7e-72bf-b056-807bec2081bf',
                                    3 => '019928c4-fba4-7212-bd4a-bd6c810230e1',
                                    4 => '019928c4-fbcb-72ed-a5f6-42240aed248a',
                                ],
                            ],
                            278 => [
                                'path' => 'workhours[пн.-пт.: c 11:00 по 20:00; сб.: c 11:00 по 16:00]',
                                'segment_times' => [
                                    0 => '019928c4-fb40-7283-aa87-80ff41fd7bc2',
                                    1 => '019928c4-fb57-73df-8490-bbd90a244cb8',
                                    2 => '019928c4-fb7e-72bf-b056-807bec2081bf',
                                    3 => '019928c4-fba4-7212-bd4a-bd6c810230e1',
                                    4 => '019928c4-fbcb-72ed-a5f6-42240aed248a',
                                    5 => '01996db6-4ee2-7121-8d76-f33037acf088',
                                ],
                            ],
                            279 => [
                                'path' => 'workhours[пн.-вс.: c 10:00 по 21:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-6f38-73ac-a93b-7b2f8e14cc4e',
                                    6 => '01992978-6f5e-7364-9c20-45e9c52da7db',
                                ],
                            ],
                            280 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 19:00; сб.: c 10:00 по 16:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '01996daa-78f9-706e-aeff-0cd125fac31d',
                                ],
                            ],
                            281 => [
                                'path' => 'workhours[пн.-вс.: c 09:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01992978-8c48-7159-b807-ea164a1041b3',
                                    6 => '01992978-8c6e-71e1-b36d-4c9710fa1db2',
                                ],
                            ],
                            282 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.-вс.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01996db6-5766-729d-a388-de3a87f0ee2b',
                                    6 => '01997110-9246-73fb-99cd-c273e49be15b',
                                ],
                            ],
                            283 => [
                                'path' => 'workhours[пн.: c 09:00 по 18:00; вт.: c 09:00 по 17:00; ср.: c 09:00 по 18:00; чт.: c 09:00 по 17:00; пт.: c 09:00 по 16:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-b0a0-70a9-bb63-25f9203aa82c',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-b0eb-7146-80e3-d1242eb86e86',
                                    4 => '019928c5-1e07-734a-bddb-262d25a2e756',
                                ],
                            ],
                            284 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 10:00 по 17:00; вс.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                    6 => '01997110-9246-73fb-99cd-c273e49be15b',
                                ],
                            ],
                            285 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 20:00; сб.-вс.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                    6 => '01996daa-19af-71da-a394-c566db89be57',
                                ],
                            ],
                            286 => [
                                'path' => 'workhours[вт.-сб.: c 10:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-8b02-7387-a2e7-dd79c92b8a97',
                                    1 => '019928c4-8b27-700e-be9a-94d262800929',
                                    2 => '019928c4-8b4d-73b1-a051-74eb78ef5d84',
                                    3 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    4 => '01992978-88c2-7050-b7db-dcc3cb8736f2',
                                ],
                            ],
                            287 => [
                                'path' => 'workhours[пн.-пт.: c 09:30 по 20:00; сб.: c 09:30 по 16:00]',
                                'segment_times' => [
                                    0 => '019928c4-ff73-7024-88cb-9d328d614ade',
                                    1 => '019928c4-ff89-730e-b6b9-b9fd81b1eaba',
                                    2 => '019928c4-ffb0-71bf-820d-48c9bf6e8b2e',
                                    3 => '019928c4-ffd6-7022-8919-c101a17e1329',
                                    4 => '019928c4-fffc-721a-8355-bc8355a240e4',
                                    5 => '01996daa-7b59-70d0-bf0b-1f3848fb3cc9',
                                ],
                            ],
                            288 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 09:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01997110-92f6-727b-b1bc-e6560a709b79',
                                ],
                            ],
                            289 => [
                                'path' => 'workhours[пн.-вс.: c 09:00 по 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01992978-6423-7237-ad9b-335e2ffca309',
                                    6 => '01992978-6447-7012-94fe-f46ae7527eaa',
                                ],
                            ],
                            290 => [
                                'path' => 'workhours[пн.-пт.: c 08:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-e6bf-71a0-9350-749db302bcbb',
                                    1 => '019928c4-e6d4-7313-b66f-88139b60f09b',
                                    2 => '019928c4-e6fa-72b0-b82e-376aa4aa1c16',
                                    3 => '019928c4-e721-71c1-925a-86bc8a72cd25',
                                    4 => '019928c4-e746-7249-b84b-046bdc5c0ccd',
                                ],
                            ],
                            291 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 20:00; сб.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '01996db6-5766-729d-a388-de3a87f0ee2b',
                                ],
                            ],
                            292 => [
                                'path' => 'workhours[пн.-вс.: c 07:00 по 00:00]',
                                'segment_times' => [
                                    0 => '019928c4-ac5c-7366-9a5d-114f7c7b407e',
                                    1 => '019928c4-ac72-71d7-80d9-b02377caba32',
                                    2 => '019928c4-ac98-7231-a206-c7fe8aa43b45',
                                    3 => '019928c4-acbd-7013-96ba-788c1f013c9c',
                                    4 => '019928c4-ace3-707a-a796-6b48f6fd7c04',
                                    5 => '01992978-8b89-7152-997c-ee5ec42210dc',
                                    6 => '01992978-8bb0-7118-954c-d97b692e96aa',
                                ],
                            ],
                            293 => [
                                'path' => 'workhours[пн.-сб.: c 09:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01992978-8c48-7159-b807-ea164a1041b3',
                                ],
                            ],
                            294 => [
                                'path' => 'workhours[пн.-сб.: c 09:00 по 19:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01992978-801b-70d3-8c48-e2408cf570c6',
                                ],
                            ],
                            295 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 20:00; сб.: c 09:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-7323-72e0-9665-a655aa4016b1',
                                    1 => '019928c4-733a-72b9-a92b-900a6b92f9cb',
                                    2 => '019928c4-7364-7046-9841-a7b8de3d06fa',
                                    3 => '019928c4-7387-7337-aece-7967309450ba',
                                    4 => '019928c4-73ab-7141-838f-5d73666c8800',
                                    5 => '01997110-92f6-727b-b1bc-e6560a709b79',
                                ],
                            ],
                            296 => [
                                'path' => 'workhours[пн.-пт.: c 08:00 по 20:00; сб.-вс.: c 09:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-94ac-7240-8f10-fa4c0406259b',
                                    1 => '019928c4-94c2-72a4-8585-ece090c167af',
                                    2 => '019928c4-94e8-703a-8a72-2ae33b05934f',
                                    3 => '019928c4-950f-70ba-81fb-f4d66c853033',
                                    4 => '019928c4-9533-71e3-a56b-cdf05ee69c93',
                                    5 => '01992978-8c48-7159-b807-ea164a1041b3',
                                    6 => '01992978-8c6e-71e1-b36d-4c9710fa1db2',
                                ],
                            ],
                            297 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 21:00; сб.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            298 => [
                                'path' => 'workhours[пн.-пт.: c 08:30 по 17:30]',
                                'segment_times' => [
                                    0 => '019928c4-a186-717a-90c7-49d70884f5e3',
                                    1 => '019928c4-a19c-70b6-a686-205d4563b362',
                                    2 => '019928c4-a1c1-7226-88fe-8bf0bc66492d',
                                    3 => '019928c4-a1e7-7117-8999-fdf7e559221a',
                                    4 => '019928c4-a20d-700d-93b5-810f3fa11606',
                                ],
                            ],
                            299 => [
                                'path' => 'workhours[пн.-вс.: c 10:00 по 19:00]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '01992978-84a0-7362-9c2d-de14bd123bd4',
                                    6 => '01992978-84c4-71ff-aa6c-3a0e863f63d4',
                                ],
                            ],
                            300 => [
                                'path' => 'workhours[пн.-чт.: c 09:00 по 21:00; пт.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-93bc-72f4-bd74-880708a7ef7d',
                                ],
                            ],
                            301 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 18:00; сб.: c 09:00 по 15:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01997110-92f6-727b-b1bc-e6560a709b79',
                                ],
                            ],
                            302 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 09:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '019929a7-7ee2-7035-8c95-882fb5087d63',
                                ],
                            ],
                            303 => [
                                'path' => 'workhours[пн.-пт.: c 08:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-93f2-700a-98a9-6e91f011af62',
                                    1 => '019928c4-9408-711c-90e8-9b5ab02ae80b',
                                    2 => '019928c4-942c-7094-9c40-11c4e534d6e9',
                                    3 => '019928c4-9450-72bf-aff4-a124d3206a10',
                                    4 => '019928c4-9476-7134-a21e-c46c0704bc8f',
                                ],
                            ],
                            304 => [
                                'path' => 'workhours[пн.-пт.: c 09:30 по 20:00]',
                                'segment_times' => [
                                    0 => '019928c4-ff73-7024-88cb-9d328d614ade',
                                    1 => '019928c4-ff89-730e-b6b9-b9fd81b1eaba',
                                    2 => '019928c4-ffb0-71bf-820d-48c9bf6e8b2e',
                                    3 => '019928c4-ffd6-7022-8919-c101a17e1329',
                                    4 => '019928c4-fffc-721a-8355-bc8355a240e4',
                                ],
                            ],
                            305 => [
                                'path' => 'workhours[пн.-вс.: c 08:00 по 22:00]',
                                'segment_times' => [
                                    0 => '019928c4-6cb7-7175-ace8-9c0829471d28',
                                    1 => '019928c4-6cce-73ad-9332-6b9d43c8afac',
                                    2 => '019928c4-6cf9-71b2-b77c-8135fac3b68d',
                                    3 => '019928c4-6d1d-719f-ae22-e5caceacaa2b',
                                    4 => '019928c4-6d42-70d8-a1c5-52c023462f65',
                                    5 => '01992978-5c61-7373-990b-a9523fce02fc',
                                    6 => '01992978-5c85-73f9-9ca1-4c59fa626cac',
                                ],
                            ],
                            306 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 09:00 по 16:00; вс.: c 09:00 по 14:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01996daa-7454-73d9-97a2-41c8e7497124',
                                    6 => '01997110-937d-7381-aeba-ad4f3cb6704c',
                                ],
                            ],
                            307 => [
                                'path' => 'workhours[пн.-ср.: c 09:00 по 19:00; чт.: c 10:00 по 19:00; пт.: c 09:00 по 19:00; сб.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            308 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 18:00; сб.: c 09:00 по 16:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01996daa-7454-73d9-97a2-41c8e7497124',
                                ],
                            ],
                            309 => [
                                'path' => 'workhours[пн.-пт.: c 11:00 по 19:00]',
                                'segment_times' => [
                                    0 => '019928c5-0846-71e4-b649-0278509f60fa',
                                    1 => '019928c5-085c-713f-af3c-6f8800f7e75a',
                                    2 => '019928c5-0881-713e-8971-1a424ad5d730',
                                    3 => '019928c5-08a6-71a3-9c72-1ff75b620f34',
                                    4 => '019928c5-08cb-70f4-9e02-dbe57a9abc82',
                                ],
                            ],
                            310 => [
                                'path' => 'workhours[вт.-сб.: c 10:00 по 19:00; вс.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    1 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    2 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    3 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    4 => '01992978-84a0-7362-9c2d-de14bd123bd4',
                                    5 => '01997110-9246-73fb-99cd-c273e49be15b',
                                ],
                            ],
                            311 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 21:00; сб.-вс.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-6f59-7376-9c25-6ebddc11f385',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                    6 => '01996daa-19af-71da-a394-c566db89be57',
                                ],
                            ],
                            312 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 20:00; сб.: c 10:00 по 17:00; вс.: c 10:00 по 15:00]',
                                'segment_times' => [
                                    0 => '0197a77f-ad04-70fd-915c-43ac54f0b016',
                                    1 => '0197a77f-d5b0-73a5-a5cc-36c0ac09ff17',
                                    2 => '0197a780-05da-7116-981a-384d64382282',
                                    3 => '0197a780-359b-72c4-9a4f-5d3a22482bfd',
                                    4 => '0197a780-8757-7366-a5c0-0bcf052d4d8e',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                    6 => '01997110-9246-73fb-99cd-c273e49be15b',
                                ],
                            ],
                            313 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.-вс.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                    6 => '01996daa-19af-71da-a394-c566db89be57',
                                ],
                            ],
                            314 => [
                                'path' => 'workhours[пн.-пт.: c 08:00 по 19:00; сб.: c 09:00 по 14:00]',
                                'segment_times' => [
                                    0 => '019928c4-7d4e-7218-83e2-2b586f8c676c',
                                    1 => '019928c4-7d64-7016-8ebb-4c329dd2779d',
                                    2 => '019928c4-7d89-72c8-89f8-72e8c40f6776',
                                    3 => '019928c4-7db3-70e2-ae04-489afb16f503',
                                    4 => '019928c4-7dd8-71d5-b7b8-c22a58f2ef43',
                                    5 => '01997110-91ef-7279-8e1f-f124cf2f90f2',
                                ],
                            ],
                            315 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 19:00; сб.: c 10:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-8bf8-7064-a0e6-6a9859b8b201',
                                    1 => '019928c4-8c0f-735f-bdf4-aeb0b8e81570',
                                    2 => '019928c4-8c36-7381-9ec8-1408e68ac6f5',
                                    3 => '019928c4-8c5b-70a1-86b2-6b1d446619bd',
                                    4 => '019928c4-8c82-724e-aae6-4aede0821e61',
                                    5 => '01992978-88c2-7050-b7db-dcc3cb8736f2',
                                ],
                            ],
                            316 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 18:00; сб.: c 10:00 по 16:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01996daa-78f9-706e-aeff-0cd125fac31d',
                                ],
                            ],
                            317 => [
                                'path' => 'workhours[пн.-пт.: c 10:00 по 21:00; сб.: c 10:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c4-7f25-7042-aa6c-82fb92a4b691',
                                    1 => '019928c4-7f3a-713f-b795-f1f6dd97a768',
                                    2 => '019928c4-7f5e-7373-8e13-446f39051d3b',
                                    3 => '019928c4-7f8d-720e-b991-ddc8f08df1b0',
                                    4 => '019928c4-7fb6-7092-815a-e20b091cfbce',
                                    5 => '01992978-88c2-7050-b7db-dcc3cb8736f2',
                                ],
                            ],
                            318 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 21:00; сб.: c 10:00 по 17:00]',
                                'segment_times' => [
                                    0 => '019928c4-6edb-73b1-ab10-fc7b37f36f79',
                                    1 => '019928c4-6ef0-729f-beaa-3e3a384e4b56',
                                    2 => '019928c4-6f13-73a4-90f0-40f375aae532',
                                    3 => '019928c4-6f36-70ca-944a-d44ec9f0a3fa',
                                    4 => '019928c4-6f59-7376-9c25-6ebddc11f385',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            319 => [
                                'path' => 'workhours[пн.-пт.: c 09:00 по 18:00; сб.: c 10:00 по 14:00]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                    5 => '01996db6-5072-7378-a49b-662eccb0548f',
                                ],
                            ],
                            320 => [
                                'path' => 'workhours[пн.-пт.: c 06:00 по 18:00]',
                                'segment_times' => [
                                    0 => '019928c5-0cd0-7183-a81f-e887b6e86ad3',
                                    1 => '019928c5-0ce6-70a6-9322-4ca806b83d0c',
                                    2 => '019928c5-0d0c-7069-bf42-c3b709f6d009',
                                    3 => '019928c5-0d32-725f-9b18-1858fa508b35',
                                    4 => '019928c5-0d5a-701a-a0c9-30c509826d55',
                                ],
                            ],
                        ],
                    ],
                    'created_at' => '2025-09-07T15:46:06.000000Z',
                    'updated_at' => '2025-09-22T15:36:11.000000Z',
                ],
                1 => [
                    'id' => '0198649b-712f-710d-bbf0-2373ca6c7659',
                    'name' => 'Branch',
                    'type' => 2,
                    'request' => [
                        'link' => 'https://test-login.intranet/ms-api/v2/branch',
                    ],
                    'mapping' => [
                        'fields' => [
                            0 => [
                                'path' => 'metro[Первомайская]',
                                'attribute_values' => [
                                    0 => '0197a13d-cfff-7062-8ae7-d54103c822da',
                                ],
                            ],
                            1 => [
                                'path' => 'attribute.attribute.privateBanking[true]',
                                'attribute_values' => [
                                    0 => '01978ca4-c31c-712e-8f84-e1c8e6181a9b',
                                    1 => '0197ac35-404c-7299-87a5-7125ecdd0cce',
                                ],
                            ],
                            2 => [
                                'path' => 'attribute.attribute.business[true]',
                                'attribute_values' => [
                                    0 => '01978ca4-e9a1-7385-9b66-c284dc009eda',
                                    1 => '0197ac35-7e83-7240-9903-d0df77cd3cb0',
                                ],
                            ],
                            4 => [
                                'path' => 'attribute.attribute.depositary[true]',
                                'attribute_values' => [
                                    0 => '01978ca5-2bb9-71ee-b83f-980e9a507a8f',
                                    1 => '0197ac31-471a-726d-8f81-6d2dbea60873',
                                    2 => '0197ac31-99a2-7299-978e-f43656a611db',
                                ],
                            ],
                            6 => [
                                'path' => 'metro[Pervomayskaya]',
                                'attribute_values' => [
                                    0 => '0197a13d-cfff-7062-8ae7-d54103c822da',
                                ],
                            ],
                            11 => [
                                'path' => 'metro[Проспект Большевиков]',
                                'attribute_values' => [
                                    0 => '0197a13e-5813-73af-9e6a-05ad0fff54e1',
                                ],
                            ],
                            12 => [
                                'path' => 'metro[Prospekt Bolshevikov]',
                                'attribute_values' => [
                                    0 => '0197a13e-5813-73af-9e6a-05ad0fff54e1',
                                ],
                            ],
                            13 => [
                                'path' => 'metro[Парк Культуры]',
                                'attribute_values' => [
                                    0 => '0197a13e-a2e5-7377-9e6b-11c844a20a24',
                                ],
                            ],
                            15 => [
                                'path' => 'attribute.attribute.corporate[true]',
                                'attribute_values' => [
                                    0 => '01978ca5-0bb5-73b7-8b0a-27cfebccd9fe',
                                    1 => '0197ac35-404c-7299-87a5-7125ecdd0cce',
                                ],
                            ],
                            16 => [
                                'path' => 'metro[Park Kultury]',
                                'attribute_values' => [
                                    0 => '0197a13e-a2e5-7377-9e6b-11c844a20a24',
                                ],
                            ],
                            22 => [
                                'path' => 'metro[Moskovskaya]',
                                'attribute_values' => [
                                    0 => '0197a13f-3ddf-7213-9c06-86a079a3a702',
                                ],
                            ],
                            31 => [
                                'path' => 'metro[Площадь Ленина]',
                                'attribute_values' => [
                                    0 => '0197a13f-8d3b-7383-a1a1-ff30c12c43b3',
                                ],
                            ],
                            33 => [
                                'path' => 'metro[Ploshad\' Lenina]',
                                'attribute_values' => [
                                    0 => '0197a13f-8d3b-7383-a1a1-ff30c12c43b3',
                                ],
                            ],
                            35 => [
                                'path' => 'metro[Динамо]',
                                'attribute_values' => [
                                    0 => '0197a13f-c8fb-7079-adbd-63d0b9a6a04a',
                                ],
                            ],
                            37 => [
                                'path' => 'metro[Dynamo]',
                                'attribute_values' => [
                                    0 => '0197a13f-c8fb-7079-adbd-63d0b9a6a04a',
                                ],
                            ],
                            43 => [
                                'path' => 'metro[Алексеевская]',
                                'attribute_values' => [
                                    0 => '0197a140-070c-725d-b900-d949dc058600',
                                ],
                            ],
                            44 => [
                                'path' => 'metro[Alekseevskaya]',
                                'attribute_values' => [
                                    0 => '0197a140-070c-725d-b900-d949dc058600',
                                ],
                            ],
                            45 => [
                                'path' => 'metro[Алтуфьево]',
                                'attribute_values' => [
                                    0 => '0197a140-3a66-722a-8f5c-20a18b123226',
                                ],
                            ],
                            46 => [
                                'path' => 'metro[Altufyevo]',
                                'attribute_values' => [
                                    0 => '0197a140-3a66-722a-8f5c-20a18b123226',
                                ],
                            ],
                            47 => [
                                'path' => 'metro[Аэропорт, Динамо]',
                                'attribute_values' => [
                                    0 => '0197a13f-c8fb-7079-adbd-63d0b9a6a04a',
                                    1 => '0197a140-7c27-708e-a882-c7dbba34f579',
                                ],
                            ],
                            48 => [
                                'path' => 'metro[Aeroport, Dinamo]',
                                'attribute_values' => [
                                    0 => '0197a13f-c8fb-7079-adbd-63d0b9a6a04a',
                                    1 => '0197a140-7c27-708e-a882-c7dbba34f579',
                                ],
                            ],
                            49 => [
                                'path' => 'metro[Белорусская]',
                                'attribute_values' => [
                                    0 => '0197a140-d2b9-7051-afdd-f076fc6e72a4',
                                ],
                            ],
                            50 => [
                                'path' => 'metro[Belorusskaya]',
                                'attribute_values' => [
                                    0 => '0197a140-d2b9-7051-afdd-f076fc6e72a4',
                                ],
                            ],
                            51 => [
                                'path' => 'metro[Улица 1905 года]',
                                'attribute_values' => [
                                    0 => '0197a141-0856-72c3-b3bc-70572cedd844',
                                ],
                            ],
                            52 => [
                                'path' => 'metro[Ulitsa 1905 goda]',
                                'attribute_values' => [
                                    0 => '0197a141-0856-72c3-b3bc-70572cedd844',
                                ],
                            ],
                            53 => [
                                'path' => 'metro[Полянка]',
                                'attribute_values' => [
                                    0 => '0197a141-378c-7064-bd82-01ef3ba34785',
                                ],
                            ],
                            54 => [
                                'path' => 'metro[Polyanka]',
                                'attribute_values' => [
                                    0 => '0197a141-378c-7064-bd82-01ef3ba34785',
                                ],
                            ],
                            55 => [
                                'path' => 'metro[Киевская]',
                                'attribute_values' => [
                                    0 => '0197a141-61b8-7283-90b4-f36c87544b96',
                                ],
                            ],
                            56 => [
                                'path' => 'metro[Kievskaya]',
                                'attribute_values' => [
                                    0 => '0197a141-61b8-7283-90b4-f36c87544b96',
                                ],
                            ],
                            57 => [
                                'path' => 'metro[Университет]',
                                'attribute_values' => [
                                    0 => '0197a141-919a-734e-9c60-c80fcb3beecf',
                                ],
                            ],
                            58 => [
                                'path' => 'metro[Universitet]',
                                'attribute_values' => [
                                    0 => '0197a141-919a-734e-9c60-c80fcb3beecf',
                                ],
                            ],
                            59 => [
                                'path' => 'metro[Чистые пруды]',
                                'attribute_values' => [
                                    0 => '0197a141-cc79-72b9-87bb-583fa16e7797',
                                ],
                            ],
                            60 => [
                                'path' => 'metro[Chistye prudy]',
                                'attribute_values' => [
                                    0 => '0197a141-cc79-72b9-87bb-583fa16e7797',
                                ],
                            ],
                            63 => [
                                'path' => 'metro[Новослободская]',
                                'attribute_values' => [
                                    0 => '0197a142-0b17-717f-987f-f940841079db',
                                ],
                            ],
                            64 => [
                                'path' => 'metro[Novoslobodskaya]',
                                'attribute_values' => [
                                    0 => '0197a142-0b17-717f-987f-f940841079db',
                                ],
                            ],
                            65 => [
                                'path' => 'metro[Проспект Вернадского]',
                                'attribute_values' => [
                                    0 => '0197a142-4743-7080-a7ee-99d7a284e326',
                                ],
                            ],
                            66 => [
                                'path' => 'metro[Prospekt Vernadskogo]',
                                'attribute_values' => [
                                    0 => '0197a142-4743-7080-a7ee-99d7a284e326',
                                ],
                            ],
                            67 => [
                                'path' => 'metro[Проспект Мира]',
                                'attribute_values' => [
                                    0 => '0197a142-8b75-720b-a9a1-9e93c8950260',
                                ],
                            ],
                            68 => [
                                'path' => 'metro[Prospekt Mira]',
                                'attribute_values' => [
                                    0 => '0197a142-8b75-720b-a9a1-9e93c8950260',
                                ],
                            ],
                            69 => [
                                'path' => 'metro[Новокузнецкая]',
                                'attribute_values' => [
                                    0 => '0197a142-b8b2-71e6-9e16-08d6a84cc6bb',
                                ],
                            ],
                            70 => [
                                'path' => 'metro[Novokuznetckaya]',
                                'attribute_values' => [
                                    0 => '0197a142-b8b2-71e6-9e16-08d6a84cc6bb',
                                ],
                            ],
                            71 => [
                                'path' => 'metro[Римская]',
                                'attribute_values' => [
                                    0 => '0197a142-e0ec-7266-931e-335515390cdd',
                                ],
                            ],
                            72 => [
                                'path' => 'metro[Rimskaya]',
                                'attribute_values' => [
                                    0 => '0197a142-e0ec-7266-931e-335515390cdd',
                                ],
                            ],
                            73 => [
                                'path' => 'metro[Марксистская]',
                                'attribute_values' => [
                                    0 => '0197a143-266d-73d0-b52e-c1bc96b29e90',
                                ],
                            ],
                            74 => [
                                'path' => 'metro[Marksistskaya]',
                                'attribute_values' => [
                                    0 => '0197a143-266d-73d0-b52e-c1bc96b29e90',
                                ],
                            ],
                            75 => [
                                'path' => 'metro[Тульская]',
                                'attribute_values' => [
                                    0 => '0197a143-5512-71d9-9be7-4f3d14e8560b',
                                ],
                            ],
                            76 => [
                                'path' => 'metro[Tulskaya]',
                                'attribute_values' => [
                                    0 => '0197a143-5512-71d9-9be7-4f3d14e8560b',
                                ],
                            ],
                            77 => [
                                'path' => 'metro[Планерная]',
                                'attribute_values' => [
                                    0 => '0197a143-8468-73fe-af7e-56db58c08da1',
                                ],
                            ],
                            79 => [
                                'path' => 'metro[Planernaya]',
                                'attribute_values' => [
                                    0 => '0197a143-8468-73fe-af7e-56db58c08da1',
                                ],
                            ],
                            81 => [
                                'path' => 'metro[Московская]',
                                'attribute_values' => [
                                    0 => '0197a13f-3ddf-7213-9c06-86a079a3a702',
                                ],
                            ],
                            82 => [
                                'path' => 'metro[Молодежная]',
                                'attribute_values' => [
                                    0 => '0197a143-d3c6-711e-ae3b-c8f9cdcfe4b9',
                                ],
                            ],
                            83 => [
                                'path' => 'metro[Molodezhnaya]',
                                'attribute_values' => [
                                    0 => '0197a143-d3c6-711e-ae3b-c8f9cdcfe4b9',
                                ],
                            ],
                            90 => [
                                'path' => 'metro[Академическая]',
                                'attribute_values' => [
                                    0 => '0197a144-65c7-711b-af13-a4ccf6087c56',
                                ],
                            ],
                            91 => [
                                'path' => 'metro[Akademicheskaya]',
                                'attribute_values' => [
                                    0 => '0197a144-65c7-711b-af13-a4ccf6087c56',
                                ],
                            ],
                            92 => [
                                'path' => 'metro[Хорошёво]',
                                'attribute_values' => [
                                    0 => '0197a144-9f32-72aa-8ee5-9fb92f198550',
                                ],
                            ],
                            93 => [
                                'path' => 'metro[Horoshevo]',
                                'attribute_values' => [
                                    0 => '0197a144-9f32-72aa-8ee5-9fb92f198550',
                                ],
                            ],
                            94 => [
                                'path' => 'attribute.attribute.corporate[false]',
                            ],
                            99 => [
                                'path' => 'attribute.attribute.depositary[false]',
                            ],
                            100 => [
                                'path' => 'attribute.attribute.privateBanking[false]',
                            ],
                            101 => [
                                'path' => 'attribute.attribute.business[false]',
                                'attribute_values' => [
                                ],
                            ],
                        ],
                        'segment_times' => [
                            0 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            1 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            2 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            3 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> individuals<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Depository<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            4 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            5 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            6 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            7 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Depository<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            8 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            9 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Depository<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> individuals<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            10 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> Депозитарий<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> физических лиц<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> Обслуживание юридических лиц<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> </p> Касса для юридических лиц<br /><p>Четверг, Пятница: с10:00 до 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    1 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    2 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            11 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> Depository<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> individuals<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> Timetable for the entities<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> </p> Booking for entities<br />  <p>Thursday, Friday: from  10:00 till 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    1 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    2 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            12 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 17:00<br /> Пятница: с10:00 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            13 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> Depository<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:00 till 17:00<br /> Friday: from  10:00 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            14 => [
                                'path' => 'workHours.workHours[обслуживание Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с12:00 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с12:00 до 16:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Пятница: с12:00 до 16:00<br /> </p> Касса<br /><p>Понедельник-Пятница: с12:00 до 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c5-2405-7339-9d7e-02f6dbc10a61',
                                    1 => '019928c5-241b-7087-9f40-5a05b942bc58',
                                    2 => '019928c5-2442-7111-8657-ef90b1b1379d',
                                    3 => '019928c5-2468-7057-b01b-91d1b50c31b4',
                                    4 => '019928c5-248d-705b-ade6-dadd706ae1d9',
                                ],
                            ],
                            15 => [
                                'path' => 'workHours.workHours[Schedule for Timetable for the entities<br />  <p>Monday-Friday: from  12:00 till 16:00<br /> </p> Depository<br />  <p>Monday-Friday: from  12:00 till 16:00<br /> </p> Booking for entities<br />  <p>Monday-Friday: from  12:00 till 16:00<br /> </p> Booking<br />  <p>Monday-Friday: from  12:00 till 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c5-2405-7339-9d7e-02f6dbc10a61',
                                    1 => '019928c5-241b-7087-9f40-5a05b942bc58',
                                    2 => '019928c5-2442-7111-8657-ef90b1b1379d',
                                    3 => '019928c5-2468-7057-b01b-91d1b50c31b4',
                                    4 => '019928c5-248d-705b-ade6-dadd706ae1d9',
                                ],
                            ],
                            16 => [
                                'path' => 'workHours.workHours[обслуживание Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с09:00 до 17:30<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            17 => [
                                'path' => 'workHours.workHours[Schedule for Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Depository<br />  <p>Monday-Friday: from  09:00 till 17:30<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            18 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с09:00 до 17:00<br /> Пятница: с09:00 до 16:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            19 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  09:00 till 17:00<br /> Friday: from  09:00 till 16:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            20 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с09:00 до 17:00<br /> Пятница: с09:00 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            21 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  09:00 till 17:00<br /> Friday: from  09:00 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            22 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:00 до 17:00<br /> Пятница: с09:00 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с09:00 до 17:00<br /> Пятница: с09:00 до 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-b089-7350-85b3-600827279934',
                                    1 => '019928c4-b0a0-70a9-bb63-25f9203aa82c',
                                    2 => '019928c4-b0c5-73f5-943e-960433cd26ff',
                                    3 => '019928c4-b0eb-7146-80e3-d1242eb86e86',
                                    4 => '019928c5-1e07-734a-bddb-262d25a2e756',
                                ],
                            ],
                            23 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  09:00 till 17:00<br /> Friday: from  09:00 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  09:00 till 17:00<br /> Friday: from  09:00 till 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-b089-7350-85b3-600827279934',
                                    1 => '019928c4-b0a0-70a9-bb63-25f9203aa82c',
                                    2 => '019928c4-b0c5-73f5-943e-960433cd26ff',
                                    3 => '019928c4-b0eb-7146-80e3-d1242eb86e86',
                                    4 => '019928c5-1e07-734a-bddb-262d25a2e756',
                                ],
                            ],
                            24 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с09:00 до 17:30<br /> Пятница: с09:00 до 16:30<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            25 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  09:00 till 17:30<br /> Friday: from  09:00 till 16:30<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            26 => [
                                'path' => 'workHours.workHours[обслуживание Депозитарий<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            27 => [
                                'path' => 'workHours.workHours[Schedule for Depository<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            28 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:00 до 17:00<br /> Пятница: с09:00 до 16:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:00 до 17:00<br /> Пятница: с09:00 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            29 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:00 till 17:00<br /> Friday: from  09:00 till 16:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:00 till 17:00<br /> Friday: from  09:00 till 16:00<br /> </p> Depository<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            30 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            31 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            32 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с09:00 до 17:30<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            33 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Friday: from  09:00 till 17:30<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            34 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с09:00 до 17:00<br /> Пятница: с09:00 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            35 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  09:00 till 17:00<br /> Friday: from  09:00 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            36 => [
                                'path' => 'workHours.workHours[обслуживание Депозитарий<br /><p>Понедельник-Пятница: с09:00 до 17:30<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            37 => [
                                'path' => 'workHours.workHours[Schedule for Depository<br />  <p>Monday-Friday: from  09:00 till 17:30<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            38 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            39 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Depository<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            40 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            41 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            42 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Среда: с10:30 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Среда: с10:30 до 17:00<br /> </p> Депозитарий<br /><p>Понедельник-Среда: с10:00 до 19:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Среда: с10:00 до 19:00<br /> </p> физических лиц<br /><p>Понедельник-Среда: с10:00 до 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                ],
                            ],
                            43 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Wednesday: from  10:30 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Wednesday: from  10:30 till 17:00<br /> </p> Depository<br />  <p>Monday-Wednesday: from  10:00 till 19:00<br /> </p> Timetable for the entities<br />  <p>Monday-Wednesday: from  10:00 till 19:00<br /> </p> individuals<br />  <p>Monday-Wednesday: from  10:00 till 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                ],
                            ],
                            44 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            45 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            46 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            47 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            48 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            49 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            50 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Четверг, Пятница: с10:00 до 17:00<br /> </p> Обслуживание юридических лиц<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> </p> физических лиц<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> Касса<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    1 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            51 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Thursday, Friday: from  10:00 till 17:00<br /> </p> Timetable for the entities<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> </p> individuals<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> Booking<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    1 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            52 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            53 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            54 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            55 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            56 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            57 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            58 => [
                                'path' => 'workHours.workHours[обслуживание Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            59 => [
                                'path' => 'workHours.workHours[Schedule for Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            60 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с09:00 до 17:30<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            61 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Friday: from  09:00 till 17:30<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            62 => [
                                'path' => 'workHours.workHours[обслуживание Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            63 => [
                                'path' => 'workHours.workHours[Schedule for Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            64 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            65 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            66 => [
                                'path' => 'workHours.workHours[обслуживание Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            67 => [
                                'path' => 'workHours.workHours[Schedule for Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            68 => [
                                'path' => 'workHours.workHours[обслуживание Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            69 => [
                                'path' => 'workHours.workHours[Schedule for Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            70 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> Касса для юридических лиц<br /><p>Четверг, Пятница: с10:00 до 17:00<br /> </p> Депозитарий<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> Касса<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> Обслуживание юридических лиц<br /><p>Четверг, Пятница: с10:00 до 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    1 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    2 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            71 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> Booking for entities<br />  <p>Thursday, Friday: from  10:00 till 17:00<br /> </p> Depository<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> Booking<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> Timetable for the entities<br />  <p>Thursday, Friday: from  10:00 till 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    1 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    2 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            72 => [
                                'path' => 'workHours.workHours[обслуживание Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 17:00<br /> Пятница: с10:00 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> Суббота: с10:00 до 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            73 => [
                                'path' => 'workHours.workHours[Schedule for Timetable for the entities<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:00 till 17:00<br /> Friday: from  10:00 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> Saturday: from  10:00 till 17:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                    5 => '0197a780-e4d2-7352-911f-bc991a34b6f7',
                                ],
                            ],
                            74 => [
                                'path' => 'workHours.workHours[обслуживание Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            75 => [
                                'path' => 'workHours.workHours[Schedule for Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            76 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            77 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            78 => [
                                'path' => 'workHours.workHours[обслуживание Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Депозитарий<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            79 => [
                                'path' => 'workHours.workHours[Schedule for Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> individuals<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Depository<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            80 => [
                                'path' => 'workHours.workHours[обслуживание Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            81 => [
                                'path' => 'workHours.workHours[Schedule for Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019864dc-905f-72b2-94d4-c252e7347691',
                                    1 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    2 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    3 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    4 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                ],
                            ],
                            82 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с09:00 до 17:30<br /> Пятница: с09:00 до 16:30<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            83 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  09:00 till 17:30<br /> Friday: from  09:00 till 16:30<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            84 => [
                                'path' => 'workHours.workHours[обслуживание Депозитарий<br /><p>Понедельник-Четверг: с09:00 до 17:00<br /> Пятница: с09:00 до 16:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            85 => [
                                'path' => 'workHours.workHours[Schedule for Depository<br />  <p>Monday-Thursday: from  09:00 till 17:00<br /> Friday: from  09:00 till 16:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            86 => [
                                'path' => 'workHours.workHours[обслуживание Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Пятница: с09:00 до 18:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с09:00 до 17:00<br /> Пятница: с09:00 до 16:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с09:30 до 17:00<br /> Пятница: с09:30 до 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            87 => [
                                'path' => 'workHours.workHours[Schedule for Timetable for the entities<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Friday: from  09:00 till 18:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  09:00 till 17:00<br /> Friday: from  09:00 till 16:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  09:30 till 17:00<br /> Friday: from  09:30 till 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '019928c4-9939-7197-ae37-899133b24370',
                                    1 => '019928c4-994f-7110-95d9-59fcff39f348',
                                    2 => '019928c4-9975-7081-9d92-815649ca0903',
                                    3 => '019928c4-9999-73c2-af64-583086e9c30c',
                                    4 => '019928c4-99bf-72e9-a2cb-4a6ac1f0b143',
                                ],
                            ],
                            88 => [
                                'path' => 'workHours.workHours[обслуживание физических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Пятница: с10:00 до 19:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            89 => [
                                'path' => 'workHours.workHours[Schedule for individuals<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Timetable for the entities<br />  <p>Monday-Friday: from  10:00 till 19:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '0197a77d-bda9-734d-8162-670aa88ce3d3',
                                ],
                            ],
                            90 => [
                                'path' => 'workHours.workHours[обслуживание Касса<br /><p>Понедельник-Четверг: с10:30 до 18:00<br /> Пятница: с10:30 до 17:00<br /> </p> Депозитарий<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Касса для юридических лиц<br /><p>Понедельник-Четверг: с10:30 до 17:00<br /> Пятница: с10:30 до 16:00<br /> </p> физических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p> Обслуживание юридических лиц<br /><p>Понедельник-Четверг: с10:00 до 19:00<br /> Пятница: с10:00 до 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                            91 => [
                                'path' => 'workHours.workHours[Schedule for Booking<br />  <p>Monday-Thursday: from  10:30 till 18:00<br /> Friday: from  10:30 till 17:00<br /> </p> Depository<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Booking for entities<br />  <p>Monday-Thursday: from  10:30 till 17:00<br /> Friday: from  10:30 till 16:00<br /> </p> individuals<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p> Timetable for the entities<br />  <p>Monday-Thursday: from  10:00 till 19:00<br /> Friday: from  10:00 till 18:00<br /> </p>]',
                                'segment_times' => [
                                    0 => '0197a77c-e518-7392-a2cf-4f7f941ea0e5',
                                    1 => '0197a77d-2172-7028-a40a-90402914e24e',
                                    2 => '0197a77d-513f-726a-8773-ca8e8b55ac4a',
                                    3 => '0197a77d-87c0-72f4-8fed-f7f533416342',
                                    4 => '019864dc-905f-72b2-94d4-c252e7347691',
                                ],
                            ],
                        ],
                    ],
                    'created_at' => '2025-09-07T12:46:06.000000Z',
                    'updated_at' => '2025-09-23T08:46:35.000000Z',
                ],
            ],
            'translations' => [
            ],
        ];
    }
};
