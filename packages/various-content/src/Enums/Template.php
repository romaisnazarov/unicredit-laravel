<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum Template: string
{
    case MAIN = 'main';
    case ABOUT_BANK_PROPS = 'about_bank_props';
    case ABOUT_BANK_RATINGS = 'about_bank_ratings';
    case BENEFITS_BASE = 'benefits_base';
    case BENEFITS_TILES = 'benefits_tiles';
    case BENEFITS_TITLE_LEFT = 'benefits_title_left';
    case PROGRAM_BASE = 'program_base';
    case PROGRAM_HORIZONTAL = 'program_horizontal';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.benefit.base',
            self::ABOUT_BANK_PROPS => 'various-content::components.simple-card-list.title-3items-row',
            self::ABOUT_BANK_RATINGS => 'various-content::components.simple-card-list.title-2items-row',
            self::BENEFITS_TILES => 'various-content::components.benefit.benefits-tiles',
            self::BENEFITS_BASE => 'various-content::components.benefit.base',
            self::BENEFITS_TITLE_LEFT => 'various-content::components.benefit.title-left-text-and-image',
            self::PROGRAM_BASE => 'various-content::components.program-list.base',
            self::PROGRAM_HORIZONTAL => 'various-content::components.program-list.horizontal',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основной',
            self::ABOUT_BANK_PROPS => 'Заголовок и 3 колонки (simple card)',
            self::ABOUT_BANK_RATINGS => 'Заголовок и 2 колонки (simple card)',
            self::BENEFITS_BASE => 'Бенефиты (benefit)',
            self::BENEFITS_TILES => 'Бенефиты плитками (benefit)',
            self::BENEFITS_TITLE_LEFT => 'Заголовок и картинка в тексте (benefit)',
            self::PROGRAM_BASE => 'Программы вертикальным списком (Program)',
            self::PROGRAM_HORIZONTAL => 'Программы горизонтальным списком (Program)',
        };
    }
}
