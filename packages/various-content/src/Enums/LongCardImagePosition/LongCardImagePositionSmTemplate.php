<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\LongCardImagePosition;

//todo: не используется
enum LongCardImagePositionSmTemplate: string
{
    case TOP = 'top';
    case BOTTOM = 'bottom';

    public function name(): string
    {
        return match ($this) {
            self::TOP => 'Сверху',
            self::BOTTOM => 'Снизу',
        };
    }

    public function class(): string
    {
        return match ($this) {
            self::TOP => '',
            self::BOTTOM => 'flex-direction-column-reverse@sm',
        };
    }
}
