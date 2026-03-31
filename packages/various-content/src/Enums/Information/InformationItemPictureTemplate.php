<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationItemPictureTemplate: string
{
    case BASE = 'base';

    public function template(): string
    {
        return match ($this) {
            self::BASE => 'various-content::chunks.information.types.picture.base',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BASE => __('Стандартный')
        };
    }
}
