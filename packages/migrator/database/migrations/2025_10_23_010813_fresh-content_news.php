<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\NewsMigration::class)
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
                    'id' => '01995257-c961-724e-a664-daf107db5a3b',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:45:08.000000Z',
                    'updated_at' => '2025-10-21T09:58:41.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya',
                ],
                1 => [
                    'id' => '0199966c-846d-706f-8912-aea51060e8d8',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T17:01:58.000000Z',
                    'updated_at' => '2025-10-19T04:12:16.000000Z',
                    'slug' => 'yunikredit-bank-vvodit-v-deystvie-unifitsirovannuyu-redaktsiyu-pravil-obsluzhivaniya-ao-yunikredit-bankom-yuridicheskih-lits-i-individual-nyh-predprinimateley-po-tarifnym-planam-raschetno-kassovogo-obsluzhivaniya',
                ],
                2 => [
                    'id' => '019995c2-d75b-7099-9553-7b701b515381',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:56:38.000000Z',
                    'updated_at' => '2025-09-29T13:56:38.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-2',
                ],
                3 => [
                    'id' => '019995cc-ef20-7162-a273-52809a25d5d1',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T14:07:39.000000Z',
                    'updated_at' => '2025-10-21T13:11:29.000000Z',
                    'slug' => 'yunikredit-bank-predstavlyaet-novuyu-kartu-mir-supreme-dlya-klientov-unicredit-private-banking',
                ],
                4 => [
                    'id' => '0199965d-70ae-710d-a9df-c54170abb6a7',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:45:30.000000Z',
                    'updated_at' => '2025-10-21T13:12:45.000000Z',
                    'slug' => 'ob-izmenenii-obschih-usloviy-dogovorov-potrebitel-skogo-kredita',
                ],
                5 => [
                    'id' => '01999666-ba14-7031-b887-138a6aee146c',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:55:38.000000Z',
                    'updated_at' => '2025-10-21T13:19:37.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-obschie-usloviya-dogovorov-potrebitel-skogo-kreditovaniya',
                ],
                6 => [
                    'id' => '019951d1-9eeb-72b4-8963-759abc5d71d5',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:18:36.000000Z',
                    'updated_at' => '2025-10-08T11:13:53.000000Z',
                    'slug' => 'yunikredit-bank-otmechaet-15-let-raboty-filiala-v-rostove-na-donu',
                ],
                7 => [
                    'id' => '01995251-8a48-73bb-b8ff-290e413c7156',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:38:19.000000Z',
                    'updated_at' => '2025-10-08T11:52:17.000000Z',
                    'slug' => 'yunikredit-bank-podderzhit-klientov-postradavshih-22-marta-v-krokus-siti-holle-i-ih-sem-i',
                ],
                8 => [
                    'id' => '01995262-a598-71e6-bc2f-b5fa498b6a22',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:57:00.000000Z',
                    'updated_at' => '2025-10-08T12:10:55.000000Z',
                    'slug' => 'yunikredit-bank-nachinaet-seriyu-vystavok-v-chest-yubileya',
                ],
                9 => [
                    'id' => '019994e5-8f27-707b-8223-fcc5d9d5e0c0',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T09:54:56.000000Z',
                    'updated_at' => '2025-10-19T02:06:39.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom',
                ],
                10 => [
                    'id' => '0199956c-6d20-7298-a85a-c1db2ef7435d',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T12:22:15.000000Z',
                    'updated_at' => '2025-10-19T02:11:39.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-4',
                ],
                11 => [
                    'id' => '01999573-66b8-70a1-ad6a-4702c24e8341',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T12:29:52.000000Z',
                    'updated_at' => '2025-10-19T02:16:17.000000Z',
                    'slug' => 'ob-izmeneniyah-usloviy-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom',
                ],
                12 => [
                    'id' => '01994d8e-24a8-728c-b068-12109a4346e6',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:26:25.000000Z',
                    'updated_at' => '2025-10-08T08:26:32.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-4-y-kvartal-2018-g-i-2018-g',
                ],
                13 => [
                    'id' => '01999669-ab54-7233-a14f-9fdb6c42e2a7',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:58:51.000000Z',
                    'updated_at' => '2025-09-29T16:58:51.000000Z',
                    'slug' => 'izmeneniya-v-obschih-usloviyah-kreditnyh-dogovorov-s-fizicheskimi-litsami',
                ],
                14 => [
                    'id' => '0199959e-7e37-727d-96b1-67b3ddfd3e85',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:16:56.000000Z',
                    'updated_at' => '2025-10-19T02:37:11.000000Z',
                    'slug' => 'izmenenie-tarifa-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka',
                ],
                15 => [
                    'id' => '019995b9-684a-728f-8a60-dffa18835baa',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:46:20.000000Z',
                    'updated_at' => '2025-10-19T02:41:34.000000Z',
                    'slug' => 'izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-1',
                ],
                16 => [
                    'id' => '019995c8-bd7e-70d3-848f-b77c970b4204',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T14:03:04.000000Z',
                    'updated_at' => '2025-10-19T02:52:23.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-9',
                ],
                17 => [
                    'id' => '01999656-cabb-70e2-b61f-a192417d272c',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:38:14.000000Z',
                    'updated_at' => '2025-10-19T03:04:43.000000Z',
                    'slug' => 'izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-1',
                ],
                18 => [
                    'id' => '019951b1-14a5-7249-bd95-9e3fa7db018d',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:43:03.000000Z',
                    'updated_at' => '2025-10-08T10:51:24.000000Z',
                    'slug' => 'yunikredit-bank-podvel-itogi-konkursa-ty-mozhesh-pomoch',
                ],
                19 => [
                    'id' => '019951ce-7628-7216-8c07-7a661ecb7bbd',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:15:09.000000Z',
                    'updated_at' => '2025-10-08T11:12:46.000000Z',
                    'slug' => 'yunikredit-bank-vystupil-odnim-iz-sponsorov-ital-yanskogo-bazara-v-posol-stve-ital-yanskoy-respubliki-v-rossii',
                ],
                20 => [
                    'id' => '01999662-304f-71ed-ae32-ae43d10eb2f6',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:50:41.000000Z',
                    'updated_at' => '2025-10-19T03:32:58.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-3',
                ],
                21 => [
                    'id' => '01995197-a4d7-71da-9e7c-bf75892a402a',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:15:16.000000Z',
                    'updated_at' => '2025-10-08T10:39:51.000000Z',
                    'slug' => 'yunikredit-bank-vystupil-odnim-iz-sponsorov-konferentsii-russia-trade-export-finance-conference-2017',
                ],
                22 => [
                    'id' => '0199519d-e307-73cb-ad71-4a327707d9b1',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:22:05.000000Z',
                    'updated_at' => '2025-10-08T10:42:01.000000Z',
                    'slug' => 'v-yunikredit-banke-sostoyalsya-den-donora',
                ],
                23 => [
                    'id' => '01995259-0a4c-730d-8e45-e772e61c6ede',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:46:31.000000Z',
                    'updated_at' => '2025-10-08T11:56:19.000000Z',
                    'slug' => 'perevod-sredstv-v-rossiyskiy-krasnyy-krest-dlya-postradavshih-pri-pozhare-25-marta-2018-g-v-kemerove',
                ],
                24 => [
                    'id' => '01994d72-1314-714c-9a6d-98dc50ac7b69',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T06:55:45.000000Z',
                    'updated_at' => '2025-10-18T21:21:14.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-4-y-kvartal-2019-g-i-2019-g',
                ],
                25 => [
                    'id' => '01995264-aa02-7392-b845-82362d2225b9',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:59:12.000000Z',
                    'updated_at' => '2025-10-08T12:11:58.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-4-y-kvartal-2022-g-i-2022-g',
                ],
                26 => [
                    'id' => '01994d9d-0ec0-73f2-a6cb-3807fa7b58b3',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:42:42.000000Z',
                    'updated_at' => '2025-10-08T09:29:12.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-1-y-kvartal-2018-g-luchshiy-rezul-tat-za-1-y-kvartal-za-period-s-2007-g',
                ],
                27 => [
                    'id' => '01994da7-b6eb-73a9-a219-c336ec8449c6',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:54:21.000000Z',
                    'updated_at' => '2025-10-08T09:41:59.000000Z',
                    'slug' => 'raex-ekspert-ra-povysil-reyting-kompanii-yunikredit-lizing-do-maksimal-no-vozmozhnogo-urovnya-ruaaa',
                ],
                28 => [
                    'id' => '01994da9-42ca-7049-bf9a-f0fee187f7a3',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:56:02.000000Z',
                    'updated_at' => '2025-10-08T09:43:47.000000Z',
                    'slug' => 'unicredit-foundation-449-sotsial-no-znachimyh-proekta-v-15-stranah-evropy-byli-profinansirovany-s-pomosch-yu-pozhertvovaniy-na-summu-okolo-2-5-mln-evro',
                ],
                29 => [
                    'id' => '01994dab-7726-7076-991a-6ba80d795bbf',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:58:26.000000Z',
                    'updated_at' => '2025-10-08T09:45:30.000000Z',
                    'slug' => 'yunikredit-bank-provel-ocherednoy-den-donora',
                ],
                30 => [
                    'id' => '01994dac-76e5-7393-ab7a-539b097350ef',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:59:32.000000Z',
                    'updated_at' => '2025-10-08T09:47:36.000000Z',
                    'slug' => 'yunikredit-bank-v-19-y-raz-poluchil-nagradu-j-p-morgan-chase-bank-elite-quality-recognition-award',
                ],
                31 => [
                    'id' => '01994dad-6fe0-70bc-a9c9-0399bee9e924',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T08:00:36.000000Z',
                    'updated_at' => '2025-10-08T09:52:44.000000Z',
                    'slug' => 'yunikredit-bank-priglashaet-na-vystavku-massimo-sestini',
                ],
                32 => [
                    'id' => '01995265-6c78-72b4-9949-8ca5bc19f46f',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T06:00:02.000000Z',
                    'updated_at' => '2025-10-18T23:03:53.000000Z',
                    'slug' => 'izmeneniya-v-tarifah-dlya-fizicheskih-lits-i-stoimosti-arendy-individual-nyh-bankovskih-seyfov',
                ],
                33 => [
                    'id' => '019951ae-e79a-7203-85c4-addb100cb91f',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:40:41.000000Z',
                    'updated_at' => '2025-10-08T10:49:00.000000Z',
                    'slug' => 'okolo-2-5-mln-rubley-sobrano-na-blagotvoritel-nom-zabege-yunikredit-bank-i-sport-vo-blago-v-podderzhku-lyudey-s-sindromom-dauna',
                ],
                34 => [
                    'id' => '0199519e-f8a5-7208-9281-10d22e1d29a6',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:23:16.000000Z',
                    'updated_at' => '2025-10-18T23:44:11.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-1',
                ],
                35 => [
                    'id' => '019951c0-6bdf-7071-b4f6-18989853b2b3',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:59:49.000000Z',
                    'updated_at' => '2025-10-08T11:02:16.000000Z',
                    'slug' => 'podvedeny-itogi-korporativnogo-konkursa-ty-mozhesh-pomoch-yunikredit-banka-na-luchshuyu-ideyu-blagotvoritel-nogo-proekta',
                ],
                36 => [
                    'id' => '019951c7-936a-71d7-b689-d234571ef321',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:07:37.000000Z',
                    'updated_at' => '2025-10-08T11:03:17.000000Z',
                    'slug' => 'yunikredit-bank-predstavil-interaktivnuyu-galereyu-hudozhestvennogo-sobraniya-banka',
                ],
                37 => [
                    'id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba4',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-05-04T18:16:07.000000Z',
                    'updated_at' => '2025-09-19T06:16:10.000000Z',
                    'slug' => 'digital-debit-cards-cashextra-prime-of-the-mir-payment-system',
                ],
                38 => [
                    'id' => '0199966a-9ef8-721e-b985-ced56b8a780e',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:59:53.000000Z',
                    'updated_at' => '2025-10-19T04:03:20.000000Z',
                    'slug' => 'izmeneniya-v-usloviyah-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-4',
                ],
                39 => [
                    'id' => '01994d68-6881-72a4-b6fc-6126c4437f68',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T03:45:12.000000Z',
                    'updated_at' => '2025-10-20T05:37:58.000000Z',
                    'slug' => 'gruppa-unicredit-poluchila-sertifikat-top-employer-2019-v-evrope',
                ],
                40 => [
                    'id' => '01994d9c-503c-70a1-9d0e-a7eb24180082',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:41:53.000000Z',
                    'updated_at' => '2025-10-18T21:34:25.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka',
                ],
                41 => [
                    'id' => '01994d70-ac59-7121-bc09-f64b0d3867c9',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T06:54:13.000000Z',
                    'updated_at' => '2025-10-08T07:59:26.000000Z',
                    'slug' => 'yunikredit-bank-poluchil-sertifikat-top-employer-2018',
                ],
                42 => [
                    'id' => '019995bc-6185-7165-b8eb-cbfcc48367dd',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:49:34.000000Z',
                    'updated_at' => '2025-09-29T13:49:34.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-7',
                ],
                43 => [
                    'id' => '01999667-bd06-721b-b11a-d6431c91fd8c',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:56:45.000000Z',
                    'updated_at' => '2025-09-29T16:56:45.000000Z',
                    'slug' => 'yunikredit-bank-prisoedinilsya-k-sisteme-bystryh-platezhey',
                ],
                44 => [
                    'id' => '01994d6d-6710-7210-938f-b77bddda862c',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T03:50:39.000000Z',
                    'updated_at' => '2025-10-20T05:39:07.000000Z',
                    'slug' => 'proekt-yunikredit-banka-ty-mozhesh-pomoch',
                ],
                45 => [
                    'id' => '01999564-99d3-709b-8a7a-69396613b466',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T12:13:42.000000Z',
                    'updated_at' => '2025-10-19T02:09:01.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-2',
                ],
                46 => [
                    'id' => '9e6e1e53-fba2-4325-9049-af9d5bb6c33b',
                    'active' => true,
                    'sort' => 600,
                    'created_at' => '2025-04-23T22:29:17.000000Z',
                    'updated_at' => '2025-10-01T09:21:01.000000Z',
                    'slug' => 'grafik-raboty-filialov-dopolnitel-nyh-ofisov-i-informatsionnogo-tsentra-yunikredit-banka-s-28-dekabrya-2024-g-po-8-yanvarya-2025-g',
                ],
                47 => [
                    'id' => '019995a8-60e2-703b-bd1f-0986508951ae',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:27:44.000000Z',
                    'updated_at' => '2025-10-21T12:52:33.000000Z',
                    'slug' => 'yunikredit-bank-predlagaet-novye-debetovye-karty-cash-back-extra-prime-platezhnoy-sistemy-mir',
                ],
                48 => [
                    'id' => '0199956e-34ef-713d-9d79-5ede43f80d0a',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T12:24:11.000000Z',
                    'updated_at' => '2025-10-01T13:04:55.000000Z',
                    'slug' => 'programma-loyal-nosti-privet-mir-skidki-i-keshbek-dlya-derzhateley-karty-mir-yunikredit-banka',
                ],
                49 => [
                    'id' => '01994d7c-e748-732f-9a39-213a86323024',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:07:35.000000Z',
                    'updated_at' => '2025-10-08T08:06:44.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-4-y-kvartal-2019-g-i-2019-g-1',
                ],
                50 => [
                    'id' => '01999658-6dc7-7256-b652-c83a114b022f',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:40:01.000000Z',
                    'updated_at' => '2025-10-01T13:34:49.000000Z',
                    'slug' => 'yunikredit-bank-predlagaet-novuyu-kartu-s-gibkim-keshbekom-i-obnovlyaet-programmu-loyal-nosti-po-vsem-kartam',
                ],
                51 => [
                    'id' => '01999591-4030-73fd-bde1-c8a35349f91b',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:02:28.000000Z',
                    'updated_at' => '2025-10-19T02:18:34.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-1',
                ],
                52 => [
                    'id' => '0199959b-6ad2-73dc-9fec-523387919bbf',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:13:34.000000Z',
                    'updated_at' => '2025-10-19T02:29:03.000000Z',
                    'slug' => 'izmeneniya-v-usloviyah-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom',
                ],
                53 => [
                    'id' => '01994d84-f289-71b1-b6af-50c5901ef2da',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:16:22.000000Z',
                    'updated_at' => '2025-10-08T08:17:53.000000Z',
                    'slug' => 'v-yunikredit-banke-zavershena-blagotvoritel-naya-aktsiya-osvobodi-svoy-shkaf-1',
                ],
                54 => [
                    'id' => '019995c5-60b8-7097-bf46-f1cb274d10eb',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:59:24.000000Z',
                    'updated_at' => '2025-10-19T02:47:05.000000Z',
                    'slug' => 'izmeneniya-v-usloviyah-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-1',
                ],
                55 => [
                    'id' => '019995c9-ddf3-71dc-8312-7bb1645dd10b',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T14:04:18.000000Z',
                    'updated_at' => '2025-10-19T02:54:50.000000Z',
                    'slug' => 'izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-1',
                ],
                56 => [
                    'id' => '0199965f-e753-7207-93a8-69ef147c8f46',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:48:11.000000Z',
                    'updated_at' => '2025-10-19T03:27:28.000000Z',
                    'slug' => 'izmeneniya-v-obschih-usloviyah-dogovora-o-vypuske-i-ispol-zovanii-kreditnoy-bankovskoy-karty-ao-yunikredit-bank',
                ],
                57 => [
                    'id' => '01999663-42d5-70c2-9c22-36b0cc0216f9',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:51:51.000000Z',
                    'updated_at' => '2025-10-19T03:35:51.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-pravila-obsluzhivaniya-ao-yunikredit-bankom-yuridicheskih-lits-individual-nyh-predprinimateley-i-fizicheskih-lits-zanimayuschihsya-chastnoy-praktikoy-po-tarifnym-planam-raschetno-kassovogo-obsluzhivaniya',
                ],
                58 => [
                    'id' => '01994d89-dc18-702c-abe4-7c311e878e1b',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:21:44.000000Z',
                    'updated_at' => '2025-10-08T08:22:57.000000Z',
                    'slug' => 'yunikredit-bank-poluchil-sertifikat-top-employer-2018-2019',
                ],
                59 => [
                    'id' => '01994d8f-17aa-70c6-ad07-c07511495cdc',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:27:27.000000Z',
                    'updated_at' => '2025-10-08T08:38:46.000000Z',
                    'slug' => 'yunikredit-bank-vystupil-raschetnym-bankom-blagotvoritel-nogo-kontserta-7-zhizney',
                ],
                60 => [
                    'id' => '01994d95-f99b-700e-8b51-fec4200a098c',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T04:34:58.000000Z',
                    'updated_at' => '2025-10-08T08:53:41.000000Z',
                    'slug' => 'unicredit-foundation-podderzhal-rossiyskie-sotsial-nye-proekty-na-summu-30-tysyach-evro',
                ],
                61 => [
                    'id' => '01994d8f-d93a-713d-9414-2975cb4ee223',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:28:16.000000Z',
                    'updated_at' => '2025-10-08T08:40:10.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-4-y-kvartal-2017g-i-2017-g',
                ],
                62 => [
                    'id' => '01994d90-a66b-71c5-87dc-69b1a7b9a025',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:29:09.000000Z',
                    'updated_at' => '2025-10-08T08:41:32.000000Z',
                    'slug' => 'yunikredit-bank-opredelil-pobediteley-konkursa-blagotvoritel-nyh-proektov-ty-mozhesh-pomoch',
                ],
                63 => [
                    'id' => '01994d94-9f97-70db-8db7-80ff6fd40c49',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:33:29.000000Z',
                    'updated_at' => '2025-10-08T08:44:59.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-4-y-kvartal-2016-g-i-2016-g',
                ],
                64 => [
                    'id' => '01994d9d-b9dc-719c-bb4d-34fc2ab9582f',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:43:26.000000Z',
                    'updated_at' => '2025-10-08T09:32:06.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-4-y-kvartal-2020-g-i-2020-g',
                ],
                65 => [
                    'id' => '01994d9e-b4a9-715c-8db6-5949cd326010',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:44:30.000000Z',
                    'updated_at' => '2025-10-08T09:33:13.000000Z',
                    'slug' => 'yunikredit-bank-provel-prazdnik-dlya-detey-sotrudnikov-kids-day',
                ],
                66 => [
                    'id' => '01994da5-f6a1-7206-8f64-7cd3b88a680c',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T04:52:26.000000Z',
                    'updated_at' => '2025-10-08T09:34:31.000000Z',
                    'slug' => 'yunikredit-bank-podvel-itogi-konkursa-blagotvoritel-nyh-proektov-ty-mozhesh-pomoch',
                ],
                67 => [
                    'id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba7',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-06-24T01:24:07.000000Z',
                    'updated_at' => '2025-09-19T06:17:00.000000Z',
                    'slug' => 'changes-in-card-service-rulesunicredit-bank-jsc',
                ],
                68 => [
                    'id' => '01994d6e-8198-71e4-8933-c617678a13c0',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T03:51:51.000000Z',
                    'updated_at' => '2025-10-18T21:15:19.000000Z',
                    'slug' => 'v-yunikredit-banke-zavershena-blagotvoritel-naya-aktsiya-osvobodi-svoy-shkaf',
                ],
                69 => [
                    'id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba6',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-06-24T01:24:07.000000Z',
                    'updated_at' => '2025-09-18T04:46:28.000000Z',
                    'slug' => 'liquid-investments-strategy',
                ],
                70 => [
                    'id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba5',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-06-24T01:24:07.000000Z',
                    'updated_at' => '2025-09-19T06:11:10.000000Z',
                    'slug' => 'investment-life-insurancewith-trust-management',
                ],
                71 => [
                    'id' => '9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'active' => true,
                    'sort' => 100,
                    'created_at' => '2025-03-11T16:59:52.000000Z',
                    'updated_at' => '2025-09-18T04:44:51.000000Z',
                    'slug' => 'strahovanie-luchshee-detyam',
                ],
                72 => [
                    'id' => '019951bd-ab01-7349-bae8-d8351ee7b248',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:56:48.000000Z',
                    'updated_at' => '2025-10-08T10:59:08.000000Z',
                    'slug' => 'unicredit-foundation-podderzhal-rossiyskie-sotsial-nye-proekty-na-summu-45-tysyach-evro',
                ],
                73 => [
                    'id' => '019951a0-67ab-73f3-adcb-28059f29f04d',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:24:50.000000Z',
                    'updated_at' => '2025-10-18T22:22:25.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-pravila-obsluzhivaniya-bankovskih-kart',
                ],
                74 => [
                    'id' => '019951b4-d2df-70f6-83de-83f5c6eb7a86',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:47:09.000000Z',
                    'updated_at' => '2025-10-08T10:54:54.000000Z',
                    'slug' => 'yunikredit-bank-vystupil-general-nym-sponsorom-prezentatsii-novogo-chery-tiggo-8-pro',
                ],
                75 => [
                    'id' => '01994d8d-5eff-7226-a9f0-37a9ff58e29d',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T07:25:34.000000Z',
                    'updated_at' => '2025-10-08T08:24:28.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-4-y-kvartal-2019-g-i-2019-g-2',
                ],
                76 => [
                    'id' => '019951d6-3104-72a9-8304-035cbfac1871',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:23:35.000000Z',
                    'updated_at' => '2025-10-08T11:30:35.000000Z',
                    'slug' => 'ao-yunikredit-bank-poluchil-premiyu-spear-s-russia-wealth-management-awards-2017-kak-luchshiy-inostrannyy-bank',
                ],
                77 => [
                    'id' => '019951bb-416c-704a-ae1c-565ede943dcd',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T02:54:10.000000Z',
                    'updated_at' => '2025-10-08T10:57:21.000000Z',
                    'slug' => 'stavropol-skiy-filial-yunikredit-banka-prinyal-uchastie-v-blagotvoritel-nom-zabege',
                ],
                78 => [
                    'id' => '01995252-d245-71d1-ad09-05f022c2fe23',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:39:43.000000Z',
                    'updated_at' => '2025-10-08T11:53:16.000000Z',
                    'slug' => 'yunikredit-bank-otmechaet-15-let-raboty-filiala-v-chelyabinske',
                ],
                79 => [
                    'id' => '019951df-9859-70ab-aa17-2957957567bf',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:33:52.000000Z',
                    'updated_at' => '2025-10-08T11:36:37.000000Z',
                    'slug' => 'agentstvo-fitch-ratings-podtverdilo-reytingi-ao-yunikredit-banka',
                ],
                80 => [
                    'id' => '0199956a-779a-7153-a189-de48bfac2c00',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T12:20:06.000000Z',
                    'updated_at' => '2025-10-21T12:50:03.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-3',
                ],
                81 => [
                    'id' => '019951e1-49ba-7045-8545-7edd152c4e4e',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:35:43.000000Z',
                    'updated_at' => '2025-10-08T11:37:38.000000Z',
                    'slug' => 'yunikredit-bank-podvel-itogi-ezhegodnogo-konkursa-na-luchshuyu-ideyu-blagotvoritel-nogo-proekta-ty-mozhesh-pomoch',
                ],
                82 => [
                    'id' => '01999571-a4cb-7172-8b7d-c67ad729e549',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T12:27:57.000000Z',
                    'updated_at' => '2025-10-19T02:14:08.000000Z',
                    'slug' => 'izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka',
                ],
                83 => [
                    'id' => '01999593-8c98-708b-b9f0-77e8080e7773',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:04:59.000000Z',
                    'updated_at' => '2025-10-19T02:26:20.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-5',
                ],
                84 => [
                    'id' => '0199959d-5552-729a-ab46-7865ffcb1c1c',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:15:40.000000Z',
                    'updated_at' => '2025-10-19T02:31:01.000000Z',
                    'slug' => 'izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom',
                ],
                85 => [
                    'id' => '019995b7-722c-7359-a372-3f253036e399',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T13:44:11.000000Z',
                    'updated_at' => '2025-10-19T02:39:30.000000Z',
                    'slug' => 'izmeneniya-v-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits',
                ],
                86 => [
                    'id' => '019995c7-0340-736f-9361-82d1c10df625',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T14:01:11.000000Z',
                    'updated_at' => '2025-10-19T02:49:40.000000Z',
                    'slug' => 'izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-2',
                ],
                87 => [
                    'id' => '019995cb-a1b8-7209-a496-5248b8481e69',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T14:06:14.000000Z',
                    'updated_at' => '2025-10-19T02:57:03.000000Z',
                    'slug' => 'izmeneniya-v-usloviyah-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-2',
                ],
                88 => [
                    'id' => '0199965b-f4bc-71d5-9f6d-76f986be6846',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:43:52.000000Z',
                    'updated_at' => '2025-10-19T03:07:43.000000Z',
                    'slug' => 'ob-izmeneniyah-usloviya-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bank',
                ],
                89 => [
                    'id' => '01999660-fc11-71a5-aaa5-70aa3b6b3707',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:49:22.000000Z',
                    'updated_at' => '2025-10-19T03:30:06.000000Z',
                    'slug' => 'izmeneniya-obschih-usloviy-kreditnogo-dogovora-pod-zalog-priobretaemoy-nedvizhimosti-s-vklyucheniem-platy-za-kompleksnoe-ipotechnoe-strahovanie-v-summu-kredita',
                ],
                90 => [
                    'id' => '01999668-8b1d-70d3-bd68-97ea4cc91350',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T16:57:37.000000Z',
                    'updated_at' => '2025-10-19T04:00:25.000000Z',
                    'slug' => 'izmeneniya-v-usloviyah-kompleksnogo-bankovskogo-obsluzhivaniya-fizicheskih-lits-ao-yunikredit-bankom-3',
                ],
                91 => [
                    'id' => '0199966b-8569-72c3-a063-01662478fe33',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-29T17:00:52.000000Z',
                    'updated_at' => '2025-10-19T04:05:35.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-tarif-komissionnogo-voznagrazhdeniya-za-vypolnenie-porucheniy-fizicheskih-lits-klientov-banka-10',
                ],
                92 => [
                    'id' => '019951cb-f21a-7087-9ff3-26d6bede01ed',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:12:24.000000Z',
                    'updated_at' => '2025-10-08T11:05:03.000000Z',
                    'slug' => 'yunikredit-bank-poluchil-sertifikat-top-employer-2017',
                ],
                93 => [
                    'id' => '019951cd-644a-7311-b4cd-ccd5d409d242',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:13:59.000000Z',
                    'updated_at' => '2025-10-08T11:10:43.000000Z',
                    'slug' => 'klientskiy-servis-yunikredit-banka-otmechen-mezhdunarodnymi-nagradami',
                ],
                94 => [
                    'id' => '019951d4-56f3-73a8-bc8c-95a7e3a2cda2',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:21:34.000000Z',
                    'updated_at' => '2025-10-08T11:21:47.000000Z',
                    'slug' => 'naznachenie-k-o-zhukova-emel-yanova-predsedatelem-pravleniya-ao-yunikredit-banka',
                ],
                95 => [
                    'id' => '019951d7-be3f-728b-9473-c6b1d7c571ce',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:25:17.000000Z',
                    'updated_at' => '2025-10-08T11:32:57.000000Z',
                    'slug' => 'gruppa-unicredit-poluchila-sertifikat-top-employers-2022-v-evrope',
                ],
                96 => [
                    'id' => '019951d9-17b3-707d-89d8-3b29b6c928ca',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:26:45.000000Z',
                    'updated_at' => '2025-10-08T11:34:46.000000Z',
                    'slug' => 'yunikredit-bank-vozglavil-reyting-samyh-nadezhnyh-bankov-rossii-po-versii-zhurnala-forbes',
                ],
                97 => [
                    'id' => '019951db-cef9-727e-954e-0939095e1c1e',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:29:43.000000Z',
                    'updated_at' => '2025-10-08T11:35:44.000000Z',
                    'slug' => 'yunikredit-bank-i-fond-zhizn-kak-chudo-organizuyut-blagotvoritel-nyy-zabeg-begu-za-chudom-na-vdnh',
                ],
                98 => [
                    'id' => '019951ed-9f06-71df-a995-94c30d107b45',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:49:11.000000Z',
                    'updated_at' => '2025-10-08T11:39:33.000000Z',
                    'slug' => 'yunikredit-bank-otmetil-30-let-raboty-na-rossiyskom-rynke-finansovyh-uslug',
                ],
                99 => [
                    'id' => '0199524d-a8f5-711b-9bbc-468fe8212656',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:34:05.000000Z',
                    'updated_at' => '2025-10-08T11:44:48.000000Z',
                    'slug' => 'blagotvoritel-naya-aktsiya-yarkiy-den-v-yunikredit-banke',
                ],
                100 => [
                    'id' => '01995250-acd3-71bb-ade7-885c601ba1f6',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:37:22.000000Z',
                    'updated_at' => '2025-10-08T11:50:50.000000Z',
                    'slug' => 'yunikredit-bank-v-10-y-raz-poluchil-nagradu-jpmorgan-chase-bank-elite-quality-recognition-award-za-vysokoe-kachestvo-platezhey',
                ],
                101 => [
                    'id' => '0199524f-4383-7099-8258-1ca94fc13558',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:35:50.000000Z',
                    'updated_at' => '2025-10-08T11:49:47.000000Z',
                    'slug' => 'yunikredit-bank-podderzhal-italo-rossiyskiy-vystavochnyy-proekt-panorama-venetsii-otkrytie-beskonechnogo-gorizonta',
                ],
                102 => [
                    'id' => '01995254-9b80-72b7-8c60-2ab108605b2a',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:41:40.000000Z',
                    'updated_at' => '2025-10-08T11:54:13.000000Z',
                    'slug' => 'yunikredit-bank-provel-avtomarafon-moskva-milan-v-chest-svoego-30-letiya',
                ],
                103 => [
                    'id' => '0199525a-20d8-71ef-ad45-6426aff16f6d',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:47:42.000000Z',
                    'updated_at' => '2025-10-08T11:58:35.000000Z',
                    'slug' => 'ao-yunikredit-bank-poluchil-nagrady-2018-visa-global-service-quality-award',
                ],
                104 => [
                    'id' => '0199525a-f4d8-7334-aec6-58ae9d03a534',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:48:36.000000Z',
                    'updated_at' => '2025-10-08T11:59:34.000000Z',
                    'slug' => 'finansovye-rezul-taty-rossiyskih-podrazdeleniy-v-otchetnosti-gruppy-unicredit-unicredit-s-p-a-za-4-y-kvartal-2021-g-i-2021-g',
                ],
                105 => [
                    'id' => '0199525d-f038-7216-8942-3d3cba1fe5d9',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:51:52.000000Z',
                    'updated_at' => '2025-10-08T12:05:36.000000Z',
                    'slug' => 'gruppa-unicredit-poluchila-sertifikat-top-employer-2020-v-evrope-yunikredit-bank-poluchil-sertifikat-luchshego-rabotodatelya-top-employer-2020-v-rossii',
                ],
                106 => [
                    'id' => '019951ee-e229-72cc-88a4-734f5b7755d6',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:50:34.000000Z',
                    'updated_at' => '2025-10-08T11:40:58.000000Z',
                    'slug' => 'na-blagotvoritel-nom-zabege-yunikredit-bank-i-sport-vo-blago-sobrano-2-mln-rubley-v-podderzhku-lyudey-s-sindromom-dauna',
                ],
                107 => [
                    'id' => '019951f0-4a14-7317-946c-e84b32ebb156',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:52:06.000000Z',
                    'updated_at' => '2025-10-08T11:41:54.000000Z',
                    'slug' => 'yunikredit-bank-zanyal-2-e-mesto-sredi-samyh-nadezhnyh-bankov-rossii-po-versii-zhurnala-forbes',
                ],
                108 => [
                    'id' => '019951f1-e14f-73c8-a350-d87e0c82dd29',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T03:53:50.000000Z',
                    'updated_at' => '2025-10-08T11:43:49.000000Z',
                    'slug' => 'yunikredit-bank-podvel-itogi-konkursa-na-luchshuyu-ideyu-blagotvoritel-nogo-proekta-ty-mozhesh-pomoch',
                ],
                109 => [
                    'id' => '0199525c-ea91-73a0-9264-e0f60a002c14',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:50:45.000000Z',
                    'updated_at' => '2025-10-08T12:02:58.000000Z',
                    'slug' => 'yunikredit-bank-vystupil-odnim-iz-sponsorov-konferentsii-gtr-russia-2019',
                ],
                110 => [
                    'id' => '0199525b-d035-73bc-be08-13b73f7b9765',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-16T05:49:32.000000Z',
                    'updated_at' => '2025-10-18T22:56:35.000000Z',
                    'slug' => 'yunikredit-bank-vnosit-izmeneniya-v-pravila-otkrytiya-i-vedeniya-tekuschego-scheta-nakopitel-nyy',
                ],
                111 => [
                    'id' => '01995194-e6a7-7048-a303-fb5bd69b6630',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T23:12:16.000000Z',
                    'updated_at' => '2025-10-22T04:06:11.000000Z',
                    'slug' => 'ao-yunikredit-bank-mastercard-i-arzamas-zapuskayut-sovmestnyy-proekt-dlya-klientov-private-banking',
                ],
                112 => [
                    'id' => '019951b2-e3a6-72b5-b4bf-4b8a1b35ef3d',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T20:45:02.000000Z',
                    'updated_at' => '2025-10-22T04:23:20.000000Z',
                    'slug' => 'yunikredit-bank-otmechaet-15-let-raboty-v-voronezhe',
                ],
                113 => [
                    'id' => '01995260-f024-72fb-996d-dce35aa84e37',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T23:55:08.000000Z',
                    'updated_at' => '2025-10-22T04:51:12.000000Z',
                    'slug' => 'yunikredit-bank-i-fond-zhizn-kak-chudo-proveli-blagotvoritel-nyy-zabeg-begu-za-chudom-na-vdnh',
                ],
                114 => [
                    'id' => '019951b7-5f0e-7187-bfbb-383c998b7810',
                    'active' => true,
                    'sort' => 500,
                    'created_at' => '2025-09-15T23:49:55.000000Z',
                    'updated_at' => '2025-10-22T07:37:37.000000Z',
                    'slug' => 'moe-obraschenie-k-klientam-andrea-orchel-predsedatel-pravleniya-unicredit-s-p-a',
                ],
            ],
            'languages' => [
                0 => [
                    'title' => 'Investment life insurance<br class=“d-none@xs”>with trust management',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T00:00:00+03:00',
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba5',
                    'content' => null,
                    'locale' => 'en',
                ],
                1 => [
                    'title' => '«Liquid Investments» strategy <br class=”d-none@xs">from UniCredit Bank and TCB Investment',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T00:00:00+03:00',
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba6',
                    'content' => null,
                    'locale' => 'en',
                ],
                2 => [
                    'title' => 'Changes in card service rules<br class=“d-none@xs”>UniCredit Bank JSC',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T00:00:00+03:00',
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba7',
                    'content' => null,
                    'locale' => 'en',
                ],
                3 => [
                    'title' => 'Insurance «The best for children!»',
                    'short_description' => 'The insurance program will provide financial support in the event of unforeseen situations during children\'s sports...',
                    'description' => null,
                    'date' => '2024-09-08T21:00:00+03:00',
                    'news_id' => '9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'content' => null,
                    'locale' => 'en',
                ],
                4 => [
                    'title' => 'Страхование «Лучшее — детям!»',
                    'short_description' => 'Программа страхования обеспечит финансовую поддержку при наступлении непредвиденных ситуаций во время занятий спортом детей…',
                    'description' => null,
                    'date' => '2024-09-08T21:00:00+03:00',
                    'news_id' => '9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'content' => [
                        'time' => 1758181516083,
                        'blocks' => [
                            0 => [
                                'id' => 'EoMZPpUKAD',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Ипотека остаётся простым способом решения жилищного вопроса и сейчас самое время им воспользоваться. За последние три года ставки по кредитам на покупку квартир снизились до исторического минимума, а недвижимость в крупных городах России подешевела.  Как не упустить удачный момент, рассказываем в нашей инструкции.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'qIolG6PXOK',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Ипотека только на&nbsp;первый взгляд кажется сложным делом. Если&nbsp;разложить весь процесс на&nbsp;этапы&nbsp;— от&nbsp;оценки своей финансовой состоятельности до&nbsp;налогового вычета из&nbsp;бюджета, — все&nbsp;становится понятным.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => 'primary-k7',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'xOjlTSbR5a',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                            ],
                            3 => [
                                'id' => 'uAzmsN_4y2',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;1. Проведите финансовую подготовку',
                                    'level' => 3,
                                ],
                            ],
                            4 => [
                                'id' => '-li5_ugeE7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Львиную долю средств на&nbsp;покупку квартиры в&nbsp;новостройке вы&nbsp;получите в&nbsp;кредит от&nbsp;банка. Но&nbsp;некоторые сопутствующие расходы вам&nbsp;придётся оплатить самостоятельно. Их&nbsp;нужно запланировать заранее.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'lugPffm8hK',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Накопите на&nbsp;первоначальный взнос. Его&nbsp;требуют почти все&nbsp;банки. Минимальная необходимая сумма может быть разной. Например, стартовый взнос в&nbsp;Кубань Кредит банке начинается от&nbsp;10%;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Выделите деньги на&nbsp;ремонт вашей будущей квартиры. Можно сэкономить, если&nbsp;в&nbsp;стоимость квартиры застройщик заранее включит отделку. Значит ипотека покроет&nbsp;её.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Заложите средства на&nbsp;расходы, связанные с&nbsp;покупкой квартиры в&nbsp;ипотеку. Например, на&nbsp;страховку. При&nbsp;покупке квартиры на&nbsp;первичном рынке может пригодиться страхование жизни, а&nbsp;после&nbsp;оформления квартиры в&nbsp;собственность понадобится страхование имущества. Комбинированный договор страхования обычно не&nbsp;превышает 1% от&nbsp;суммы, которую предстоит выплатить.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'IKfBtzQnFn',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                            ],
                            7 => [
                                'id' => '5qSMhLY444',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;2. Оцените параметры ипотеки',
                                    'level' => 3,
                                ],
                            ],
                            8 => [
                                'id' => 'rdYOmmsVeN',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Оценить, во&nbsp;сколько обойдётся покупка квартиры, и&nbsp;вычислить идеальные для&nbsp;вас&nbsp;параметры ипотеки (это&nbsp;соотношение размера платежа и&nbsp;сроков выплаты) можно в&nbsp;ипотечном калькуляторе. Он&nbsp;поможет вам&nbsp;сориентироваться, но&nbsp;помните, что&nbsp;банки при&nbsp;расчётах руководствуются двумя дополнительными факторами:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => '6AIJlyHUzX',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Ежемесячный доход заёмщика. Платёж будет составлять 45–60% от&nbsp;этой суммы. Даже&nbsp;если&nbsp;клиент утверждает, что&nbsp;готов годами жить на&nbsp;20% от&nbsp;зарплаты, а&nbsp;80% отдавать в&nbsp;счёт погашения кредита, банк вряд&nbsp;ли&nbsp;на&nbsp;это&nbsp;согласится. Высок риск, что&nbsp;при&nbsp;такой модели любая крупная покупка сразу&nbsp;же&nbsp;нарушит график платежей.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Возраст заёмщика. Банки стремятся распланировать график выплат так, чтобы&nbsp;последний платёж был&nbsp;внесён до&nbsp;того, как&nbsp;заёмщику исполнится 65&nbsp;лет.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'TvLLwJijTj',
                                'type' => 'responsive_image',
                                'data' => [
                                    'images' => [
                                        0 => [
                                            'group' => 'editor_section_xs',
                                            'hash' => '23d8d44cae2d1936667f54e4227b6b10f3feada5',
                                        ],
                                        1 => [
                                            'group' => 'editor_section_lg',
                                            'hash' => 'c9ff287ce3ea54986b370f0ac925fd855d872dc0',
                                        ],
                                        2 => [
                                            'group' => 'editor_section_xxl',
                                            'hash' => '024e7ff976fc7edb5a2fcd4a28ad90058b370bed',
                                        ],
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => 'DUCOIuMISk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Объёмы ипотечного кредитования в России',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => 'primary-k7',
                                    ],
                                ],
                            ],
                            12 => [
                                'id' => 'iaal-HbdBX',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                            ],
                            13 => [
                                'id' => 'lQSshMGTGX',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;3. Выберите способ покупки квартиры',
                                    'level' => 3,
                                ],
                            ],
                            14 => [
                                'id' => 'IkFFur0cRj',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Существует два&nbsp;способа приобретения квартиры в&nbsp;новостройках в&nbsp;ипотеку у&nbsp;застройщика:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            15 => [
                                'id' => 'VciIXYlngy',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Существует два&nbsp;способа приобретения квартиры в&nbsp;новостройках в&nbsp;ипотеку у&nbsp;застройщика:',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Договор купли-продажи (ДКП). Он&nbsp;заключается, если&nbsp;квартира уже&nbsp;готова.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            16 => [
                                'id' => 'Uj-JMuObMv',
                                'type' => 'quote',
                                'data' => [
                                    'text' => 'Поиски жилья и&nbsp;переговоры о&nbsp;его&nbsp;покупке иногда могут затянуться. Если&nbsp;есть&nbsp;возможность, лучше заранее получить одобрение заявки на&nbsp;ипотеку. Некоторые банки выдают его&nbsp;на&nbsp;достаточно длительный срок. Например, в&nbsp;Райффайзен банке решение о&nbsp;выдаче ипотеки остаётся актуальным 3&nbsp;месяца.',
                                    'caption' => '',
                                    'alignment' => 'left',
                                ],
                            ],
                            17 => [
                                'id' => 'Yqiwjrvzli',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                            ],
                            18 => [
                                'id' => 'bqtBzGS5fA',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;4. Выбор банка-партнёра и&nbsp;оформление ипотеки',
                                    'level' => 3,
                                ],
                            ],
                            19 => [
                                'id' => 'Agy6bnB87S',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Составьте список банков и&nbsp;тщательно изучите их&nbsp;условия выдачи ипотеки. На&nbsp;что&nbsp;стоит обратить внимание?',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            20 => [
                                'id' => 'I4hDfAMJW2',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Ставки по&nbsp;ипотеке, которые предлагают банки, и&nbsp;полную стоимость выдаваемых кредитов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Способы погашения кредита. У&nbsp;Кубань Кредит банка, к&nbsp;примеру, есть&nbsp;собственная крупная сеть банкоматов, а&nbsp;также&nbsp;банкоматы партнёров, через&nbsp;которые можно вносить платежи',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Предусматривает&nbsp;ли&nbsp;банк возможность частичного досрочного погашения кредита.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'Как&nbsp;банк подходит к&nbsp;оценке кредитоспособности заёмщика. В&nbsp;Райффайзен банке можно привлекать в&nbsp;качестве созаёмщиков, например, близких родственников, которые не&nbsp;будут значиться собственниками жилья. Банк учитывает даже&nbsp;доходы гражданских супругов и&nbsp;разрешает использовать для&nbsp;первоначального взноса материнский капитал. Все&nbsp;это&nbsp;помогает увеличить размер кредита.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            21 => [
                                'id' => 'MYdFYAdW8e',
                                'type' => 'table',
                                'data' => [
                                    'withHeadings' => true,
                                    'stretched' => false,
                                    'content' => [
                                        0 => [
                                            0 => 'Вес слитка',
                                            1 => '5',
                                            2 => '10',
                                            3 => '20',
                                            4 => '50',
                                            5 => '100',
                                        ],
                                        1 => [
                                            0 => 'Продажа',
                                            1 => '32 500',
                                            2 => '64 450',
                                            3 => '128 645',
                                            4 => '318 630',
                                            5 => '634 285',
                                        ],
                                    ],
                                ],
                            ],
                            22 => [
                                'id' => 'tiks9ThtBl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'После&nbsp;того&nbsp;как&nbsp;банк-партнёр выбран, необходимо собрать документы для&nbsp;заявки на&nbsp;ипотеку. Базовый набор:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            23 => [
                                'id' => 'MqHBLNTSFh',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Полностью заполненная анкета банка;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Паспорт и&nbsp;СНИЛС;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Справка 2-НДФЛ или&nbsp;справка по&nbsp;форме банка;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'Свидетельство о&nbsp;заключении или&nbsp;расторжении брака;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        4 => [
                                            'content' => 'Трудовая книжка.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            24 => [
                                'id' => 'J1W7ojM312',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                            ],
                            25 => [
                                'id' => 'eEtT_EHprX',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Этап №&nbsp;5. Оформление кредитного договора',
                                    'level' => 3,
                                ],
                            ],
                            26 => [
                                'id' => 'OFzYLc78T3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Кредитный договор подписывается после&nbsp;одобрения выбранного клиентом объекта. Можно заранее запросить шаблон, чтобы&nbsp;ознакомиться с&nbsp;условиями и&nbsp;прояснить непонятные вопросы. В&nbsp;чем&nbsp;нужно разобраться заранее?',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            27 => [
                                'id' => 'XrxEZ0473g',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'В&nbsp;финансовых параметрах: размере платежа, кредитной ставке и&nbsp;условиях её&nbsp;изменения. Просмотреть график платежей (это&nbsp;таблица, в&nbsp;которой указано, в&nbsp;какой день месяца и&nbsp;какую сумму необходимо вносить).',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'В&nbsp;условиях по&nbsp;досрочному (как&nbsp;полному, так&nbsp;и&nbsp;частичному) погашению. Они&nbsp;должны быть прописаны в&nbsp;кредитном договоре.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Если&nbsp;вас&nbsp;все&nbsp;устраивает, договор подписывается, и&nbsp;вы&nbsp;можете переходить к&nbsp;следующему этапу.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            28 => [
                                'id' => 'T0mRfncUYb',
                                'type' => 'delimiter',
                                'data' => [
                                ],
                            ],
                            29 => [
                                'id' => 'WyT2fF0vI4',
                                'type' => 'header',
                                'data' => [
                                    'text' => 'Шаг&nbsp;№&nbsp;6. Приёмка квартиры',
                                    'level' => 3,
                                ],
                            ],
                            30 => [
                                'id' => 'i9W7I4_ge5',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Чаще всего банк сам&nbsp;перечисляет средства на&nbsp;счёт продавца после&nbsp;того, как&nbsp;он&nbsp;направит в&nbsp;банк необходимые документы, и&nbsp;сделка с&nbsp;ним&nbsp;будет завершена. Но&nbsp;договором могут быть предусмотрены другие варианты передачи денег, при&nbsp;которых вам&nbsp;потребуется самостоятельно посетить банк со&nbsp;всеми документами. После&nbsp;этого&nbsp;останется провести ещё&nbsp;одну процедуру&nbsp;— подписать акт&nbsp;приёма-передачи и&nbsp;получить ключи (если&nbsp;новостройка уже&nbsp;построена).',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            31 => [
                                'id' => 'CfBMOTM5Zd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'При&nbsp;сдаче дома покупателю необходимо полностью проверить квартиру и&nbsp;убедиться, что&nbsp;она&nbsp;соответствует тем&nbsp;параметрам, которые изначально были указаны в&nbsp;договоре. Обычно менеджер, который ведёт приёмку, выдаёт покупателю дефектный акт, в&nbsp;который тот&nbsp;может внести все&nbsp;недочёты. После&nbsp;того как&nbsp;недочёты будут исправлены, скорее всего менеджер пригласит вас&nbsp;на&nbsp;повторную приёмку.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            32 => [
                                'id' => 'zikAskVtaq',
                                'type' => 'video_poster',
                                'data' => [
                                    'poster_hash' => '1b902e29eb6b53183575f0f39e84c7d1f17d0421',
                                    'video_hash' => '1725e50d6fac94131dcd814d0e17dc1b53b6849f',
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                5 => [
                    'title' => 'В ЮниКредит Банке состоялся «День донора»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-06-03T09:15:00+03:00',
                    'news_id' => '01994d70-ac59-7121-bc09-f64b0d3867c9',
                    'content' => [
                        'time' => 1757941932325,
                        'blocks' => [
                            0 => [
                                'id' => 'pMCFCnjLYu',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;центральном офисе ЮниКредит Банка в&nbsp;Москве 31&nbsp;мая, традиционно в&nbsp;преддверии Международного Дня защиты детей, состоялась благотворительная акция «День донора», организованная совместно с&nbsp;фондом помощи детям с&nbsp;онкогематологическими и&nbsp;иными тяжелыми заболеваниями «Подари жизнь».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '30mHm-4osh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«День донора» проходит в&nbsp;Банке уже пятый год подряд, в&nbsp;двух основных офисах Москвы&nbsp;— в&nbsp;головном офисе и&nbsp;бизнес-центре «Nagatino i-Land». В&nbsp;«Nagatino i-Land», как правило, акция проходит во&nbsp;втором полугодии.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'VJnpz0Ka2U',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«В&nbsp;ЮниКредит Банке мы&nbsp;придаем большое значение как социально ответственному подходу к&nbsp;деятельности, так и&nbsp;поддержанию позитивной рабочей атмосферы. «День донора»&nbsp;— это прекрасный пример совмещения двух этих направлений: мы&nbsp;помогаем нашим сотрудникам стать донорами в&nbsp;офисе и&nbsp;в&nbsp;рабочее время, а&nbsp;общее участие в&nbsp;добром деле сплачивает и&nbsp;мотивирует коллектив»,&nbsp;— комментирует Валентин Тимаков, директор департамента по&nbsp;работе с&nbsp;персоналом ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '3TXoQbxscq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '««День донора» стал нашей хорошей традицией, которая на&nbsp;протяжении уже пяти лет объединяет сотрудников. С&nbsp;каждым годом участников становится все больше, они ответственно готовятся, соблюдают необходимую диету. Все наши доноры понимают, что это большое и&nbsp;доброе дело&nbsp;— спасать чью-то жизнь»,&nbsp;— комментирует благотворительную акцию Лаура Андронова, начальник управления корпоративного имиджа и&nbsp;коммуникаций ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => '1CxdqVuVoF',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;акции 31&nbsp;мая приняли участие более 90&nbsp;сотрудников Банка, 58&nbsp;из&nbsp;которых стали донорами. Было собрано более 26&nbsp;литров крови, которые поступят в&nbsp;Центр детской онкологии, гематологии и&nbsp;иммунологии имени Дмитрия Рогачёва. Кроме того, сотрудники ЮниКредит Банка не&nbsp;ограничились сдачей крови&nbsp;— они сделали личные пожертвования благотворительному фонду «Подари жизнь», партнеру Банка и&nbsp;организатору акции.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                6 => [
                    'title' => 'График работы филиалов, дополнительных офисов  и&nbsp;Информационного центра ЮниКредит Банка с 28 декабря 2024 г.  по 8 января 2025 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-03-03T00:00:00+03:00',
                    'news_id' => '9e6e1e53-fba2-4325-9049-af9d5bb6c33b',
                    'content' => [
                        'time' => 1759324831581,
                        'blocks' => [
                            0 => [
                                'id' => 'R28iJYh28i',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В связи с новогодними праздниками график работы дополнительных офисов, филиалов и Информационного центра ЮниКредит Банка будет изменен.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-subtitle',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'lk2EU4crju',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => '28&nbsp;декабря 2024&nbsp;года филиалы и&nbsp;дополнительные офисы осуществляют обслуживание до&nbsp;16:00 (проведение кассовых операций до&nbsp;14:00).',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => '29, 30&nbsp;и&nbsp;31&nbsp;декабря 2024&nbsp;года, а&nbsp;также с&nbsp;1&nbsp;по&nbsp;8&nbsp;января 2025&nbsp;года филиалы и&nbsp;дополнительные офисы не&nbsp;работают.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Списание платежей по&nbsp;кредитам розничных клиентов и&nbsp;клиентов малого и&nbsp;среднего бизнеса будет осуществляться в&nbsp;соответствии с&nbsp;графиком, с&nbsp;которым вы&nbsp;можете ознакомиться по&nbsp;ссылке.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'С&nbsp;29&nbsp;декабря 2024&nbsp;года по&nbsp;8&nbsp;января 2025&nbsp;года в&nbsp;мобильном приложении Mobile.UniCredit и&nbsp;интернет-банке Enter.UniCredit в&nbsp;разделе «Ваши бонусы» будет недоступна конвертация бонусных баллов. Если&nbsp;вы&nbsp;планировали провести конвертацию накопленных баллов, просим осуществить её&nbsp;заранее. С&nbsp;9&nbsp;января 2025&nbsp;года опция снова будет доступна.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'BmQgkaUwbV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Обслуживание по&nbsp;горячей линии предприятий малого и&nbsp;среднего бизнеса, а&nbsp;также обслуживание RCI leasing по&nbsp;телефонам Информационного центра банка не&nbsp;осуществляется с&nbsp;29&nbsp;декабря 2024&nbsp;года по&nbsp;8&nbsp;января 2025&nbsp;года. При&nbsp;этом обслуживание физических лиц, держателей пластиковых карт и&nbsp;клиентов UniCredit Prime Club по&nbsp;телефонам Информационного центра банка и&nbsp;в&nbsp;чате мобильного приложения Mobile.UniCredit ведётся круглосуточно, без&nbsp;выходных.&nbsp;&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                7 => [
                    'title' => 'Группа UniCredit получила сертификат Top Employer 2019 в Европе. ЮниКредит Банк получил сертификат лучшего работодателя Top Employer 2019 в России',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-02-01T12:30:00+03:00',
                    'news_id' => '01994d68-6881-72a4-b6fc-6126c4437f68',
                    'content' => [
                        'time' => 1757941746045,
                        'blocks' => [
                            0 => [
                                'id' => 'm9VmWxZnPn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Группа UniCredit рада сообщить о&nbsp;получении уже второй год подряд сертификата&nbsp;<b>лучшего работодателя от&nbsp;Top Employers Institute</b>, подтвердившего высокие стандарты работы с&nbsp;персоналом в&nbsp;Группе и&nbsp;ее&nbsp;статус отличного места для работы.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'B6djLU_DZ0',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Ежегодное международное исследование, проводимое Top Employers Institute, определяет лучших работодателей по&nbsp;всему миру&nbsp;— тех, кто создает прекрасные условия труда для сотрудников, воспитывает и&nbsp;развивает таланты на&nbsp;всех уровнях организации.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'xvgLeNm5u8',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Группа UniCredit получила сертификат European Top Employer благодаря сертификатам, полученным в&nbsp;Италии, Германии, России, Хорватии и&nbsp;Болгарии. АО&nbsp;ЮниКредит Банк получил сертификат Top Employer уже в&nbsp;седьмой раз.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'kFUqI3lLQv',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Процесс сертификации Top Employers основан на&nbsp;глубоком анализе на&nbsp;предмет соответствия необходимым стандартам. Все ответы прошли независимый аудит, что подтверждает превосходные условия труда в&nbsp;Группе UniCredit и&nbsp;ее&nbsp;принадлежность к&nbsp;узкому кругу компаний, получивших эти престижные сертификаты.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'Ks4keegnnm',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Top Employers Institute оценивал условия труда в&nbsp;Группе UniCredit по&nbsp;следующим критериям:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'o69AiEgfJN',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Стратегия по&nbsp;развитию талантов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Планирование трудовых ресурсов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Привлечение талантов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'Адаптация',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        4 => [
                                            'content' => 'Обучение и&nbsp;развитие сотрудников',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        5 => [
                                            'content' => 'Оценка результатов работы сотрудников',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        6 => [
                                            'content' => 'Развитие лидерства',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        7 => [
                                            'content' => 'Управление карьерой и&nbsp;преемственностью',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        8 => [
                                            'content' => 'Системы вознаграждения',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        9 => [
                                            'content' => 'Культура',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'NXBW7coSMN',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Получение сертификата лучшего работодателя Европы второй год подряд подтверждает, что Группа UniCredit продолжает инвестировать в&nbsp;своих сотрудников, способствуя их&nbsp;развитию и&nbsp;создавая позитивную атмосферу на&nbsp;работе, где все сотрудники чувствуют себя вовлеченными и&nbsp;активно способствуют развитию Группы. Наша цель&nbsp;— быть одним из&nbsp;лучших работодателей финансового сектора Европы и&nbsp;для этого мы&nbsp;предпринимаем конкретные действия, фокусируясь на&nbsp;многообразии, инклюзии, уважении и&nbsp;этике»,&nbsp;— говорит&nbsp;<b>Паоло Корнетта, глава Подразделения по</b><b>&nbsp;</b><b>управлению человеческим капиталом&nbsp;</b><b>UniCredit</b><b>.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => '47wjD1rrob',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«ЮниКредит Банк придает огромное значение созданию отличных условий труда для сотрудников. Признание лучшим работодателем уже в&nbsp;седьмой раз подтверждает, что мы&nbsp;находимся на&nbsp;правильном пути. Каждый год мы&nbsp;проводим опрос сотрудников, чтобы на&nbsp;основании его результатов стать еще лучше как работодатель. Кроме того, мы&nbsp;внимательно следим за&nbsp;современными трендами рынка труда как в&nbsp;России, так и&nbsp;за&nbsp;рубежом, чтобы внедрять наиболее успешные передовые практики в&nbsp;нашем Банке»,&nbsp;— говорит&nbsp;<b>Валентин Тимаков, директор Департамента по</b><b>&nbsp;</b><b>работе с</b><b>&nbsp;</b><b>персоналом ЮниКредит Банка.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                8 => [
                    'title' => 'Цифровые дебетовые карты Cash&Back<br class=“d-none@xs”>Extra, Prime платёжной системы «Мир»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T00:00:00+03:00',
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba4',
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                    'locale' => 'ru',
                ],
                9 => [
                    'title' => 'Digital debit cards Cash&Back,<br class=“d-none@xs”>Extra, Prime of the Mir payment system',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T00:00:00+03:00',
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba4',
                    'content' => null,
                    'locale' => 'en',
                ],
                10 => [
                    'title' => 'Стратегия «Ликвидные инвестиции» <br class=“d-none@xs”>от ЮниКредит банка и ТКБ Инвестмент',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T00:00:00+03:00',
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba6',
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                    'locale' => 'ru',
                ],
                11 => [
                    'title' => 'Инвестиционное страхование жизни <br class=“d-none@xs”>с доверительным управлением',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T00:00:00+03:00',
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba5',
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                    'locale' => 'ru',
                ],
                12 => [
                    'title' => 'Изменения в правилах обслуживания карт <br class=“d-none@xs”>АО ЮниКредит Банка',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T00:00:00+03:00',
                    'news_id' => '9e119e42-b968-48fa-99dc-8a2bddc8aba7',
                    'content' => [
                        'blocks' => [
                        ],
                    ],
                    'locale' => 'ru',
                ],
                13 => [
                    'title' => 'Проект ЮниКредит Банка «Ты можешь помочь» — лауреат премии «Финансовая сфера»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-04-02T09:15:00+03:00',
                    'news_id' => '01994d6d-6710-7210-938f-b77bddda862c',
                    'content' => [
                        'time' => 1757941220763,
                        'blocks' => [
                            0 => [
                                'id' => '8GDg1PMyVr',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '29&nbsp;марта состоялась восьмая по&nbsp;счету церемония вручения премии «Финансовая сфера», в&nbsp;рамках которой экспертное сообщество подвело итоги голосования в&nbsp;секции «Банки и&nbsp;платежные сервисы». Проект ЮниКредит Банка «Ты&nbsp;можешь помочь» вошел в&nbsp;топ-3 победителей в&nbsp;номинации «Социальный проект».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'Zo2OSb1hIR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Ты&nbsp;можешь помочь»&nbsp;— ежегодный конкурс на&nbsp;лучшую идею благотворительного проекта, который проходит среди сотрудников Банка. В&nbsp;жюри входят ведущие внешние эксперты по&nbsp;благотворительности и&nbsp;топ-менеджеры ЮниКредит Банка. Идея конкурса родилась в&nbsp;2010 году и&nbsp;в&nbsp;ходе консультаций с&nbsp;благотворительным фондом Charity Aid Foundation была создана схема реализации, включающая направления, критерии оценки, бюджет, состав жюри, сроки проведения и&nbsp;формат заявки. При разработке условий Банк стремился поддержать инициативы сотрудников в&nbsp;сфере благотворительной деятельности. Учитывались такие факторы, как возможность вовлекать сотрудников и&nbsp;стейкхолдеров в&nbsp;качестве активных участников партнерских проектов, а&nbsp;также программ, направленных на&nbsp;решение социальных вопросов и&nbsp;развитие волонтерской деятельности в&nbsp;целом. С&nbsp;2010 года было реализовано более 20&nbsp;благотворительных проектов на&nbsp;общую сумму около 15&nbsp;000&nbsp;000&nbsp;рублей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'XIb4uxPO1Y',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Благодаря конкурсу «Ты&nbsp;можешь помочь» мы&nbsp;получили дополнительный инструмент, позволяющий активно вовлекать сотрудников в&nbsp;проекты социальной ответственности, находить идеи благотворительных проектов, отвечающих таким критериям, как достоверность, возможность достижения конкретного и&nbsp;измеримого результата, надежность партнеров»,&nbsp;— комментирует результаты премии Лаура Андронова, начальник управления корпоративного имиджа и&nbsp;коммуникаций ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'qILNCjKKf3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Премия «Финансовая сфера» является профессиональным отраслевым событием, организованная деловым журналом «Банковское обозрение», и&nbsp;проходит дважды в&nbsp;год. Победители определяются путем закрытого голосования экспертного совета, в&nbsp;котором представлены специалисты отрасли.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                14 => [
                    'title' => 'Финансовые результаты российских подразделений в отчетности Группы UniCredit (UniCredit S.p.A.) за 4-й квартал 2016 г. и 2016 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-02-09T17:30:00+03:00',
                    'news_id' => '01994d94-9f97-70db-8db7-80ff6fd40c49',
                    'content' => [
                        'time' => 1757943204429,
                        'blocks' => [
                            0 => [
                                'id' => 'DA0QR679A1',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сегодня Группа UniCredit (UniCredit S.p.A.) объявила предварительные результаты за 4-й квартал 2016 г. и 2016 г. и опубликовала консолидированную отчетность за 2016 год и по состоянию на 31 декабря 2016 года. Информация доступна на официальном сайте&nbsp; UniCredit S.p.A. www.unicreditgroup.eu по ссылке&nbsp;<a href="https://www.unicreditgroup.eu/en/investors/group-results.html" target="_blank">https://www.unicreditgroup.eu/en/investors/group-results.html</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'MbyXHEuv9O',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В информации, размещенной на сайте Группы UniCredit, в том числе приведены результаты финансово-хозяйственной деятельности Группы в России, раскрытые в консолидированной отчетности UniCredit S.p.A. и включающие данные по российским компаниям Группы: АО ЮниКредит Банк, ООО «ЮниКредит Лизинг» и ООО «УКТАМ РУ». Данные в таблице могут незначительно отличаться от официальной отчетности UniCredit S.p.A. и презентации по причине округления чисел.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                15 => [
                    'title' => 'UniCredit Foundation поддержал российские социальные проекты на сумму 30 тысяч евро',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-06-09T17:00:00+03:00',
                    'news_id' => '01994d95-f99b-700e-8b51-fec4200a098c',
                    'content' => [
                        'time' => 1758803137001,
                        'blocks' => [
                            0 => [
                                'id' => 'eZXe-9N54J',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Фонд Группы UniCredit&nbsp;<b>UniCredit Foundation</b>&nbsp;в&nbsp;рамках инициативы&nbsp;<b>Call for Europe 2020</b>&nbsp;поддержал 3&nbsp;благотворительных проекта российских фондов на&nbsp;общую сумму 30&nbsp;тысяч евро.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'A4c7nO691j',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Инициатива<b>&nbsp;Call for Europe</b>, которая проходила уже во&nbsp;второй раз,<b>&nbsp;</b>была анонсирована в&nbsp;декабре 2020 года с&nbsp;целью выявить и&nbsp;поддержать социальные проекты для помощи нуждающимся детям в&nbsp;странах Европ, кроме Италии, где представлена Группа UniCredit. Общая сумма, предоставленная фондом на&nbsp;благотворительные цели, составила 360 тысяч евро, которые были распределены между фондами и&nbsp;НКО в&nbsp;12&nbsp;странах присутствия Группы UniCredit и&nbsp;направлены на&nbsp;реализацию в&nbsp;общей сложности 48&nbsp;проектов.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '7Zbkcs1HfA',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Маурицио Беретта, председатель UniCredit Foundation</b>: «Инициатива Call for Europe позволяет нам продолжать повышать осведомленность о&nbsp;нуждах детей по&nbsp;всей Европе, вовлекая все банки Группы UniCredit в&nbsp;процесс активного отслеживания соответствующих благотворительных проектов в&nbsp;своих странах и&nbsp;участия в&nbsp;них. Это соответствует нашей общей цели, которая выражается в&nbsp;поддержке актуальных потребностей всех местных сообществ и&nbsp;постоянной работе над созданием позитивной социальной среды в&nbsp;странах присутствия Группы UniCredit».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'ydfBGv3tst',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'От&nbsp;России гранты&nbsp;<b>UniCredit Foundation</b>&nbsp;получили: благотворительный фонд помощи больным муковисцидозом «Во&nbsp;имя жизни», благотворительный фонд «АиФ. Доброе сердце» и&nbsp;благотворительный фонд помощи хосписам «Вера».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'UGS3subX11',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Проект&nbsp;<b>«Скорая помощь»&nbsp;</b>благотворительного фонда&nbsp;<b>«Во&nbsp;имя жизни»&nbsp;</b>получил грант в&nbsp;размере 11&nbsp;тысяч евро. Средства будут использованы на&nbsp;приобретение жизненно необходимых, дорогостоящих лекарственных препаратов подопечным фонда&nbsp;— детям инвалидам до&nbsp;18&nbsp;лет, страдающим заболеванием муковисцидоз.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => '-19rQURqPH',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '10&nbsp;тысяч евро выделено на&nbsp;проект&nbsp;<b>«Пульмонология»</b>,<b>&nbsp;</b>который реализует благотворительный фонд&nbsp;<b>«АиФ. Доброе сердце»</b>. В&nbsp;рамках проекта c&nbsp;НИКИ педиатрии&nbsp;им. академика Ю.&nbsp;Е.&nbsp;Вельтищева планируется провести генетические анализы с&nbsp;применением современных методов молекулярной диагностики (полноэкзомное секвенирование) для детей с&nbsp;тяжелыми пульмонологическими заболеваниями. Это даст возможность подобрать для них индивидуальную, более точную и&nbsp;эффективную терапию, спрогнозировать дальнейшее течение болезни.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'kqH0S23aGt',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Грант в&nbsp;размере 9&nbsp;тысяч евро выделен на&nbsp;проект&nbsp;<b>«Базовый набор»&nbsp;</b>благотворительного фонда&nbsp;<b>«Вера»</b>. Этот долгосрочный проект также входил в&nbsp;число победителей инициативы Call for Europe в&nbsp;2020&nbsp;году. Фонд помогает семьям с&nbsp;неизлечимо больными детьми по&nbsp;всей России. Базовый набор&nbsp;— это первое, что получают семьи с&nbsp;тяжелобольными детьми при вступлении в&nbsp;программу постоянной поддержки фонда.&nbsp;20&nbsp;таких семей получат медицинские аппараты для мониторинга и&nbsp;первой помощи при проблемах с&nbsp;дыханием. В&nbsp;набор входят пульсоксиметр для непрерывного отслеживания пульса и&nbsp;уровня насыщения крови кислородом, аспиратор для очистки дыхательных путей и&nbsp;Мешок Амбу для временной искусственной вентиляции легких, а&nbsp;также расходные материалы к&nbsp;ним.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'RmLuPGvPPJ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => 'KqLzTYjbMT',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>О&nbsp;UniCredit Foundation</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => 'YlVCee05B2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'UniCredit Foundation&nbsp;- это корпоративный фонд, основанный Группой UniCredit в&nbsp;2003&nbsp;году, чтобы вносить свой вклад в&nbsp;развитие солидарности и&nbsp;благотворительности в&nbsp;сообществах и&nbsp;регионах, где работает Группа, в&nbsp;основном&nbsp;— в&nbsp;странах ее&nbsp;присутствия. С&nbsp;помощью финансовых ресурсов и&nbsp;навыков управления UniCredit Foundation поддерживает социально значимые и&nbsp;инновационные проекты местных НКО.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                16 => [
                    'title' => 'В ЮниКредит Банке завершена благотворительная акция «Освободи свой шкаф»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-06-04T15:00:00+03:00',
                    'news_id' => '01994d84-f289-71b1-b6af-50c5901ef2da',
                    'content' => [
                        'time' => 1757942177013,
                        'blocks' => [
                            0 => [
                                'id' => 'Vl7b_TPG1z',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В центральном офисе ЮниКредит Банка в Москве в мае прошла благотворительная акция «Освободи свой шкаф», организованная в партнерстве с фондом «Второе дыхание». Банк сотрудничает с ним около 5 лет.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'q2_5x5X2y3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В рамках акции в течение 2 недель сотрудники могли принести ненужные вещи, которые затем передаются в благотворительный фонд. «Второе дыхание» организует их вторичное использование: вещи в отличном состоянии реализуются в магазине “Charity shop”, передаются в многодетные семьи, социальные приюты, дома престарелых, людям, попавшим в сложную жизненную ситуацию, а оставшаяся часть вещей поступает на переработку и утилизацию.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'tte-6NJdg5',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Акция “Освободи свой шкаф” проходит в Банке с 2015 года, все сотрудники всегда ждут ее с нетерпением. С одной стороны, это хорошая возможность разобрать гардероб с наступлением теплого времени года и избавиться от ненужных вещей, но, что более важно, акция помогает передать уже неиспользуемые вещи тем, кому они нужны и могут еще послужить. Что-то отправляется на переработку, и это ответственное отношение к окружающей среде», — комментирует Лаура Андронова, начальник управления корпоративного имиджа и коммуникаций ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '__jk2qq-eh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'По итогам двухнедельной акции было собрано почти 400 кг вещей:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'RK41fgJIBv',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => '62% собранной одежды переданы в качестве благотворительной помощи через фонд «Второе дыхание» в центры социального обслуживания, дома престарелых, ночлежки;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => '20% вещей были отобраны для реализации в одном из благотворительных магазинов Charity shop. Выручка от продажи одежды позволяет покрывать Charity shop расходы на благотворительность и операционные издержки по проекту;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => '10% вещей будут отправлены на вторичную переработку;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => '8% составила одежда, отправленная на утилизацию.&nbsp;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                17 => [
                    'title' => 'ЮниКредит Банк получил сертификат Top Employer 2018',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-02-05T14:00:00+03:00',
                    'news_id' => '01994d89-dc18-702c-abe4-7c311e878e1b',
                    'content' => [
                        'time' => 1757942498533,
                        'blocks' => [
                            0 => [
                                'id' => 'dZUAzIlmwA',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Группа UniCredit и&nbsp;АО&nbsp;ЮниКредит Банк получили официальные сертификаты лучшего работодателя «Top Employer», вручаемые ежегодно организацией Top Employers Institute за&nbsp;высокие стандарты работы с&nbsp;персоналом. ЮниКредит Банк получил сертификат Top Employer уже в&nbsp;шестой раз.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'tR_NM9y_Nq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Группа UniCredit получила сертификат European Top Employer благодаря сертификатам, полученным не&nbsp;только в&nbsp;России, но&nbsp;также в&nbsp;Болгарии, Хорватии, Германии и&nbsp;Италии.«Признание вновь лучшим работодателем в&nbsp;2018 году&nbsp;— повод для нашей радости и&nbsp;профессиональной гордости. Создание наилучших из&nbsp;возможных условий труда для наших сотрудников, а&nbsp;также поддержка людей в&nbsp;их&nbsp;профессиональном развитии, позволяющая им&nbsp;достигать все более высоких результатов&nbsp;— все это входит в&nbsp;число наших важнейших задач в&nbsp;российском ЮниКредит Банке. Подтверждение того, что наш Банк соответствует самым высоким европейским стандартам в&nbsp;сфере управления человеческим капиталом по&nbsp;таким категориям, как: Развитие лидерства, Обучение и&nbsp;развитие сотрудников, Оценка результатов работы сотрудников, Управление карьерой и&nbsp;преемственностью, Системы вознаграждения, Культура,&nbsp;— дает нам возможность гордиться и&nbsp;мотивирует на&nbsp;то, чтобы продолжать работать и&nbsp;становиться все более и&nbsp;более привлекательным работодателем на&nbsp;очень высококонкурентном российском банковском рынке»,&nbsp;— говорит&nbsp;<b>Джанлука Тотаро, директор Департамента по&nbsp;работе с&nbsp;персоналом ЮниКредит Банка.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'fdrtaDDDnz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Получение сертификации European Top Employers подтверждает, что Группа UniCredit инвестирует в&nbsp;сотрудников, полагаясь на&nbsp;их&nbsp;таланты и&nbsp;поддерживая их&nbsp;развитие. Благодаря тому, что мы&nbsp;поддерживаем баланс между работой и&nbsp;личной жизнью, мы&nbsp;создаем позитивную обстановку на&nbsp;работе, где сотрудники полностью вовлечены и&nbsp;активно способствую успеху Банка. Мы&nbsp;поддерживаем культуру, в&nbsp;которой ценится разнообразие, увеличивающее вклад каждого сотрудника в&nbsp;работу нашей Группы»,&nbsp;— говорит&nbsp;<b>Паоло Корнетта, глава Подразделения по&nbsp;управлению человеческим капиталом UniCredit.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'nprH0rm8JJ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Ежегодное международное исследование, проводимое Top Employers Institute, определяет лучших работодателей по&nbsp;всему миру&nbsp;— тех, кто создает прекрасные условия труда для сотрудников, воспитывает и&nbsp;развивает таланты на&nbsp;всех уровнях организации.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => '_mi9wFhbJv',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Процесс сертификации Top Employers основан на&nbsp;глубоком анализе на&nbsp;предмет соответствия необходимым стандартам. Все ответы прошли независимый аудит, что подтверждает превосходные условия труда в&nbsp;Группе UniCredit и&nbsp;принадлежность банка к&nbsp;узкому кругу компаний, получивших эти престижные сертификаты.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 't5lRRaZD4N',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Top Employers Institute оценивало условия труда в&nbsp;Группе UniCredit по&nbsp;следующим критериям:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => '2qiPaHaHjD',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Стратегия по&nbsp;развитию талантов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Планирование трудовых ресурсов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Адаптация',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'Обучение и&nbsp;развитие сотрудников',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        4 => [
                                            'content' => 'Оценка результатов работы сотрудников',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        5 => [
                                            'content' => 'Развитие лидерства',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        6 => [
                                            'content' => 'Управление карьерой и&nbsp;преемственностью',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        7 => [
                                            'content' => 'Системы вознаграждения',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        8 => [
                                            'content' => 'Культура',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                18 => [
                    'title' => 'Финансовые результаты российских подразделений в отчетности Группы UniCredit (UniCredit S.p.A.) за 4-й квартал 2019 г. и 2019 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2020-02-06T10:45:00+03:00',
                    'news_id' => '01994d8d-5eff-7226-a9f0-37a9ff58e29d',
                    'content' => [
                        'time' => 1757942729203,
                        'blocks' => [
                            0 => [
                                'id' => '4tKpWV2IlH',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сегодня Группа UniCredit (UniCredit S.p.A.) объявила результаты за&nbsp;4-й квартал 2019&nbsp;г.&nbsp;и&nbsp;2019&nbsp;г.&nbsp;и&nbsp;опубликовала консолидированную отчетность за&nbsp;2019 год и&nbsp;по&nbsp;состоянию на 31&nbsp;декабря 2019&nbsp;года. Информация доступна на&nbsp;официальном сайте UniCredit S.p.A.&nbsp;<a href="http://www.unicreditgroup.eu/" target="_blank">www.unicreditgroup.eu</a>&nbsp;по&nbsp;ссылке&nbsp;<a href="https://www.unicreditgroup.eu/en/investors/group-results.html" target="_blank">https://www.unicreditgroup.eu/en/investors/group-results.html</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'KhAVchas6p',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;информации, размещенной на&nbsp;сайте Группы UniCredit, в&nbsp;том числе приведены результаты финансово-хозяйственной деятельности Группы в&nbsp;России, раскрытые в&nbsp;консолидированной отчетности UniCredit S.p.A. и&nbsp;включающие данные по&nbsp;российским компаниям Группы: АО&nbsp;ЮниКредит Банк и&nbsp;ООО «ЮниКредит Лизинг».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                19 => [
                    'title' => 'Финансовые результаты российских подразделений в отчетности Группы UniCredit (UniCredit S.p.A.) за 4-й квартал 2018 г. и 2018 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-02-07T10:00:00+03:00',
                    'news_id' => '01994d8e-24a8-728c-b068-12109a4346e6',
                    'content' => [
                        'time' => 1757942781418,
                        'blocks' => [
                            0 => [
                                'id' => '5CHYlCbA5K',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сегодня Группа UniCredit (UniCredit S.p.A.) объявила результаты за&nbsp;4-й квартал 2018&nbsp;г.&nbsp;и&nbsp;2018&nbsp;г.&nbsp;и&nbsp;опубликовала консолидированную отчетность за&nbsp;2018 год и&nbsp;по&nbsp;состоянию на 31&nbsp;декабря 2018&nbsp;года. Информация доступна на&nbsp;официальном сайте UniCredit S.p.A.&nbsp;<a href="http://www.unicreditgroup.eu/" target="_blank">www.unicreditgroup.e</a><a href="http://www.unicreditgroup.eu/">u</a>&nbsp;по&nbsp;ссылке&nbsp;<a href="https://www.unicreditgroup.eu/en/investors/group-results.html" target="_blank">https://www.unicreditgroup.eu/en/investors/group-results.html</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'UNEF-lKQIq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;информации, размещенной на&nbsp;сайте Группы UniCredit, в&nbsp;том числе приведены результаты финансово-хозяйственной деятельности Группы в&nbsp;России, раскрытые в&nbsp;консолидированной отчетности UniCredit S.p.A. и&nbsp;включающие данные по&nbsp;российским компаниям Группы: АО&nbsp;ЮниКредит Банк и&nbsp;ООО «ЮниКредит Лизинг».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                20 => [
                    'title' => 'ЮниКредит Банк выступил расчетным банком благотворительного концерта «7 жизней»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-09-07T15:00:00+03:00',
                    'news_id' => '01994d8f-17aa-70c6-ad07-c07511495cdc',
                    'content' => [
                        'time' => 1757942843938,
                        'blocks' => [
                            0 => [
                                'id' => 'LyGS4WreDf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк выступил в качестве расчетного банка благотворительного концерта «<a href="http://7zhizney.ru/">7 жизней</a>», который прошел 6 сентября в СК «Олимпийский» при поддержке Правительства Москвы. Мероприятие объединило истории особенных людей, которые своим примером вдохновляют и убеждают в том, что нет ничего невозможного.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'RAILRKZt_s',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для каждого из 7 героев, которым было призвано помочь это мероприятие, выпущены именные карты АО ЮниКредит Банка. На них зачислены средства, собранные организаторами от продажи билетов, а также зачислялись пожертвования от физических лиц, сделанные во время мероприятия. Сбор пожертвований осуществлялся по технологии card2card (с карты на карту) в пользу того или иного участника на специальной страничке&nbsp;<a href="http://www.seven.unicredit.ru/">seven.unicredit.ru</a>&nbsp;(доступна до&nbsp; 23:59:59 по московскому времени 07.09.2018).',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'wqGw_jJ3wY',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Благотворительная деятельность ЮниКредит Банка охватывает ряд социально значимых направлений, в том числе оказание помощи людям с ограниченными возможностями, поэтому мы с удовольствием поддержали эту инициативу и выступим в роли расчетного банка, — комментирует Виктор Носов, директор департамента развития дистанционных каналов обслуживания ЮниКредит Банка. — Мы совместно с нашими партнерами подготовили платформу, специально адаптированную для мероприятия, которая позволяет без комиссии переводить средства с личной карты на карту героя, тем самым осуществить адресную поддержку участнику, чья история затронула больше всего».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'mn-LgZ9Z3P',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Это мероприятие организовали известные YouTube-блогеры: Амиран Сардаров («Дневник хача»), Андрей Афонин («Афоня ТВ»), Николай Соболев, Дмитрий Портнягин («Трансформатор»), Ида Галич, Дима Масленников и Big Russian Boss. Звездные гости: Баста, Matrang, Мот, Feduk, Елена Темникова, Саша T-Killah, Антон Беляев и Therr Maitz, ведущими выступили Михаил Галустян и Алла Михеева.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                21 => [
                    'title' => 'Финансовые результаты российских подразделений в отчетности Группы UniCredit (UniCredit S.p.A.) за 4-й квартал 2017г. и 2017 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-02-08T09:45:00+03:00',
                    'news_id' => '01994d8f-d93a-713d-9414-2975cb4ee223',
                    'content' => [
                        'time' => 1757942893594,
                        'blocks' => [
                            0 => [
                                'id' => '52uy2SG-3v',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сегодня Группа UniCredit (UniCredit S.p.A.) объявила результаты за&nbsp;4-й квартал 2017&nbsp;г.&nbsp;и&nbsp;2017&nbsp;г.&nbsp;и&nbsp;опубликовала консолидированную отчетность за&nbsp;2017 год и&nbsp;по&nbsp;состоянию на&nbsp;31 декабря 2017&nbsp;года. Информация доступна&nbsp;<a href="https://www.unicreditgroup.eu/en/investors/group-results.html" target="_blank">на&nbsp;официальном сайте UniCredit S.p.A.</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'C_eA8Vw1Ql',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;информации, размещенной на&nbsp;сайте Группы UniCredit, в&nbsp;том числе приведены результаты финансово-хозяйственной деятельности Группы в&nbsp;России, раскрытые в&nbsp;консолидированной отчетности UniCredit S.p.A. и&nbsp;включающие данные по&nbsp;российским компаниям Группы: АО&nbsp;ЮниКредит Банк, ООО «ЮниКредит Лизинг» и&nbsp;ООО «УКТАМ РУ».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                22 => [
                    'title' => 'ЮниКредит Банк определил победителей конкурса благотворительных проектов «Ты можешь помочь»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-08-08T13:30:00+03:00',
                    'news_id' => '01994d90-a66b-71c5-87dc-69b1a7b9a025',
                    'content' => [
                        'time' => 1758275896990,
                        'blocks' => [
                            0 => [
                                'id' => 'KmjNRtaJzx',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк подвел итоги ежегодного корпоративного конкурса на&nbsp;лучшую идею благотворительного проекта «Ты&nbsp;можешь помочь». В&nbsp;этом году на&nbsp;конкурс поступило 55&nbsp;заявок, 24&nbsp;из&nbsp;них&nbsp;— в&nbsp;рамках в&nbsp;специальной эко-номинации, участвовать в&nbsp;которой могли не&nbsp;только сотрудники Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '0ieBqO-LJt',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Жюри конкурса, в&nbsp;которое вошли руководители благотворительных фондов «Подсолнух» и&nbsp;«Жизнь как чудо», а&nbsp;также члены Совета по&nbsp;благотворительной деятельности ЮниКредит Банка, определило следующие проекты-победители:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'RwrjH0Pzjt',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'ordered',
                                    'meta' => [
                                        'counterType' => 'numeric',
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Приобретение наркозно-дыхательного аппарата Fabius Tiro для онкогематологического отделения химиотерапии Воронежской областной детской клинической больницы №&nbsp;1. Проектом занимается фонд «Добросвет».',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Создание социально-терапевтических творческих мастерских-студий для развития трудовых творческих навыков и&nbsp;предоставления возможности гармоничной и&nbsp;полноценной социальной адаптации и&nbsp;интеграции в&nbsp;общество детей и&nbsp;молодых людей с&nbsp;ментальными нарушениями и&nbsp;их&nbsp;семей. Будет реализовано РООИ «Аленький цветочек».',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Программа помощи детям-отказникам, находящимся в&nbsp;больницах Ростова-на-Дону; обеспечение их&nbsp;социально-бытовым уходом специального персонала. Реализуется фондом защиты брошенных младенцев «Я&nbsp;без мамы».',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'В&nbsp;эко-номинации победил лесовосстановительный проект «АЭРобика» благотворительного экологического фонда «Моя планета». Фонд высадит 11&nbsp;тыс. сосен для помощи в&nbsp;восстановлении выгоревшего леса&nbsp;— «зеленого щита» Челябинска.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '-AybACJMny',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Эти проекты получат финансирование от&nbsp;ЮниКредит Банка на&nbsp;общую сумму более 1,2 млн рублей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'PYKSEWdNEz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'При выборе победителей члены жюри учитывали такие факторы, как возможность достижения конкретного, измеримого и&nbsp;долгосрочного результата, реалистичность проекта, ясность механизма его реализации, надежность партнера проекта, возможность контроля выделенного бюджета.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                23 => [
                    'title' => 'Финансовые результаты российских подразделений в отчетности Группы UniCredit (UniCredit S.p.A.) за 1-й квартал 2018 г. – лучший результат за 1-й квартал за период с 2007 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-05-10T13:00:00+03:00',
                    'news_id' => '01994d9d-0ec0-73f2-a6cb-3807fa7b58b3',
                    'content' => [
                        'time' => 1757943758688,
                        'blocks' => [
                            0 => [
                                'id' => 'Y0333E9O2b',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сегодня Группа UniCredit (UniCredit S.p.A.) объявила результаты за&nbsp;1-й квартал 2018&nbsp;г., лучший результат за&nbsp;1-й квартал за&nbsp;период с&nbsp;2007&nbsp;г., и&nbsp;опубликовала консолидированную отчетность за&nbsp;1-й квартал 2018 года и&nbsp;по&nbsp;состоянию на&nbsp;31&nbsp;марта 2018&nbsp;года. Информация доступна на&nbsp;официальном сайте UniCredit S.p.A. www.unicreditgroup.eu&nbsp;<a href="https://www.unicreditgroup.eu/en/investors/group-results.html" target="_blank">по&nbsp;ссылке</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'JPseleWw8k',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;информации, размещенной на&nbsp;сайте Группы UniCredit, в&nbsp;том числе приведены результаты финансово-хозяйственной деятельности Группы в&nbsp;России, раскрытые в&nbsp;консолидированной отчетности UniCredit S.p.A. и&nbsp;включающие данные по&nbsp;российским компаниям Группы: АО&nbsp;ЮниКредит Банк и&nbsp;ООО «ЮниКредит Лизинг».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                24 => [
                    'title' => 'Финансовые результаты российских подразделений в отчетности Группы UniCredit (UniCredit S.p.A.) за 4-й квартал 2020 г. и 2020 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-02-11T09:00:00+03:00',
                    'news_id' => '01994d9d-b9dc-719c-bb4d-34fc2ab9582f',
                    'content' => [
                        'time' => 1757943803554,
                        'blocks' => [
                            0 => [
                                'id' => 'F9R2hvhJRU',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сегодня Группа UniCredit (UniCredit S.p.A.) объявила результаты за&nbsp;4-й квартал 2020&nbsp;г.&nbsp;и&nbsp;2020&nbsp;г.&nbsp;и&nbsp;опубликовала консолидированную отчетность за&nbsp;2020 год и&nbsp;по&nbsp;состоянию на&nbsp;31 декабря 2020&nbsp;года.&nbsp;<a href="https://www.unicreditgroup.eu/en/investors/group-results.html" target="_blank">Информация доступна на&nbsp;официальном сайте UniCredit S.p.A.</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'FpQJNaudKd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;информации, размещенной на&nbsp;сайте Группы UniCredit, в&nbsp;том числе приведены результаты финансово-хозяйственной деятельности Группы в&nbsp;России, раскрытые в&nbsp;консолидированной отчетности UniCredit S.p.A. и&nbsp;включающие данные по&nbsp;российским компаниям Группы: АО&nbsp;ЮниКредит Банк и&nbsp;ООО «ЮниКредит Лизинг».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                25 => [
                    'title' => 'RAEX (Эксперт РА) повысил рейтинг компании «ЮниКредит Лизинг» до максимально возможного уровня ruААА',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-03-12T12:45:00+03:00',
                    'news_id' => '01994da7-b6eb-73a9-a219-c336ec8449c6',
                    'content' => [
                        'time' => 1757944456885,
                        'blocks' => [
                            0 => [
                                'id' => 'aEINFPSWfs',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Рейтинговое агентство RAEX (Эксперт&nbsp;РА) повысило рейтинг кредитоспособности лизинговой компании&nbsp;<b></b>до&nbsp;уровня ruААА и&nbsp;установило стабильный прогноз. Ранее у&nbsp;компании действовал рейтинг на&nbsp;уровне ruАА со&nbsp;стабильным прогнозом.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'dZuGMl0Q4M',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Позитивное влияние оказала положительная динамика лизингового портфеля и&nbsp;доли собственных средств в&nbsp;структуре источников финансирования деятельности. Также агентство положительно оценивает рост эффективности бизнеса и&nbsp;снижение уровня текущей долговой нагрузки.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '41ElRvfbfa',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Поддержку рейтингу по-прежнему оказывают низкий уровень просроченной задолженности по&nbsp;договорам лизинга и&nbsp;высокий уровень диверсификации лизингового портфеля по&nbsp;видам оборудования и&nbsp;по&nbsp;клиентам. Также позитивное влияние на&nbsp;рейтинговую оценку оказало снижение приемлемого уровня концентрации привлеченных средств на&nbsp;неаффилированных кредиторах, а&nbsp;также высокий уровень покрытия сделок авансами и&nbsp;дополнительным обеспечением.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'w8fMkksKaL',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«ЮниКредит Лизинг высоко ценит оценку Агентства RAEX (Эксперт&nbsp;РА) и&nbsp;рассматривает это, как повод подвести итоги очередного этапа развития компании, а&nbsp;также поставить перед собой новые амбициозные задачи. ЮниКредит Лизинг старается не&nbsp;только предоставлять выгодные условия и&nbsp;привлекательные продукты, но&nbsp;и&nbsp;соблюдать сбалансированную рисковую политику. Это залог стабильности нашей компании как надежного поставщика лизинговых услуг в&nbsp;долгосрочной перспективе», отмечает&nbsp;<b>генеральный директор ЮниКредит Лизинг Александр Клюев</b>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                26 => [
                    'title' => 'UniCredit Foundation: 449 социально значимых проекта в 15 странах Европы были профинансированы с помощью пожертвований на сумму около 2,5 млн евро',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-04-12T15:15:00+03:00',
                    'news_id' => '01994da9-42ca-7049-bf9a-f0fee187f7a3',
                    'content' => [
                        'time' => 1757944555942,
                        'blocks' => [
                            0 => [
                                'id' => 'D7wdRn0JVk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Сотрудники Группы UniCredit сделали свыше 11&nbsp;000&nbsp;пожертвований, каждое из&nbsp;них было удвоено UniCredit Foundation.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '9RjIi7RupZ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'UniCredit Foundation представил результаты&nbsp;<b>14-й ежегодной программы Gift Matching Program</b>, в&nbsp;рамках которой сотрудники Группы UniCredit из&nbsp;15&nbsp;стран Европы, в&nbsp;число которых входит и&nbsp;Россия, делают пожертвования на&nbsp;поддержку проектов различных некоммерческих организаций (НКО). UniCredit Foundation участвует в&nbsp;каждом проекте, удваивая объем пожертвований, поддерживая вовлеченность своих сотрудников и&nbsp;увеличивая вклад в&nbsp;каждый проект.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '10zMpRBI74',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;2016 году было сделано свыше 11&nbsp;000&nbsp;пожертвований, что позволило направить около 2,5 миллионов евро на&nbsp;реализацию 449&nbsp;проектов. С&nbsp;2003 года UniCredit Foundation и&nbsp;сотрудники Группы поддержали свыше 5000&nbsp;проектов, а&nbsp;общая сумма пожертвований составила 45&nbsp;миллионов евро.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'zPEJdk103h',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Сотрудники Группы UniCredit продолжают демонстрировать свою ответственность и&nbsp;общий дух солидарности. Поддерживая работу НКО в&nbsp;разных странах, они вносят свой вклад в&nbsp;жизнь общества&nbsp;— сильного, продуктивного&nbsp;и, может быть, самое важное, объединенного. Именно поэтому уже 14&nbsp;лет мы&nbsp;поддерживаем достойные организации, которые доказывают свою веру в&nbsp;такое общество, работая для достижения важных для всех результатов»,&nbsp;— прокомментировал результаты 2016 года&nbsp;<b>Маурицио Каррара</b>, Президент UniCredit Foundation.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                27 => [
                    'title' => 'ЮниКредит Банк провел праздник для детей сотрудников Kids’ Day',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-06-11T13:00:00+03:00',
                    'news_id' => '01994d9e-b4a9-715c-8db6-5949cd326010',
                    'content' => [
                        'time' => 1758303814213,
                        'blocks' => [
                            0 => [
                                'id' => 'P1uiaGN4yQ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '7&nbsp;июня ЮниКредит Банк провел праздник для детей сотрудников&nbsp;<b>Kids’ Day</b>: центральный офис в&nbsp;Москве открыл свои двери для более чем 60&nbsp;юных гостей в&nbsp;возрасте от&nbsp;6&nbsp;до&nbsp;13&nbsp;лет. Ребята были разделены на&nbsp;2&nbsp;группы&nbsp;— «6-10&nbsp;лет» и&nbsp;«11–13&nbsp;лет», для каждой из&nbsp;которых была разработана специальная деловая часть.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'RQ8kr0blGH',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Старшая группа после обзорной экскурсии по&nbsp;этажам послушала лекцию о&nbsp;банковской системе в&nbsp;общем и&nbsp;о&nbsp;ЮниКредит Банке в&nbsp;частности, а&nbsp;также поучаствовала в&nbsp;бизнес-игре: «юные банкиры» должны были выдать кредит компании для расширения бизнеса. Младшая группа в&nbsp;это время была занята не&nbsp;менее интересными и&nbsp;важными задачами: им&nbsp;предстояло создать валюту, с&nbsp;помощью которой старшая группа смогла&nbsp;бы выдать кредит.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '_a3e7YRyY5',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'После того, как все рабочие моменты были завершены и&nbsp;обе группы на&nbsp;отлично справились со&nbsp;своими обязанностями, ребята пошли осматривать рабочие места своих родителей и&nbsp;знакомиться с&nbsp;их&nbsp;коллегами.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'W8PaNw1rU8',
                                'type' => 'image',
                                'data' => [
                                    'caption' => '',
                                    'withBorder' => false,
                                    'withBackground' => false,
                                    'stretched' => false,
                                    'file' => [
                                        'url' => '/content/dam/cee2020-pws-ru/press/2019/unicreditbank00326.jpg',
                                        'id' => 11718,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'cnoVn3-sW7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Финалом дня стала общая для всех детей развлекательная программа. Тематические фотографии, создание магнитов в&nbsp;виде монет, знакомство с&nbsp;работой настоящей счетной машины, заводные игры с&nbsp;аниматорами, зажигательное «Тесла шоу» и&nbsp;памятные подарки от&nbsp;Банка наполнили невероятными эмоциями не&nbsp;только детей, но&nbsp;и&nbsp;их&nbsp;родителей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'O37nrHjSxW',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Мы&nbsp;с&nbsp;нашим Департаментом по&nbsp;работе с&nbsp;персоналом провели этот день в&nbsp;первый раз и&nbsp;теперь уверены, что не&nbsp;в&nbsp;последний. Kids’ Day дал родителям возможность пригласить детей прямо в&nbsp;офис и&nbsp;показать, где и&nbsp;как они проводят свой рабочий день. Мы&nbsp;смогли удовлетворить любопытство маленьких гостей&nbsp;— теперь они знают, как устроен банк изнутри»,&nbsp;— говорит Лаура Андронова, начальник Управления корпоративного имиджа и&nbsp;коммуникаций ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                28 => [
                    'title' => 'ЮниКредит Банк подвел итоги конкурса благотворительных проектов «Ты можешь помочь»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-08-11T10:00:00+03:00',
                    'news_id' => '01994da5-f6a1-7206-8f64-7cd3b88a680c',
                    'content' => [
                        'time' => 1758802892808,
                        'blocks' => [
                            0 => [
                                'id' => 'nISeQdqqyV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк подвел итоги конкурса благотворительных проектов&nbsp;<b>«Ты&nbsp;можешь помочь»</b>, который прошел среди сотрудников Банка и&nbsp;пользователей социальный сетей уже в&nbsp;одиннадцатый раз. В&nbsp;этом году на&nbsp;конкурс поступило 26&nbsp;заявок, 8&nbsp;из&nbsp;них&nbsp;— в&nbsp;рамках в&nbsp;специальной экологической номинации, участвовать в&nbsp;которой могли друзья Банка в&nbsp;социальных сетях. По&nbsp;результатам три социальных проекта получат финансирование от&nbsp;ЮниКредит Банка на&nbsp;общую сумму 800&nbsp;000&nbsp;рублей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'XLWpHsHFTH',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Жюри конкурса, в&nbsp;которое вошли руководители крупных благотворительных фондов, а&nbsp;также члены Совета по&nbsp;благотворительной деятельности ЮниКредит Банка, определило следующие проекты-победители:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'KUrTHY09LA',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'ordered',
                                    'meta' => [
                                        'counterType' => 'numeric',
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Проект&nbsp;&lt;b&gt;«Музыкальная лаборатория для особенных людей»&lt;/b&gt;&nbsp;— это создание обучающего центра в&nbsp;Ростове-на-Дону, в&nbsp;котором дети и&nbsp;взрослые с&nbsp;ограниченными возможностями здоровья смогут получить музыкальное образование, развивающее общие навыки.&nbsp;60&nbsp;учеников разного возраста пройдут программу обучения, учитывающую их&nbsp;индивидуальные особенности. Проект будет реализован Благотворительным фондом поддержки людей с&nbsp;особенностями развития «Я&nbsp;есть!».',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Проект&nbsp;&lt;b&gt;«Инклюзивная спортивная школа»&lt;/b&gt;: организация инклюзивных занятий спортом для детей с&nbsp;расстройствами аутистического спектра. Программу ведет Автономная некоммерческая организация реализации инклюзивных проектов «Развитие без границ» в&nbsp;Екатеринбурге.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'В&nbsp;экологической номинации победил проект фонда «Второе дыхание» &lt;b&gt;по&nbsp;экологическому просвещению населения и&nbsp;организации инфраструктуры приема и&nbsp;дальнейшего перераспределения ненужной одежды&lt;/b&gt;. На&nbsp;полученный грант фонд подготовит руководство «Мода экологичного москвича» на&nbsp;тему осознанного потребления в&nbsp;отношении одежды, включая вопросы переработки текстиля, советы и&nbsp;чек-лист для проверки экологичности косметики и&nbsp;т.д. Также состоится 5&nbsp;бесплатных акций по&nbsp;сбору одежды в&nbsp;Москве и&nbsp;просветительские мероприятия фонда: экскурсии на&nbsp;склад ненужной одежды, мастер-классы по&nbsp;реставрации и&nbsp;переделке вещей.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'HNlFb99I4W',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Конкурс «Ты&nbsp;можешь помочь» ежегодный и&nbsp;проводится в&nbsp;ЮниКредит Банке 2010&nbsp;с года (за&nbsp;исключением 2020&nbsp;года). При выборе победителей члены жюри учитывали такие факторы, как возможность достижения конкретного, измеримого и&nbsp;долгосрочного результата, реалистичность проекта, ясность механизма его реализации, надежность партнера проекта, возможность контроля выделенного бюджета.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                29 => [
                    'title' => 'ЮниКредит Банк провел очередной «День донора»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-09-12T13:30:00+03:00',
                    'news_id' => '01994dab-7726-7076-991a-6ba80d795bbf',
                    'content' => [
                        'time' => 1757944702292,
                        'blocks' => [
                            0 => [
                                'id' => '5OLaw7_IkZ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '12&nbsp;сентября ЮниКредит Банк провел благотворительную акцию «День донора» для сотрудников офиса Банка в&nbsp;«Nagatino i-Land». Это уже второе мероприятие, организованное в&nbsp;этом году: первое состоялось в&nbsp;головном офисе Банка. Соорганизатором акции является фонд помощи детям с&nbsp;онкогематологическими и&nbsp;иными тяжелыми заболеваниями «Подари жизнь».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '9P5c8hHCQf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Мы&nbsp;очень рады, что культура донорства заняла достойное место в&nbsp;нашем Банке. Ежегодно количество участников всегда превышает количество заложенных квот, а&nbsp;в&nbsp;числе добровольцев мы&nbsp;видим не&nbsp;только доноров с&nbsp;большим опытом, но&nbsp;и&nbsp;тех, кто пришел сдавать кровь впервые»,&nbsp;— комментирует благотворительную акцию Лаура Андронова, начальник управления корпоративного имиджа и&nbsp;коммуникаций ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'JouodgzzhG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;акции приняли участие около 60&nbsp;сотрудников Банка, из&nbsp;которых более 40&nbsp;стали донорами. Было собрано свыше 20&nbsp;литров крови, которые поступят в&nbsp;Центр детской онкологии, гематологии и&nbsp;иммунологии имени Дмитрия Рогачёва. Кроме того, сотрудники ЮниКредит Банка не&nbsp;ограничились сдачей крови&nbsp;— они сделали личные пожертвования благотворительному фонду «Подари жизнь», партнеру Банка и&nbsp;организатору акции.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                30 => [
                    'title' => 'ЮниКредит Банк в 19-й раз получил награду J.P. Morgan Chase Bank Elite Quality Recognition Award',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-01-13T13:30:00+03:00',
                    'news_id' => '01994dac-76e5-7393-ab7a-539b097350ef',
                    'content' => [
                        'time' => 1757944764834,
                        'blocks' => [
                            0 => [
                                'id' => 'e2I4nYk1sF',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '29&nbsp;декабря 2020&nbsp;г. JPMorgan Chase Bank NA&nbsp;наградил АО&nbsp;ЮниКредит Банк за&nbsp;обеспечение высокого качества исходящих платежных поручений в&nbsp;долларах США.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '8XWB3guWaU',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Банк снова был удостоен награды Elite Quality Recognition Award за&nbsp;исключительно высокое качество коммерческих платежных поручений МТ103 (99,89% STP платежей) а&nbsp;также получил Quality Recognition Award за&nbsp;высокое качество межбанковских платежей МТ202 (98,38% STP платежей).',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'KR2Gwj6PMn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Уже 19-й год подряд ЮниКредит Банк получает от&nbsp;JPMorgan Chase Bank NA&nbsp;награды за&nbsp;высокое качество платежей, постоянно повышая уровень качества осуществления транзакций. Эти награды подтверждают высокий профессионализм наших сотрудников в&nbsp;области международных расчётов, который очень ценят наши клиенты»,&nbsp;— говорит&nbsp;<b>Александр Вишняков</b>, Директор Департамента банковских операций АО&nbsp;ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                31 => [
                    'title' => 'ЮниКредит Банк приглашает на выставку Массимо Сестини',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-03-13T10:00:00+03:00',
                    'news_id' => '01994dad-6fe0-70bc-a9c9-0399bee9e924',
                    'content' => [
                        'time' => 1757944829587,
                        'blocks' => [
                            0 => [
                                'id' => 'xxR142oea3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '12 марта в Мультимедиа Арт Музее (МАММ), крупнейшем российском музее современного искусства, при поддержке ЮниКредит Банка открылась&nbsp;<b>выставка Массимо Сестини «Горизонты Италии. Вид из полицейских вертолетов»</b>. Это проект международного масштаба, в основу которого легло стремление показать Италию с неведомого ранее ракурса широкому кругу зрителей. Фотографии позволят посетителям открыть для себя все великолепие страны — от крупных городов и центров культуры и искусства до видов морского побережья и Альп.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'fb7E1XtpDt',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Массимо Сестини удалось запечатлеть итальянские пейзажи спустя час после заката и за час до рассвета во время фоторепортажа по заказу Государственной полиции Италии, осуществленного c борта полицейских вертолетов.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'fZELcNL24u',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Выставка состоялась с большим успехом в Квиринальском дворце в Риме, и, получив выход на международный уровень, в ближайшие месяцы пройдет в крупнейших городах мира. В России мероприятие проходит при поддержке Посольства Италии, а также при сотрудничестве с Министерством иностранных дел и Государственной полицией Италии и под эгидой МВД Италии. Куратором фотовыставки Массимо Сестини выступит ONCE (организация по проведению выставок и конгрессов) при поддержке Итальянского института культуры. АО ЮниКредит Банк осуществляет спонсорскую поддержку выставки.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '_SD0jXfPT6',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Это особенный проект автора, знаменитого репортажными снимками, в котором он отдает дань красоте Италии. Снятые с вертолёта, узнаваемые пейзажи выглядят по-новому и очень эффектно, — комментирует Михаил Юрьевич Алексеев, Председатель Правления ЮниКредит Банка. — С господином Сестини нас связывают общие корни. Италия — родина Массимо Сестини, а также финансовой Группы UniCredit, частью которой является российский ЮниКредит Банк. Башня UniCredit — штаб-квартира Группы — занимает центральное место на фотографии города Милана, определяя силуэт этого города. Этот год — особенный для нашего Банка — мы отмечаем 30 лет работы на российском рынке, в том числе и поддерживая эту выставку».&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'GB_IS8Nsxk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Массимо Сестини является одним из самых знаменитых, многогранных, смелых и творческих фотожурналистов в Италии. Его фотографии очень точно и ярко отражают свое время. Сестини обладает даром появляться там, где намечаются новости, и использовать любые способы, чтобы пробраться к месту событий и сделать свои знаменитые кадры. Ему принадлежит знаменитый снимок лодки с мигрантами в Средиземном море, который принес фотографу премию World Press Photo 2015 года.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'RfxczcWgLK',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Выставка проходит с 13 по 24 марта 2019 года в Мультимедиа Арт Музее, по адресу ул. Остоженка, д.16. Более подробная информация доступна на&nbsp;<a href="http://mamm-mdf.ru/exhibitions/gorizontyi-italii-vid-iz-politseyskih-vertoletov/">сайте Музея</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                32 => [
                    'title' => 'ЮниКредит Банк выступил одним из спонсоров конференции Russia Trade & Export Finance Conference 2017',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-04-13T16:45:00+03:00',
                    'news_id' => '01995197-a4d7-71da-9e7c-bf75892a402a',
                    'content' => [
                        'time' => 1758010536350,
                        'blocks' => [
                            0 => [
                                'id' => 'Bx2oV28-Ij',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '12&nbsp;апреля 2017&nbsp;г.&nbsp;в&nbsp;Москве прошла ежегодная конференция Russia Trade &amp;&nbsp;Export Finance Conference 2017, организованная журналом Global Trade Review.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'xU-ZL44e7e',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'АО&nbsp;ЮниКредит Банк, являющийся одним из&nbsp;ведущих игроков на&nbsp;российском рынке торгового и&nbsp;экспортного финансирования, выступил одним из&nbsp;спонсоров мероприятия. Кроме того, Светлана Громыко-Пирадова, начальник отдела по&nbsp;работе с&nbsp;экспортными агентствами Департамента транзакционных банковских услуг ЮниКредит Банка, приняла участие в&nbsp;сессии на&nbsp;тему «В&nbsp;поисках сделок: оценивая спрос на&nbsp;торговое и&nbsp;экспортное финансирование».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'wb3o5aMX5y',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Для транзакционного бизнеса ЮниКредит Банка торговое и&nbsp;экспортное финансирование являются одними из&nbsp;ключевых направлений. Благодаря обширному опыту работы на&nbsp;этом рынке, принадлежности к&nbsp;международной Группе UniCredit и&nbsp;профессиональной команде, мы&nbsp;являемся одним из&nbsp;ведущих банков в&nbsp;этом сегменте рынка банковских услуг для корпоративных клиентов и&nbsp;стремимся постоянно укреплять свои позиции и&nbsp;использовать открывающиеся возможности для развития этого направления»,&nbsp;— комментирует&nbsp;<b>Юлия Петрова</b>, директор Департамента транзакционных банковских услуг ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'RKV5XqKc62',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'На&nbsp;конференции Russia Trade &amp;&nbsp;Export Finance Conference 2017 обсуждались такие важные для рынка вопросы, как влияние экономических изменений на&nbsp;корпоративные инвестиции, анализ привлекательности и&nbsp;доступности торгового и&nbsp;экспортного финансирования по&nbsp;сравнению с&nbsp;альтернативными источниками финансирования, факторы, влияющие на&nbsp;инвестиционные решения, тенденции в&nbsp;сфере ликвидности и&nbsp;ценообразования, прогноз ЭКА в&nbsp;отношении развития экспортного финансирования в&nbsp;России, использование технологий блокчейн для оформления аккредитивов, точка зрения иностранных инвесторов на&nbsp;возможности в&nbsp;России и&nbsp;Центральной Азии и&nbsp;т.д. В&nbsp;мероприятии приняли участие более 200&nbsp;делегатов, среди которых представители банков, ЭКА и&nbsp;крупнейших российских и&nbsp;международных компаний.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                33 => [
                    'title' => 'В ЮниКредит Банке состоялся «День донора»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2023-09-13T19:00:00+03:00',
                    'news_id' => '0199519d-e307-73cb-ad71-4a327707d9b1',
                    'content' => [
                        'time' => 1758010945235,
                        'blocks' => [
                            0 => [
                                'id' => 'qYRbcRNiko',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;центральном офисе ЮниКредит Банка в&nbsp;Москве 12&nbsp;сентября состоялась благотворительная акция «День донора», организованная совместно с&nbsp;фондом помощи детям с&nbsp;онкогематологическими и&nbsp;иными тяжелыми заболеваниями «Подари жизнь».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '1tj6-yOdZp',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«День донора» проходит в&nbsp;банке уже шестой год с&nbsp;перерывом на&nbsp;пандемию.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'wwhSgF2RK7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;акции 12&nbsp;сентября приняли участие более 40&nbsp;сотрудников Банка, 38&nbsp;из&nbsp;которых стали донорами. Было собрано более 17&nbsp;литров крови, которая теперь поступит в&nbsp;Центр детской онкологии, гематологии и&nbsp;иммунологии имени Дмитрия Рогачёва. Кроме того, сотрудники ЮниКредит Банка не&nbsp;ограничились сдачей крови&nbsp;— они сделали личные пожертвования благотворительному фонду «Подари жизнь», партнеру Банка и&nbsp;организатору акции.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'lh3fD2V0rZ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '««День Донора»&nbsp;— жизненно важное мероприятие: кровь нужна всегда. Мы&nbsp;очень рады, что в&nbsp;этом году собралось столько сотрудников, желающих помочь и&nbsp;поучаствовать в&nbsp;большом и&nbsp;добром деле»,&nbsp;— прокомментировал Валентин Тимаков, директор департамента по&nbsp;работе с&nbsp;персоналом ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'uhGkzRpWtW',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Проведения «Дня Донора»&nbsp;— это хороший повод сплотиться ради доброго дела. А&nbsp;внести важный вклад в&nbsp;спасение чьей-то жизни&nbsp;— это ответственно и&nbsp;бесценно»,&nbsp;— отметила Лаура Андронова, начальник управления корпоративного имиджа и&nbsp;коммуникаций ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                34 => [
                    'title' => 'ЮниКредит Банк выступил спонсором выставки ГМИИ им. А.С. Пушкина «Фабрицио Плесси. Душа камня»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-06-04T12:15:00+03:00',
                    'news_id' => '01994d7c-e748-732f-9a39-213a86323024',
                    'content' => [
                        'time' => 1758273207657,
                        'blocks' => [
                            0 => [
                                'id' => 'VOdTShE90v',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Государственный музей изобразительных искусств имени А.С. Пушкина в&nbsp;рамках направления «Пушкинский XXI» 5&nbsp;июня открывает выставку-интервенцию одного из&nbsp;самых ярких представителей медиаискусства&nbsp;— итальянского художника Фабрицио Плесси, спонсором которой выступил ЮниКредит Банк.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'A3pkr7IN9_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«С&nbsp;музеем нас связывают долгие и&nbsp;дружественные отношения&nbsp;— в&nbsp;прошлом году мы&nbsp;выпустили уникальный календарь с&nbsp;монетами из&nbsp;собрания Музея, последние несколько лет мы&nbsp;пополняли линейку карт, в&nbsp;основе дизайна которых шедевры из&nbsp;коллекции ГМИИ им. А.С. Пушкина. Кроме того, за&nbsp;последние четыре года мы&nbsp;поддержали несколько выставок музея, связанных с&nbsp;Италией, что для нашего банка, как для представителя европейской группы с&nbsp;итальянскими корнями, является немаловажным направлением нашей деятельности»,&nbsp;— комментирует Михаил Юрьевич Алексеев, Председатель Правления ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'daQOqxQEfR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Пионер видео-арта в&nbsp;Италии, Фабрицио Плесси связывает прошлое и&nbsp;настоящее с&nbsp;помощью современных технологий. Художник первым использовал телевизионный экран как основу, внутри которой проносится неудержимый цифровой поток воды и&nbsp;огня. Звуковые перформансы, эфемерные архитектурные сооружения, телевизионные и&nbsp;театральные сценографии составляют фон, в&nbsp;который Плесси встраивает свои видеоскульптуры и&nbsp;в&nbsp;котором использование технологий становится естественным элементом.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'qPmhTER9gV',
                                'type' => 'image',
                                'data' => [
                                    'caption' => '',
                                    'withBorder' => false,
                                    'withBackground' => false,
                                    'stretched' => false,
                                    'file' => [
                                        'url' => '/content/dam/cee2020-pws-ru/press/2018/04062018.jpg',
                                        'id' => 11714,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => '7RECLOTAkG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для воплощения своего замысла художник отобрал 16&nbsp;слепков из&nbsp;коллекции ГМИИ им. А.С. Пушкина, представляющих шедевры греческого искусства поздней классики и&nbsp;эллинизма, а&nbsp;также искусства Древнего Рима и&nbsp;Италии. С&nbsp;помощью мультимедиа, выявляющих истинную форму античных произведений, и&nbsp;игры зеркал слепки предстают перед зрителем правдивее оригиналов. Подобный проект был показан в&nbsp;2009 году на&nbsp;53-й Венецианской биеннале в&nbsp;средневековом палаццо.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'rcja76546H',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Выставка организована в&nbsp;сотрудничестве с&nbsp;программой Центра изучения культуры России (CSAR) университета Ка’ Фоскари в&nbsp;Венеции, цель которой&nbsp;— представить новые перспективы диалога между русским и&nbsp;западным искусством.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'Q5yeji8jg-',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Посетить выставку в&nbsp;ГМИИ им. А.С. Пушкина можно будет до&nbsp;5&nbsp;августа 2018&nbsp;года.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'mvx1LH-rxR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="https://pushkinmuseum.art/events/archive/2018/exhibitions/plessi/index.php?lang=ru" target="_blank">Более подробная информация о&nbsp;выставке</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                35 => [
                    'title' => 'АО ЮниКредит Банк, Mastercard и Arzamas запускают совместный проект для клиентов Private Banking',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-03-13T17:30:00+03:00',
                    'news_id' => '01995194-e6a7-7048-a303-fb5bd69b6630',
                    'content' => [
                        'time' => 1761116655454,
                        'blocks' => [
                            0 => [
                                'id' => 'rXM0FrQy2s',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'UniCredit Private Banking* совместно с&nbsp;<a href="https://www.mastercard.ru/ru-ru.html" target="_blank">Mastercard</a>** и&nbsp;просветительский сайт&nbsp;<a href="https://arzamas.academy/" target="_blank">Arzamas</a>*** запустили новый проект, посвященный ярким событиям в&nbsp;мире искусства.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'G6ibVWsuus',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Проект предназначен для клиентов UniCredit Private Banking и&nbsp;будет посвящен главным выставкам 2019 года в&nbsp;России и&nbsp;в&nbsp;мире. С&nbsp;помощью специально созданных подкастов, доступных по&nbsp;персональному промокоду в&nbsp;мобильном приложении «Радио Arzamas», клиенты будут ежемесячно первыми получать знания, которые помогут подготовиться к&nbsp;походу на&nbsp;выставку или подскажут тему для дружеского разговора. Кроме того, клиентам будет предоставлен полный доступ ко&nbsp;всем материалам, которые находятся в&nbsp;мобильном приложении «Радио Arzamas»: курсы и&nbsp;подкасты по&nbsp;истории, литературе и&nbsp;искусству, для детей и&nbsp;взрослых.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'piJNU0J40K',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Первый подкаст вышел в&nbsp;марте 2019 года и&nbsp;посвящен выставке «Фрэнсис Бэкон, Люсьен Фрейд и&nbsp;Лондонская школа» в&nbsp;ГМИИ им. А.С. Пушкина.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'wZKMsGyTMk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«UniCredit Private Banking традиционно уделяет большое внимание вопросам культуры и&nbsp;искусства,&nbsp;— говорит&nbsp;<b>Игорь Рябов, директор Департамента частного банковского обслуживания ЮниКредит Банка</b>. —&nbsp;Новый проект, запущенный совместно с&nbsp;Mastercard и&nbsp;Arzamas, поможет нам предоставить клиентам возможность в&nbsp;удобном для них формате получать качественную информацию для посещения самых интересных мировых выставок».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'Drw1qW9g9k',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Алексей Волков, директор по&nbsp;продажам Mastercard в&nbsp;России:&nbsp;</b>«Mastercard во&nbsp;всем мире поддерживает яркие события культуры. Совместно с&nbsp;нашими партнерами в&nbsp;России, среди которых Большой театр и&nbsp;Мариинский театр, МАММ, ГМИИ им. А.С. Пушкина мы&nbsp;дарим держателям карт Mastercard бесценные моменты и&nbsp;впечатления. Наш новый проект с&nbsp;UniCredit Private Banking и&nbsp;Arzamas&nbsp;— это создание оригинального увлекательного и&nbsp;ценного контента для аудитории, увлеченной мировой и&nbsp;российской культурой».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'nZNwDtCxNd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Филипп Дзядко, главный редактор Arzamas:&nbsp;</b>«Arzamas всегда ищет новые формы общения с&nbsp;аудиторией и&nbsp;самые интересные способы рассказывать самые интересные истории. Подкаст «Зачем я&nbsp;это увидел?» в&nbsp;мобильном приложении «Радио Arzamas»&nbsp;— это беседа об&nbsp;искусстве в&nbsp;целом и&nbsp;о&nbsp;главных выставках в&nbsp;России и&nbsp;Европе, в&nbsp;частности. Как рассказать об&nbsp;искусстве доступно, но&nbsp;не&nbsp;теряя глубины? Как воспринимать искусство и&nbsp;говорить о&nbsp;нем с&nbsp;друзьями&nbsp;— так, чтобы оно стало для вас событием? Три институции объединились, чтобы найти ответ на&nbsp;эти вопросы&nbsp;— и&nbsp;нам это удалось. Слушая наш подкаст, клиенты UniCredit Private Banking узнают ключевые факты и&nbsp;сами станут отличными собеседниками об&nbsp;искусстве. Если вы&nbsp;хотите всегда быть в&nbsp;курсе громких художественных событий нашего времени и&nbsp;почувствовать себя вовлеченным в&nbsp;разговор о&nbsp;глубинных смыслах культуры&nbsp;— слушайте громкую премьеру на&nbsp;радио Arzamas. Тогда вы&nbsp;не&nbsp;только поймете «Зачем я&nbsp;это увидел», но&nbsp;и&nbsp;сможете блеснуть своими знаниями перед коллегами и&nbsp;друзьями».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'mWmfm2o1DG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'HshRFSIO9h',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '* АО&nbsp;ЮниКредит Банк',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => 'ATX7ydFE6o',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '** Мастеркард',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => 'xHFZOf5MRu',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '*** Арзамас',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'rfFyGIdLGq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Arzamas.academy&nbsp;</b>
<span style="color: rgb(79, 87, 94); text-align: center;">—</span>&nbsp;&nbsp;&nbsp;образовательный проект, посвященный истории культуры: онлайн-курсы, образовательные игры, офлайн-лекции в&nbsp;городах-миллионниках, мобильное приложение «Радио Arzamas», онлайн-университет, детский контент, ежедневный просветительский журнал и&nbsp;научные лаборатории. Ежемесячная аудитория&nbsp;— 1&nbsp;миллион уникальных посетителей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => 'fth57JK45O',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b><a href="https://urldefense.proofpoint.com/v2/url?u=https-3A__www.mastercard.ru_ru-2Dru.html&amp;d=DQMGaQ&amp;c=uc5ZRXl8dGLM1RMQwf7xTCjRqXF0jmCF6SP0bDlmMmY&amp;r=cTYnnQOnfUg7Nw3H3c9N8DyQHt8yfVLQyZCSybW1cUg&amp;m=0lHQYpqIn67zT0QvAdWlGaGUBK2EyhV4oJJN7rMlx_Y&amp;s=Xj0epApltjV3wOXegNqwj91MMaXk4vcmdzK70K2a8LY&amp;e=" target="_blank">Mastercard</a>&nbsp;(NYSE: MA)</b><a href="https://urldefense.proofpoint.com/v2/url?u=https-3A__www.mastercard.ru_ru-2Dru.html&amp;d=DQMGaQ&amp;c=uc5ZRXl8dGLM1RMQwf7xTCjRqXF0jmCF6SP0bDlmMmY&amp;r=cTYnnQOnfUg7Nw3H3c9N8DyQHt8yfVLQyZCSybW1cUg&amp;m=0lHQYpqIn67zT0QvAdWlGaGUBK2EyhV4oJJN7rMlx_Y&amp;s=Xj0epApltjV3wOXegNqwj91MMaXk4vcmdzK70K2a8LY&amp;e=" target="_blank">&nbsp;https://www.mastercard.ru/ru-ru.html</a>&nbsp;
<span style="color: rgb(79, 87, 94); text-align: center;">—</span>&nbsp; технологическая компания, работающая в&nbsp;глобальной платежной индустрии. Мы&nbsp;управляем самой быстрой в&nbsp;мире сетью обработки платежей, которая соединяет потребителей, финансовые институты, торговые организации, правительственные и&nbsp;деловые структуры более чем в&nbsp;210 странах и&nbsp;территориях. Продукты и&nbsp;решения Mastercard позволяют проще, безопаснее и&nbsp;эффективнее решать повседневные задачи, например, делать покупки, путешествовать, вести бизнес и&nbsp;управлять финансами.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                36 => [
                    'title' => 'Мое обращение к клиентам – Андреа Орчел, Председатель Правления UniCredit S.p.A.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-04-16T13:00:00+03:00',
                    'news_id' => '019951b7-5f0e-7187-bfbb-383c998b7810',
                    'content' => [
                        'time' => 1761129343177,
                        'blocks' => [
                            0 => [
                                'id' => '4ges2cIeAQ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '8sKS1ff_fK',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Я&nbsp;невероятно горжусь тем, что меня назначили на&nbsp;пост Председателя Правления Группы UniCredit и&nbsp;считаю своей личной обязанностью в&nbsp;полной мере выполнить именно ту&nbsp;роль партнера, которую вы&nbsp;ожидаете от&nbsp;своего банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'thtm04t4XD',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Я&nbsp;работаю в&nbsp;банковской сфере с&nbsp;25&nbsp;лет и&nbsp;за&nbsp;это время увидел многие аспекты деятельности этой отрасли, как лично, так и&nbsp;глазами многих руководителей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '91dM3iIX1t',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Я&nbsp;принял этот пост потому, что уверен: банки играют важнейшую роль в&nbsp;любом обществе. Я&nbsp;убежден в&nbsp;том, что мы&nbsp;как организация и&nbsp;лично должны не&nbsp;просто предоставлять вам финансовые продукты исключительного качества или «повышать уровень наших услуг». Мы&nbsp;существуем для того, чтобы вы&nbsp;могли достигать новых вершин, процветать и&nbsp;жить так, как вам&nbsp;бы хотелось. И&nbsp;я&nbsp;намереваюсь вложить всю свою энергию в&nbsp;то, чтобы сделать это реальностью.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'XixLykvMie',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Мне&nbsp;бы хотелось, чтобы мы&nbsp;больше сотрудничали, и&nbsp;чтобы мы&nbsp;больше значили для вас, наших клиентов. Я&nbsp;хочу укрепить наше партнерство, основанное на&nbsp;доверии, прозрачности и&nbsp;взаимном уважении. Мне хотелось&nbsp;бы, чтобы мы&nbsp;были вашим приоритетным финансовым партнером.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'xRmw9goy91',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Мои обязательства по&nbsp;упрощению деятельности, по&nbsp;внедрению новых технологий и&nbsp;ускорению темпов цифровизации, а&nbsp;также по&nbsp;расширению полномочий наших специалистов по&nbsp;работе с&nbsp;клиентами для лучшего удовлетворения ваших потребностей&nbsp;— все это направлено на&nbsp;то, чтобы клиент всегда был в&nbsp;центре всего, что мы&nbsp;делаем.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'ERpWAylsZq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Прошу вас отнестись к&nbsp;процессу изменений с&nbsp;пониманием и&nbsp;терпением. Не&nbsp;все будет просто, и&nbsp;некоторые изменения потребуют времени, но&nbsp;вы&nbsp;можете быть уверены в&nbsp;том, что я&nbsp;твердо намерен сделать все, что в&nbsp;моих силах, чтобы необходимая трансформация была реализована в&nbsp;максимально короткие сроки.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'LktwZNmeW2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для того, чтобы выполнить все эти обязательства, очень важно знать, что мы&nbsp;делаем хорошо, но&nbsp;еще важнее понимать, что мы&nbsp;можем делать еще лучше, чтобы соответствовать всем вашим ожиданиям. Мы&nbsp;не&nbsp;можем изменить&nbsp;то, о&nbsp;чем не&nbsp;знаем, поэтому просим вас делиться с&nbsp;нами обратной связью, ведь ваше мнение невероятно важно для нас.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => '2zB1Q_eUxx',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Благодарю вас за&nbsp;доверие и&nbsp;терпение, проявленное вами по&nbsp;отношению к&nbsp;нам в&nbsp;последние несколько лет. Я&nbsp;приложу все усилия, чтобы вы&nbsp;никогда не&nbsp;пожалели о&nbsp;вашей преданности, и&nbsp;чтобы вы&nbsp;были вознаграждены за&nbsp;то, что всегда оставались с&nbsp;нами.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => 'hVrWplLc5p',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Андреа',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'qKn6flYWai',
                                'type' => 'responsive_image',
                                'data' => [
                                    'images' => [
                                        0 => [
                                            'group' => 'editor_section_xs',
                                            'hash' => 'a65e97c30c47d4daf434e9ace5d4ce553826d934',
                                        ],
                                    ],
                                    'width' => '300px',
                                    'height' => '',
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => 'Tma59WSIgb',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<i>Андреа Орчел</i>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            12 => [
                                'id' => '6ppEHeah8a',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<i>Председатель Правления</i>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            13 => [
                                'id' => 'GQnkm1DP1p',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<i>UniCredit S.p.A.&nbsp;&nbsp;</i>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                37 => [
                    'title' => 'Перевод средств в «Российский Красный Крест» для пострадавших при пожаре 25 марта 2018 г. в Кемерове',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-03-26T18:00:00+03:00',
                    'news_id' => '01995259-0a4c-730d-8e45-e772e61c6ede',
                    'content' => [
                        'time' => 1758799898161,
                        'blocks' => [
                            0 => [
                                'id' => 'pAiWxf1slh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк добавил шаблон в дистанционных каналах обслуживания для перевода средств в Кемеровское региональное отделение Общероссийской общественной организации «Российский Красный Крест».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'xoHbd0VnbY',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Все желающие могут сделать благотворительное пожертвование для семей пострадавших при пожаре 25 марта 2018 г. в Кемерове через систему Enter.UniCredit, а также мобильное приложение Mobile.UniCredit.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'rr99azph_A',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для отправки пожертвования через Enter.UniCredit необходимо зайти в Личный кабинет, выбрать «Оплата услуг» – «Благотворительность».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '1S83JVwJBb',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для отправки пожертвования через Mobile.UniCredit необходимо зайти в Личный кабинет, выбрать «Оплатить» – «Благотворительность». Для владельцев iPhone при переводе с помощью Mobile.UniCredit необходимо зайти в Личный кабинет, выбрать «Оплатить» и затем в строке поиска набрать «Красный Крест».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'Krq0VfgfJx',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Назначение платежа: оказание помощи пострадавшим при пожаре. Комиссия Банком не взимается.&nbsp;&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                38 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц — клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-11-12T10:00:00+03:00',
                    'news_id' => '019995bc-6185-7165-b8eb-cbfcc48367dd',
                    'content' => [
                        'time' => 1759153773841,
                        'blocks' => [
                            0 => [
                                'id' => 'AczqgTwb27',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'GcV9GDGVxY',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 2 декабря 2024 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц — клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '9Qiha8JNq_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/Tarif_kom_vozn_02122024.pdf" target="_blank">Новая редакция Тарифа</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                39 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-10-14T16:28:00+03:00',
                    'news_id' => '019995c2-d75b-7099-9553-7b701b515381',
                    'content' => [
                        'time' => 1759154197489,
                        'blocks' => [
                            0 => [
                                'id' => 'J0HuelTi74',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'AIpINjUMxz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 12 ноября 2024 г. ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'nnWiBXFswY',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/UKBO_12112024.pdf" target="_blank">Новая редакция Условий.</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                40 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-02-14T09:00:00+03:00',
                    'news_id' => '0199519e-f8a5-7208-9281-10d22e1d29a6',
                    'content' => [
                        'time' => 1760841740874,
                        'blocks' => [
                            0 => [
                                'id' => 'fC8xjDhrg3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'BtVREDy7uQ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 марта 2025 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'De6RBKfTlf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Новая редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_01082025.pdf">Тарифа</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                41 => [
                    'title' => 'Изменения в «Условиях комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-12-15T13:00:00+03:00',
                    'news_id' => '019995c5-60b8-7097-bf46-f1cb274d10eb',
                    'content' => [
                        'time' => 1760841913957,
                        'blocks' => [
                            0 => [
                                'id' => 'onNka6vlPQ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '08498N2Hqn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 30 декабря 2021 года ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'R4buqNkpNn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2022/fiz_complex_services_08112022.pdf">Новая редакция Условий</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                42 => [
                    'title' => 'Около 2,5 млн рублей собрано на благотворительном забеге «ЮниКредит Банк и СПОРТ ВО БЛАГО» в поддержку людей с синдромом Дауна',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-05-15T18:00:00+03:00',
                    'news_id' => '019951ae-e79a-7203-85c4-addb100cb91f',
                    'content' => [
                        'time' => 1758012059945,
                        'blocks' => [
                            0 => [
                                'id' => '6YXzRMjIJk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '13&nbsp;мая в&nbsp;Главном ботаническом саду&nbsp;им. Цицина РАН состоялся 8-й по&nbsp;счету благотворительный забег&nbsp;<b>«ЮниКредит Банк и&nbsp;СПОРТ ВО&nbsp;БЛАГО»</b>, организованный фондами «Синдром любви» и&nbsp;«Даунсайд Ап». Благодаря партнерам и&nbsp;более 600 участникам было собрано 2&nbsp;451&nbsp;558 рублей на&nbsp;занятия студий социального и&nbsp;творческого развития детей с&nbsp;синдромом Дауна. В&nbsp;этом году забег прошел при поддержке ЮниКредит Банка, который выступил генеральным партнером, а&nbsp;также предоставил 50&nbsp;сертификатов на&nbsp;дебетовую карту Visa Air 50&nbsp;победителям соревнований.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'x2EWTEvTTU',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Мы&nbsp;гордимся, что поддержка благотворительных забегов стала для нашего Банка доброй традицией, которой мы&nbsp;верны уже седьмой год. При этом нам отрадно наблюдать, что количество участников со&nbsp;стороны Банка ежегодно растет&nbsp;— принимают участие не&nbsp;только наши коллеги, но&nbsp;и&nbsp;их&nbsp;родственники, друзья,&nbsp;— комментирует&nbsp;<b>Олег Чернышов</b>, директор Департамента розничных сегментов и&nbsp;маркетинга ЮниКредит Банка. —&nbsp;Безусловно, в&nbsp;благотворительных забегах как никогда актуальна фраза о&nbsp;том, что ключевым является участие, а&nbsp;не&nbsp;победа, ведь вклад каждого в&nbsp;данном случае неоценим, но&nbsp;наши сотрудники также показали отличные результаты, заняв 3&nbsp;место в&nbsp;корпоративном полумарафоне 3×7&nbsp;км».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'nt45sEyEOM',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Как соревнования, так и&nbsp;развлекательная программа забега были рассчитаны на&nbsp;любой возраст и&nbsp;вкус&nbsp;— от&nbsp;50&nbsp;м для самых маленьких участников до&nbsp;настоящей полумарафонской дистанции в&nbsp;21&nbsp;км. Поддержать ребят с&nbsp;синдромом Дауна в&nbsp;этот день собрались паралимпийские спортсмены во&nbsp;главе с&nbsp;Сергеем Шиловым&nbsp;— многократным чемпионом Паралимпийских игр.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'ObOyG027Cb',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Самым ярким событием забега стала благотворительная акция&nbsp;<b>#ЗВЁЗДЫВОБЛАГО</b>. Несколько звезд российского шоу-бизнеса пришли поддержать забег в&nbsp;качестве волонтеров вместе с&nbsp;подростками с&nbsp;синдромом Дауна, подопечными Даунсайд Ап: Полина Диброва, легендарный ви-джей MTV Александр Анатольевич, певица Ирина Тонева, Тутта Ларсен. Ведущими майского забега стали известный голос «Радио 7&nbsp;на семи холмах» Ева Корсакова и&nbsp;спортивный комментатор, теле- и&nbsp;радиоведущий на&nbsp;«Серебряном дожде» Виктор Набутов.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                43 => [
                    'title' => 'ЮниКредит Банк выступил генеральным спонсором презентации нового Chery Tiggo 8 PRO',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-03-16T12:45:00+03:00',
                    'news_id' => '019951b4-d2df-70f6-83de-83f5c6eb7a86',
                    'content' => [
                        'time' => 1758012439229,
                        'blocks' => [
                            0 => [
                                'id' => 'oWNwWj6Ns4',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк выступил генеральным спонсором и эксклюзивным банком-партнером мероприятия, посвященного презентации нового флагмана марки CHERY – семиместного кроссовера Chery Tiggo 8 PRO.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'b45hlrUOHe',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 4 по 14 марта в саду «Эрмитаж» города Москвы была установлена уникальная арт-инсталляция ICE CUBE. Новый семиместный кроссовер TIGGO 8 PRO был полностью помещён в ледяной куб в качестве наглядного доказательства высокопрочности кузова и качества лакокрасочного покрытия. В ходе мероприятия компания CHERY объявила об исключительных для модельного ряда марки условиях гарантии на TIGGO 8 PRO. Компания настолько уверена в качестве и надежности автомобиля, что на российском рынке предлагает на него гарантию 7 лет или 200 000 км пробега, в зависимости от того, что наступит ранее.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'RxIm9V7iz-',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Приобрести новинку – семиместный Chery Tiggo 8 PRO – можно по партнерской программе кредитования Chery Finance на специальных условиях:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'HVQHf_MCAA',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Ставка –&nbsp;&lt;a href="https://www.unicreditbank.ru/ru/personal/borrow/car-loans/special-programs/chery.html" class="detail_link"&gt;от 0,1% годовых&lt;/a&gt;;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Сумма кредита – от 100 000 до 3 000 000 рублей;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Срок кредита – от 1 года до 7 лет;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'Первоначальный взнос – от 15% стоимости автомобиля.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'A6nondSLg5',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Мы отмечаем популярность автомобилей CHERY среди российских покупателей, в том числе среди клиентов ЮниКредит Банка. Уверены, что новый TIGGO 8 PRO станет отличным выбором для тех, кто пока присматривается к покупке кроссовера данного сегмента. Мы уже начали прием заявок на автокредитование новой модели по партнерской программе Chery Finance», – комментирует Директор Дирекции по развитию бизнеса автокредитования Денис Алферов.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'FkKRLhhXCG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«ЮниКредит Банк является партнером компании CHERY по программе Chery Finance с момента ее основания. Уже более пяти лет длится наше сотрудничество и Банк всегда предоставляет привлекательные условия и выгодные кредитные программы для клиентов марки. Мы ценим поддержку Банка в наших любых начинаниях и инициативах. Особенно хочется поблагодарить Банк за поддержку арт-инсталляции ICE CUBE, приуроченной к выходу на российский рынок нового семиместного кроссовера TIGGO 8 PRO», – говорит Директор по маркетингу, региональным продажам и развитию бизнеса АО «ЧЕРИ АВТОМОБИЛИ РУС» Антон Ганжа.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                44 => [
                    'title' => 'ЮниКредит Банк подвел итоги конкурса «Ты можешь помочь»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-08-15T12:45:00+03:00',
                    'news_id' => '019951b1-14a5-7249-bd95-9e3fa7db018d',
                    'content' => [
                        'time' => 1758305923121,
                        'blocks' => [
                            0 => [
                                'id' => '63N92dcUKo',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк подвел итоги корпоративного конкурса «Ты&nbsp;можешь помочь» на&nbsp;лучшую идею благотворительного проекта, который ежегодно проводится с&nbsp;2010&nbsp;года. В&nbsp;жюри конкурса вошли внешние эксперты из&nbsp;ведущих благотворительных организаций и&nbsp;топ-менеджеры ЮниКредит Банка. В&nbsp;этом году было подано 35&nbsp;заявок. В&nbsp;результате выбрано 4&nbsp;лучших проекта, на&nbsp;реализацию которых Банком выделен бюджет в&nbsp;размере 1&nbsp;500&nbsp;000&nbsp;руб.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'qCcuBPBrW0',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Проекты-победители:</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'TqMPVQlfX8',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Проект&nbsp;&lt;b&gt;«Помощь детскому хоспису «Дом с&nbsp;маяком»»&lt;/b&gt;&nbsp;(Москва) по&nbsp;оказанию помощи на&nbsp;приобретение лекарств для облегчения боли и&nbsp;оборудования. Проект реализует БФ&nbsp;«Дом с&nbsp;маяком».',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Проект&nbsp;&lt;b&gt;«Ростки добра»&lt;/b&gt;&nbsp;предусматривает создание теплицы для круглогодичного выращивания овощей, ягод, зелени на&nbsp;пришкольном участке школы-интерната для детей с&nbsp;ограниченными возможностями здоровья (х. Базовый Ставропольского края). Реализуется БО&nbsp;«Фонд социальной поддержки населения Ставропольского края».',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Создание школы&nbsp;&lt;b&gt;«Мой особый ребенок»&lt;/b&gt;&nbsp;для родителей детей с&nbsp;особенностями развития в&nbsp;Ростове-на-Дону. Проект реализуется АНО Центром помощи семьям детей с&nbsp;ограниченными возможностями здоровья «Содействие».',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'В&nbsp;рамках специальной эко-номинации победил&nbsp;&lt;b&gt;проект по&nbsp;высадке деревьев-крупномеров&lt;/b&gt;&nbsp;в&nbsp;Челябинске, который направлен на&nbsp;улучшение экологической обстановки в&nbsp;городе. Планируется высадить 5000 деревьев в сентябре-октябре 2018 года. Реализацией проекта займется благотворительный экологический фонд «Моя планета».',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '0JmTrYDNfT',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Заявки на&nbsp;участие в&nbsp;специальной номинации на&nbsp;лучший экологический проект принимались не&nbsp;только от&nbsp;сотрудников, но&nbsp;и&nbsp;в&nbsp;официальных группах Банка в&nbsp;социальных сетях.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => '45trkmQpJD',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'При выборе победителей члены жюри учитывали такие факторы, как возможность достижения конкретного, измеримого и&nbsp;долгосрочного результата, реалистичность проекта, ясность механизма его реализации, надежность партнера проекта, возможность контроля выделенного бюджета.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'HuQbqKKvha',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;2018 году проект ЮниКредит Банка «Ты&nbsp;можешь помочь» вошел в&nbsp;топ-3 победителей в&nbsp;номинации «Социальный проект» премии «Финансовая сфера», которая является профессиональным отраслевым событием, организованная деловым журналом «Банковское обозрение», и&nbsp;проходит дважды в&nbsp;год.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                45 => [
                    'title' => 'UniCredit Foundation поддержал российские социальные проекты на сумму 45 тысяч евро',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2020-06-16T09:30:00+03:00',
                    'news_id' => '019951bd-ab01-7349-bae8-d8351ee7b248',
                    'content' => [
                        'time' => 1758013026589,
                        'blocks' => [
                            0 => [
                                'id' => 'vX67D23u5n',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Фонд Группы UniCredit&nbsp;<b>UniCredit Foundation</b>&nbsp;в&nbsp;рамках программы&nbsp;<b>Call for Europe 2019: Supporting Childhood</b>&nbsp;поддержал 4&nbsp;благотворительных проекта российских фондов на&nbsp;общую сумму 45&nbsp;тысяч евро.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '2-DYxFTa4d',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Инициатива была анонсирована в&nbsp;декабре 2019 года и&nbsp;в&nbsp;соответствии со&nbsp;стратегическим планом UniCredit Foundation ориентирована на&nbsp;финансирование проектов помощи нуждающимся детям. Общая сумма, выделенная фондом на&nbsp;данную программу в&nbsp;странах присутствия Группы UniCredit, составила 500 тысяч евро, которые были распределены между фондами и&nbsp;НКО. Согласно регламенту инициативы, комитет UniCredit Foundation принимал к&nbsp;рассмотрению по&nbsp;пять благотворительных проектов от&nbsp;каждой из&nbsp;стран.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'GA89UsG9WJ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Джаннантонио Де&nbsp;Рони, генеральный секретарь UniCredit Foundation&nbsp;</b>отметил: «Мы&nbsp;с&nbsp;гордостью поддерживаем благотворительные инициативы во&nbsp;всех странах присутствия Группы UniCredit. Сотрудничество с&nbsp;ЮниКредит Банком в&nbsp;России&nbsp;— это способ узнать потребности местных сообществ и&nbsp;быть ближе к&nbsp;людям. Необычайное содействие российских коллег, их&nbsp;чуткость и&nbsp;отзывчивость позволили UniCredit Foundation поддержать действительно заслуживающие того проекты».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'yq07qwZiY8',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Оценочный комитет фонда 15&nbsp;апреля 2020 года назвал победителей от&nbsp;всех стран, при выборе которых он&nbsp;учитывал следующие критерии: актуальность и&nbsp;социальная острота, а&nbsp;также среднесрочная и&nbsp;долгосрочная перспективы проектов. От&nbsp;России гранты получили Благотворительный Фонд Константина Хабенского, Фонд помощи хосписам «Вера», Благотворительный фонд «Даунсайд&nbsp;Ап» и&nbsp;РООИ «Перспектива».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => '_ZfN8uwJdJ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Программа «Помощь медицинским учреждениям» Фонда Константина Хабенского&nbsp;</b>направлена на&nbsp;улучшение инфраструктуры тех отделений российских клиник, в&nbsp;которых проходят лечение дети с&nbsp;опухолями мозга. За&nbsp;время существования программы для 10&nbsp;клиник Москвы и&nbsp;Санкт-Петербурга были осуществлены более 75&nbsp;поставок высокотехнологичного медицинского оборудования и&nbsp;расходных материалов. Это позволило маленьким пациентам ежегодно получать более качественную медицинскую помощь с&nbsp;меньшим количеством боли и&nbsp;страха. На&nbsp;предоставленный грант в&nbsp;размере 11&nbsp;тысяч евро Фонд планирует приобретение аппаратов для разработки суставов верхних и&nbsp;нижних конечностей для отделения медицинской реабилитации пациентов с&nbsp;нарушениями функций центральной нервной системы (ЦНС) Российской детской клинической больницы. Аппараты необходимы для устранения таких последствий, как различные парезы и&nbsp;контрактуры, которые наиболее часто встречаются у&nbsp;детей с&nbsp;опухолями мозга. Ежегодно в&nbsp;отделении на&nbsp;реабилитации оказываются более 100&nbsp;детей, перенесших это заболевание.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'GOxJrHtfiN',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Еще один грант в&nbsp;размере 11&nbsp;тысяч евро получил&nbsp;<b>Благотворительный фонд помощи хосписам «Вера»&nbsp;</b>на&nbsp;<b>проект «Базовый набор»</b>&nbsp;для подопечных детей. Фонд помогает семьям с&nbsp;неизлечимо больными детьми по&nbsp;всей России.&nbsp;20&nbsp;таких семей получат медицинские аппараты для мониторинга и&nbsp;первой помощи при проблемах с&nbsp;дыханием. В&nbsp;набор входят пульсоксиметр для непрерывного отслеживания пульса и&nbsp;уровня насыщения крови кислородом, аспиратор для очистки дыхательных путей и&nbsp;Мешок Амбу для временной искусственной вентиляции легких, а&nbsp;также расходные материалы к&nbsp;ним. Это позволяет детям находиться дома с&nbsp;родителями, а&nbsp;не&nbsp;в&nbsp;реанимации,&nbsp;— родители в&nbsp;критический момент смогут оказать ребенку помощь. Базовый набор —это первое, что получают семьи с&nbsp;тяжелобольными детьми при вступлении в&nbsp;программу постоянной поддержки фонда.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => '096gEP6r-G',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Дистанционная психологическая, учебно-информационная, методическая помощь семьям, имеющим детей с&nbsp;синдромом Дауна в&nbsp;возрасте до&nbsp;7&nbsp;лет</b>, которая организована&nbsp;<b>Благотворительным фондом «Даунсайд&nbsp;Ап»</b>, поддержана грантом в&nbsp;размере 10&nbsp;тысяч евро. Благодаря развитию новых каналов связи специалисты «Даунсайд&nbsp;Ап» обеспечат постоянную дистанционную психологическую поддержку родителям детей с&nbsp;синдромом Дауна в&nbsp;различных регионах России, что поможет преодолеть стресс, психологические проблемы и&nbsp;кризисные периоды в&nbsp;связи с&nbsp;рождением и&nbsp;воспитанием ребенка с&nbsp;такими особенностями развития.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'wveiGKgNq1',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Проект «Спорт объединяет всех детей» Региональной общественной организации людей с&nbsp;инвалидностью «Перспектива»</b>&nbsp;получил поддержку в&nbsp;размере 13&nbsp;тысяч евро. Его цель&nbsp;— социализация детей с&nbsp;инвалидностью через их&nbsp;участие в&nbsp;инклюзивных спортивных мероприятиях вместе со&nbsp;сверстниками без инвалидности. В&nbsp;ходе проекта сотрудники РООИ «Перспектива» организуют и&nbsp;проведут различные спортивные мероприятия с&nbsp;приглашением детей с&nbsp;инвалидностью и&nbsp;без. Мероприятия будут проводиться в&nbsp;специализированных летних лагерях, а&nbsp;также на&nbsp;спортивных площадках Москвы.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                46 => [
                    'title' => 'Изменения в Условиях комплексного банковского обслуживания физических лиц АО ЮниКредит Банком',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-05-10T09:00:00+03:00',
                    'news_id' => '0199959b-6ad2-73dc-9fec-523387919bbf',
                    'content' => [
                        'time' => 1760840831708,
                        'blocks' => [
                            0 => [
                                'id' => '20P7F-TSq_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В соответствии с порядком внесения изменений в Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком с 22 марта 2019 года в Условия внесены изменения.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'yS4UeTKT0J',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Изменения связаны с требованиями законодательства Российской Федерации, правоприменительной практикой, с целью повышения качества клиентского обслуживания.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '-Crit7jz_F',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком являются неотъемлемой частью Договора комплексного банковского обслуживания физических лиц АО ЮниКредит Банком и договоров, заключенных в рамках данного Договора.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'O5dv0Ik8bS',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2019/UKBO_22052019.pdf">Полный текст Условий с учетом изменений</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                47 => [
                    'title' => 'ЮниКредит Банк представил интерактивную галерею художественного собрания Банка',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-11-16T09:00:00+03:00',
                    'news_id' => '019951c7-936a-71d7-b689-d234571ef321',
                    'content' => [
                        'time' => 1758013772196,
                        'blocks' => [
                            0 => [
                                'id' => 'vZu3mSCMJJ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк представляет&nbsp;<b>интерактивную галерею художественного собрания Банка</b>, которая расположена на&nbsp;интернет-странице&nbsp;<a href="https://art.unicredit.ru/" target="_blank">art.unicredit.ru</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '0II3lJUpQr',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Собрание ЮниКредит Банка&nbsp;— это работы русских художников поставангарда, независимого искусства, которое не&nbsp;получило официального признания в&nbsp;свое время, но&nbsp;сегодня представляет особую художественную ценность. В&nbsp;собрании представлены как работы 20-30-х гг. ХХ&nbsp;века, так и&nbsp;произведения мастеров, участников художественного процесса того периода, созданные в&nbsp;более позднее время.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'ONhgiax9RX',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Наш банк уже более 25&nbsp;лет собирает произведения искусства 20-30-х гг.,&nbsp;— комментирует Лаура Андронова, начальник Управления корпоративного имиджа и&nbsp;коммуникаций ЮниКредит Банка. —&nbsp;Мы&nbsp;дорожим своим художественным собранием, и&nbsp;очень рады, что помимо оказания финансовых услуг, можем открывать нашим клиентам и&nbsp;партнерам имена авторов того периода, знакомить их&nbsp;с&nbsp;неизвестными работами. Это новый, интересный пласт истории культуры, искусства нашей страны. А&nbsp;интерактивная галерея еще один наш шаг в&nbsp;том, чтобы представить собрание клиентам, партнерам и&nbsp;просто широкому кругу ценителей искусства».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'A6rbtDi24k',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'На&nbsp;главной странице интерактивной галереи пользователя встречает «карусель» картин с&nbsp;возможностью прокрутки изображений. Далее посетители сайта могут получить ключевую информацию о&nbsp;коллекции в&nbsp;разделе «О&nbsp;художественном собрании», перейти в&nbsp;раздел «Галерея» или «Авторы», где можно подробнее ознакомиться с&nbsp;работами и&nbsp;судьбами художников, а&nbsp;во&nbsp;вкладке «Проекты» узнать о&nbsp;текущих и&nbsp;состоявшихся выставках. Кроме того, пользователи сайта могут поделиться в&nbsp;социальных сетях любым понравившемся изображением, нажав на&nbsp;соответствующую иконку, которая расположена рядом с&nbsp;работой или описанием.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'W33ZRz7PP0',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Приглашаем вас посетить&nbsp;<a href="https://art.unicredit.ru/" target="_blank">интерактивную галерею</a>!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                48 => [
                    'title' => 'ЮниКредит Банк получил сертификат Top Employer 2017',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-03-17T09:30:00+03:00',
                    'news_id' => '019951cb-f21a-7087-9ff3-26d6bede01ed',
                    'content' => [
                        'time' => 1758013963728,
                        'blocks' => [
                            0 => [
                                'id' => 'HPhRbkf8w6',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;2017 году ЮниКредит Банк вошел в&nbsp;список лучших компаний-работодателей в&nbsp;России и&nbsp;Европе. Уже в&nbsp;пятый раз Top Employers Institute&nbsp;— международная сертификационная компания, обеспечивающая признание организациям, которые создают конкурентное преимущество, делая ставку на&nbsp;человеческий капитал&nbsp;—&nbsp;<b>присуждает ЮниКредит Банку статус «Top Employer»</b>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'vXsqlfPyk_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сертификат такого уровня подтверждает соответствие ЮниКредит Банка самым высоким стандартам в&nbsp;области работы с&nbsp;персоналом, а&nbsp;также высокий уровень вовлеченности и&nbsp;удовлетворенности сотрудников. Это подтверждается и&nbsp;данными внутреннего исследования банка&nbsp;— People Survey 2016 (Исследование Вовлеченности Сотрудников 2016), по&nbsp;которому индекс вовлеченности среди сотрудников ЮниКредит Банка составил 89%.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'us-NySXM5f',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Критериев, по&nbsp;которым организации проходят процесс оценки, достаточно много, и&nbsp;следует отметить, что в&nbsp;России всего лишь 14&nbsp;компаний получили сертификат «Top Employer» в&nbsp;2017&nbsp;году.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'HasB8MFMsQ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С&nbsp;1991 года Top Employers Institute оценивает на&nbsp;международном уровне наиболее успешный и&nbsp;передовой опыт работы с&nbsp;персоналом. Программы сертификации, ориентированные на&nbsp;HR-факты, позволяют выявить и&nbsp;привлечь внимание к&nbsp;лучшим работодателям в&nbsp;любой точке мира.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'mJ1f1CVuQ_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Первым шагом в&nbsp;процессе сертификации является участие в&nbsp;HR&nbsp;Best Practices Survey&nbsp;— всестороннем анализе внутренних процессов по&nbsp;работе с&nbsp;персоналом по&nbsp;девяти различным темам и&nbsp;более чем 600&nbsp;HR-практикам. Далее идет процесс выверки полученных данных, который включает в&nbsp;себя анализ ответов и&nbsp;внутренних документов участников и&nbsp;сравнение их&nbsp;с&nbsp;международными практиками.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'M0ve5SZxuq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«ЮниКредит Банк всегда уделял особое внимание таким вопросам, как поддержание высоких стандартов в&nbsp;области работы с&nbsp;персоналом, применение лучших практик. Пятая награда «Top Employer» является ярким тому подтверждением,&nbsp;— говорит&nbsp;<b>Джанлука Тотаро</b>, Директор Департамента по&nbsp;работе с&nbsp;персоналом ЮниКредит Банка. —&nbsp;Статус Лучшего Работодателя&nbsp;— это не&nbsp;просто очередной сертификат в&nbsp;копилке наград Банка, это международное признание, отражающее профессионализм, эффективное сотрудничество и&nbsp;нацеленность на&nbsp;результат. ЮниКредит Банк&nbsp;— это компания с&nbsp;особой культурой, где большое внимание уделяется подбору правильных кадров и&nbsp;их&nbsp;последующему развитию. Мы&nbsp;уверены, что данная награда позволит нам укрепить имидж, отражающий стабильность и&nbsp;уверенность в&nbsp;завтрашнем дне».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                49 => [
                    'title' => 'Подведены итоги корпоративного конкурса «Ты можешь помочь» ЮниКредит Банка на лучшую идею благотворительного проекта',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2022-08-16T16:30:00+03:00',
                    'news_id' => '019951c0-6bdf-7071-b4f6-18989853b2b3',
                    'content' => [
                        'time' => 1758306787994,
                        'blocks' => [
                            0 => [
                                'id' => 'pSbU4tbCHD',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк подвел итоги конкурса благотворительных проектов&nbsp;<b>«Ты&nbsp;можешь помочь»</b>, который прошел среди сотрудников Банка и&nbsp;пользователей социальных сетей уже в&nbsp;двенадцатый раз. В&nbsp;этом году на&nbsp;конкурс поступило в&nbsp;1,5 раза больше заявок, чем годом ранее&nbsp;— 42, 19&nbsp;из&nbsp;них в&nbsp;рамках в&nbsp;специальной экологической номинации, участвовать в&nbsp;которой могли друзья Банка в&nbsp;социальных сетях. При этом популярность экологической тематики заметно растет&nbsp;— в&nbsp;рамках этого направления количество заявок возросло почти в&nbsp;2,5&nbsp;раза.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'dhA1wnuh22',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;состав жюри конкурса ежегодно входят представители крупных благотворительных фондов и&nbsp;члены Совета по&nbsp;благотворительной деятельности ЮниКредит Банка. Выбирая победителей, члены жюри учитывают такие факторы, как возможность достижения конкретного, измеримого и&nbsp;долгосрочного результата, ясность механизма его реализации, надежность партнера проекта, возможность контроля выделенного бюджета.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'miKlxDHzOc',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Победителями конкурса выбраны следующие проекты:</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '_pdFc7q03M',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'ordered',
                                    'meta' => [
                                        'counterType' => 'numeric',
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Проект&nbsp;&lt;b&gt;«Ты&nbsp;не&nbsp;одна»&lt;/b&gt;, который реализует АНО Центр Социальной Помощи Женщинам «Ты&nbsp;Не&nbsp;Одна» в&nbsp;Самаре. Основная миссия центра&nbsp;— дать временный приют и&nbsp;оказать поддержку женщинам и&nbsp;детям в&nbsp;трудный жизненный период. В&nbsp;Центре созданы все условия для проживания беременных женщин и&nbsp;матерей с&nbsp;детьми: питание, необходимые вещи, а&nbsp;также консультации психолога, юридическая поддержка, помощь по&nbsp;уходу за&nbsp;детьми. Полученный грант организация потратит на&nbsp;оплату труда нянь, которые будут осуществлять присмотр за&nbsp;детьми, в&nbsp;то&nbsp;время как мамы будут работать и&nbsp;решать юридические вопросы.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Проект&nbsp;&lt;b&gt;«Новые технологии&nbsp;— новые возможности для детей с&nbsp;ограниченными возможностями»&lt;/b&gt;&nbsp;реализуется Благотворительным фондом «ШАГ ВМЕСТЕ» (г. Батайск). В&nbsp;рамках него будет осуществлен комплекс педагогических (коррекционно-развивающих) и&nbsp;медицинских мероприятий по&nbsp;подготовке детей-инвалидов и&nbsp;детей с&nbsp;ограниченными возможностями здоровья к&nbsp;социальной адаптации и&nbsp;интеграции в&nbsp;общество: психологическая реабилитация и&nbsp;коррекция, дефектологическая подготовка к&nbsp;социализации детей, логопедическая диагностика и&nbsp;коррекция речевых нарушений у&nbsp;детей-инвалидов, медицинское сопровождение детей в&nbsp;проекте.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'В&nbsp;экологической номинации победил проект&nbsp;&lt;b&gt;«Хрупко! Бьется»&lt;/b&gt;. Реализацией проекта займется АНО в&nbsp;сфере экологии и&nbsp;защиты окружающей среды «МАЯК». На&nbsp;выделенные ЮниКредит Банком средства будет создан музей ресайклинга (переработки отходов) в&nbsp;городе Сочи. Цель проекта&nbsp;— повышение знаний о&nbsp;раздельном сборе мусора, переработке отходов и&nbsp;экологическом поведении жителей Сочи и&nbsp;туристов.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'CYwGaib9v2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Проекты-победители получат финансирование от&nbsp;ЮниКредит Банка на&nbsp;общую сумму 720&nbsp;тыс. рублей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                50 => [
                    'title' => 'ЮниКредит Банк отмечает 15 лет работы в Воронеже',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-11-15T09:00:00+03:00',
                    'news_id' => '019951b2-e3a6-72b5-b4bf-4b8a1b35ef3d',
                    'content' => [
                        'time' => 1761117686026,
                        'blocks' => [
                            0 => [
                                'id' => 'H0JoAIcaBe',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк отмечает юбилей присутствия в&nbsp;Воронеже, где 15&nbsp;лет назад открылось представительство Банка для обслуживания крупных компаний Черноземья. Представительство было преобразовано в&nbsp;полноформатный филиал уже через 2&nbsp;года, в&nbsp;2005&nbsp;году. Сегодня&nbsp;<a href="/ofisy-i-bankomaty/">Воронежский филиал</a>&nbsp;обслуживает клиентов Воронежской, Липецкой и&nbsp;Белгородской областей, развивает деловые отношения с&nbsp;крупными предприятиями Тамбовской и&nbsp;Орловской областей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'Mw0nhFc-Wt',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«История Банка в&nbsp;Воронеже началась с&nbsp;открытия Представительства, в&nbsp;котором тогда работало всего три человека. Двое из&nbsp;них, включая меня, продолжают трудиться в&nbsp;нашем Банке,&nbsp;— комментирует Виталий Минаков, управляющий Воронежским филиалом АО&nbsp;ЮниКредит Банка. —&nbsp;За&nbsp;15&nbsp;лет своей работы мы&nbsp;стали надежным финансовым партнером для многих клиентов нашего региона, это партнерство построено на&nbsp;долгосрочных доверительных отношениях и&nbsp;нашем стремлении находить для клиентов оптимальные решения их&nbsp;задач. Подтверждением этому может служить тот факт, что со&nbsp;многими компаниями мы&nbsp;сотрудничаем практически с&nbsp;момента появления Банка в&nbsp;регионе. При этом мы&nbsp;активно привлекаем на&nbsp;обслуживание и&nbsp;новых клиентов из&nbsp;числа перспективных компаний, ежегодно увеличивая свою клиентскую базу».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'pDxmCy3wa-',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Корпоративный портфель Банка широко диверсифицирован и&nbsp;представлен различными сферами&nbsp;— от&nbsp;производства мебели и&nbsp;деревянных домов до&nbsp;сельского хозяйства и&nbsp;пищевой промышленности. Устойчиво высокий спрос со&nbsp;стороны клиентов наблюдается на&nbsp;документарные продукты: аккредитивы, которые активно используются в&nbsp;рамках поставок иностранной техники и&nbsp;оборудования, и&nbsp;гарантии&nbsp;— для участия в&nbsp;тендерах или обеспечения обязательств по&nbsp;возврату авансов и&nbsp;исполнению контрактов. Учитывая международный статус и&nbsp;высокие рейтинги Банка, наши гарантии и&nbsp;аккредитивы принимаются по&nbsp;всему миру, что удобно клиентам и&nbsp;их&nbsp;иностранным партнерам.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'G93FkEPLWk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для розничных клиентов ЮниКредит Банк предлагает широкую линейку финансовых продуктов:&nbsp;<a href="/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent">вклады</a>,&nbsp;<a href="/kredity-i-ipoteka/potrebitelskiy-kredit/">потребительские кредиты</a>,&nbsp;<a href="/kredity-i-ipoteka/ipoteka/">ипотеку</a>,&nbsp;<a href="/kredity-i-ipoteka/avtokredit/">автокредитование</a>,&nbsp;<a href="/?tab=abf8097e">инвестиционное страхование жизни</a>, а&nbsp;также&nbsp;<a href="/karty/debetovye-karty/">пакеты банковских услу</a>г. «Мы&nbsp;очень рады, что наши услуги и&nbsp;продукты пользуются популярностью у&nbsp;клиентов. Со&nbsp;своей стороны, мы&nbsp;внимательно следим за&nbsp;рынком по&nbsp;всем направлениям и&nbsp;постоянно разрабатываем интересные предложения. Кроме того, мы&nbsp;активно работаем с&nbsp;сегментом малого и&nbsp;среднего бизнеса, кредитуя в&nbsp;том числе и&nbsp;инвестиционные проекты в&nbsp;регионе. В&nbsp;этом сегменте доля инвесткредитов составляет&nbsp;70% от&nbsp;нашего кредитного портфеля. И&nbsp;это не&nbsp;просто сухие цифры&nbsp;— мы&nbsp;видим, что банковские продукты помогают нашим клиентам расти, развиваться и&nbsp;выходить на&nbsp;качественно новые уровни»,&nbsp;— комментирует Андрей Колесов, заместитель управляющего филиалом, коммерческий директор региона «Поволжье» АО&nbsp;ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'qmfOXf-SOk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;долгосрочные цели ЮниКредит Банка в&nbsp;регионе входит сохранение и&nbsp;укрепление лидирующих позиций на&nbsp;рынке банковских услуг, а&nbsp;также дальнейшая работа над усовершенствованием предлагаемых продуктов и&nbsp;клиентского сервиса. Кроме того, особое внимание будет уделено развитию дистанционных каналов обслуживания, что отвечает текущим потребностям рынка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                51 => [
                    'title' => 'Клиентский сервис ЮниКредит Банка отмечен международными наградами',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-04-18T09:45:00+03:00',
                    'news_id' => '019951cd-644a-7311-b4cd-ccd5d409d242',
                    'content' => [
                        'time' => 1758014055222,
                        'blocks' => [
                            0 => [
                                'id' => 'fg_uQrDfCf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк стал лауреатом и&nbsp;получил высокое одобрение жюри международной премии CX&nbsp;WORLD&nbsp;AWARDS, которая ежегодно выявляет и&nbsp;награждает самые интересные и&nbsp;успешные проекты в&nbsp;индустрии клиентского опыта. Банк стал финалистом в&nbsp;двух номинациях&nbsp;— «Лучшая практика клиентской аналитики и&nbsp;обратной связи» и&nbsp;«Лучшая команда клиентского опыта».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '0uyv4365Wq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Исследования, проведенные Банком, показывают прямое влияние уровня лояльности потребителя услуг на&nbsp;результаты работы и&nbsp;доходность финансовой организации. Поэтому мы&nbsp;уделяем большое внимание коммуникациям с&nbsp;клиентами и&nbsp;на&nbsp;постоянной основе совершенствуем нашу работу. Обратная связь собирается по&nbsp;всем ключевым точкам взаимодействия с&nbsp;Банком: оформление продуктов, получение консультаций через каналы дистанционного обслуживания или в&nbsp;офисе, совершение операций в&nbsp;интернет-банке. Мы&nbsp;рады, что наша работа по&nbsp;достоинству ценится нашими клиентами и&nbsp;экспертами рынка, что доказывают полученные награды,&nbsp;— комментирует Елена Малахова, начальник Управления анализа качества обслуживания клиентов. —&nbsp;Этот успех был&nbsp;бы невозможен без нашего высокопрофессионального коллектива, который является движущей силой улучшения сервисов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '_gM5Yl28Qb',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Номинация «Лучшая практика клиентской аналитики и&nbsp;обратной связи» выделяет организации, которые успешно применяют различные модели сбора и&nbsp;обработки обратной связи для поддержки и&nbsp;обеспечения превосходного сервиса. Награда «Лучшая команда клиентского опыта» выделяет успешные группы, которые формируют в&nbsp;организации лучшие практики по&nbsp;различным каналам и&nbsp;точкам взаимодействия, демонстрируя высокий командный дух и&nbsp;культуру сервиса, клиентоориентированность, вовлеченность, работу с&nbsp;обращениями клиентов, знание продуктов и&nbsp;лучшие примеры клиентского сервиса.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                52 => [
                    'title' => 'ЮниКредит Банк выступил одним из спонсоров «Итальянского базара» в посольстве Итальянской Республики в России',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-12-18T15:00:00+03:00',
                    'news_id' => '019951ce-7628-7216-8c07-7a661ecb7bbd',
                    'content' => [
                        'time' => 1758014128779,
                        'blocks' => [
                            0 => [
                                'id' => 'PMRs1BAXEY',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В конце года посольство Итальянской Республики в России уже несколько лет проводит благотворительную ярмарку «Итальянский базар». Все собранные в ходе мероприятия средства направляются в НМИЦ ДГОИ имени Дмитрия Рогачева на поддержку исследований учёных, которые борются со сложнейшими детскими болезнями – специалистов по гематологии, онкологии и иммунологии.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '7tGnoTisXq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк ежегодно не только выступает одним из спонсоров «Итальянского базара», но и предоставляет для продажи на ярмарке сувенирную продукцию новогодней тематики.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '0aq9cfiikV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Третий «Итальянский базар» прошел в посольстве Итальянской Республики в России в Москве 16 декабря 2018 г. Предпраздничное благотворительное мероприятие посетило около 4 тысяч человек. Все средства от мероприятия будут переданы в НМИЦ ДГОИ имени Дмитрия Рогачева.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                53 => [
                    'title' => 'Назначение К.О. Жукова-Емельянова Председателем Правления АО ЮниКредит Банка',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2020-10-19T18:00:00+03:00',
                    'news_id' => '019951d4-56f3-73a8-bc8c-95a7e3a2cda2',
                    'content' => [
                        'time' => 1758014514476,
                        'blocks' => [
                            0 => [
                                'id' => 'PVWOEksn7D',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '19 октября 2020 года Наблюдательный Совет АО ЮниКредит Банка принял решение о назначении К.О. Жукова-Емельянова на должность Председателя Правления АО ЮниКредит Банка с 20.10.2020. Кандидатура К.О. Жукова-Емельянова согласована Центральным Банком Российской Федерации.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                54 => [
                    'title' => 'АО ЮниКредит Банк получил премию SPEAR’S Russia Wealth Management Awards 2017 как лучший иностранный банк',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-12-19T16:00:00+03:00',
                    'news_id' => '019951d6-3104-72a9-8304-035cbfac1871',
                    'content' => [
                        'time' => 1758014635630,
                        'blocks' => [
                            0 => [
                                'id' => 'kM_heDuB0o',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '18 декабря в Москве состоялось вручение премии в сфере Private Banking&nbsp;<b>SPEAR’S Russia Wealth Management Awards 2017</b>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'bmlGNdDJzU',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>АО ЮниКредит Банк стал «Лучшим</b>&nbsp;<b>иностранным банком»</b>&nbsp;в России. Кроме того, Игорь Рябов, директор Департамента частного банковского обслуживания ЮниКредит Банка, в этом году вошел в шорт-лист награды в номинации «Банкир года».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '1Gh4LVg7MS',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Private Banking является важным направлением деятельности нашего Банка, и мы гордимся своими успехами и нашей репутацией среди клиентов и бизнес-сообщества. Мы рады, что наши заслуги были удостоены престижной награды от профессионалов индустрии частного банковского обслуживания и я поздравляю коллег с этим достижением», - говорит&nbsp;<b>Кирилл Олегович Жуков-Емельянов</b>, член Правления ЮниКредит Банка, глава блока КИБ и Private Banking.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'NXGCRi5n4_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'SPEAR’S Russia Wealth Management Awards – первая в России ежегодная премия для лучших представителей индустрии частного банковского обслуживания, управления большими капиталами и смежных индустрий. SPEAR’S Russia Wealth Management Awards проводится по традиции и аналогии с премией SPEAR’S WMA, которую журнал SPEAR’S UK ежегодно организует в Лондоне. SPEAR’S Russia – русская версия одноименного британского издания, наиболее авторитетного и влиятельного журнала для богатейших людей планеты. Учредитель – PBWM Media. Независимый консультант – PricewaterhouseCoopers.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                55 => [
                    'title' => 'Группа UniCredit получила сертификат Top Employers 2022 в Европе',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2022-01-20T13:00:00+03:00',
                    'news_id' => '019951d7-be3f-728b-9473-c6b1d7c571ce',
                    'content' => [
                        'time' => 1758014737103,
                        'blocks' => [
                            0 => [
                                'id' => 's2mAa2PdBR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сертификаты были получены в&nbsp;шести европейских странах: Австрии, Болгарии, Германии, Венгрии, Италии и&nbsp;России.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'Ad0MyWyGxk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Шестой год подряд Группа UniCredit была официально сертифицирована организацией Top Employer Institute за&nbsp;исключительные успехи в&nbsp;поддержании благополучия своих сотрудников и&nbsp;за&nbsp;создание инновационного, конструктивного и&nbsp;инклюзивного рабочего места.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'tdAKoeZVBV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Сертификат Top Employer европейского уровня</b>&nbsp;был присвоен благодаря сертификатам, полученным Группой UniCredit в&nbsp;нескольких странах&nbsp;—&nbsp;<b>Австрии, Болгарии, Германии, Венгрии, Италии и&nbsp;России.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '6QTSLpx-Iq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Программа Top Employers Institute отмечает организации на&nbsp;основе результатов исследования HR&nbsp;Best Practices Survey, которое охватывает шесть областей, состоящих из&nbsp;двадцати тем, включая кадровую стратегию, рабочую среду, привлечение талантов, обучение, благополучие, многообразие и&nbsp;равные возможности.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'I_YOIB-Suf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Комментируя эту награду&nbsp;<b>Андреа Орчел, Председатель Правления Группы UniCredit,</b>&nbsp;сказала: «Я&nbsp;невероятно горжусь этим признанием и&nbsp;тем, как оно отражается на&nbsp;UniCredit в&nbsp;качестве работодателя. Наши сотрудники являются самым важным элементом нашего бизнеса. Благодаря им&nbsp;мы&nbsp;можем быть успешными, обслуживать наших клиентов и&nbsp;влиять на&nbsp;наши сообщества. Важнейшим приоритетом для нас является создание среды, которая поддерживает их&nbsp;и&nbsp;бросает им&nbsp;вызов, а&nbsp;также помогает им&nbsp;объединиться ради общих целей и&nbsp;преуспеть во&nbsp;всем, что они делают. Мы&nbsp;всегда можем и&nbsp;должны делать больше, и&nbsp;эта награда показывает, что у&nbsp;нас есть прочный фундамент для этого».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'D4uQSye_Qh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;соответствии с&nbsp;новой бизнес-стратегией Банк будет инвестировать значительные средства в&nbsp;цифровую эволюцию организации в&nbsp;течение следующих трех лет, а&nbsp;также сосредоточится на&nbsp;повышении квалификации персонала в&nbsp;области цифровых технологий, продолжая удерживать в&nbsp;компании наиболее талантливых в&nbsp;этой сфере сотрудников, а&nbsp;также привлекать новых.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                56 => [
                    'title' => 'АО ЮниКредит Банк получил награды 2018 Visa Global Service Quality Award',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-09-27T11:00:00+03:00',
                    'news_id' => '0199525a-20d8-71ef-ad45-6426aff16f6d',
                    'content' => [
                        'time' => 1758023279787,
                        'blocks' => [
                            0 => [
                                'id' => 'Ed6yHqOdCd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк получил две награды 2018 Visa Global Service Quality Award. Первая награда была получена Банком в&nbsp;номинации за&nbsp;высокое качество авторизации платежей в&nbsp;трансграничных точках продаж (Highest Authorization Approval Rate&nbsp;— Cross-Border Consumer Point Of&nbsp;Sale), вторая&nbsp;— за&nbsp;развитие бесконтактных платежей (Emerging Payment Adoption: Contactless).',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'BPGaMZyFe-',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Нам приятно получить эти награды, подтверждающие высокое качество наших услуг и&nbsp;заботу о&nbsp;наших клиентах. ЮниКредит Банк неоднократно получал награду за&nbsp;высокое качество авторизации платежей, которая подчеркивает надежность наших операций, в&nbsp;то&nbsp;время как получение награды за&nbsp;развитие бесконтактных платежей демонстрирует успешное развитие нашего карточного бизнеса в&nbsp;России в&nbsp;соответствии с&nbsp;самыми актуальными потребностями наших клиентов»,&nbsp;— комментирует Александр Вишняков, директор Департамента банковских операций ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'rvUuOMP7co',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Премия Visa Global Service Quality Performance Award была учреждена в&nbsp;1992 году и&nbsp;присуждается финансовым учреждениям и&nbsp;процессинговым компаниям по&nbsp;всему миру за&nbsp;высокое качество услуг, предоставляемых держателям карт Visa и&nbsp;торгово-сервисным предприятиям. Награды ежегодно удостаиваются лучшие банки-эмитенты пластиковых карт и&nbsp;процессинговые компании по&nbsp;результатам эффективности работы за&nbsp;год.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                57 => [
                    'title' => 'ЮниКредит Банк отмечает 15 лет работы филиала в Ростове-на-Дону',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-09-19T09:00:00+03:00',
                    'news_id' => '019951d1-9eeb-72b4-8963-759abc5d71d5',
                    'content' => [
                        'time' => 1759756161813,
                        'blocks' => [
                            0 => [
                                'id' => 'pVpfCUG77c',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк работает в&nbsp;Ростове-на-Дону с&nbsp;момента открытия представительства в&nbsp;2002&nbsp;году. Благодаря потенциалу региона и&nbsp;росту спроса на&nbsp;розничные продукты Банка, спустя всего полтора года представительство было преобразовано в&nbsp;<a href="/ofisy-i-bankomaty/">филиал</a>&nbsp;и&nbsp;вот уже 15&nbsp;лет успешно работает в&nbsp;этом качестве на&nbsp;рынке области.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'b08YtI4LTf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Ростов-на-Дону стал первым регионом, в&nbsp;котором начал работать полноформатный филиал для обслуживания как юридических, так и&nbsp;физических лиц,&nbsp;— комментирует Лариса Луценко, заместитель директора департамента корпоративных клиентов (регионы), управляющий Ростовским филиалом ЮниКредит Банка. —&nbsp;Вот уже 15&nbsp;лет Банк способствует развитию бизнеса наших клиентов в&nbsp;регионе. Поддерживать долгосрочные отношения нам помогает корпоративная культура, основанная на&nbsp;принципах международной Группы UniCredit, и&nbsp;ориентир на&nbsp;высококачественную работу с&nbsp;учетом 30-летнего опыта работы Банка на&nbsp;российском рынке».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'ZQZn8RNTRh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Услугами Банка в&nbsp;регионе пользуются крупные предприятия, компании малого и&nbsp;среднего бизнеса, а&nbsp;также жители области. В&nbsp;корпоративном портфеле представлены ключевые отрасли региона: машиностроение, сельскохозяйственное производство, химическая, пищевая, легкая промышленности, розничная торговля. Устойчиво высокий спрос со&nbsp;стороны крупных клиентов наблюдается на&nbsp;кредитные продукты, обслуживание экспортно-импортных операций и&nbsp;продукты управления корпоративной ликвидностью.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '-q_r6Es9tB',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Среди клиентов малого и&nbsp;среднего бизнеса, наряду с&nbsp;<a href="/malomy-biznesy/raschetno-kassovoe-obsluzhivanie">широкой линейкой продуктов по&nbsp;расчетно-кассовому обслуживанию</a>, популярны различные формы&nbsp;<a href="/malomy-biznesy/">кредитования</a>, услуги Банка по&nbsp;обслуживанию внешнеэкономической деятельности, а&nbsp;также&nbsp;зарплатные проекты. География работы клиентов филиала сегмента МСБ не&nbsp;ограничивается Ростовом-на-Дону: они представлены в&nbsp;Батайске, Таганроге, Миллерове, Каменск-Шахтинском, Ейске и&nbsp;других городах. Сферы деятельности охватывают производство, торговлю, медицину, образование, недвижимость, питание и&nbsp;многое другое.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'PboiSe1EWi',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для розничных клиентов ЮниКредит Банк предлагает широкую линейку финансовых продуктов. «Мы&nbsp;очень рады, что наши услуги и&nbsp;продукты востребованы. Среди кредитных продуктов наибольшим спросом у&nbsp;жителей Ростовской области пользуется&nbsp;<a href="/kredity-i-ipoteka/potrebitelskiy-kredit/">потребительское</a>&nbsp;и&nbsp;<a href="/kredity-i-ipoteka/avtokredit/">автокредитование</a>, а&nbsp;также&nbsp;<a href="/kredity-i-ipoteka/ipoteka/">ипотека</a>. Что касается&nbsp;<a href="https://www.unicreditbank.ru/ru/moscow/personal/investing/term-deposit.html">сбережений</a>, то&nbsp;мы&nbsp;внимательно следим за&nbsp;рынком и&nbsp;актуализируем наши предложения, чтобы клиенты могли подобрать наиболее подходящий под их&nbsp;цели продукт в&nbsp;самом надежном Банке по&nbsp;версии журнала Forbes»,&nbsp;— комментирует Станислав Копылов, коммерческий директор региона «Юг».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'XGKU-pRhYU',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;долгосрочные цели ЮниКредит Банка в&nbsp;регионе входит сохранение и&nbsp;укрепление лидирующих позиций на&nbsp;рынке банковских услуг, а&nbsp;также дальнейшая работа над усовершенствованием предлагаемых продуктов и&nbsp;клиентского сервиса. Кроме того, особое внимание будет уделено развитию&nbsp;<a href="/distantsionnoe-obsluzhivanie/">дистанционных каналов обслуживания</a>, что отвечает текущим потребностям рынка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                58 => [
                    'title' => 'Агентство Fitch Ratings подтвердило рейтинги АО ЮниКредит Банка',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-12-20T12:15:00+03:00',
                    'news_id' => '019951df-9859-70ab-aa17-2957957567bf',
                    'content' => [
                        'time' => 1758015252039,
                        'blocks' => [
                            0 => [
                                'id' => '6eHDGBSJ8Z',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '19 декабря 2018 г. рейтинговое агентство Fitch Ratings подтвердило долгосрочный РДЭ АО ЮниКредит Банка в иностранной и национальной валюте на уровне «ВВВ-» со стабильным прогнозом.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'wRAMT5bwV0',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Кроме того, агентство подтвердило краткосрочный РДЭ в иностранной и национальной валюте на уровне "F3", рейтинг поддержки "2" и рейтинг собственной финансовой устойчивости Банка на уровне "BBB-".',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'Dana6MQmJ7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Аналитики агентства отметили, что подтверждение рейтингов ЮниКредит Банка отражает стабильное качество его активов, сильные буферы ликвидности и капитала, консервативные аппетит к риску и управление рисками благодаря тесному сотрудничеству с имеющей более высокий рейтинг материнской компанией.&nbsp; Рейтинг устойчивости Банка остается одним из наиболее высоких в России и отражает его высокую кредитоспособность в сравнении с большинством крупных российских банков.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'zkCYKwN2Rd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;«ЮниКредит Банк на протяжении многих лет обладает высокими рейтингами от международных рейтинговых агентств.&nbsp; Сильные стороны Банка, которые отмечают аналитики, помогают нашему Банку сохранять свою надежность и успешно работать на рынке, невзирая на временами непростую внешнюю среду», - отметил&nbsp;<b>Михаил Юрьевич Алексеев</b>, Председатель Правления АО ЮниКредит Банка.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'tPXD_0LLAT',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Более подробная информация доступна на сайте рейтингового агентства Fitch Ratings&nbsp;<a href="https://www.fitchratings.com/">https://www.fitchratings.com</a>&nbsp; в соответствующем пресс-релизе.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                59 => [
                    'title' => 'ЮниКредит Банк подвел итоги ежегодного конкурса на лучшую идею благотворительного проекта «Ты можешь помочь»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2023-08-21T16:00:00+03:00',
                    'news_id' => '019951e1-49ba-7045-8545-7edd152c4e4e',
                    'content' => [
                        'time' => 1758015360320,
                        'blocks' => [
                            0 => [
                                'id' => 'j0uDwS7KGR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк подвел итоги конкурса благотворительных проектов&nbsp;<b>«Ты&nbsp;можешь помочь»</b>, который прошел среди сотрудников Банка и&nbsp;пользователей социальный сетей уже в&nbsp;тринадцатый раз. В&nbsp;этом году на&nbsp;конкурс поступило 34&nbsp;заявки, из&nbsp;них&nbsp;18 — в&nbsp;рамках в&nbsp;специальной экологической номинации, участвовать в&nbsp;которой могли друзья Банка в&nbsp;социальных сетях. По&nbsp;результатам три социальных проекта получат финансирование от&nbsp;ЮниКредит Банка на&nbsp;общую сумму 800&nbsp;000&nbsp;рублей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'yttqT85koi',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Жюри конкурса, в&nbsp;которое вошли члены совета по&nbsp;благотворительной деятельности ЮниКредит Банка, а также руководители крупных благотворительных фондов, определило следующие проекты-победители:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'LDRlvAZCln',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>1. «Уютный дом во время лечения».&nbsp;</b>Помощь семьям с тяжело больными детьми из регионов России - оплата жилья рядом с лечебным учреждением на период нахождения детей в стационаре.&nbsp; Реализацией проекта займется благотворительный фонд «Настенька», Москва.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '5l918Gxy65',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>2. «Я тебя слышу».</b>&nbsp;Создание онлайн-клуба для семей с детьми с нарушениями слуха. В рамках клуба родители детей с нарушением слуха будут получать информационную и психологическую поддержку. Проект реализуется АНО «Я тебя слышу», Санкт-Петербург.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'GVNbDGdjqm',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>3</b>. В&nbsp;экологической номинации победил проект&nbsp;<b>«Марафон зеленых дел»</b>, который реализует РРОО «ЭКОМОСТ». Он предусматривает проведение серии экологических мероприятий (экосубботник, мероприятия по высаживанию деревьев, праздник экопросвещения и т.д.) в Ростове-на-Дону и Ростовской области.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'yCgdz6tBPl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'OD9dlQKOot',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Конкурс «Ты можешь помочь» проводится в ЮниКредит Банке 2010 с года (за исключением 2020 года). При выборе победителей члены жюри учитывали в том числе такие факторы, как: соответствие положению о конкурсе, включая тематику, цели, условия конкурса; реалистичность проекта с точки зрения соответствия объема деятельности ожидаемым результатам; наличие внятного обоснования бюджета; оригинальность и актуальность идеи; проработанность проекта, наличие четкого плана действий по его реализации.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                60 => [
                    'title' => 'ЮниКредит Банк отметил 30 лет работы на российском рынке финансовых услуг',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-10-21T10:00:00+03:00',
                    'news_id' => '019951ed-9f06-71df-a995-94c30d107b45',
                    'content' => [
                        'time' => 1758016167799,
                        'blocks' => [
                            0 => [
                                'id' => 'e2fQ2ZYuJM',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '19&nbsp;октября 2019 года ЮниКредит Банк отметил&nbsp;<b>30-летний юбилей</b>. В&nbsp;1989&nbsp;году, в&nbsp;Москве был основан Международный Московский Банк (ММБ), который в&nbsp;конце 2007 года официально поменял название на&nbsp;АО&nbsp;ЮниКредит Банк. ММБ первым из&nbsp;российских (тогда советских) банков привлек к&nbsp;формированию своего капитала средства иностранных банковских учреждений. В&nbsp;их&nbsp;число вошли три отечественных и&nbsp;пять международных банков.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'eHzbNMKLDs',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк является крупнейшим российским банком с&nbsp;иностранным участием, занимая на&nbsp;данный момент 9-е место в&nbsp;рейтинге ИНТЕРФАКС-100 по&nbsp;объему активов (по&nbsp;результатам 2-го квартала 2019&nbsp;г.). Объем активов Банка на&nbsp;конец 1-го полугодия 2019&nbsp;г. составляет около 1&nbsp;316 млрд рублей, капитал&nbsp;— свыше 197 млрд рублей (по&nbsp;данным МСФО). Банк обслуживает клиентов в&nbsp;100 офисах по&nbsp;России и&nbsp;Представительстве в&nbsp;Республике Беларусь.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'fmC5--s8Ll',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;1991 году Банк получил Генеральную лицензию ЦБ&nbsp;РФ №&nbsp;1&nbsp;и&nbsp;по&nbsp;сей день проводит финансовые операции под первым номером. С&nbsp;2006 года вошел в&nbsp;рейтинг надежных российских банков, который впервые был подготовлен изданием Forbes, и&nbsp;далее Банк ежегодно занимал строчки в&nbsp;высшей группе надежности, возглавив ее&nbsp;в&nbsp;2019&nbsp;году.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'O6rS9nreSj',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;2015 году ЮниКредит Банк вошел в&nbsp;список системно значимых банков, впервые утвержденный Банком России. Список подтверждается ежегодно, и&nbsp;на&nbsp;сегодняшний день в&nbsp;него входят 11&nbsp;финансово-кредитных организаций.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'uIhFa7H-n6',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«ЮниКредит Банк неоднократно занимал высокие места в&nbsp;различных профессиональных рейтингах и&nbsp;получал престижные награды, но&nbsp;главная награда для нас&nbsp;— доверие клиентов, многие из&nbsp;которых работают с&nbsp;Банком десятилетиями. Наши клиенты, а&nbsp;это более 2,1 млн частных лиц и&nbsp;около 30&nbsp;тысяч компаний, ценят широкий ассортимент продуктов и&nbsp;услуг, высокий профессиональный уровень сотрудников Банка и&nbsp;внимательное отношение к&nbsp;пожеланиям клиентов,&nbsp;— говорит&nbsp;<b>Михаил Алексеев, Председатель Правления ЮниКредит Банка</b>. —&nbsp;30&nbsp;лет успешной работы являются подтверждением высокой надежности и&nbsp;успешности Банка. За&nbsp;эти годы ЮниКредит Банк вместе с&nbsp;банковской системой преодолел множество кризисных ситуаций, неукоснительно выполняя свои обязательства перед клиентами и&nbsp;партнерами. Банк рос, развивался и&nbsp;менялся, следуя деловой практике лучших банков мира, используя для этого современные банковские технологии и&nbsp;финансовые инструменты, а&nbsp;также обширный международный опыт своих акционеров. Мы&nbsp;намерены и&nbsp;дальше продолжать свою работу в&nbsp;интересах наших клиентов, партнеров и&nbsp;акционера».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'qvlUrzKBZM',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'C&nbsp;момента своего образования ЮниКредит Банк принимает самое активное участие в&nbsp;социальной жизни российского общества. За&nbsp;прошедшие годы было реализовано множество проектов в&nbsp;области благотворительности, поддержки культуры и&nbsp;искусства, а&nbsp;также спорта. В&nbsp;этот юбилейный год Банк совместно с&nbsp;фондом «Жизнь как чудо» организовали благотворительный забег «Бегу за&nbsp;чудом» на&nbsp;ВДНХ в&nbsp;поддержку детей с&nbsp;тяжелыми заболеваниями печени. Мероприятие посетили около 1500 участников и&nbsp;болельщиков, а&nbsp;общая сумма пожертвования составила свыше 3&nbsp;млн рублей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                61 => [
                    'title' => 'На благотворительном забеге «ЮниКредит Банк и СПОРТ ВО БЛАГО» собрано 2 млн рублей в поддержку людей с синдромом Дауна',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-05-22T15:00:00+03:00',
                    'news_id' => '019951ee-e229-72cc-88a4-734f5b7755d6',
                    'content' => [
                        'time' => 1758016245876,
                        'blocks' => [
                            0 => [
                                'id' => 'EoZE_unrva',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '19&nbsp;мая в&nbsp;Главном ботаническом саду&nbsp;им. Цицина РАН состоялся забег «ЮниКредит Банк и&nbsp;СПОРТ ВО&nbsp;БЛАГО», организатором которого выступил благотворительный фонд «Синдром любви», а&nbsp;генеральным партнером — ЮниКредит Банк. В&nbsp;этом году в&nbsp;забеге участвовало более 400&nbsp;человек, среди которых профессиональные бегуны и&nbsp;обычные любители спорта в&nbsp;возрасте от&nbsp;1&nbsp;года до&nbsp;80&nbsp;лет. Регистрационные взносы участников забега и&nbsp;пожертвования гостей составили около&nbsp;<b>2&nbsp;миллионов рублей</b>. Эти деньги пойдут на&nbsp;финансирование образовательных, спортивных и&nbsp;творческих программ для детей с&nbsp;синдромом Дауна.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'BtSZeD3QR9',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«ЮниКредит Банк не&nbsp;первый год принимает участие в&nbsp;различных благотворительных марафонах с&nbsp;разными фондами. «ЮниКредит Банк и&nbsp;СПОРТ ВО&nbsp;БЛАГО»&nbsp;— это второй забег, который мы&nbsp;проводим совместно с&nbsp;нашим партнером, фондом «Синдром любви» в&nbsp;поддержку людей с&nbsp;синдромом Дауна,&nbsp;— комментирует событие Лаура Андронова, начальник управления корпоративного имиджа и&nbsp;коммуникаций. —&nbsp;Мы&nbsp;очень рады, что марафоны, которые объединяют в&nbsp;себе благотворительную составляющую и&nbsp;спортивные инициативы, становятся все более популярны в&nbsp;России. Мы&nbsp;видим это даже на&nbsp;примере наших сотрудников&nbsp;— в&nbsp;этом году количество участников от&nbsp;Банка выросло на&nbsp;40%, а&nbsp;значит такие мероприятия востребованы, и&nbsp;мы&nbsp;будем продолжать поддерживать подобные значимые социальные проекты».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'lWHc8Iyi0I',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Взрослые участники бежали дистанции 3, 7, 14&nbsp;или 21&nbsp;километра, а&nbsp;корпоративные команды приняли участие в&nbsp;эстафете 4×300 метров и&nbsp;полумарафоне 3×7&nbsp;километров. Самые маленькие участники забега попробовали силы на&nbsp;дистанции 50&nbsp;метров (без учета времени), а&nbsp;дети постарше брали дистанции от&nbsp;300 метров до&nbsp;7&nbsp;километров. Кроме того, состоялся веселый костюмированный забег FUN RUN на&nbsp;300&nbsp;метров.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '3CvjsV6m2U',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Команда ЮниКредит Банка заняла призовые места на&nbsp;нескольких дистанциях: 1&nbsp;место в&nbsp;корпоративном полумарафоне 3×7&nbsp;км и&nbsp;2&nbsp;место корпоративной эстафете 4×300&nbsp;м.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                62 => [
                    'title' => 'ЮниКредит Банк занял 2-е место среди самых надежных банков России по версии журнала Forbes',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2020-03-23T17:45:00+03:00',
                    'news_id' => '019951f0-4a14-7317-946c-e84b32ebb156',
                    'content' => [
                        'time' => 1758016345520,
                        'blocks' => [
                            0 => [
                                'id' => 'HJDnB9eH3g',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'По итогам 2019 года экономический журнал Forbes опубликовал традиционный рейтинг&nbsp;<a href="https://www.forbes.ru/finansy-i-investicii/395181-100-nadezhnyh-rossiyskih-bankov-2020-reyting-forbes" target="_blank">«100 надежных российских банков — 2020»</a>. ЮниКредит Банк занял 2-е место в высшей группе надежности.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'o4jEe_QRoC',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«ЮниКредит Банк двенадцатый раз подряд вошел в число наиболее надежных российских банков и уже несколько лет является одним из лидеров рейтинга. Мы гордимся, что традиционно высокие кредитные рейтинги и устойчивые финансовые показатели помогают Банку занимать лидирующие строчки в подобных рэнкингах. Однако главное подтверждение надежности Банка для нас – это доверие, которое на протяжении более 30 лет оказывают нам наши клиенты», — говорит Михаил Юрьевич Алексеев, Председатель Правления ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'CtZ0vRWCu3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для определения места в рейтинге учитывались данные международных и российских рейтинговых агентств, которые аккредитованы в Банке России, при наличии нескольких рейтингов учитывалось общее число наивысших. В каждой из пяти групп надежности банки занимают места в соответствии с рейтингами и размером активов.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                63 => [
                    'title' => 'ЮниКредит Банк подвел итоги конкурса на лучшую идею благотворительного проекта «Ты можешь помочь»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-08-23T13:00:00+03:00',
                    'news_id' => '019951f1-e14f-73c8-a350-d87e0c82dd29',
                    'content' => [
                        'time' => 1758016446965,
                        'blocks' => [
                            0 => [
                                'id' => 'tMsYDjTK14',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк подвел итоги конкурса «Ты можешь помочь», который проходил среди сотрудников Банка и пользователей социальный сетей уже в седьмой раз. В этом году на конкурс поступило 33 заявки. Жюри, в состав которого вошли эксперты из крупных благотворительных фондов и члены Совета по благотворительной деятельности ЮниКредит Банка, выбрало из них 4 проекта, на реализацию которых Банком выделен бюджет в размере 2 000 000 руб.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'WSHqL13bxF',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Проекты-победители:</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'AtboYNXDIi',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '1.&nbsp;<b>Приобретение оборудования и внедрение инновационных методик реабилитации&nbsp;</b>на базе МБУ Центр реабилитации "Олеся". Благополучателями этих услуг станут дети с ограниченными возможностями Новосибирска и Новосибирской области, а реализацией его займется «Карелин-Фонд».&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '1Kd5ksJJO7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '2. Проект&nbsp;<b>«Молекулярно-генетические исследования для детей с опухолями мозга»&nbsp;</b>Фонда Константина Хабенского. Проект позволит подопечным фонда оперативно сделать необходимые медицинские анализы, чтобы начать лечение как можно скорее, не дожидаясь сбора средств на каждого отдельного ребенка.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'zbg81HvBnF',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '3. Проект&nbsp;<b>«Крепкие кровати михайловским бабушкам и дедушкам»,&nbsp;</b>который реализует благотворительный фонд помощи пожилым людям и инвалидам «Старость в радость». В результате проекта будут обновлены специально оборудованные кровати для лежачих пациентов Михайловского интерната в Рязанской области.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'AM7HtQUwNZ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '4. Победитель в специальной&nbsp;<b>номинации на лучший экологический проект -&nbsp;</b>проект, представленный фондом «Русский углерод»&nbsp;<b>«Лаборатория замкнутой экономики – Эколаб»,&nbsp;</b>в рамках которого планируется создание экоцентра в Москве с линией переработки пластиковых отходов в готовую продукцию.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'YEC6IDP1NW',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'C момента своего образования ЮниКредит Банк принимает самое активное участие в социальной жизни российского общества, а также уделяет большое внимание программам корпоративной ответственности. Банк осуществляет благотворительную деятельность по ряду направлений, в рамках которых были реализованы десятки проектов, направленные на развитие корпоративного волонтерства, улучшение качества жизни ветеранов, долгосрочные социальные программы благотворительных фондов и помощь пострадавшим в чрезвычайных ситуациях, а также меценатство в сфере культуры.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                64 => [
                    'title' => 'ЮниКредит Банк и фонд «Жизнь как чудо» организуют благотворительный забег «Бегу за чудом» на ВДНХ',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-08-20T12:45:00+03:00',
                    'news_id' => '019951db-cef9-727e-954e-0939095e1c1e',
                    'content' => [
                        'time' => 1758310064334,
                        'blocks' => [
                            0 => [
                                'id' => '2KgU6XH3Ys',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '28&nbsp;сентября 2019 года на&nbsp;ВДНХ состоится благотворительный забег «Бегу за&nbsp;чудом» в&nbsp;поддержку детей с&nbsp;тяжелыми заболеваниями печени.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '7T5nnCIlQP',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Забег организован ЮниКредит Банком и&nbsp;благотворительным фондом «Жизнь как чудо».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '97KrD_0e9E',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '2019 год&nbsp;— юбилейный для обоих организаторов забега: фонд «Жизнь как чудо» отмечает свое 10-летие,&nbsp;<b>ЮниКредит Банк&nbsp;— 30&nbsp;лет.</b>&nbsp;Кроме того, ВДНХ празднует 80&nbsp;лет со&nbsp;дня открытия. Большой повод отметить дни рождения масштабным спортивным благотворительным событием.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '3Q81FgkwaN',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '1500 участников пробегут по&nbsp;обновленной территории ВДНХ.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => '_yCaEHSSaI',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Бегу за&nbsp;чудом»&nbsp;— это забег для всей семьи, принять участие в&nbsp;нем смогут как любители бега, так и&nbsp;новички. Для юных бегунов подготовлены специальные детские маршруты: самые маленькие спортсмены побегут 400 метров вокруг ракеты «Восток», а&nbsp;ребятам от&nbsp;7&nbsp;до&nbsp;14&nbsp;лет будет доступна дистанция посерьезнее&nbsp;— 1&nbsp;км. Для взрослых участников организаторы проложили 5&nbsp;и&nbsp;10&nbsp;км трассы.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => '7woEyqNkiF',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Одна из&nbsp;важнейших миссий этого забега&nbsp;— помощь детям из&nbsp;семей, попавших в&nbsp;трудную жизненную ситуацию. Все средства, собранные во&nbsp;время спортивного события, пойдут на&nbsp;лечение подопечных фонда «Жизнь как чудо». Им&nbsp;регулярно требуются жизненно важные лекарства, дети после операций по&nbsp;трансплантации печени принимают препараты всю жизнь и&nbsp;проходят медицинские обследования у&nbsp;лечащего врача. Помощь им&nbsp;жизненно необходима.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => '20on0nDUen',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;этот день будет много бега и&nbsp;совершенно точно&nbsp;— улыбок, ведь все участники получат красивые медали финишеров. Юных спортсменов сразу после забега ждет большая развлекательная программа на&nbsp;детской площадке. Там пройдут интересные мастер-классы, игры, викторины и&nbsp;другие активности.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'E_VKGb-r04',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Этот день станет настоящим праздником не&nbsp;только для бегунов, но&nbsp;и&nbsp;для тех, кому будет оказана своевременная помощь!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => '3e6kj3RM_-',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Для регистрации на&nbsp;забег, пожалуйста, пройдите по&nbsp;</b><a href="http://reg.place/events/beguzachudom" target="_blank"><b>ссылке</b></a><b>.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => '7mbnYg2VNB',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'AE9copmD8W',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Благотворительный Фонд «Жизнь как чудо»</b>&nbsp;оказывает помощь детям и&nbsp;взрослым с&nbsp;тяжелыми заболеваниями печени по&nbsp;всей России с&nbsp;2009&nbsp;года. За&nbsp;10&nbsp;лет работы поддержку получили более 560&nbsp;подопечных, которые нуждаются в&nbsp;лечении и&nbsp;медицинском наблюдении. Фонд помогает с&nbsp;оплатой операций, послеоперационных обследований, медикаментов, транспортных расходов и&nbsp;других нужд, а&nbsp;также популяризирует идею благотворительности в&nbsp;целом.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => '_JnU3gmTEu',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>ВДНХ</b>&nbsp;- уникальное городское пространство, открытое для каждого. Здесь созданы все условия для культурного, образовательного и&nbsp;спортивного досуга. В&nbsp;2018 году Выставку посетили 30&nbsp;миллионов человек. В&nbsp;2019 году ВДНХ отмечает свой 80-летний юбилей. Гостей ждет множество событий.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                65 => [
                    'title' => 'Изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2023-07-10T10:00:00+03:00',
                    'news_id' => '0199959d-5552-729a-ab46-7865ffcb1c1c',
                    'content' => [
                        'time' => 1760840950658,
                        'blocks' => [
                            0 => [
                                'id' => 'ApxW15wgTA',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'Vi2E2mK3Qf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 21 июля 2023 года ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'efVp97S-qv',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2023/fiz_complex_services_21072023.pdf">Редакция с изменениями</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                66 => [
                    'title' => 'Благотворительная акция «Яркий день» в ЮниКредит Банке',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-04-24T17:00:00+03:00',
                    'news_id' => '0199524d-a8f5-711b-9bbc-468fe8212656',
                    'content' => [
                        'time' => 1758022464669,
                        'blocks' => [
                            0 => [
                                'id' => 'J_8ALrqSK9',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '24&nbsp;апреля в&nbsp;ЮниКредит Банке, совместно с&nbsp;фондом помощи детям «Подсолнух», состоялась благотворительная акция «Яркий день». Восьмой год подряд сотрудники Банка на&nbsp;один день отказываются от&nbsp;строгого дресс-кода в&nbsp;пользу яркой одежды и&nbsp;аксессуаров, чтобы привлечь внимание к&nbsp;проблеме первичного иммунодефицита и&nbsp;поддержать детей и&nbsp;взрослых, которые сейчас проходят лечение.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '0QPRdHpu3g',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Всемирная неделя первичных иммунодефицитов проходит ежегодно с&nbsp;22&nbsp;по&nbsp;29&nbsp;апреля и&nbsp;направлена на&nbsp;повышение осведомленности и&nbsp;улучшение ранней диагностики заболеваний, связанных с&nbsp;врожденными патологиями иммунитета человека.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'qsj13T8alJ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Благотворительность&nbsp;— одно из&nbsp;важнейших направлений нашей корпоративной культуры,&nbsp;— говорит Лаура Андронова, Начальник Управления корпоративного имиджа и&nbsp;коммуникаций ЮниКредит Банка. —&nbsp;Мы&nbsp;уже много лет сотрудничаем с&nbsp;фондом «Подсолнух», и&nbsp;с&nbsp;каждым годом количество участников акции «Яркий день» увеличивается. Такая положительная тенденция позволяет фонду информировать об&nbsp;этом редком, но&nbsp;очень опасном заболевании все большее количество людей».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'mIXdp5kWDR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк традиционно поддерживает акцию «Яркий день» и&nbsp;организует различного рода внутренние мероприятия. В&nbsp;этом году сотрудники головного офиса Банка встретились с&nbsp;инструктором по&nbsp;йоге Эльвиной Гасановой, которая рассказала, как поддержать иммунитет с&nbsp;помощью йоги и&nbsp;об&nbsp;особенностях рациона питания в&nbsp;весеннее время. Также была организована благотворительная ярмарка, на&nbsp;которой сотрудники смогли приобрести бижутерию, аксессуары, канцелярские принадлежности, зонты, пледы, сувениры и&nbsp;многое другое.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'W9CFe3IEEe',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Все вырученные средства и&nbsp;благотворительные пожертвования будут направлены на&nbsp;оплату жизненно необходимого дорогостоящего лечения для подопечных фонда «Подсолнух».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                67 => [
                    'title' => 'ЮниКредит Банк поддержал итало-российский выставочный проект «Панорама Венеции. Открытие бесконечного горизонта»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-11-24T13:00:00+03:00',
                    'news_id' => '0199524f-4383-7099-8258-1ca94fc13558',
                    'content' => [
                        'time' => 1758022554127,
                        'blocks' => [
                            0 => [
                                'id' => '_J4TGrasAV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк выступил спонсором итало-российского выставочного проекта&nbsp;<b>«Панорама Венеции. Открытие бесконечного горизонта»</b>, который организован Государственным научно-исследовательским музеем архитектуры им. А.В. Щусева, Итальянским Институтом культуры в Москве и Фондом Кверини-Стампалья (Венеция) при поддержке Посольства Италии в РФ в рамках перекрестного года музеев Италии и России 2021-2022.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '7Mn3X8SOgt',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Выставка пройдет с 3 декабря 2021 г. по 27 февраля 2022 г. в здании Аптекарского приказа Музея архитектуры им. А.В. Щусева на Воздвиженке 5.</b>&nbsp;Проект зародился в Италии и с успехом экспонировался с июня по октябрь 2021 г. в музее Кверини-Стампалья в Венеции. Он рассказывает о том, как возникшая на островах Венеция — «город на воде» — стала героиней особого сюжета в искусстве — «панорама Венеции», развивавшегося на протяжении столетий.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'ktgQiS7S8y',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Джандоменико Романелли и Паскалин Ватен, кураторы, придумавшие итальянскую выставку, исследовали воспроизведение сюжета «панорама Венеции» в европейской гравюре и живописи, а также изучали уникальную панораму города художника Джованни Бьязина, длина которой около 23 метров. Эта панорама была создана в качестве особого художественного аттракциона для Национальной художественной выставки 1887 г. в Венеции — предшественницы прославленных Венецианских Биеннале современного искусства.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'fkG4zAf1ue',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Группа UniCredit активно поддерживает искусство и культуру, поскольку они имеют большое социальное значение и тесно связаны с жизнью общества, — комментирует&nbsp;<b>Кирилл Жуков-Емельянов, Председатель Правления ЮниКредит Банка</b>. — Венеция — не просто один из самых красивых и известных городов Италии, страны, где находится головной офис Группы UniCredit, это также очень символичный город для русской культуры и искусства. Поэтому вдвойне отрадно, что теперь и у посетителей российского музея есть возможность узнать больше об истории этого необычного города и еще раз полюбоваться его красотой».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'ieKEVYo16m',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В итало-российской версии выставки панорама Венеции дополнена ведутами XVIII века из собрания Музея архитектуры им. А.В. Щусева. Эти экспонаты не только дадут представление о видах города того времени, но и о традициях видовой живописи Джованни Антонио Каналетто, Микеле Мариески и других венецианских художников. &nbsp;К команде кураторов московской выставки со стороны Музея архитектуры присоединилась Юлия Ратомская.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'Ke6gCffmQX',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Выставка покажет панорамы Венеции XV-XVIII веков, которые столетиями вдохновляли публику совершать путешествия в город на воде. С помощью современных технологий будет воссоздана «Панорама Венеции» Джованни Бьязина, а также впервые будут представлены фрагменты копии этой диорамы, созданные Джованни Бьязином и его сыном Витторио для участия во Всемирной выставке.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'UjbnByccTz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Посетители увидят, как старинные гравюры повлияли на иллюстрации туристических путеводителей, на появление панорамных литографий с видами Венеции и иллюстрированных карт XVIII-XIX веков уникального города. Экспонаты проекта продемонстрируют, как панорама Венеции Джованни Бьязина 1887 года стала предтечей европейского видового кинематографа конца XIX-XX веков.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                68 => [
                    'title' => 'ЮниКредит Банк в 10-й раз получил награду JPMorgan Chase Bank «Elite Quality Recognition Award» за высокое качество платежей',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-12-24T13:00:00+03:00',
                    'news_id' => '01995250-acd3-71bb-ade7-885c601ba1f6',
                    'content' => [
                        'time' => 1758022656855,
                        'blocks' => [
                            0 => [
                                'id' => 'e5elMuJXgS',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '21&nbsp;декабря 2018&nbsp;г. банк JPMorgan Chase Bank NA&nbsp;наградил АО&nbsp;ЮниКредит Банк за&nbsp;обеспечение высокого качества исходящих платежных поручений в&nbsp;долларах США.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'lZOHdJuPyF',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк снова получил награду&nbsp;<b>«Elite Quality Recognition Award»</b>, которой было отмечено исключительно высокое качество коммерческих платежных поручений МТ103 (99,79% STP платежей). Эту награду Банк получает уже 10-й год подряд (до&nbsp;этого еще 7&nbsp;лет подряд Банк удостаивался награды уровня&nbsp;«Quality Recognition Award»&nbsp;по&nbsp;коммерческим платежам).',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'PCepm4eaIl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«ЮниКредит Банк получает награды за&nbsp;высокое качество платежей уже более 15&nbsp;лет. Много лет назад Банк был одним из&nbsp;первопроходцев на&nbsp;этом рынке и&nbsp;то, что из&nbsp;года в&nbsp;год мы&nbsp;получаем эту награду, подтверждает неизменно высокое качество наших услуг в&nbsp;области международных расчётов»,&nbsp;—&nbsp;говорит Александр Вишняков, Директор Департамента банковских операций ЮниКредит Банка.&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'J7G1r6bOry',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Награждение состоялось в&nbsp;центральном офисе ЮниКредит Банка на&nbsp;Пречистенской набережной.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                69 => [
                    'title' => 'ЮниКредит Банк отмечает 15 лет работы филиала в Челябинске',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-06-25T12:00:00+03:00',
                    'news_id' => '01995252-d245-71d1-ad09-05f022c2fe23',
                    'content' => [
                        'time' => 1758022801804,
                        'blocks' => [
                            0 => [
                                'id' => '0JHjXJGZr5',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк работает в Челябинске с момента открытия представительства в 2003 году. Благодаря потенциалу региона и росту спроса на розничные продукты Банка, спустя всего год представительство было преобразовано в полноформатный филиал и вот уже 15 лет успешно работает в этом качестве на рынке области. Услугами Банка в регионе пользуются крупные предприятия региона, компании малого и среднего бизнеса, а также жители области.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'lWx4UkBoOO',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для розничных клиентов ЮниКредит Банк предлагает широкую линейку финансовых продуктов: вклады, потребительские кредиты, ипотеку, автокредитование, а также пакеты банковских услуг и инвестиционные программы страхования жизни.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'AAL1l0azOa',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Подтверждением нашей стабильности является не только долгосрочное сотрудничество с клиентами, но и многолетняя работа сотрудников Банка. Вместе со мной в Челябинском филиале пять руководящих должностей занимают коллеги, которые пришли сюда в год основания филиала, то есть в этом году мы также отмечаем юбилей — 15 лет работы в ЮниКредит Банке. Без всего коллектива, который трудится в Челябинске, Банк бы не достиг таких успехов на рынке региона, — комментирует Андрей Стихин, управляющий Челябинским филиалом ЮниКредит Банка. — Наши клиенты часто отмечают, что мы не только первые в рейтинге самых надежных банков*, но и первые в их рейтинге, когда перед ними встает выбор финансового партнера, будь то бизнес или личные цели».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'G0zwgExbyk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Среди корпоративных клиентов Банка много знаковых имен, с которыми филиал работает практически с момента его основания — средний срок работы компаний с ЮниКредит Банком превышает 10 лет. «При этом корпоративный портфель отражает экономику региона: в нем преимущественно представлены компании таких отраслей как машиностроение, металлургия и пищевая промышленность. Кроме того, мы активно работаем с международными компаниями, у которых развивается бизнес в России и, в частности, в нашей области, предоставляя им высокий уровень услуг, который оказывает Группа UniCredit по всему миру», — комментирует Рада Пасынкова, глава регионального центра корпоративного бизнеса, заместитель управляющего Челябинским филиалом ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'xXNOQ1YkXK',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В долгосрочные цели ЮниКредит Банка в регионе входит сохранение и укрепление лидирующих позиций на рынке банковских услуг, а также дальнейшая работа над усовершенствованием предлагаемых продуктов и клиентского сервиса. Кроме того, особое внимание будет уделено развитию дистанционных каналов обслуживания, что отвечает текущим потребностям рынка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'tvy2B0R4zQ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => '58E2N8ZzVz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '* По версии журнала Forbes в 2019 году',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                70 => [
                    'title' => 'ЮниКредит Банк провел автомарафон Москва-Милан в честь своего 30-летия',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-06-25T15:00:00+03:00',
                    'news_id' => '01995254-9b80-72b7-8c60-2ab108605b2a',
                    'content' => [
                        'time' => 1758311031971,
                        'blocks' => [
                            0 => [
                                'id' => '6z2zzxUnZh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'АО ЮниКредит Банк провел автомобильный марафон по маршруту от Москвы до штаб-квартиры Группы UniCredit в Милане, посвященный 30-летнему юбилею Банка. «Ралли 30», ставшее результатом инициативы сотрудников ЮниКредит Банка, охватило 6&nbsp;900 км и 7 стран, где присутствуют банки Группы: Белоруссия*, Чехия, Австрия, Словакия, Венгрия, Хорватия и Италия. Команда «Ралли 30», состоявшая из 53 сотрудников Банка и их ближайших родственников, путешествовала на 22 личных автомобилях.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'bWetHO5DNA',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Программа марафона включала встречи с коллегами из банков UniCredit в других странах в каждом городе маршрута для обмена передовым опытом, а завершилась в Милане посещением штаб-квартиры Группы — UniCredit Tower.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'iou1fLcffk',
                                'type' => 'image',
                                'data' => [
                                    'caption' => '',
                                    'withBorder' => false,
                                    'withBackground' => false,
                                    'stretched' => false,
                                    'file' => [
                                        'url' => '/content/dam/cee2020-pws-ru/press/2019/UCB_Automaraphon.jpg',
                                        'id' => 12784,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'wtkw-QiGDH',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Спустя 15 дней после старта участники марафона успешно вернулись в Москву, преодолев маршрут Москва-Милан-Москва в полном соответствии с графиком.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'OEElWYv5cI',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Инициативы, подчеркивающие единство Группы UniCredit, пользуются большой поддержкой со стороны коллег, что и доказал автомарафон, посвященный 30-летию работы Банка в России. Проект «Ралли 30» позволил обогатить деловые взаимоотношения с коллегами из других стран, а также способствовал развитию нового формата сотрудничества. Особенно отрадно, что марафон стал возможным благодаря личной инициативе и энтузиазму сотрудников ЮниКредит Банка из всех его подразделений. Это вновь подтверждает нашу приверженность подходу Единый Банк, Единая Группа UniCredit», — комментирует Михаил Юрьевич Алексеев, Председатель Правления ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'Hjf3MoNz86',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Проект «Ралли 30» является ярким примером не только командной работы, но и новой формы развития и обучения лидеров: через создание таких вызовов, как автомарафон, происходит смещение акцентов с развития индивидуальных лидеров к развитию команд и сообществ, а обучение на основе действия приходит на смену теоретическому подходу к получению новых знаний. Кроме того, благодаря «Ралли 30», которое мобилизовало людей в их собственный отпуск, мы все почувствовали себя одной большой семьёй, где каждый голос важен, где все помогают друг другу и всех объединяет стремление к единой цели», — комментирует Валентин Тимаков, Директор департамента по работе с персоналом ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => '7mryq-0kmx',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'RyyvUVgLPH',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => 'INXX1NDSpI',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '* В Республике Беларусь работает Представительство АО ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                71 => [
                    'title' => 'Финансовые результаты российских подразделений в отчетности Группы UniCredit (UniCredit S.p.A.) за 4-й квартал 2021 г. и 2021 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2022-01-28T10:00:00+03:00',
                    'news_id' => '0199525a-f4d8-7334-aec6-58ae9d03a534',
                    'content' => [
                        'time' => 1758023333097,
                        'blocks' => [
                            0 => [
                                'id' => 'NmIzoqbahL',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сегодня Группа UniCredit (UniCredit S.p.A.) объявила результаты за&nbsp;4-й квартал 2021&nbsp;г.&nbsp;и&nbsp;2021&nbsp;г.&nbsp;и&nbsp;опубликовала консолидированную отчетность за&nbsp;2021 год и&nbsp;по&nbsp;состоянию на&nbsp;31 декабря 2021&nbsp;года.&nbsp;<a href="https://www.unicreditgroup.eu/en/investors/group-results.html" target="_blank">Информация доступна на&nbsp;официальном сайте UniCredit S.p.A.</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'OcKbwnQTVg',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;информации, размещенной на&nbsp;сайте Группы UniCredit, в&nbsp;том числе приведены результаты финансово-хозяйственной деятельности Группы в&nbsp;России, раскрытые в&nbsp;консолидированной отчетности UniCredit S.p.A. и&nbsp;включающие данные по&nbsp;российским компаниям Группы: АО&nbsp;ЮниКредит Банк и&nbsp;ООО «ЮниКредит Лизинг».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                72 => [
                    'title' => 'ЮниКредит Банк выступил одним из спонсоров конференции GTR Russia 2019',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-03-29T15:00:00+03:00',
                    'news_id' => '0199525c-ea91-73a0-9264-e0f60a002c14',
                    'content' => [
                        'time' => 1758023457138,
                        'blocks' => [
                            0 => [
                                'id' => 'MsbMi00_IP',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '27&nbsp;марта 2019&nbsp;г.&nbsp;в&nbsp;Москве прошла ежегодная конференция GTR Russia 2019,<b>&nbsp;</b>организованная журналом Global Trade Review. АО&nbsp;ЮниКредит Банк, являющийся одним из&nbsp;ведущих игроков на&nbsp;российском рынке торгового и&nbsp;экспортного финансирования, выступил одним из&nbsp;спонсоров мероприятия.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'rv3zid-Z4o',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Для транзакционного бизнеса ЮниКредит Банка торговое и&nbsp;экспортное финансирование являются важными направлениями, где Банк традиционно занимает ведущие позиции. Среди наших сильных сторон&nbsp;— обширный опыт работы на&nbsp;этом рынке и&nbsp;профессиональная команда. Отдельно стоит отметить тесную интеграцию с&nbsp;корпоративным бизнесом Группы UniCredit, которая обладает сильнейшими позициями в&nbsp;этом сегменте, что многократно подтверждено различными рейтингами и&nbsp;наградами. Мы&nbsp;намерены и&nbsp;далее укреплять свои позиции на&nbsp;рынке, предоставляя высококачественные и&nbsp;востребованные услуги нашим клиентам»,&nbsp;— комментирует&nbsp;<b>Юлия Петрова</b>, директор Департамента транзакционных банковских услуг ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'ZKqXehXj2W',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Конференции GTR Russia&nbsp;— авторитетное мероприятие для рынка торгового и&nbsp;экспортного финансирования. В&nbsp;этом году на&nbsp;конференции обсуждались такие важные для рынка вопросы, как развитие экономики России в&nbsp;2019&nbsp;году, совершенствование финансовых инструментов в&nbsp;сфере экспортного и&nbsp;торгового финансирования, последние изменения на&nbsp;рынке и&nbsp;другие. В&nbsp;мероприятии приняли участие около 200&nbsp;делегатов, среди которых представители банков, ЭКА и&nbsp;крупнейших российских и&nbsp;международных компаний.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                73 => [
                    'title' => 'Группа UniCredit получила сертификат Top Employer 2020 в Европе, ЮниКредит Банк получил сертификат лучшего работодателя Top Employer 2020 в России',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2020-01-30T15:00:00+03:00',
                    'news_id' => '0199525d-f038-7216-8942-3d3cba1fe5d9',
                    'content' => [
                        'time' => 1758023520803,
                        'blocks' => [
                            0 => [
                                'id' => 'lWpzkb_uxZ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Группа UniCredit рада объявить, что уже третий год подряд официальный сертификат Top Employers Institute за&nbsp;отличные условия для сотрудников подтверждает, что Группа является замечательным местом для работы.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'bo94ncPJKf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Ежегодное международное исследование, проводимое Top Employers Institute, определяет лучших работодателей по&nbsp;всему миру&nbsp;— тех, кто создает прекрасные условия труда для сотрудников, воспитывает и&nbsp;развивает таланты на&nbsp;всех уровнях организации и&nbsp;непрерывно работает над развитием лучших практик в&nbsp;сфере работы с&nbsp;персоналом.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '_9mBcEEvZR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Группа UniCredit получила сертификат European Top Employer благодаря сертификатам, полученным в&nbsp;Австрии, Болгарии, Хорватии, Германии, Венгрии, Италии, России и&nbsp;Сербии. АО&nbsp;ЮниКредит Банк получил сертификат Top Employer уже в&nbsp;восьмой раз.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'Kfm77mPQZv',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Процесс сертификации Top Employers основан на&nbsp;глубоком анализе на&nbsp;предмет соответствия необходимым стандартам. Все ответы прошли независимый аудит, что подтверждает превосходные условия труда в&nbsp;Группе UniCredit и&nbsp;ее&nbsp;принадлежность к&nbsp;узкому кругу компаний, получивших эти престижные сертификаты.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'a5DpkgOmdc',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Top Employers Institute оценивал условия труда в&nbsp;Группе UniCredit по&nbsp;следующим критериям:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'eqd7B-Ovch',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Стратегия по&nbsp;развитию талантов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Планирование трудовых ресурсов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Привлечение талантов',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'Адаптация',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        4 => [
                                            'content' => 'Обучение и&nbsp;развитие сотрудников',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        5 => [
                                            'content' => 'Оценка результатов работы сотрудников',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        6 => [
                                            'content' => 'Развитие лидерства',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        7 => [
                                            'content' => 'Управление карьерой и&nbsp;преемственностью',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        8 => [
                                            'content' => 'Системы вознаграждения',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        9 => [
                                            'content' => 'Культура',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                74 => [
                    'title' => 'ЮниКредит Банк начинает серию выставок в честь юбилея',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-01-31T14:00:00+03:00',
                    'news_id' => '01995262-a598-71e6-bc2f-b5fa498b6a22',
                    'content' => [
                        'time' => 1759756506401,
                        'blocks' => [
                            0 => [
                                'id' => 'EIyqMAFd9q',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк объявляет о&nbsp;начале новой серии выставок в&nbsp;отделениях. В&nbsp;этом году экспозиции приурочены к&nbsp;<b>юбилею Банка&nbsp;— 30&nbsp;лет работы на&nbsp;российском рынке.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'YZPhyCMSAr',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Выставки картин из&nbsp;художественного собрания Банка в&nbsp;отделениях стали для нас доброй традицией и&nbsp;проходят ежегодно. В&nbsp;прошлом году посетители офисов могли познакомиться с&nbsp;портретными композициями из&nbsp;собрания, а&nbsp;в&nbsp;этом мы&nbsp;не&nbsp;могли оставить без внимания юбилей Банка и&nbsp;представляем зрителям работы, которые были приобретены в&nbsp;собрание в&nbsp;числе первых,&nbsp;— комментирует Лаура Андронова, начальник управления корпоративного имиджа и&nbsp;коммуникаций ЮниКредит Банка. —&nbsp;Начало собранию было положено в&nbsp;первой половине 90-х годов и&nbsp;на&nbsp;сегодняшний день оно содержит более 120&nbsp;работ. Эти произведения в&nbsp;основном относятся к&nbsp;независимому искусству, которое в&nbsp;свое время не&nbsp;было официально признано, но&nbsp;имеет особую художественную ценность, поэтому мы&nbsp;с&nbsp;радостью делимся с&nbsp;друзьями Банка красотой этих картин».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'kU-pLvvlk-',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Первые выставки этого года пройдут в&nbsp;двух дополнительных офисах Банка: в&nbsp;ДО&nbsp;«Первомайская» представлены работы «Улица» и&nbsp;«Набережная у&nbsp;моря» Сергея Николаевича Расторгуева, а&nbsp;ДО&nbsp;«Раменки» украсят картины Антона Станиславовича Ястржембского&nbsp;— «Деревья» и&nbsp;«Пейзаж с&nbsp;красным домом».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'iLfzWJNj8M',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сергей Николаевич Расторгуев (1895–1943)&nbsp;— живописец, пейзажист, график. Учился в&nbsp;Московском училище живописи, ваяния и&nbsp;зодчества (МУЖВЗ), в&nbsp;качестве иллюстратора работал в&nbsp;газете «Гудок» и&nbsp;издательстве «Молодая гвардия». Был членом объединений «Ассоциация художников-графиков» и&nbsp;группы «Тринадцать». Участник выставок советского искусства в&nbsp;Лондоне, Берлине, Стокгольме и&nbsp;прочих. Работы представлены в&nbsp;Государственной Третьяковской галерее и&nbsp;других музеях.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'cEej_YxdVn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Художник принадлежит к&nbsp;плеяде блестящих рисовальщиков, чья легкая выразительная манера на&nbsp;протяжении нескольких последних десятилетий определяется как «стиль Тринадцати». Стиль этот сложился в&nbsp;ответ на&nbsp;запросы времени, и&nbsp;одновременно он&nbsp;— плод объективных условий жизни художников 1920-х годов: очень многие поддерживали свое существование благодаря издательским заказам и&nbsp;работе в&nbsp;периодической̆ печати. Такая деятельность требовала быстрого рисунка, уверенного жеста, обостренного чувства настоящего.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'y1tYRmgeZV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Антон Станиславович Ястржембский (1884–1960)&nbsp;— русский живописец и&nbsp;график, учился в&nbsp;МУЖВЗ у&nbsp;А.&nbsp;Васнецова. Являлся членом объединения «Маковец», Общества московских художников (ОМХ), Союза художников России. Вдохновитель и&nbsp;один из&nbsp;создателей художественного объединения «Маковец».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => '20Bz2njPQz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Антон Станиславович преподавал в&nbsp;Московском педагогическом институте, Московском текстильном институте, в&nbsp;студии живописи и&nbsp;рисования в&nbsp;Сокольниках, а&nbsp;также в&nbsp;Государственных свободных художественных мастерских в&nbsp;Нижнем Новгороде. Кроме того, был заведующим художественным отделом историко-революционного музея и&nbsp;директором Нижегородского художественного музея.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'fvbjuJkB6Y',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Посетить выставки можно уже сейчас в&nbsp;часы работы дополнительных офисов</b>&nbsp;(пн. —&nbsp;пт.: с&nbsp;9:00 до&nbsp;20:00, сб.: с&nbsp;10:00 до&nbsp;17:00):',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => 'hvQoW7TuS9',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'С&nbsp;1&nbsp;февраля до&nbsp;4&nbsp;марта в&nbsp;&lt;a href="/ofisy-i-bankomaty/" class="detail_link" target="_blank" &gt;ДО «Первомайская»&lt;/a&gt;, ул. Первомайская д.&nbsp;81,',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'С&nbsp;1&nbsp;февраля до&nbsp;30&nbsp;апреля в&nbsp;&lt;a href="/ofisy-i-bankomaty/" class="detail_link" target="_blank"&gt;ДО «Раменки»&lt;/a&gt;, Мичуринский проспект, д.34.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                75 => [
                    'title' => 'ЮниКредит Банк и Фонд «Жизнь как чудо» провели благотворительный забег «Бегу за чудом» на ВДНХ',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-09-30T15:00:00+03:00',
                    'news_id' => '01995260-f024-72fb-996d-dce35aa84e37',
                    'content' => [
                        'time' => 1761119356071,
                        'blocks' => [
                            0 => [
                                'id' => 'dHsEVzrhE7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '28&nbsp;сентября 2019 года на&nbsp;ВДНХ прошел&nbsp;<b>благотворительный забег «Бегу за&nbsp;чудом»</b>&nbsp;в&nbsp;поддержку детей с&nbsp;тяжелыми заболеваниями печени, организованный ЮниКредит Банком и&nbsp;благотворительным фондом «Жизнь как чудо».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'RdwdUpp6cu',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Около 1500 участников и&nbsp;болельщиков посетили забег в&nbsp;эту субботу. Участники, самому младшему из&nbsp;которых был 1&nbsp;год, пробежали дистанции от&nbsp;400 метров до&nbsp;10&nbsp;километров по&nbsp;обновленной территории ВДНХ. 3&nbsp;350&nbsp;469 рублей были собраны в&nbsp;рамках благотворительного забега «Бегу за&nbsp;чудом». Эта сумма сложилась из&nbsp;регистрационных взносов бегунов, а&nbsp;также пожертвования в&nbsp;2.5 миллиона рублей, которое сделал ЮниКредит Банк. Все деньги пойдут на&nbsp;лечение подопечных фонда «Жизнь как чудо», детей с&nbsp;тяжелыми заболеваниями печени.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'cAAE5nIxQr',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '2019 год&nbsp;— юбилейный для организаторов: фонд «Жизнь как чудо» отмечает свое 10-летие, ЮниКредит Банк&nbsp;— 30&nbsp;лет. Кроме того, ВДНХ, где проходило мероприятие, празднует 80&nbsp;лет со&nbsp;дня открытия. Забег стал прекрасной возможностью отметить все дни рождения масштабным спортивным благотворительным событием для всей семьи. Все участники получили красивые памятные медали финишеров, а&nbsp;для юных спортсменов была подготовлена обширная развлекательная программа: мастер-классы, игры, выступление иллюзионистов и&nbsp;т.д.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'Lwbb4Bv502',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«За&nbsp;30&nbsp;лет работы Банк принял участие в&nbsp;реализации множества благотворительных и&nbsp;волонтерских проектов, и&nbsp;в&nbsp;этот юбилейный год мы&nbsp;решили не&nbsp;просто поддержать один из&nbsp;забегов, а&nbsp;провести свое собственное спортивное мероприятие. Оно не&nbsp;только стало ярким праздником для его участников, но&nbsp;и&nbsp;помогло привлечь средства на&nbsp;помощь детям в&nbsp;их&nbsp;непростой борьбе за&nbsp;здоровье,&nbsp;— комментирует событие<b>&nbsp;Михаил Повалий</b>, Член Правления ЮниКредит Банка. —&nbsp;Мы&nbsp;благодарим нашего давнего партнера&nbsp;— благотворительный фонд «Жизнь как чудо», без которого реализация этой важной и&nbsp;нужной инициативы была&nbsp;бы невозможна. Мы&nbsp;уверены, что компания не&nbsp;может быть успешной без сильной культуры социальной ответственности, и&nbsp;мы&nbsp;очень гордимся нашими сотрудниками, которые поддержали забег и&nbsp;внесли свой вклад в&nbsp;поддержку подопечных фонда».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'HFfgUCnpvn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Забег «Бегу за&nbsp;чудом» стал очень важным событием для всех нас. Благодаря нашим большим друзьям&nbsp;— ЮниКредит Банку и&nbsp;ВДНХ мы&nbsp;провели это красивое, а&nbsp;главное доброе мероприятие. Собранная сумма&nbsp;—&nbsp;3&nbsp;350&nbsp;469 рублей&nbsp;—&nbsp;поможет оплатить обследования и&nbsp;лечение многим детям с&nbsp;тяжелыми заболеваниями печени. Благодарим всех, кто поддержал нас: бегунов, болельщиков на&nbsp;трассе, волонтеров и&nbsp;всех друзей, которые стали причастны к&nbsp;нашему первому забегу. Спасибо»&nbsp;— так прокомментировала событие Директор фонда&nbsp;<b>Анастасия Черепанова</b>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => '-itLAABlPX',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'Tb6I4727MD',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => '0Un7BDaJmt',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b><i>ЮниКредит Банк</i></b>&nbsp;&nbsp;<span style="color: rgb(79, 87, 94); text-align: center;">—</span>&nbsp; это коммерческий банк, работающий в&nbsp;России с&nbsp;1989&nbsp;года. ЮниКредит Банк является одним из&nbsp;крупнейших российских банков, занимая 9-е место в&nbsp;рейтинге ИНТЕРФАКС-100 по&nbsp;объему активов по&nbsp;результатам 2-го квартала 2019&nbsp;года.&nbsp;100% голосующих акций принадлежит Группе UniCredit (UniCredit S.p.A.). ЮниКредит Банк занимает сильные позиции на&nbsp;российском рынке корпоративных банковских услуг, одновременно входя в&nbsp;число ведущих банков на&nbsp;рынке финансовых услуг для частных клиентов. ЮниКредит Банк имеет Генеральную лицензию №&nbsp;1&nbsp;Банка России',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => 'zcysB34A0g',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'C&nbsp;момента своего образования ЮниКредит Банк принимает самое активное участие в&nbsp;социальной жизни российского общества, а&nbsp;также уделяет большое внимание программам корпоративной ответственности. Банк осуществляет благотворительную деятельность по&nbsp;ряду направлений, в&nbsp;рамках которых были реализованы десятки проектов, направленные на&nbsp;развитие корпоративного волонтерства, улучшение качества жизни ветеранов, долгосрочные социальные программы благотворительных фондов и&nbsp;помощь пострадавшим в&nbsp;чрезвычайных ситуациях, а&nbsp;также меценатство в&nbsp;сфере культуры.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => 'J6iHD7NNfP',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b><i>Благотворительный Фонд «Жизнь как чудо»</i></b>&nbsp;оказывает помощь детям и&nbsp;взрослым с&nbsp;тяжелыми заболеваниями печени по&nbsp;всей России с&nbsp;2009&nbsp;года. За&nbsp;10&nbsp;лет работы поддержку получили более 560&nbsp;подопечных, которые нуждаются в&nbsp;лечении и&nbsp;медицинском наблюдении. Фонд помогает с&nbsp;оплатой операций, послеоперационных обследований, медикаментов, транспортных расходов и&nbsp;других нужд, а&nbsp;также популяризирует идею благотворительности в&nbsp;целом.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'dHdjLiYtel',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b><i>ВДНХ</i></b>&nbsp;- уникальное городское пространство, открытое для каждого. Здесь созданы все условия для культурного, образовательного и&nbsp;спортивного досуга. В&nbsp;2018 году Выставку посетили 30&nbsp;миллионов человек. В&nbsp;2019 году ВДНХ отмечает свой 80-летний юбилей и&nbsp;всех гостей ждет множество событий.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                76 => [
                    'title' => 'Финансовые результаты российских подразделений в отчетности Группы UniCredit (UniCredit S.p.A.) за 4-й квартал 2022 г. и 2022 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2023-01-31T09:00:00+03:00',
                    'news_id' => '01995264-aa02-7392-b845-82362d2225b9',
                    'content' => [
                        'time' => 1758023973606,
                        'blocks' => [
                            0 => [
                                'id' => 'xm3acguL5K',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сегодня Группа UniCredit (UniCredit S.p.A.) объявила результаты за 4-й квартал 2022 г. и 2022 г. и опубликовала консолидированную отчетность за 2022 год и по состоянию на 31 декабря 2022 года. Информация доступна&nbsp;<a href="https://www.unicreditgroup.eu/en/investors/group-results.html" target="_blank">на официальном сайте&nbsp; UniCredit S.p.A.</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'aDcEmhzK__',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В информации, размещенной на сайте Группы UniCredit, в том числе приведены результаты финансово-хозяйственной деятельности Группы в России, раскрытые в консолидированной отчетности UniCredit S.p.A. и включающие данные по российским компаниям Группы: АО ЮниКредит Банк и ООО «ЮниКредит Лизинг».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                77 => [
                    'title' => 'Изменения в тарифах для физических лиц и стоимости аренды индивидуальных банковских сейфов',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-12-31T08:45:00+03:00',
                    'news_id' => '01995265-6c78-72b4-9949-8ca5bc19f46f',
                    'content' => [
                        'time' => 1760839322365,
                        'blocks' => [
                            0 => [
                                'id' => 'K3E6j-C3ll',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'C 10.01.2020 г. ЮниКредит Банк меняет размер комиссии для физических лиц по ряду операций, а также стоимость аренды индивидуальных банковских сейфов.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'ssbv-XAh_S',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Ключевые изменения:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'ZKd_88zAyW',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'уменьшена комиссия за перевод денежных средств на счет в другом банке через интернет-банк и отменена зависимость комиссии от наличия у клиента дебетовых карт, не являющихся премиальными;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'увеличена комиссия за перевод денежных средств на счет в другом банке, оформленный в дополнительном офисе Банка;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'отменена комиссия за смену ПИН-кода по картам в банкоматах Банка;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'увеличена комиссия за получение по кредитной карте наличных денежных средств в банкоматах других банков;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        4 => [
                                            'content' => 'отменена комиссия за блокирование карты в случае ее утраты/ кражи;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        5 => [
                                            'content' => 'изменены комиссии за выдачу письменных справок и выписок по запросу клиента;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        6 => [
                                            'content' => 'изменены тарифы за аренду банковских сейфов для подразделений Москвы, Санкт-Петербурга и других городов присутствия банка, а также отменены скидки к данным тарифам для владельцев премиальных банковских карт.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'hNvrRhQRYY',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'll-cVBoeSH',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Изменения внесены в&nbsp;<a href="/content/dam/cee2020-pws-ru/Personal/ucb_fiz_comission_rates.pdf">«Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»</a>&nbsp;и&nbsp;<a href="/content/dam/cee2020-pws-ru/Personal/tariff_fiz_individual_bank_safebox.pdf">«Тариф комиссионного вознаграждения за предоставление в аренду индивидуальных банковских сейфов»</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                78 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T09:00:00+03:00',
                    'news_id' => '01999593-8c98-708b-b9f0-77e8080e7773',
                    'content' => [
                        'time' => 1760840667592,
                        'blocks' => [
                            0 => [
                                'id' => 'slqlVt22PF',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '4p8VmKKKrA',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 9 сентября 2024 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'zKJk_Fmf8W',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_01082025.pdf">Редакция с изменениями</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                79 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-07-01T13:00:00+03:00',
                    'news_id' => '019994e5-8f27-707b-8223-fcc5d9d5e0c0',
                    'content' => [
                        'time' => 1760839489329,
                        'blocks' => [
                            0 => [
                                'id' => 'kTtASzrj3a',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'HFC8s5wAE3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 августа 2024 г. ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'UrOa4dgfuR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/UKBO_01082024.pdf">Редакция с изменениями</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                80 => [
                    'title' => 'ЮниКредит Банк возглавил рейтинг самых надежных банков России по версии журнала Forbes',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-03-20T14:00:00+03:00',
                    'news_id' => '019951d9-17b3-707d-89d8-3b29b6c928ca',
                    'content' => [
                        'time' => 1758309915544,
                        'blocks' => [
                            0 => [
                                'id' => 'K38hkdrhXs',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Российский экономический журнал Forbes опубликовал традиционный&nbsp;<a href="https://www.forbes.ru/finansy-i-investicii-photogallery/373509-yunikredit-bank-vozglavil-reyting-nadezhnyh-bankov-po" target="_blank">рейтинг «100 надежных российских банков&nbsp;— 2019»</a>&nbsp;по&nbsp;итогам 2018&nbsp;года.&nbsp;<b>АО&nbsp;ЮниКредит Банк занял в&nbsp;рейтинге первое место.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'ad8dSLUmSC',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«В&nbsp;этом году ЮниКредит Банку исполняется 30&nbsp;лет. Все эти годы мы&nbsp;гордились высокой надежностью и&nbsp;эффективностью Банка, которая ценится нашими клиентами и&nbsp;партнерами. Для нас важно, что на&nbsp;протяжении многих лет авторитетные издания подтверждают отличную репутацию Банка, и&nbsp;мы&nbsp;рады, что в&nbsp;этом году ЮниКредит Банк занял в&nbsp;рейтинге журнала Forbes заслуженное первое место»,&nbsp;— говорит Михаил Юрьевич Алексеев, Председатель Правления ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '2U4e4v13TB',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Всего в&nbsp;высшую группу надежности рейтинга Forbes вошло 30&nbsp;банков против 13&nbsp;годом ранее. ЮниКредит Банк входит в&nbsp;эту группу одиннадцатый раз подряд, ранее два года подряд —&nbsp;в&nbsp;2017 и&nbsp;2018&nbsp;гг.&nbsp;— Банк занимал в&nbsp;рейтинге 2-е место.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'xEicfBj6d3',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Занять первое место Банку позволили не&nbsp;только высокие кредитные рейтинги от&nbsp;ведущих международных и&nbsp;российских рейтинговых агентств, но&nbsp;и&nbsp;устойчивые ключевые показатели, в том числе объем активов.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => '6NjJd7SqHP',
                                'type' => 'image',
                                'data' => [
                                    'caption' => '',
                                    'withBorder' => false,
                                    'withBackground' => false,
                                    'stretched' => false,
                                    'file' => [
                                        'url' => 'https://cdn.forbes.ru/files/presets/820_547/photo_galleries/rating_bankov_slide_1.jpg__1552991272__52897__vid373509e.jpg',
                                        'id' => 12492,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                81 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-08-02T11:30:00+03:00',
                    'news_id' => '01999564-99d3-709b-8a7a-69396613b466',
                    'content' => [
                        'time' => 1760839630553,
                        'blocks' => [
                            0 => [
                                'id' => '5Hj5gksNx_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'amVSIz-cUf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 сентября 2024 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение&nbsp;поручений&nbsp;физических лиц – клиентов Банка» и&nbsp;признает утратившим силу «Тарифа за исполнение поручений, переданных по системе “Enter.UniCredit” c использованием раздела «Оплата услуг».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'U02rNMfFiA',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/tarif_01092024.pdf">Редакция&nbsp;Тарифа&nbsp;с изменениями</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                82 => [
                    'title' => 'ЮниКредит Банк вносит изменения в правила обслуживания банковских карт',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-02-14T09:00:00+03:00',
                    'news_id' => '019951a0-67ab-73f3-adcb-28059f29f04d',
                    'content' => [
                        'time' => 1760836833436,
                        'blocks' => [
                            0 => [
                                'id' => '6ms3nwlNRW',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'PZRRF1raiw',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 марта 2025 г. ЮниКредит Банк вносит изменения в следующие правила:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'TvGQAevJWm',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => '«Правила обслуживания банковских карт АО ЮниКредит Банка с возможностью выплаты вознаграждения за использование карты», новая редакция&nbsp;&lt;a href="/content/dam/cee2020-pws-ru/press/2025/Pravila_Cash_Back_01032025.pdf" target="_blank"&gt;Правил&lt;/a&gt;;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => '«Правила программы лояльности Банка "Без границ"», новая редакция&nbsp;&lt;a href="/content/dam/cee2020-pws-ru/press/2025/Pravila_Bez_granic_01032025.pdf" target="_blank"&gt;Правил&lt;/a&gt;. ',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                83 => [
                    'title' => 'Изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-03-09T09:00:00+03:00',
                    'news_id' => '01999571-a4cb-7172-8b7d-c67ad729e549',
                    'content' => [
                        'time' => 1760839937325,
                        'blocks' => [
                            0 => [
                                'id' => 'qGEBa_EEXd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'dYi4eDHfZl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 9 марта 2024 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'FxXWp6GFNn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Новая редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2024/ucb_fiz_comission_rates_09032024.pdf">Тарифа</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                84 => [
                    'title' => 'Об изменениях Условий комплексного банковского обслуживания физических лиц АО ЮниКредит Банком',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-04-09T09:00:00+03:00',
                    'news_id' => '01999573-66b8-70a1-ad6a-4702c24e8341',
                    'content' => [
                        'time' => 1760840066669,
                        'blocks' => [
                            0 => [
                                'id' => 'K9Du3kblfV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'IqcSLutNTw',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;соответствии с&nbsp;порядком внесения изменений в&nbsp;Условия комплексного банковского обслуживания физических лиц АО&nbsp;ЮниКредит Банком с&nbsp;20&nbsp;апреля 2018 года в&nbsp;Условия внесены изменения. Нововведения связаны с&nbsp;требованиями законодательства, правоприменительной практикой и&nbsp;повышением качества клиентского обслуживания.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'BdqT8CwCA4',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Напоминаем вам что, Условия комплексного банковского обслуживания физических лиц АО&nbsp;ЮниКредит Банком являются неотъемлемой частью Договора комплексного банковского обслуживания физических лиц АО&nbsp;ЮниКредит Банком и&nbsp;договоров, заключенных в&nbsp;рамках Договора комплексного банковского обслуживания физических лиц АО&nbsp;ЮниКредит Банком. Полный текст Условий с&nbsp;учетом изменений размещен на&nbsp;сайте unicredit.ru, а&nbsp;также может быть получен в&nbsp;любом офисе Банка, обслуживающем физических лиц.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'ctAQbBUdLl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2018/fiz_complex_services20042018.pdf">Условия с&nbsp;изменениями</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                85 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-09-09T15:00:00+03:00',
                    'news_id' => '01999591-4030-73fd-bde1-c8a35349f91b',
                    'content' => [
                        'time' => 1760840203748,
                        'blocks' => [
                            0 => [
                                'id' => 'GQutREsHhf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'zkosjdCT2v',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 24 сентября&nbsp; 2024 г. ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'LXqkyNiiUB',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/YKBO.pdf">Новая редакция Условий</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                86 => [
                    'title' => 'Изменения в Условия комплексного банковского обслуживания физических лиц',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2020-12-11T13:00:00+03:00',
                    'news_id' => '019995b7-722c-7359-a372-3f253036e399',
                    'content' => [
                        'time' => 1760841460330,
                        'blocks' => [
                            0 => [
                                'id' => 'hMC6O-9BY8',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'C 11 декабря 2020 года внесены изменения в Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'AdwBuW38AM',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2020/UKBO_11122020.pdf">Полный текст Условий с учетом изменений</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                87 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-07-17T10:00:00+03:00',
                    'news_id' => '019995c8-bd7e-70d3-848f-b77c970b4204',
                    'content' => [
                        'time' => 1760842226436,
                        'blocks' => [
                            0 => [
                                'id' => 'OiM-6Zb3CM',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'KP0Ap3BTql',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 августа 2025 г. ЮниКредит Банк вносит изменения в Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'YLMi7w8JpN',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_01082025.pdf">Новая редакция Тарифа</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                88 => [
                    'title' => 'ЮниКредит Банк предлагает новые дебетовые карты CASH&BACK, EXTRA, PRIME платежной системы «Мир»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2022-11-10T09:00:00+03:00',
                    'news_id' => '019995a8-60e2-703b-bd1f-0986508951ae',
                    'content' => [
                        'time' => 1761051039654,
                        'blocks' => [
                            0 => [
                                'id' => 'OJHKLdp1D9',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С&nbsp;10&nbsp;ноября 2022&nbsp;г. для клиентов ЮниКредит Банка стали&nbsp;<b>доступны дебетовые карты CASH&amp;BACK, EXTRA и&nbsp;PRIME платежной системы «Мир»</b>. Новые карты дают сразу несколько преимуществ:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'vEKj7isuGz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Расширенная программа лояльности и&nbsp;нефинансовые услуги</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '_WvpUgPBM7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/karty/debetovye-karty/cashback">Карта CASH&amp;BACK</a>&nbsp;— 3&nbsp;опции кэшбэка на&nbsp;выбор без ограничений по&nbsp;сумме, а&nbsp;также «Пакет водителя» при выборе опции «Авто и&nbsp;транспорт».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'iwoxN4BrZ2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/karty/debetovye-karty/premialnaya-karta-extra">Карта EXTRA</a>&nbsp;— новая опция «Мили» с&nbsp;кэшбэком до&nbsp;7%, а&nbsp;также услуги бизнес-залов DragonPass.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'jOcP-4cqQ7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/vklady-v-rublyah-dlya-fizicheskih-lits-pod-protsent/vklad-prime">Карта PRIME</a>&nbsp;— премиальный сервис, услуги бизнес-залов без ограничений при соблюдении условий, личный трансфер и&nbsp;страхование в&nbsp;поездках для всей семьи.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => '1RIckut6lX',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Полные условия Программы лояльности размещены по&nbsp;ссылкам:&nbsp;<a href="/content/dam/cee2020-pws-ru/banking/primeclub/CashBackRules.pdf">Кэшбэк</a>&nbsp;и&nbsp;<a href="/content/dam/cee2020-pws-ru/cards/Files/rules_loyalty_Bez_granits.pdf">Мили</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'En2t5GOddo',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Бонусы от&nbsp;платежной системы «Мир»</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'Y2CM_qcs6l',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для держателей карт действует программа лояльности «Привет, Мир!»: скидки, призы и&nbsp;кэшбэк до&nbsp;30%. Для премиальных карт предлагается повышенный кэшбэк и&nbsp;дополнительные&nbsp;5% за&nbsp;оплату в&nbsp;любых ресторанах России (подробнее о&nbsp;предложении можно узнать по&nbsp;<a href="https://privetmir.ru/promo/mir-supreme/dostigaya-maksimalnykh-vysot-2/" target="_blank">ссылке</a>). Список&nbsp;<a href="https://privetmir.ru/register/" target="_blank">акций</a>&nbsp;обновляется каждый месяц. Скидки и&nbsp;кэшбэк от&nbsp;партнеров платежной системы суммируются с&nbsp;дисконтными программами магазинов и&nbsp;с&nbsp;вознаграждением от&nbsp;банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => 'ZZvhHtYcBG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>Оплата смартфоном* по&nbsp;всей территории России</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => '04DuwdwTXB',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для этого необходимо скачать мобильное приложение&nbsp;<a href="https://privetmir.ru/mirpay/" target="_blank">Mir Pay</a>&nbsp;от&nbsp;платежной системы «Мир», добавить в&nbsp;него новую карту и&nbsp;активировать&nbsp;ее.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'cJzhOiFXpP',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>&nbsp;</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => 'tryIqzrLQu',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Оформить карту можно в&nbsp;приложении&nbsp;<a href="https://app.unicredit.ru/" target="_blank">Mobile.UniCredit</a>&nbsp;в&nbsp;разделе «Открыть новый продукт» или в&nbsp;любом из&nbsp;<a href="/ofisy-i-bankomaty/">офисов</a>&nbsp;банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            12 => [
                                'id' => 'IkyFWnzzrn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            13 => [
                                'id' => '5TRs84miZK',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '* Для устройств на&nbsp;операционной системе Android (от&nbsp;версии 7.0&nbsp;с поддержкой NFC).',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            14 => [
                                'id' => 'vMr7t7CjlK',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Кэшбэк — возврат денежных средств.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            15 => [
                                'id' => 'GntMsiMKmx',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'CASH&amp;BACK&nbsp;— покупай и&nbsp;возвращай.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            16 => [
                                'id' => 'rRFB40WigL',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'EXTRA&nbsp;— пакет услуг ЭКСТРА.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            17 => [
                                'id' => 'djaYCgVUDt',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'PRIME&nbsp;— пакет услуг PRIME.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                89 => [
                    'title' => 'Изменения в «Условиях комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2022-09-19T10:00:00+03:00',
                    'news_id' => '019995cb-a1b8-7209-a496-5248b8481e69',
                    'content' => [
                        'time' => 1760842512465,
                        'blocks' => [
                            0 => [
                                'id' => 'sbZx3-PWnE',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'bQM0bar9JW',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С&nbsp;1&nbsp;октября 2022 года ЮниКредит Банк вносит изменения в&nbsp;«Условия комплексного банковского обслуживания физических лиц АО&nbsp;ЮниКредит Банком».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'gTgQZF7Sfo',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2022/fiz_complex_services_01102022.pdf">Новая редакция Условий</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                90 => [
                    'title' => 'ЮниКредит Банк предлагает новую карту с гибким кэшбэком и обновляет программу лояльности по всем картам',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-09-20T09:00:00+03:00',
                    'news_id' => '01999658-6dc7-7256-b652-c83a114b022f',
                    'content' => [
                        'time' => 1759325686808,
                        'blocks' => [
                            0 => [
                                'id' => 'UX877SJJ3t',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b><a href="/karty/debetovye-karty/cashback">Новая дебетовая карта CASH&amp;BACK</a></b>&nbsp;способна заменить сразу несколько карт, так как дает клиентам&nbsp;<b>возможность настраивать кэшбэк под себя</b>. В&nbsp;зависимости от&nbsp;своих предпочтений можно выбрать:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'Dfv5TqBCoI',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Авто и&nbsp;транспорт&nbsp;—&nbsp;&lt;b&gt;до&nbsp;10%&lt;/b&gt;&nbsp;на&nbsp;АЗС, каршеринг, платные дороги, парковки, такси и&nbsp;транспорт',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => '«Умный кэшбэк»&nbsp;—&nbsp;&lt;b&gt;до&nbsp;5%&lt;/b&gt;&nbsp;в&nbsp;категории с&nbsp;наибольшим количеством трат',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Кэшбэк на&nbsp;всё&nbsp;—&nbsp;&lt;b&gt;до&nbsp;2%&lt;/b&gt;&nbsp;на&nbsp;любые покупки',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'w7yPSyrwTq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Любой тип кэшбэка начисляется баллами, которые можно менять на&nbsp;рубли (<b>1&nbsp;балл = 1&nbsp;рублю</b>) или бонусами партнеров. Сейчас среди них: ЦУМ, Ростелеком, МТС Cashback, Utair Status, РЖД, Перекрёсток, Карусель, Пятерочка, интернет-аптеки 36.6, аптеки Горздрав, Благотворительный Фонд Константина Хабенского. Список будет расширяться.&nbsp;<b>При любой опции кэшбэка ограничений на&nbsp;его сумму нет.</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'C66vsBUZZN',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'При желании раз в&nbsp;месяц можно менять как опцию кэшбэка, так и&nbsp;способ его получения. Управление&nbsp;<a href="https://www.youtube.com/watch?v=vYJj_k47WAY" target="_blank">программой лояльности</a>&nbsp;доступно в&nbsp;мобильном приложении&nbsp;<a href="https://app.unicredit.ru/" target="_blank">Mobile.UniCredit</a>&nbsp;и&nbsp;интернет-банке&nbsp;<a href="https://enter.unicredit.ru/" target="_blank">Enter.UniCredit</a>&nbsp;в&nbsp;разделе&nbsp;<b>«Ваши бонусы»</b>. Здесь&nbsp;же можно видеть историю начисления кэшбэка, менять баллы на&nbsp;рубли или бонусы партнеров.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'Pqe5-vRyD4',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/karty/debetovye-karty/cashback">Карта CASH&amp;BACK</a>&nbsp;выпускается эксклюзивно на&nbsp;платежной системе Visa и&nbsp;помимо кэшбэка дает возможность получать скидки для держателей карт уровня Gold&nbsp;<a href="https://www.visa.com.ru/ru_ru/visa-offers-and-perks/?redemptionCountry=184" target="_blank">от&nbsp;партнеров Visa</a>&nbsp;по&nbsp;всему миру.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'pbEggQgrD7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«CASH&amp;BACK&nbsp;— это наша новая флагманская карта. Вы&nbsp;можете сами выбрать ту&nbsp;категорию, в&nbsp;которой планируете потратить больше, и&nbsp;сами установить правила начисления кэшбэка. Например, если понимаете, что в&nbsp;следующем месяце предстоят большие траты на&nbsp;АЗС, парковки и&nbsp;платные дороги, вы&nbsp;выбираете опцию «Авто и&nbsp;транспорт», чтобы получить за&nbsp;эти расходы кэшбэк до&nbsp;10%. А&nbsp;можете выбрать опцию «Умный кэшбэк», и&nbsp;тогда Банк сам посчитает, где вы&nbsp;больше потратили в&nbsp;прошлом месяце, и&nbsp;начислит за&nbsp;покупки в&nbsp;этой категории до&nbsp;5%. В&nbsp;честь выпуска новой карты мы&nbsp;навсегда отменили комиссию за&nbsp;обслуживание для тех, кто оформит ее&nbsp;до&nbsp;31&nbsp;октября»,&nbsp;— говорит&nbsp;<b>Михаил Повалий</b>, Член Правления ЮниКредит Банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'UL6oU3qaXS',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Карта позволяет без комиссии снимать наличные в&nbsp;банкоматах группы UniCredit и&nbsp;партнеров и&nbsp;2&nbsp;раза в&nbsp;месяц&nbsp;— в&nbsp;любых банкоматах в&nbsp;рублях. Также открывает доступ к&nbsp;квалифицированной помощи на&nbsp;дорогах с&nbsp;Пакетом водителя, например, эвакуация автомобиля, подвоз топлива, замена поврежденных колес.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'oG-5XYZJ2n',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С&nbsp;заботой о&nbsp;клиентах Банк также обновил&nbsp;<a href="https://www.youtube.com/watch?v=vYJj_k47WAY" target="_blank">программу лояльности</a>&nbsp;по&nbsp;всем картам.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => '4YCbT40NJ8',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'С&nbsp;премиальными картами Prime Visa Signature получать «умный кэшбэк» до&nbsp;10% можно не&nbsp;только рублями, но&nbsp;и&nbsp;бонусами партнеров&nbsp;— таких&nbsp;же, как по&nbsp;карте CASH&amp;BACK.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'По&nbsp;картам EXTRA, помимо кэшбэка до&nbsp;5% на&nbsp;все, стал доступен «умный кэшбэк» до&nbsp;7% в&nbsp;категории с&nbsp;максимальными тратами: рестораны и&nbsp;кафе, развлечения и&nbsp;игры, авто и&nbsp;транспорт, одежда и&nbsp;обувь, красота и&nbsp;здоровье. Получать кэшбэк можно баллами (1&nbsp;балл&nbsp;— 1&nbsp;рублю) или бонусами партнеров.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Тем, кто уже пользуется дебетовой АвтоКартой Visa или Visa Gold+, теперь доступна такая&nbsp;же программа лояльности, как по&nbsp;картам CASH&amp;BACK.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'За&nbsp;покупки по&nbsp;кредитной АвтоКарте клиенты получают в&nbsp;категории «авто и&nbsp;транспорт» кэшбэк до&nbsp;10% в&nbsp;виде баллов (1&nbsp;балл = 1&nbsp;рублю).',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        4 => [
                                            'content' => 'С&nbsp;кредитными картами AIR пользоваться милями стало проще. Клиенты видят свой бонусный счет и&nbsp;историю начисления миль в&nbsp;разделе «Ваши бонусы» мобильного приложения Mobile.UniCredit и&nbsp;интернет-банка Enter.UniCredit. Здесь&nbsp;же можно воспользоваться накопленными милями.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => 'd06HAlFbtG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'По&nbsp;всем картам управлять программой лояльности и&nbsp;следить за&nbsp;начислением вознаграждения можно через раздел «Ваши бонусы» в&nbsp;Mobile.UniCredit и&nbsp;Enter.UniCredit.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'XFHp8ZIsJd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<b>&nbsp;</b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => 'xWoeYqv4tV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Бесплатное обслуживание: срок проведения акции&nbsp;— с&nbsp;20.09.2021 по&nbsp;31.10.2021. Организатор акции&nbsp;— АО&nbsp;ЮниКредит Банк. Информация об&nbsp;организаторе акции, о&nbsp;правилах ее&nbsp;проведения, специальных условиях, сроках, месте и&nbsp;порядке их&nbsp;получения&nbsp;— на&nbsp;unicredit.ru. В&nbsp;акции могут принять участие потенциальные и&nbsp;текущие клиенты, по&nbsp;состоянию на&nbsp;19.09.2021&nbsp;не имеющие в&nbsp;ЮниКредит Банке действующей основной дебетовой карты любого вида.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            12 => [
                                'id' => 'g4oKbahg4q',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Пакет водителя предоставляется ООО «Русский АвтоМотоКлуб» www.ruamc.ru.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            13 => [
                                'id' => '3GYNQKK1T5',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'CASH&amp;BACK&nbsp;— покупай и&nbsp;возвращай.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            14 => [
                                'id' => '_PqLRHQNHr',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Mobile.UniCredit&nbsp;— мобильное приложение Мобайл.ЮниКредит.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            15 => [
                                'id' => '712sBHB7tq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Enter.UniCredit&nbsp;— интернет-банк Энтер.ЮниКредит.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            16 => [
                                'id' => 'EtNgD6eAQs',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Gold&nbsp;— Золотой.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                91 => [
                    'title' => 'Изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2021-11-19T13:00:00+03:00',
                    'news_id' => '01999656-cabb-70e2-b61f-a192417d272c',
                    'content' => [
                        'time' => 1760842972167,
                        'blocks' => [
                            0 => [
                                'id' => 'jFBZKzJgXR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'WzaxbvVvDX',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 декабря 2021 года ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'n0GN0Y8at7',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2021/fiz_complex_services_01122021.pdf">Новая редакция Условий</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                92 => [
                    'title' => 'ЮниКредит Банк представляет новую карту Mir Supreme для клиентов UniCredit Private Banking',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2022-10-19T10:00:00+03:00',
                    'news_id' => '019995cc-ef20-7162-a273-52809a25d5d1',
                    'content' => [
                        'time' => 1761052173754,
                        'blocks' => [
                            0 => [
                                'id' => 'Gql6sL5xvd',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '19&nbsp;октября 2022 года ЮниКредит Банк совместно с&nbsp;платежной системой «Мир» и&nbsp;Государственным музеем изобразительных искусств имени А.С. Пушкина представил новую карту&nbsp;<a href="/private-banking/mir-supreme-debetovaya-karta-dlya-privilegirovannyh-klientov">Mir Supreme</a>&nbsp;для клиентов UniCredit Private Banking. Это уже пятая совместная карта банка с&nbsp;музеем, первый кобрендиговый продукт появился еще 7&nbsp;лет назад.<b></b>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'O_7VYLp9vc',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;основу дизайна новой карты лег один из&nbsp;шедевров коллекции ГМИИ им. А.С. Пушкина&nbsp;— картина Пьера Огюста Ренуара «Купание на&nbsp;Сене («Лягушатник»)» 1869&nbsp;года.&nbsp;<a href="/private-banking/mir-supreme-debetovaya-karta-dlya-privilegirovannyh-klientov">Дебетовая карта Mir Supreme</a>&nbsp;объединяет в&nbsp;себе преимущества премиального карточного продукта с&nbsp;возможностями программы «Друзья Пушкинского», а&nbsp;также дополнительными привилегиями банка и&nbsp;платежной системы «Мир».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'c6gJ96qxV4',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Особенностью карты является&nbsp;то, что клиенты могут выбрать формат банковского вознаграждения из&nbsp;трех опций<sup>1</sup>:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'tu9FrlZ-es',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => '&lt;b&gt;Благотворительность&lt;/b&gt;&nbsp;— 1,5% от&nbsp;суммы всех покупок будет ежемесячно перечисляться на&nbsp;счет выбранной клиентом благотворительной организации. Оказать помощь можно любому из&nbsp;девяти фондов&nbsp;— партнеров ЮниКредит Банка через технологии Добра Mail.ru<sup>2</sup>, среди которых «Подари Жизнь», «Дом с&nbsp;маяком», «Жизнь как чудо». Список партнеров будет расширяться.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => '&lt;b&gt;Мили&lt;/b&gt;&nbsp;— 1,5% от&nbsp;суммы всех покупок по&nbsp;итогам месяца будут зачислены обратно на&nbsp;карту. Также дополнительно держатели могут получить до&nbsp;8% за&nbsp;бронирование отелей, покупки авиа и&nbsp;ж/д билетов на&nbsp;сайте travel.unicredit.ru.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => '&lt;b&gt;Рестораны&lt;/b&gt;&nbsp;— 10% кэшбэка вернется на&nbsp;карту за&nbsp;траты в&nbsp;ресторанах, барах и&nbsp;кафе. Вознаграждение можно получить как рублями, так и&nbsp;баллами/милями партнеров банка.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'NKYSCcnB54',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Менять опцию можно каждый месяц или сделать одну из&nbsp;них постоянной на&nbsp;все время использования карты Mir Supreme. В&nbsp;банке ожидают, что особенно полюбится клиентам новая возможность&nbsp;— зачисление кэшбэка напрямую в&nbsp;благотворительный фонд, так как клиенты UniCredit Private Banking очень ценят проекты социальной направленности и&nbsp;поддерживают благотворительные инициативы банка.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'gSCM7oA8NZ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Привилегии по&nbsp;программе лояльности «Друзья Пушкинского» традиционны, и&nbsp;любимы клиентами UniCredit Private Banking не&nbsp;первый год&nbsp;— владелец карты и&nbsp;его спутник/спутница могут посещать без билета и&nbsp;без очереди все выставки и&nbsp;постоянную экспозицию музея ГМИИ им. А.С. Пушкина в&nbsp;Москве, а&nbsp;также мероприятия в&nbsp;рамках программы «Пятницы в&nbsp;Пушкинском». Кроме того, владельцам карты доступна редкая возможность осматривать выставки до&nbsp;открытия музея для публики<sup>3</sup>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'CVKb-R73Bz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Держателям карты также доступны дополнительные нефинансовые привилегии: программа страхования с&nbsp;общей суммой страхового покрытия до&nbsp;800&nbsp;000 евро для выезжающих за&nbsp;рубеж и&nbsp;на&nbsp;территории России<sup>4</sup>, а&nbsp;также премиальные услуги Консьерж-клуба Konsierge, который поможет в&nbsp;организации путешествий, оплате и&nbsp;бронировании отелей, окажет визовую поддержку.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => '0zIb0yPxnB',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'а&nbsp;также премиальные услуги Консьерж-клуба Konsierge, который поможет в&nbsp;организации путешествий, оплате и&nbsp;бронировании отелей, окажет визовую поддержку.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => '8hyxgZyT52',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => 'Dpyxr4tB-j',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'b9aj8kmtSI',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<sup>1</sup>&nbsp;Подробная информация представлена в&nbsp;<a href="/content/dam/cee2020-pws-ru/banking/primeclub/CashBackRules.pdf">Правилах обслуживания банковских карт АО&nbsp;ЮниКредит Банк с&nbsp;возможностью выплаты вознаграждения за&nbsp;использование карты</a>&nbsp;и&nbsp;в&nbsp;<a href="/content/dam/cee2020-pws-ru/cards/Files/rules_loyalty_Bez_granits.pdf">Правилах программы лояльности Банка «Без границ»</a>. Выбор опции осуществляется в&nbsp;разделе «Ваши бонусы» в&nbsp;интернет-банке Enter.UniCredit/ мобильном приложении Mobile.UniCredit.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => 'H3BOeJmFL8',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<sup>2</sup>&nbsp;Добро Mail.ru&nbsp;— сервис для умной и&nbsp;честной благотворительности, созданный&nbsp;VK в&nbsp;2013&nbsp;году. Сервис помогает пользователям участвовать в&nbsp;благотворительных проектах по&nbsp;всей России и&nbsp;делает благотворительность проще и&nbsp;доступнее. Сейчас на&nbsp;платформе 240 фондов и&nbsp;более 3000 успешно завершенных проектов по&nbsp;сбору помощи.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            12 => [
                                'id' => 'VRwOcw8McG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<sup>3</sup>&nbsp;Посещение ГМИИ им. А.С. Пушкина возможно с&nbsp;одним гостем. Полный список возможностей доступен на&nbsp;официальном сайте ГМИИ им. А.С. Пушкина&nbsp;<a href="https://pushkinmuseum.art/" target="_blank">pushkinmuseum.art</a>. Подробности подключения и&nbsp;действия абонемента уточняйте у&nbsp;персонального менеджера.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            13 => [
                                'id' => 'BWwjQPtGy8',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<sup>4</sup>&nbsp;Для застрахованных держателей карт после 1&nbsp;августа 2022&nbsp;года: САО «РЕСО-Гарантия» (Лицензия CЛ №&nbsp;1209 от&nbsp;22.02.2022&nbsp;г. выдана Банком России).',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                93 => [
                    'title' => 'Изменения в «Общих условиях договора о выпуске и использовании кредитной банковской карты АО ЮниКредит Банк»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-08-24T14:00:00+03:00',
                    'news_id' => '0199965f-e753-7207-93a8-69ef147c8f46',
                    'content' => [
                        'time' => 1760844337630,
                        'blocks' => [
                            0 => [
                                'id' => 'BW6-D3rttr',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '4&nbsp;сентября 2018 года ЮниКредит Банк вносит изменения в&nbsp;«Общие условия договора о&nbsp;выпуске и&nbsp;использовании кредитной банковской карты АО&nbsp;ЮниКредит Банк».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'F6Ik98W1u2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;разделе 5&nbsp;«Сведения»&nbsp;Общих условий пункты:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 's_w1zqn-dC',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'а) информацию об&nbsp;операциях, совершенных с&nbsp;использованием Карты;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'б) информацию о&nbsp;размере Основного Долга;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'в) информацию о&nbsp;начисленных Процентах.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'e91ImTzIXp',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'заменены на&nbsp;пункты следующего содержания:&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'N4wUYBbgIV',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'а) информацию об&nbsp;операциях, совершенных с&nbsp;использованием Карты, расчеты по&nbsp;которым отражены по&nbsp;Карточному Счету;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'б) информацию о&nbsp;размере Основного Долга;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'в) информацию о&nbsp;начисленных Процентах;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'г) о&nbsp;размере текущей задолженности Заемщика перед Банком по&nbsp;Договору после совершения Заемщиком каждой операции с&nbsp;использованием Карты, расчеты по&nbsp;которой отражены по&nbsp;Карточному Счету;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        4 => [
                                            'content' => 'д) о&nbsp;доступной сумме Лимита после совершения Заемщиком каждой операции с&nbsp;использованием Карты, расчеты по&nbsp;которой отражены по&nbsp;Карточному Счету.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'DNtRlz5aKt',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2018/KK_OU_04092018.pdf">Полный текст Общих условий в&nbsp;новой редакции</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                94 => [
                    'title' => 'Изменения Общих условий кредитного договора (под залог приобретаемой недвижимости, с включением платы за комплексное ипотечное страхование в сумму кредита)',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2018-08-24T15:30:00+03:00',
                    'news_id' => '01999660-fc11-71a5-aaa5-70aa3b6b3707',
                    'content' => [
                        'time' => 1760844472055,
                        'blocks' => [
                            0 => [
                                'id' => 'kP8TlPe_tk',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С&nbsp;4&nbsp;сентября 2018 года в&nbsp;ЮниКредит Банке вступают в&nbsp;силу изменения Общих условий кредитного договора (под залог приобретаемой недвижимости, с&nbsp;включением платы за&nbsp;комплексное ипотечное страхование в сумму кредита).&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '8H2HGK-s8Q',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Изменения заключаются в&nbsp;добавлении в&nbsp;Общие условия пункта 4.1. следующего содержания:&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'meTi3b5Jzp',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => '4.1. Любые суммы, причитающиеся Банку по&nbsp;Договору, списываются Банком на&nbsp;основании поручения Заемщика по&nbsp;Счету (ам), счету (ам), открытым в&nbsp;Банке, на&nbsp;перечисление денежных средств на&nbsp;погашение Задолженности по&nbsp;Договору, в&nbsp;том числе поручений, выданных в&nbsp;рамках прямого дебетования. В&nbsp;случае если погашение Задолженности Заемщика по&nbsp;Договору производится со&nbsp;счета, открытого в&nbsp;валюте, отличной от&nbsp;валюты Кредита, Банк производит конверсию по&nbsp;курсу Банка на&nbsp;дату списания денежных средств со&nbsp;счета.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'lxMKvu8HTJ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2018/Obshchie_usloviia_vygodnaia_ipoteka_04092018.pdf">Новая редакция Общих условий</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                95 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-07-25T11:00:00+03:00',
                    'news_id' => '01999662-304f-71ed-ae32-ae43d10eb2f6',
                    'content' => [
                        'time' => 1760844667293,
                        'blocks' => [
                            0 => [
                                'id' => '8w8WmaJI6r',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '389HePvb3A',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 5 августа 2024 г. ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'uZYaxwk0by',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/ukbo_05082024.pdf">Новая редакция Условий&nbsp;</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                96 => [
                    'title' => 'Об изменении Общих условий договоров потребительского кредита',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2016-12-21T12:00:00+03:00',
                    'news_id' => '0199965d-70ae-710d-a9df-c54170abb6a7',
                    'content' => [
                        'time' => 1761052250925,
                        'blocks' => [
                            0 => [
                                'id' => '_d59bDlZtR',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'C 01.01.2017 г. в ЮниКредит Банке вступают в силу изменения в Общие условия договора потребительского кредита на текущие расходы, Общие условия договора о выпуске и использовании кредитной банковской карты, Общие условия договора потребительского кредита на приобретение транспортного средства и залоге.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'OMG4fHRCEl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Изменения касаются:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'QDtIcN7P5N',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'включения в Общие условия положений о порядке расторжения договора по инициативе Банка при возникновении просроченной задолженности;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'порядка изменения договора, а в Общих условиях договора потребительского кредита на приобретение транспортного средства и залоге - также и изменения Тарифа;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'исключения из Общих условий (кроме условий договора о выпуске и использовании кредитных банковских карт) поручений на списание денежных средств в порядке прямого дебетования;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'исключения обязанности заемщика в Общих условиях договора потребительского кредита на текущие расходы и Общих условиях договора о выпуске и использовании кредитной банковской карты информировать Банк о делах особого производства, связанных с усыновлением/удочерением и дополнения обязанностью информировать Банк о принятии к производству заявления о признании банкротом.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'driEtO-PhT',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Измененные Общие условия будут применяться ко всем вышеуказанным договорам, заключенным между Банком и клиентами до 01.01.2017 г., и являются их неотъемлемой частью.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'KwnOF96MeC',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '&nbsp;',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'qzZWTWbbB8',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2016/KK_OU_16122016.pdf">Общие условия договора о выпуске и использовании кредитной банковской карты АО ЮниКредит Банк (с 01.01.2017)</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'M7lJ9SSLzS',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2016/KTR_OU_16122016.pdf">Общие условия договора потребительского кредита на текущие расходы (с 01.01.2017)</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 't5OENznbJG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2016/TK_OU_16122016.pdf">Общие условия договора потребительского кредита на приобретение транспортного средства и залоге (с 01.01.2017)</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body-disclaimer',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                97 => [
                    'title' => 'ЮниКредит Банк присоединился к Системе быстрых платежей',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2019-05-27T13:00:00+03:00',
                    'news_id' => '01999667-bd06-721b-b11a-d6431c91fd8c',
                    'content' => [
                        'time' => 1759165003745,
                        'blocks' => [
                            0 => [
                                'id' => 'ny4e9506-w',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк предоставил своим клиентам возможность получать и отправлять денежные средства с использованием Системы быстрых платежей по номеру телефона.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'bXUXl0mmmz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'На первом этапе клиентам ЮниКредит Банка доступен перевод с текущего счета в рублях РФ без взимания комиссии. В дальнейшем будет предоставлена возможность переводить средства также с банковских карт.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'AJLpTEN2Ln',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Зачисление денежных средств через Систему быстрых платежей из других банков доступно клиентам банка, заключившим договор комплексного банковского обслуживания и имеющим в банке текущий счет в рублях РФ, если отсутствуют предусмотренные банком ограничения.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => '8C2wyX67gL',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '«Мы рады предоставить нашим клиентам – физическим лицам &nbsp;новый платежный сервис, который &nbsp;позволяет еще быстрее и удобнее переводить денежные средства: для использования сервиса достаточно знать номер телефона получателя, а деньги на его счет поступают практически мгновенно. В настоящее время Банк России не взимает комиссию с банков, и мы поддерживаем необходимость популяризации сервиса – на первом этапе ЮниКредит Банк осуществляет переводы через СБП без комиссии», – комментирует директор Департамента развития дистанционных каналов обслуживания Виктор Носов.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'Hc87Wl285B',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Ознакомиться с описанием Системы быстрых платежей можно&nbsp;<a href="http://www.cbr.ru/PSystem/sistema-bystrykh-platezhey/" target="_blank">на официальном сайте Банка России</a>&nbsp;и&nbsp;<a href="http://sbp.nspk.ru/" target="_blank">на официальном сайте АО «НСПК»</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                98 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Правила обслуживания АО ЮниКредит Банком юридических лиц, индивидуальных предпринимателей и физических лиц, занимающихся частной практикой, по Тарифным планам расчетно-кассового обслуживания»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-07-25T12:00:00+03:00',
                    'news_id' => '01999663-42d5-70c2-9c22-36b0cc0216f9',
                    'content' => [
                        'time' => 1760844840208,
                        'blocks' => [
                            0 => [
                                'id' => 'UzXZ7GFU9F',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'rGeStIZTJN',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 01 августа 2025 г.&nbsp;ЮниКредит Банк вносит изменения в «Правила обслуживания АО ЮниКредит Банком юридических лиц, индивидуальных предпринимателей и физических лиц, занимающихся частной практикой, по Тарифным планам расчетно-кассового обслуживания».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'QlZtDLeGzp',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2025/Pravila_Tariff_01082025.pdf">Новая редакция Правил</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                99 => [
                    'title' => 'Изменения в «Условиях комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2023-04-28T19:57:00+03:00',
                    'news_id' => '01999668-8b1d-70d3-bd68-97ea4cc91350',
                    'content' => [
                        'time' => 1760846314187,
                        'blocks' => [
                            0 => [
                                'id' => 'gVzIy9cH8I',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'VvBd7hJ0Zg',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 11 мая 2023 года ЮниКредит Банк вносит изменения в «Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'MtNz0nJQMx',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2023/fiz_complex_services_11052023.pdf">Новая редакция условий</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                100 => [
                    'title' => 'Изменения в Общих условиях кредитных договоров с физическими лицами',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2022-06-28T16:45:00+03:00',
                    'news_id' => '01999669-ab54-7233-a14f-9fdb6c42e2a7',
                    'content' => [
                        'time' => 1759165130450,
                        'blocks' => [
                            0 => [
                                'id' => '-cO4OQPi_Q',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '22.06.2022 ЮниКредит Банк утвердил и&nbsp;ввел в&nbsp;действие изменения&nbsp;в:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'CDnN9V7Pdh',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Общие условия договора потребительского кредита на&nbsp;приобретение транспортного средства и&nbsp;залоге,',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Общие условия договора потребительского кредита на&nbsp;текущие расходы,',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => 'Общие условия кредитования АО&nbsp;ЮниКредит Банком физических лиц под залог недвижимого имущества, (далее совместно «Общие условия кредитных договоров»)',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'ebQGtuj2zr',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В&nbsp;соответствии с&nbsp;изменениями Федерального закона от&nbsp;21&nbsp;декабря 2013 года N&nbsp;353-ФЗ «О&nbsp;потребительском кредите (займе)» в&nbsp;части досрочного погашения кредитов и&nbsp;в&nbsp;соответствии с&nbsp;действующей в&nbsp;Банке процедурой частичного или полного досрочного погашения кредита, в&nbsp;Общих условиях кредитных договоров с&nbsp;физическими лицами зафиксировано положение о&nbsp;том, если на&nbsp;счете для погашения кредита недостаточно средств для исполнения содержащегося в&nbsp;Извещении поручения на&nbsp;перевод денежных средств в&nbsp;счет погашения кредита, то&nbsp;поручение Заемщика не&nbsp;будет исполнено. Банк информирует Заемщика о&nbsp;неисполнении поручения и&nbsp;Заемщику необходимо направить в&nbsp;Банк новое Извещение с&nbsp;указанием корректной суммы.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'bJN4It1562',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Общие условия кредитования АО&nbsp;ЮниКредит Банком физических лиц под залог недвижимого имущества<b>&nbsp;</b>также скорректированы с&nbsp;учетом возможности направления заявления на&nbsp;распоряжение средствами материнского капитала на&nbsp;погашение кредита через Банк (в&nbsp;рамках СМЭВ с&nbsp;территориальными органами Пенсионного фонда&nbsp;РФ).',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'SS2jpLLwv4',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Обращаем ваше внимание на&nbsp;то, что Общие условия являются частью заключенных договоров о&nbsp;предоставлении кредитов и&nbsp;применяются к&nbsp;ним в&nbsp;редакции с&nbsp;вышеуказанными изменениями с&nbsp;08.07.2022.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                101 => [
                    'title' => 'Изменения в «Условиях комплексного банковского обслуживания физических лиц АО ЮниКредит Банком»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2022-10-28T09:15:00+03:00',
                    'news_id' => '0199966a-9ef8-721e-b985-ced56b8a780e',
                    'content' => [
                        'time' => 1760846489624,
                        'blocks' => [
                            0 => [
                                'id' => 'k7Lsyy995x',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'xRSXKlnvhP',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С&nbsp;8&nbsp;ноября 2022 года ЮниКредит Банк вносит изменения в&nbsp;«Условия комплексного банковского обслуживания физических лиц АО&nbsp;ЮниКредит Банком» в&nbsp;связи с&nbsp;изменением предельного времени приема заявлений, оформляемых в&nbsp;рамках Общих условий приема вкладов.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'TKnq_zRaWh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2022/fiz_complex_services_08112022.pdf">Новая редакция условий</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                102 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-09-09T17:00:00+03:00',
                    'news_id' => '0199966b-8569-72c3-a063-01662478fe33',
                    'content' => [
                        'time' => 1760846625466,
                        'blocks' => [
                            0 => [
                                'id' => 'X1mOa49LWc',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'qVzfNspwOP',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 9 сентября&nbsp; 2025 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '-bLJyZd-Qm',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_09092025.pdf">Редакция с изменениями</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                103 => [
                    'title' => 'ЮниКредит Банк вводит в действие унифицированную редакцию «Правил обслуживания АО ЮниКредит Банком юридических лиц и индивидуальных предпринимателей по Тарифным планам расчетно-кассового обслуживания»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-09-22T17:00:00+03:00',
                    'news_id' => '0199966c-846d-706f-8912-aea51060e8d8',
                    'content' => [
                        'time' => 1760847025344,
                        'blocks' => [
                            0 => [
                                'id' => 'OnGpUtuoJm',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'G1ZCPylMAn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 октября 2025 года ЮниКредит Банк вводит в действие унифицированную редакцию «Правил обслуживания АО ЮниКредит Банком юридических лиц и индивидуальных предпринимателей по Тарифным планам расчетно-кассового обслуживания», действующую для всех категорий клиентов Банка – юридических лиц и индивидуальных предпринимателей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'VxOm0xvv6v',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Также доводим до Вашего сведения, что банк устанавливает постепенное изменение стоимости ежемесячной платы по Тарифным планам клиентов МСБ с поэтапным подходом по срокам ввода данных изменений с целью предоставления клиентам времени для принятия операционных решений.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'VjWwNXZHgV',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2025/Pravila_TP.pdf">Новая редакция Правил</a>&nbsp;с 01 октября 2025 года (<a href="/content/dam/cee2020-pws-ru/press/2025/Prilozhenie_k_Pravilam_01102025.pdf">Приложение с 01.10.2025</a>)',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                104 => [
                    'title' => 'Программа лояльности «Привет, Мир!» – скидки и кэшбэк для держателей карты «Мир» ЮниКредит Банка',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2022-08-04T09:00:00+03:00',
                    'news_id' => '0199956e-34ef-713d-9d79-5ede43f80d0a',
                    'content' => [
                        'time' => 1759323923851,
                        'blocks' => [
                            0 => [
                                'id' => '2sdYGg92Ve',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'ЮниКредит Банк стал участником программы лояльности «Привет, Мир!». Держатели дебетовых карт «Мир» теперь смогут получать по ней специальные скидки, призы и кэшбэк!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'lZx5iH2I5-',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Совершать покупки в магазинах, обедать в ресторанах и кафе, выбирать полезные подписки и путешествовать можно с кэшбэком до 30% по карте «Мир». Список акций обновляется каждый месяц и доступен&nbsp;<a href="https://privetmir.ru/promo/" target="_blank">по ссылке.</a>&nbsp;Скидки по карте «Мир» суммируются с дисконтными программами в магазинах.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'fESorBsK9Q',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Для того, что воспользоваться программой лояльности «Привет, Мир!» необходимо:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'DuPbQUTyzY',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'ordered',
                                    'meta' => [
                                        'counterType' => 'numeric',
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => 'Зарегистрировать карту «Мир» на сайте&nbsp;&lt;a href="http://privetmir.ru/register/" target="_blank" rel="noopener noreferrer"&gt;privetmir.ru&lt;/a&gt;&nbsp;или в&nbsp;приложении «Привет, Мир!», где можно отслеживать размер начисляемого кэшбэка.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => 'Выбрать предложения в&nbsp;разделе «Акции» и оплачивать покупки зарегистрированной картой «Мир».',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'OlPQtduiJ2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Кэшбэк на карту начисляется не ранее 3 рабочих дней с момента покупки. Ответы на часто задаваемые вопросы можно посмотреть&nbsp;<a href="https://privetmir.ru/faq/" target="_blank">здесь</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'LJ_Noj4nhc',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/karty/debetovye-karty/debetovaya-karta-mir/">Узнать подробнее про карту «Мир»</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                105 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-03-04T15:00:00+03:00',
                    'news_id' => '0199956c-6d20-7298-a85a-c1db2ef7435d',
                    'content' => [
                        'time' => 1760839787872,
                        'blocks' => [
                            0 => [
                                'id' => 'f-QuGS6q7I',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '7xDhO_vlm6',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 апреля 2025 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => '-_P66OiDbT',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2025/Pravila_TP.pdf">Новая редакция Тарифа</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                106 => [
                    'title' => 'Изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-04-12T12:00:00+03:00',
                    'news_id' => '019995b9-684a-728f-8a60-dffa18835baa',
                    'content' => [
                        'time' => 1760841583616,
                        'blocks' => [
                            0 => [
                                'id' => 'pUw5CuwC2J',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'ZzTmJPo_pM',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 25 апреля 2024 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'fC7wqkyoWY',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/ucb_fiz_comission_rates_25042024.pdf">Новая редакция Тарифа</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                107 => [
                    'title' => 'Изменения в «Условия комплексного банковского обслуживания физических лиц»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2023-05-19T12:30:00+03:00',
                    'news_id' => '019995c9-ddf3-71dc-8312-7bb1645dd10b',
                    'content' => [
                        'time' => 1760842378501,
                        'blocks' => [
                            0 => [
                                'id' => 'mm_2JflO2a',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'OZs20tXpyT',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 июня 2023 года вступят в силу изменения в «Условия комплексного банковского обслуживания физических лиц».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'Qj4EpIaZJi',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2023/fiz_complex_services_01062023.pdf">Новая редакция Условий&nbsp;</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                108 => [
                    'title' => 'Об изменениях Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банк',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-10-20T09:00:00+03:00',
                    'news_id' => '0199965b-f4bc-71d5-9f6d-76f986be6846',
                    'content' => [
                        'time' => 1760843151792,
                        'blocks' => [
                            0 => [
                                'id' => 'SU9NWIQLNy',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '2O2ohj9xLD',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В соответствии с порядком внесения изменений в Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банк с 1 ноября 2017 года в Условия внесены изменения. Нововведения связаны с требованиями законодательства, правоприменительной практикой и повышением качества клиентского обслуживания.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'V2m2SYM4Sz',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Напоминаем вам что, Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банком являются неотъемлемой частью Договора комплексного банковского обслуживания физических лиц АО ЮниКредит Банком и договоров, заключенных в рамках Договора комплексного банковского обслуживания физических лиц АО ЮниКредит Банком. Полный текст Условий с учетом изменений размещен на сайте unicredit.ru, а также может быть получен в любом офисе Банка, обслуживающем физических лиц.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'bzuBPgOVIG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/Personal/fiz_complex_services_011117.pdf">Условия комплексного банковского обслуживания физических лиц АО ЮниКредит Банк</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                109 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Правила открытия и ведения текущего счета “Накопительный”»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-01-28T09:00:00+03:00',
                    'news_id' => '0199525b-d035-73bc-be08-13b73f7b9765',
                    'content' => [
                        'time' => 1760838884407,
                        'blocks' => [
                            0 => [
                                'id' => 'I-ex4TgJEh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'iE4el3ehyh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 марта 2025 г. ЮниКредит Банк вносит изменения в «Правила открытия и ведения текущего счета “Накопительный”».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'LWr7ZRyAEn',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2025/Pravila_nakopitelny_fz_01032025.pdf">Новая версия Правил</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                110 => [
                    'title' => 'Изменение «Тарифа комиссионного вознаграждения за выполнение поручений физических лиц — клиентов банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-03-11T09:00:00+03:00',
                    'news_id' => '0199959e-7e37-727d-96b1-67b3ddfd3e85',
                    'content' => [
                        'time' => 1760841321394,
                        'blocks' => [
                            0 => [
                                'id' => 'AblVlHMAlC',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'l_L0m2GrK9',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 2 апреля 2024 года меняется «Тариф комиссионного вознаграждения за выполнение поручений физических лиц — клиентов банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'gvjwCx8SWr',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/ucb_fiz_comission_rates_02042024.pdf">Новая редакция Тарифа&nbsp;</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                111 => [
                    'title' => 'Изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-06-17T16:00:00+03:00',
                    'news_id' => '019995c7-0340-736f-9361-82d1c10df625',
                    'content' => [
                        'time' => 1760842068977,
                        'blocks' => [
                            0 => [
                                'id' => 'UGSzykZiIe',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'FNIFyXCUrC',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 июля 2024 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'wdGRUyfUX2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2024/ucb_fiz_comission_rates_01072024.pdf">Новая редакция Тарифа</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                112 => [
                    'title' => 'Ставропольский филиал ЮниКредит Банка принял участие в благотворительном забеге',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2017-05-16T17:30:00+03:00',
                    'news_id' => '019951bb-416c-704a-ae1c-565ede943dcd',
                    'content' => [
                        'time' => 1759753178774,
                        'blocks' => [
                            0 => [
                                'id' => 'DBe8siQxg_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Сотрудники&nbsp;<a href="/ofisy-i-bankomaty/">Ставропольского филиала</a>&nbsp;ЮниКредит Банка и их семьи поддержали забег «Спорт – детям!», организованный благотворительной некоммерческой организацией «Фонд социальной поддержки населения Ставропольского края».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'Huc1WKvMAL',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Забег, который проходит второй год подряд, в этот раз был посвящен семье, детям и любви и состоялся под девизом «Спорт – детям. Любовь спасет мир!». Средства, собранные во время забега, пойдут на приобретение спортивного инвентаря и игрушек для учреждений, занимающихся воспитанием, образованием и реабилитацией детей. В этом году сумма собранных денежных средств составила 150 000 рублей.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'EJuBLZf98f',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Участники смогли не только помочь нуждающимся детям, но также интересно и весело провели время вместе со своими семьями. Кроме забега, всех ждала необычная ярмарка, игровая площадка для детей, розыгрыш призов и, конечно, награждение победителей в нескольких номинациях. Семьи сотрудников ЮниКредит Банка были отмечены грамотами и призами.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                113 => [
                    'title' => 'ЮниКредит Банк поддержит клиентов, пострадавших 22 марта в «Крокус Сити Холле», и их семьи',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-03-25T22:00:00+03:00',
                    'news_id' => '01995251-8a48-73bb-b8ff-290e413c7156',
                    'content' => [
                        'time' => 1759756338194,
                        'blocks' => [
                            0 => [
                                'id' => 'xxmUjlmEXG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Если вы&nbsp;или ваши близкие пострадали в&nbsp;результате событий 22&nbsp;марта 2024&nbsp;г., банк окажет возможную помощь и&nbsp;найдет решения, чтобы поддержать своих клиентов и&nbsp;урегулировать задолженность по&nbsp;кредитам.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'WqMgra_DMx',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Пожалуйста, обратитесь в&nbsp;банк по&nbsp;телефону 8&nbsp;800&nbsp;700&nbsp;10&nbsp;20&nbsp;или в&nbsp;чат мобильного приложения&nbsp;<a href="/ru/personal/promo/appdl.html">Mobile.UniCredit</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'z3M0t5mhgS',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Банк оперативно обработает все обращения и&nbsp;свяжется с&nbsp;вами.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                114 => [
                    'title' => 'График работы филиалов, дополнительных офисов и Информационного центра ЮниКредит Банка с 7 по 8 марта и 31 марта 2025 г.',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-03-03T10:00:00+03:00',
                    'news_id' => '01994d6e-8198-71e4-8933-c617678a13c0',
                    'content' => [
                        'time' => 1760832808355,
                        'blocks' => [
                            0 => [
                                'id' => 'FAM9bdSWvB',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'В связи с праздником Международный женский день, а также праздником Ураза-байрам 31 марта в Республике Башкортостан режим работы филиалов, дополнительных офисов и Информационного центра ЮниКредит Банка будет изменен.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'HmvldPLJsE',
                                'type' => 'list',
                                'data' => [
                                    'style' => 'unordered',
                                    'meta' => [
                                    ],
                                    'items' => [
                                        0 => [
                                            'content' => '7 марта филиалы и дополнительные офисы работают на 1 час меньше;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        1 => [
                                            'content' => '8 марта&nbsp;филиалы и&nbsp;дополнительные офисы&nbsp;не&nbsp;работают;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        2 => [
                                            'content' => '31 марта Башкирский филиал не работает;',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                        3 => [
                                            'content' => 'Обслуживание физических лиц, держателей пластиковых карт и&nbsp;клиентов UniCredit Prime Club, по&nbsp;телефонам Информационного центра банка и&nbsp;в&nbsp;чате мобильного приложения Mobile.UniCredit ведется круглосуточно, без выходных.',
                                            'meta' => [
                                            ],
                                            'items' => [
                                            ],
                                        ],
                                    ],
                                ],
                                'tunes' => [
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'NL5wrG6a58',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Основные банковские услуги доступны клиентам ЮниКредит Банка с помощью удаленных каналов. Клиенты могут пользоваться необходимыми банковскими продуктами и выполнять операции простым, быстрым и безопасным способом через интернет-банк&nbsp;<a href="https://enter.unicredit.ru/">Enter.UniCredit</a>&nbsp;и мобильное приложение&nbsp;<a href="https://app.unicredit.ru/">Mobile.UniCredit</a>&nbsp;для частных лиц,&nbsp;<a href="https://gws.unicredit.ru/">Business.Online</a>&nbsp;— для компаний. При возникновении вопросов, просьба обращаться в Информационный центр Банка по номеру 8 800 700 10 20.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                115 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-03-04T15:00:00+03:00',
                    'news_id' => '01994d72-1314-714c-9a6d-98dc50ac7b69',
                    'content' => [
                        'time' => 1760833163369,
                        'blocks' => [
                            0 => [
                                'id' => 'yFOgoEjqwl',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'wA1Zp5n9QQ',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 апреля 2025 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'kWJ1GUQOV0',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_01042025.pdf">Новая редакция Тарифа</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                116 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-03-10T10:00:00+03:00',
                    'news_id' => '01994d9c-503c-70a1-9d0e-a7eb24180082',
                    'content' => [
                        'time' => 1760833952756,
                        'blocks' => [
                            0 => [
                                'id' => 'yhyaRH69kf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'dzRSuGGvaw',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С  10 марта 2025 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц - клиентов Банка». ',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'QXyvMJXzyf',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_10032025.pdf">Тарифа с изменениями</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                117 => [
                    'title' => 'ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка»',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2024-11-02T10:00:00+03:00',
                    'news_id' => '0199956a-779a-7153-a189-de48bfac2c00',
                    'content' => [
                        'time' => 1761050888439,
                        'blocks' => [
                            0 => [
                                'id' => 'mMQphpQuFb',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '8ZKmGGoSTj',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 18 ноября 2024 г. ЮниКредит Банк вносит изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка».',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'Xn93a6Ccdh',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Новая редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2024/Tarif_18112024.pdf">Тарифа</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                118 => [
                    'title' => 'ЮниКредит Банк вносит изменения в Тариф комиссионного вознаграждения',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-02-26T10:00:00+03:00',
                    'news_id' => '01995257-c961-724e-a664-daf107db5a3b',
                    'content' => [
                        'time' => 1761051402946,
                        'blocks' => [
                            0 => [
                                'id' => 'Wv6QRxszw2',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => 'BN7GjnR-Db',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 18 марта 2025 г. ЮниКредит Банк вводит в действие «Тариф комиссионного вознаграждения за дополнительные услуги по кредитам, предоставленным Банком физическим лицам под залог недвижимого имущества», Тариф размещен по&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_dop-uslugi_ipoteka_18032025.pdf">ссылке</a>. В связи с этим вносятся изменения в «Тариф комиссионного вознаграждения за выполнение поручений физических лиц – клиентов Банка», новая редакция&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/Tarif_18032025.pdf">Тарифа</a>.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
                119 => [
                    'title' => 'ЮниКредит Банк вносит изменения в Общие условия договоров потребительского кредитования',
                    'short_description' => null,
                    'description' => null,
                    'date' => '2025-08-26T18:00:00+03:00',
                    'news_id' => '01999666-ba14-7031-b887-138a6aee146c',
                    'content' => [
                        'time' => 1761052663990,
                        'blocks' => [
                            0 => [
                                'id' => 'BOQyADXMK9',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Уважаемые клиенты!',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            1 => [
                                'id' => '5ZUubaNcQT',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'С 1 сентября 2025 г. ЮниКредит Банк вносит изменения в Общие условия договоров потребительского кредитования.',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            2 => [
                                'id' => 'i1fB6xflyG',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => 'Новая редакция Общих условий:',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            3 => [
                                'id' => 'o13LNlsi8Q',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '-&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/uslovia-potrebit-credit.pdf">Общие условия договора потребительского кредита на текущие расходы</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            4 => [
                                'id' => 'yQER-3Ahl8',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '-&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/usloviya-vipusk-cards_01092025.pdf">Общие условия договора о выпуске и использовании кредитной банковской карты АО ЮниКредит Банка</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            5 => [
                                'id' => 'qtopRe-Yh9',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '-&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/usloviya-credit-transport-zalog.pdf">Общие условия договора потребительского кредита на приобретение транспортного средства и залоге</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            6 => [
                                'id' => 'vgu_9dIKQ8',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '-&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/uslovia-kredit-fiz-zalog-nedvizh.pdf">Общие условия кредитования АО ЮниКредит Банком физических лиц под залог недвижимого имущества</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            7 => [
                                'id' => 'NN4oiFSpjw',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '-&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/usloviya-potrebit-credit-fiz-overdraft.pdf">Общие условия договора потребительского кредита в форме овердрафт физическим лицам</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            8 => [
                                'id' => 'LkFInzlq-T',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '-&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/usloviya-pogashenie-zadolzhennosti-credit.pdf">Общие условия договора потребительского кредита на цели погашения просроченной задолженности по кредиту</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            9 => [
                                'id' => '7jrrbijboq',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '-&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/usloviya-pogashenie-zadolzhennost-procenti.pdf">Общие условия договора потребительского кредита на цели погашения кредитной задолженности и уплаты процентов</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            10 => [
                                'id' => 'O9bJXoq9j_',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '-&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/usloviya-credit-refinance-credit-card.pdf">Общие условия договора потребительского кредита на цели рефинансирования кредита без обеспечения и задолженности по кредитной карте</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                            11 => [
                                'id' => 'q-zQYrB83C',
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => '-&nbsp;<a href="/content/dam/cee2020-pws-ru/press/2025/usloviya-credit-refinance-transport.pdf">Общие условия договора потребительского кредита на цели рефинансирования кредита на приобретение транспортного средства</a>',
                                ],
                                'tunes' => [
                                    'paragraphType' => [
                                        'typeClassName' => 'text-body',
                                    ],
                                    'opacityTune' => [
                                        'opacityClass' => '',
                                    ],
                                    'anchorTune' => [
                                        'id' => null,
                                    ],
                                ],
                            ],
                        ],
                        'version' => '2.31.0-rc.7',
                    ],
                    'locale' => 'ru',
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/08/29/569a861d6ecacf2d9dc760a4a9232c34c47c8710.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-details-banner-xxl.webp',
                    'group' => 'news_detail_xxl',
                ],
                1 => [
                    'path' => '2025/08/29/dc90e7544a3d6972b001523cefeedd88e388f239.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-details-banner-lg.webp',
                    'group' => 'news_detail_lg',
                ],
                2 => [
                    'path' => '2025/08/29/547048d167e909f8a706926eb5b165116565edae.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-details-banner-xs.webp',
                    'group' => 'news_detail_xs',
                ],
                3 => [
                    'path' => '2025/08/29/500061680360615a82a7fe98f01911b90e5770a9.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-insurance-xxl.webp',
                    'group' => 'news_xxl',
                ],
                4 => [
                    'path' => '2025/08/29/16c3c0d6c1b996f45fafb70fc3be713d24f45dc7.webp',
                    'key' => 'translation|ru|9e119bb6-2604-4757-bfc7-6c6f3edaf471',
                    'original_name' => 'news-insurance-lg.webp',
                    'group' => 'news_lg',
                ],
            ],
        ];
    }
};
