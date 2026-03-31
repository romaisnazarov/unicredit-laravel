<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum FaqTemplate: string
{
    case MAIN = 'faq';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.faqs.base',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основной, Заголовок слева, аккордеоны справа (Faq)',
        };
    }
}
