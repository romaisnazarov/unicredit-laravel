<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum FaqGroupTemplate: string
{
    case MAIN = 'faq-group';
    case PICTURES_ABOVE = 'pictures-above';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.faq_group.base',
            self::PICTURES_ABOVE => 'various-content::components.faq_group.pictures-above',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основной (заголовок слева, аккордеоны справа)',
            self::PICTURES_ABOVE => 'По ширине контейнера (со вставкой картинки сверху)'
        };
    }
}
