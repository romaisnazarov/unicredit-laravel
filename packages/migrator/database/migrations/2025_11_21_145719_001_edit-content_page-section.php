<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration::class)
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
                    'id' => '0199b94c-a1ca-738f-af12-ca5bb9f6754a',
                    'active' => true,
                    'sort' => 1,
                    'page_builder_id' => 'e2e25559-2ab8-44f0-bbfa-447a74e958d4',
                    'type' => 'offer-tab',
                    'is_header' => null,
                    'search_index' => false,
                    'through' => false,
                    'template' => null,
                    'is_gradient' => false,
                ],
            ],
            'languages' => [
                0 => [
                    'id' => 518,
                    'title' => 'Better for you',
                    'description' => null,
                    'settings' => null,
                    'data' => null,
                    'locale' => 'en',
                    'section_id' => '0199b94c-a1ca-738f-af12-ca5bb9f6754a',
                ],
                1 => [
                    'id' => 517,
                    'title' => 'Лучшее для вас',
                    'description' => null,
                    'settings' => [
                        'is_hidden' => '0',
                        'classes' => [
                            'section' => [
                                'mt' => [
                                    'xxl' => 'mt-80',
                                    'xs' => 'mt-60',
                                ],
                                'pt' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                                'pb' => [
                                    'xxl' => null,
                                    'xs' => null,
                                ],
                            ],
                        ],
                        'additional' => [
                            'bg_primary' => '0',
                        ],
                    ],
                    'data' => [
                        'mobile_type' => 'row',
                    ],
                    'locale' => 'ru',
                    'section_id' => '0199b94c-a1ca-738f-af12-ca5bb9f6754a',
                ],
            ],
        ];
    }
};
