<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum SimpleCardTemplate: string
{
    //todo: refactor
    case MAIN = 'about_bank_props';
    case ABOUT_BANK_RATINGS = 'about_bank_ratings';
    case LEFT_TITLE_2_RIGHT_ITEMS = 'left_title_2_right_items';
    case TITLE_4_ITEMS_ROW = 'title_4_items_row';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.simple-card-list.title-3items-row',
            self::ABOUT_BANK_RATINGS => 'various-content::components.simple-card-list.title-2items-row',
            self::LEFT_TITLE_2_RIGHT_ITEMS => 'various-content::components.simple-card-list.title-left-2items-right',
            self::TITLE_4_ITEMS_ROW => 'various-content::components.simple-card-list.title-4items-row',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Заголовок и 3 колонки',
            self::ABOUT_BANK_RATINGS => 'Заголовок и 2 колонки',
            self::LEFT_TITLE_2_RIGHT_ITEMS => 'Заголовок слева и 2 колонки справа',
            self::TITLE_4_ITEMS_ROW => 'Заголовок и 4 колонки',
        };
    }
}
