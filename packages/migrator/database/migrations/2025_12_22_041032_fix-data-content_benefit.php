<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\BenefitMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\BenefitMigration::class)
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
                    'id' => '0199b977-2a31-7128-84d8-fd0febcb2e12',
                    'active' => true,
                ],
            ],
            'translations' => [
                0 => [
                    'title' => 'Основные условия<br>потребительского кредита',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => [
                        1 => [
                            'icon' => 'svg-ruble',
                            'name' => 'до 2 000 000 ₽',
                            'text' => 'Максимальная сумма кредита',
                        ],
                        2 => [
                            'icon' => 'svg-calendar',
                            'name' => '5 лет',
                            'text' => 'Максимальный срок кредита',
                        ],
                        3 => [
                            'icon' => 'svg-percent',
                            'name' => 'от 21,9%',
                            'text' => 'Процентная ставка и ставка рефинансирования',
                        ],
                    ],
                    'benefit_id' => '0199b977-2a31-7128-84d8-fd0febcb2e12',
                    'locale' => 'ru',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => '{"time":1766365680184,"blocks":[{"id":"HQbVxNuRET","type":"list","data":{"style":"unordered","meta":{},"items":[{"content":"Срок действия положительного решения 30 дней","meta":{},"items":[]},{"content":"Погашение кредита без комиссии частично  или полностью досрочно","meta":{},"items":[]},{"content":"Открытие кредита по одному документу","meta":{},"items":[]}]},"tunes":{"anchorTune":{"id":null}}}],"version":"2.31.0-rc.7"}',
                ],
                1 => [
                    'title' => 'Consumer creditconventional conditions of consumer credit',
                    'description' => null,
                    'link' => null,
                    'link_caption' => null,
                    'benefits' => [
                        1 => [
                            'icon' => null,
                            'name' => 'up to 2,000,000 ₽',
                            'text' => 'Maximum loan amount',
                        ],
                        2 => [
                            'icon' => null,
                            'name' => '5 years old',
                            'text' => 'Maximum loan term',
                        ],
                        3 => [
                            'icon' => null,
                            'name' => 'from 21.9%',
                            'text' => 'Interest rate and refinancing rate',
                        ],
                    ],
                    'benefit_id' => '0199b977-2a31-7128-84d8-fd0febcb2e12',
                    'locale' => 'en',
                    'link_as_button' => false,
                    'description_has_wrap' => false,
                    'title_class' => null,
                    'benefits_template' => 'default',
                    'with_title' => false,
                    'benefits_after_text' => false,
                    'content' => null,
                ],
            ],
            'attachments' => [
                0 => [
                    'path' => '2025/12/22/f8f108f174a2abcc486e03ca404ea2b3b1b0ef2d.webp',
                    'key' => 'translation|ru|0199b977-2a31-7128-84d8-fd0febcb2e12',
                    'original_name' => 'notebook-credit-xxl.webp',
                    'group' => 'benefit_xxl',
                ],
                1 => [
                    'path' => '2025/12/22/248053ae105e81f906df680f7d7a5ec0c33f07ae.webp',
                    'key' => 'translation|ru|0199b977-2a31-7128-84d8-fd0febcb2e12',
                    'original_name' => 'notebook-credit-lg.webp',
                    'group' => 'benefit_lg',
                ],
                2 => [
                    'path' => '2025/12/22/4ea00dbe9b4918832bf364c2c3a2bf1ee35e748c.webp',
                    'key' => 'translation|ru|0199b977-2a31-7128-84d8-fd0febcb2e12',
                    'original_name' => 'notebook-credit-xs.webp',
                    'group' => 'benefit_xs',
                ],
            ],
        ];
    }
};
