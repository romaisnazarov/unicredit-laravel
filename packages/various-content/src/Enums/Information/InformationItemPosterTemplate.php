<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationItemPosterTemplate: string
{
    case BASE = 'base';

    public function template(): string
    {
        return match ($this) {
            self::BASE => 'various-content::chunks.information.types.poster.base',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BASE => __('Стандартный')
        };
    }
}
