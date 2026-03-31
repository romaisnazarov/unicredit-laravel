<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemBenefitMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\InformationItemBenefitMigration::class)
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
                    'information_item_id' => '9e93f0b7-9dea-416b-b913-43cdc54712d5',
                    'benefit_id' => '9e92299c-6b5d-4844-854d-a318f64c8abc',
                ],
                1 => [
                    'information_item_id' => '9e9407e5-b536-4e4e-ae7c-30e860d2ea94',
                    'benefit_id' => '9e9407b4-726f-4ec7-9530-d6c93efb94b8',
                ],
                2 => [
                    'information_item_id' => '9e940aa3-b160-4e5c-8788-13b5f61714a0',
                    'benefit_id' => '9e940a7c-9c46-4b9e-a042-588e80fc295d',
                ],
                3 => [
                    'information_item_id' => '9e941674-619c-4b3b-8f97-9930b73015b5',
                    'benefit_id' => '9e941644-1441-4359-8766-d9bb1f98a226',
                ],
                4 => [
                    'information_item_id' => '0197c4ac-36a3-7038-883c-00caf82c7439',
                    'benefit_id' => '9e438abb-6adb-4e34-bf0b-151ad87eb5f1',
                ],
                5 => [
                    'information_item_id' => '0198c7ae-9330-7028-a31f-50a2d29c0e19',
                    'benefit_id' => '0198c7b7-29ea-73d7-9464-b6569d98c052',
                ],
                6 => [
                    'information_item_id' => '0198c245-6426-731c-b3d3-c73fe0e9f7ab',
                    'benefit_id' => '0198c24d-76c2-7113-acf6-d7650bdbe14c',
                ],
                7 => [
                    'information_item_id' => '0198c28e-0169-722b-87c2-4480eaae1249',
                    'benefit_id' => '0198c290-8e8b-702d-a6fb-41453c97e561',
                ],
                8 => [
                    'information_item_id' => '0198cb77-1d77-7358-82c8-950e5a92871f',
                    'benefit_id' => '0198cb79-7038-7394-a160-610c7c2e1b42',
                ],
                9 => [
                    'information_item_id' => '0198d1ef-795d-729e-bf18-5546cb300774',
                    'benefit_id' => '0198d207-2480-7374-add2-77c5052b26f2',
                ],
                10 => [
                    'information_item_id' => '0198de32-268d-7020-92b7-75260b26c71c',
                    'benefit_id' => '0198de33-8800-733a-a8f6-94e710cf3785',
                ],
                11 => [
                    'information_item_id' => '0198de38-0e9e-72ed-a99d-4d1913bc5ffb',
                    'benefit_id' => '0198de39-703b-722b-aebd-d3ca5bb8de55',
                ],
                12 => [
                    'information_item_id' => '01987e97-86cf-71af-94bd-5e02ac6330e5',
                    'benefit_id' => '01987e9c-47fd-701e-80ed-d40cdfb8859f',
                ],
                13 => [
                    'information_item_id' => '0198ad5e-df47-70e0-9015-28363d378a34',
                    'benefit_id' => '0198ad59-9cbc-7119-bab8-3c8b5829d70f',
                ],
                14 => [
                    'information_item_id' => '0198bbec-e1b1-72f0-8450-1ca7e3955c0b',
                    'benefit_id' => '0198bbf0-fcb7-711e-92d2-aaf05018d17e',
                ],
                15 => [
                    'information_item_id' => '0198e4d4-f9e0-7043-979b-4095d67fe564',
                    'benefit_id' => '0198e4da-7436-70b4-8dd3-2acaa4e186f2',
                ],
                16 => [
                    'information_item_id' => '0198e4dd-e79d-73e3-9f65-f2f78185eb41',
                    'benefit_id' => '0198e4e3-2224-72aa-8698-9d666e38e61b',
                ],
                17 => [
                    'information_item_id' => '0198e4f2-c008-7194-be19-f3de734a0ed5',
                    'benefit_id' => '0198e4f4-a4fa-713e-831f-c89363a83dca',
                ],
                18 => [
                    'information_item_id' => '0198e6a2-d9d6-722c-84ee-506570577b3f',
                    'benefit_id' => '0198e6a5-083e-7171-8425-2bb461f0b7eb',
                ],
                19 => [
                    'information_item_id' => '0198eaa5-4238-7259-a76e-27186978a811',
                    'benefit_id' => '0198eb59-6c27-7233-b24c-ff711bc9014b',
                ],
                20 => [
                    'information_item_id' => '01999a97-26ac-72c2-8b0c-1a01be3f22b1',
                    'benefit_id' => '01999a98-35ce-717d-b534-ab979124c1b8',
                ],
                21 => [
                    'information_item_id' => '01999aab-8f3e-73dd-8611-754b2fdf6f2c',
                    'benefit_id' => '01999aac-82d4-7327-8b69-622e53692a37',
                ],
                22 => [
                    'information_item_id' => '01999ab0-8123-71a9-a13e-a0bde616cc88',
                    'benefit_id' => '01999ab1-7f58-7152-b8f6-1b814d19e78f',
                ],
                23 => [
                    'information_item_id' => '0199b9af-6f30-728d-a858-ef8a35e27e4e',
                    'benefit_id' => '0199b9af-6f49-72fb-93b9-f155027a263b',
                ],
                24 => [
                    'information_item_id' => '0199b9af-6f81-7330-b1d1-aa7425fd3c70',
                    'benefit_id' => '0199b9af-6f9a-7131-a20a-d17ceeb70092',
                ],
                25 => [
                    'information_item_id' => '0199b9af-6fc0-7173-bddd-59181f885c64',
                    'benefit_id' => '0199b9af-6fd8-72f6-8ac8-d56efd465f29',
                ],
                26 => [
                    'information_item_id' => '0199b9af-70e1-7250-bde7-1f7250db6209',
                    'benefit_id' => '0199b9af-70f9-7116-ad49-68483d93a34f',
                ],
                27 => [
                    'information_item_id' => '0199b9b1-fe6f-712c-bd7d-9bc19adf7e47',
                    'benefit_id' => '0199b9b1-fe87-73cb-a9c3-ccc14afc77fc',
                ],
                28 => [
                    'information_item_id' => '0199b9b1-ff12-706a-9965-1b43512cafd4',
                    'benefit_id' => '0199b9b1-ff2a-73db-b10e-cf3f5bcbc349',
                ],
                29 => [
                    'information_item_id' => '0199b9b1-ff50-73d8-b8d8-a8eb598d8fe7',
                    'benefit_id' => '0199b9b1-ff68-7115-a526-4f6aa5391eff',
                ],
                30 => [
                    'information_item_id' => '0199b9b2-0045-7363-a253-61d8934d792b',
                    'benefit_id' => '0199b9b2-005c-72c0-8250-b05bf42a3d50',
                ],
                31 => [
                    'information_item_id' => '0199b9b3-070b-7092-9e02-dbf7f9e00256',
                    'benefit_id' => '0199b9b3-0729-73d1-a488-f8505cea54b0',
                ],
                32 => [
                    'information_item_id' => '0199b9b3-07d2-7249-a855-75700bdcf1f9',
                    'benefit_id' => '0199b9b3-07f0-73c3-90ff-cdccbc4eeb5d',
                ],
                33 => [
                    'information_item_id' => '0199b9b3-081b-7379-957a-db06fd179b9f',
                    'benefit_id' => '0199b9b3-0835-7361-b754-55cb7bb77f33',
                ],
                34 => [
                    'information_item_id' => '0199b9b3-093c-71bb-be02-c8ffe968cf92',
                    'benefit_id' => '0199b9b3-0958-723b-9166-7cbf733f89cb',
                ],
                35 => [
                    'information_item_id' => '0199b9f7-e86d-733d-b8c9-6dbef23a1a64',
                    'benefit_id' => '0199b9f7-e887-73c6-9cda-e31c330b3049',
                ],
                36 => [
                    'information_item_id' => '0199b9f7-e8c2-703e-b8bb-2f2597ba75d3',
                    'benefit_id' => '0199b9f7-e8df-71cf-8b7a-e312a338db5c',
                ],
                37 => [
                    'information_item_id' => '0199b9f7-e90d-705b-acda-03429cd4e53e',
                    'benefit_id' => '0199b9f7-e92e-730f-a0c8-2c3f22b05ce9',
                ],
                38 => [
                    'information_item_id' => '0199bdc3-94b1-73b1-81cc-bdd3a7cf25d1',
                    'benefit_id' => '0199bdc3-94cd-72d8-b37b-304cdf9399b1',
                ],
                39 => [
                    'information_item_id' => '0199bf05-43c5-73c4-8ad0-7787481001b1',
                    'benefit_id' => '0199bf05-43e4-70f7-a574-ccefe00bf89a',
                ],
            ],
        ];
    }
};
