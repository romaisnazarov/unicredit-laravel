<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationItemTwoPictureCardsTemplate: string
{
    case BASE = 'base';
    case TITLE_UNDER_IMAGE = 'title_under_image';

    public function template(): string
    {
        return match ($this) {
            self::BASE => 'various-content::chunks.information.types.two-picture-cards.base',
            self::TITLE_UNDER_IMAGE => 'various-content::chunks.information.types.two-picture-cards.title_under_image',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BASE => 'Заголовки над картинками',
            self::TITLE_UNDER_IMAGE => 'Заголовки под картинками',
        };
    }
}
