<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up(): void
    {
        app(Tech\Various\Content\ContentMigrations\UniversalCardMigration::class)
            ->setMigrationAttachmentsPath($this->getAttachmentPath())
            ->up($this->getMigrationData());
    }

    public function down(): void
    {
        app(Tech\Various\Content\ContentMigrations\UniversalCardMigration::class)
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
                    'id' => '9e4dfe6b-cbe4-458b-acf8-76fd385cbf4b',
                    'active' => true,
                    'sort' => 0,
                    'icon' => null,
                    'universal_card_section_category_id' => '9e4dfd83-b905-4eda-8363-182cc7f1359d',
                ],
            ],
            'translations' => [
                0 => [
                    'id' => 66,
                    'title' => 'NULL',
                    'description' => 'Списание денежных средств со счета карты, не выбывшей из владения вследствие<br>фишинга <span class="info d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>Фишинг — списание средств<br> в результате использования посторонними данных о карте (пароли, ПИН-коды и/или номер карты, срок действия, имя владельца, CVV/CVC коды), полученных путем обмана<br> или введения в заблуждение<br> по телефону или в переписке,<br> а также интернет-мошенничество.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span> или скимминга <span class="info d-inline-block"><i class="info__img" data-tippy="<p class=&quot;text-body mr-30&quot;>Скимминг — списание средств<br> в результате использования посторонними данных карты, полученных при помощи копирования данных с магнитной полосы, чипа, а также номера, срока окончания ее действия, CVV- и CVC-кодов.</p><button class=&quot;info__button-close&quot;><svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg></button>" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click" data-tippy-max-width="339"></i></span>',
                    'description_list' => null,
                    'buttons' => null,
                    'universal_card_id' => '9e4dfe6b-cbe4-458b-acf8-76fd385cbf4b',
                    'locale' => 'ru',
                    'post_description' => null,
                ],
            ],
        ];
    }
};
