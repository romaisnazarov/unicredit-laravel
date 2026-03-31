<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Universal;

enum UniversalCardTemplate: string
{
    case MAIN = 'base';
    case TITLE_LEFT = 'title_left';
    case GRAY_BG = 'gray-bg';
    case TITLE_LEFT_DESCRIPTION = 'title_left_description';
    case SIMPLE_CARD_TEXT = 'simple_card_text';

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основная',
            self::TITLE_LEFT => 'Заголовок слева, карточки справа',
            self::GRAY_BG => 'Серая подложка',
            self::TITLE_LEFT_DESCRIPTION => 'Заголовок слева, карточки и описание справа',
            self::SIMPLE_CARD_TEXT => 'Простые карточки с текстом',
        };
    }

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.universal-list.base',
            self::TITLE_LEFT => 'various-content::components.universal-list.title-left',
            self::GRAY_BG => 'various-content::components.universal-list.gray-bg',
            self::TITLE_LEFT_DESCRIPTION => 'various-content::components.universal-list.title-left-description',
            //Это лишний шаблон?
            self::SIMPLE_CARD_TEXT => 'various-content::components.universal-list.title-left-description',
        };
    }
}
