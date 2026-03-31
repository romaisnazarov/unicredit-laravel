<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramCategoryMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramCategoryMigration::class)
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
                    'section_builder_id' => '9e2f7212-8538-41ba-a77a-e4e9a4ef09cf',
                    'program_category_id' => '9e2d8df4-07f0-453c-b117-34c8d2bc0211',
                ],
                1 => [
                    'section_builder_id' => '9e336700-1c59-4fce-a3f1-80308cf947cf',
                    'program_category_id' => '9e3367f2-f56d-4d24-a174-7d7c2492917f',
                ],
                2 => [
                    'section_builder_id' => '9e438270-2a82-4e4b-8833-808e5ed455ad',
                    'program_category_id' => '9e43773a-c722-4968-a5ec-1d6fc836dd70',
                ],
                3 => [
                    'section_builder_id' => '9e3de4a8-d89a-42d1-a904-e6edb6786d70',
                    'program_category_id' => '9e2d8d8b-0dc3-4612-9bf4-91cdf77314c4',
                ],
                4 => [
                    'section_builder_id' => '9e4bdaa3-10a1-470c-a891-b5d6b00192c5',
                    'program_category_id' => '9e4bd8ce-67ed-4868-bff3-e267f75ee237',
                ],
                5 => [
                    'section_builder_id' => '9e4c0728-24ef-4f39-8e4f-533c202341a9',
                    'program_category_id' => '9e4c0624-e77f-42ef-aa58-8f30463b2bfd',
                ],
                6 => [
                    'section_builder_id' => '9e4fe283-7a9b-47a5-b1b1-1017eb4636dd',
                    'program_category_id' => '9e5006d4-7e36-4635-86ae-1f97494d566b',
                ],
                7 => [
                    'section_builder_id' => '9e51eceb-bb81-4b6b-adde-4af004952eaa',
                    'program_category_id' => '9e51eae8-c8bf-4963-881f-805448a654b8',
                ],
                8 => [
                    'section_builder_id' => '9e520652-9e13-4c07-ac40-fd0f790263ee',
                    'program_category_id' => '9e51fde5-e33f-44f6-8515-46d1054b7db7',
                ],
                9 => [
                    'section_builder_id' => '9e521977-737d-4663-a027-8dc05284d189',
                    'program_category_id' => '9e521c1a-7beb-4781-b593-1eee694046d3',
                ],
                10 => [
                    'section_builder_id' => '9e4dd7c8-eb76-435c-90f6-aeab67e7c2d6',
                    'program_category_id' => '9e4bd8ce-67ed-4868-bff3-e267f75ee237',
                ],
                11 => [
                    'section_builder_id' => '9e4e1278-3063-4fe1-bc06-87a08f9316fc',
                    'program_category_id' => '9e4e161b-6a03-4012-8ef0-df582e88ab13',
                ],
                12 => [
                    'section_builder_id' => '9e517324-5433-4e6f-b29e-d81d9eb14807',
                    'program_category_id' => '9e5171c5-05bd-4bda-b9bc-3b49557bf73c',
                ],
                13 => [
                    'section_builder_id' => '9e5176ae-3d09-471f-9a78-0d4414506c85',
                    'program_category_id' => '9e4c0624-e77f-42ef-aa58-8f30463b2bfd',
                ],
                14 => [
                    'section_builder_id' => '01980a3b-407c-73e0-95b0-56576495506a',
                    'program_category_id' => '01980a3c-64de-72ff-8342-959c216216b8',
                ],
                15 => [
                    'section_builder_id' => '01981d2e-de9d-70f8-bdfc-3a3b0ec4775a',
                    'program_category_id' => '01981d29-fc5a-73ff-a220-7f3b9643f124',
                ],
                16 => [
                    'section_builder_id' => '019898f7-444a-7046-96c6-60b6d9bde4b3',
                    'program_category_id' => '019898f8-11ae-7158-8394-711c6891143e',
                ],
                17 => [
                    'section_builder_id' => '0199b950-3536-72ca-8fe9-e864a92c730a',
                    'program_category_id' => '0199b950-354a-71e3-984d-dd4cc3afc454',
                ],
                18 => [
                    'section_builder_id' => '0199b95a-5354-7017-9f26-a8ab61eeca7f',
                    'program_category_id' => '0199b95a-536f-7055-b0fd-b76f58ce3d6d',
                ],
                19 => [
                    'section_builder_id' => '0199b95e-fa0a-7320-b863-5e4f860d66a2',
                    'program_category_id' => '0199b95e-fa2a-7027-a3bb-2961d473d462',
                ],
                20 => [
                    'section_builder_id' => '0199b95e-fab5-738f-81d1-6937630d67df',
                    'program_category_id' => '0199b95e-facd-7311-b52a-6b32f20b1737',
                ],
                21 => [
                    'section_builder_id' => '0199b960-b42e-715f-a456-0a4908843b79',
                    'program_category_id' => '0199b960-b448-72df-a55f-28976104843f',
                ],
                22 => [
                    'section_builder_id' => '0199b962-c25d-720c-b6ab-73dfd687c24b',
                    'program_category_id' => '0199b962-c271-71b7-a128-8351def4e37a',
                ],
                23 => [
                    'section_builder_id' => '0199b96f-ca7c-7088-9d85-145da91701fa',
                    'program_category_id' => '0199b96f-ca95-7062-8663-ef09bcff20a7',
                ],
                24 => [
                    'section_builder_id' => '0199b982-9f56-717d-9a79-914ddd1e4008',
                    'program_category_id' => '0199b982-9f6a-73d4-8145-13b7b3b9e62b',
                ],
                25 => [
                    'section_builder_id' => '0199b98b-c37c-735e-8879-0176c72e9f99',
                    'program_category_id' => '0199b98b-c3a6-71d2-ac08-beabaca50670',
                ],
                26 => [
                    'section_builder_id' => '0199ba02-237f-733c-9e50-06d7292f582f',
                    'program_category_id' => '0199ba02-2395-72c0-acc0-66a03420af14',
                ],
                27 => [
                    'section_builder_id' => '0199be84-67a8-738c-b621-dc6297576378',
                    'program_category_id' => '0199be85-90a3-7042-80b7-9bab7afc72b1',
                ],
                28 => [
                    'section_builder_id' => '0199c881-cec2-70ba-bc6f-d01ed145efeb',
                    'program_category_id' => '0199c881-ceda-731c-844d-ce73fb23af65',
                ],
            ],
        ];
    }
};
